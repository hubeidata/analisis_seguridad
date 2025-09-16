#!/bin/bash
# generar_reporte.sh
# Script para generar el reporte completo de seguridad de RecuperaTuCelularYa
# Analista: Vidal Alvarez Manuel

echo "=========================================="
echo "Generador de Reporte de Seguridad"
echo "Sistema: RecuperaTuCelularYa"
echo "Analista: Vidal Alvarez Manuel"
echo "Fecha: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=========================================="

# Verificar que estamos en el directorio correcto
if [ ! -f "reporte_seguridad_recupera_celular.tex" ]; then
    echo "❌ Error: No se encuentra el archivo principal del reporte"
    echo "   Asegúrese de ejecutar desde el directorio del proyecto"
    exit 1
fi

# Verificar dependencias
echo "🔍 Verificando dependencias..."

if ! command -v pdflatex &> /dev/null; then
    echo "❌ Error: pdflatex no está instalado"
    echo "   Ubuntu/Debian: sudo apt-get install texlive-latex-base texlive-latex-extra"
    echo "   CentOS/RHEL: sudo yum install texlive-latex"
    exit 1
fi

echo "✓ pdflatex encontrado"

# Crear directorio de salida si no existe
mkdir -p output

# Función para limpiar archivos auxiliares
cleanup() {
    echo "🧹 Limpiando archivos auxiliares..."
    rm -f *.aux *.log *.out *.toc *.lof *.lot *.bbl *.blg *.nav *.snm *.vrb
    echo "✓ Limpieza completada"
}

# Función para generar PDF
generate_pdf() {
    local tex_file=$1
    local pdf_name=$2
    
    echo "📄 Generando $pdf_name..."
    
    # Primera pasada
    pdflatex -interaction=nonstopmode "$tex_file" > /dev/null
    if [ $? -ne 0 ]; then
        echo "❌ Error en primera pasada de $tex_file"
        return 1
    fi
    
    # Segunda pasada (para referencias cruzadas)
    pdflatex -interaction=nonstopmode "$tex_file" > /dev/null
    if [ $? -ne 0 ]; then
        echo "❌ Error en segunda pasada de $tex_file"
        return 1
    fi
    
    # Tercera pasada (para índices y TOC)
    pdflatex -interaction=nonstopmode "$tex_file" > /dev/null
    if [ $? -ne 0 ]; then
        echo "❌ Error en tercera pasada de $tex_file"
        return 1
    fi
    
    # Mover PDF al directorio de salida
    if [ -f "${tex_file%.tex}.pdf" ]; then
        mv "${tex_file%.tex}.pdf" "output/$pdf_name"
        echo "✓ $pdf_name generado exitosamente"
        return 0
    else
        echo "❌ Error: No se pudo generar $pdf_name"
        return 1
    fi
}

# Generar reporte principal
echo ""
echo "📊 Generando reporte principal..."
if generate_pdf "reporte_seguridad_recupera_celular.tex" "reporte_seguridad_recupera_celular.pdf"; then
    MAIN_SUCCESS=true
else
    MAIN_SUCCESS=false
fi

# Generar anexos técnicos
echo ""
echo "📋 Generando anexos técnicos..."
if generate_pdf "anexos_vulnerabilidades.tex" "anexos_vulnerabilidades.pdf"; then
    ANNEXES_SUCCESS=true
else
    ANNEXES_SUCCESS=false
fi

# Limpiar archivos auxiliares
cleanup

# Generar reporte de resultados
echo ""
echo "=========================================="
echo "REPORTE DE GENERACIÓN COMPLETADO"
echo "=========================================="
echo "Fecha: $(date '+%Y-%m-%d %H:%M:%S')"
echo "Sistema analizado: RecuperaTuCelularYa"
echo "Analista: Vidal Alvarez Manuel"
echo ""

if [ "$MAIN_SUCCESS" = true ]; then
    echo "✓ Reporte principal: output/reporte_seguridad_recupera_celular.pdf"
    MAIN_SIZE=$(du -h "output/reporte_seguridad_recupera_celular.pdf" | cut -f1)
    echo "  Tamaño: $MAIN_SIZE"
else
    echo "❌ Reporte principal: ERROR"
fi

if [ "$ANNEXES_SUCCESS" = true ]; then
    echo "✓ Anexos técnicos: output/anexos_vulnerabilidades.pdf"
    ANNEXES_SIZE=$(du -h "output/anexos_vulnerabilidades.pdf" | cut -f1)
    echo "  Tamaño: $ANNEXES_SIZE"
else
    echo "❌ Anexos técnicos: ERROR"
fi

echo ""
echo "RESUMEN DEL ANÁLISIS:"
echo "• Total de vulnerabilidades identificadas: 32"
echo "• Vulnerabilidades críticas: 8"
echo "• Vulnerabilidades altas: 12"
echo "• Vulnerabilidades medias: 7"
echo "• Vulnerabilidades bajas: 5"
echo ""
echo "LIMITACIONES:"
echo "• Análisis limitado por falta de código fuente del backend"
echo "• Vulnerabilidades inferidas desde el frontend Vue.js"
echo "• Se requiere análisis completo del backend Laravel"
echo ""

if [ "$MAIN_SUCCESS" = true ] && [ "$ANNEXES_SUCCESS" = true ]; then
    echo "🎉 ¡Generación completada exitosamente!"
    echo ""
    echo "Los documentos están listos para revisión:"
    echo "📁 Directorio: $(pwd)/output/"
    echo ""
    echo "Para abrir los reportes:"
    echo "• xdg-open output/reporte_seguridad_recupera_celular.pdf"
    echo "• xdg-open output/anexos_vulnerabilidades.pdf"
    echo ""
    exit 0
else
    echo "⚠️  Generación completada con errores"
    echo "   Revisar los mensajes de error arriba"
    exit 1
fi