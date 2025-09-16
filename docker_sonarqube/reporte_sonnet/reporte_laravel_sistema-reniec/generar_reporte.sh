#!/bin/bash

# Generador de reporte de seguridad Laravel Sistema RENIEC
# Analista: Vidal Alvarez Manuel
# Fecha: $(date +%Y-%m-%d)

echo "==================================="
echo "Generando reporte de seguridad"
echo "Sistema: Laravel RENIEC"
echo "Analista: Vidal Alvarez Manuel"
echo "==================================="

# Verificar que estamos en el directorio correcto
if [ ! -f "reporte_seguridad_laravel_sistema_reniec.tex" ]; then
    echo "Error: No se encuentra el archivo principal .tex"
    echo "Asegúrese de ejecutar desde /reporte_sonnet/reporte_laravel_sistema-reniec/"
    exit 1
fi

# Limpiar archivos auxiliares previos
echo "Limpiando archivos auxiliares..."
rm -f *.aux *.log *.out *.toc *.pdf

# Compilar el documento LaTeX
echo "Compilando documento LaTeX..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_sistema_reniec.tex

# Segunda pasada para referencias cruzadas
echo "Segunda compilación para referencias..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_sistema_reniec.tex

# Tercera pasada para tabla de contenidos
echo "Tercera compilación para tabla de contenidos..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_sistema_reniec.tex

# Verificar si se generó el PDF correctamente
if [ -f "reporte_seguridad_laravel_sistema_reniec.pdf" ]; then
    echo ""
    echo "✓ Reporte generado exitosamente:"
    echo "  → reporte_seguridad_laravel_sistema_reniec.pdf"
    echo ""
    echo "Estadísticas del documento:"
    ls -lh reporte_seguridad_laravel_sistema_reniec.pdf
    echo ""
    echo "Páginas del documento:"
    pdfinfo reporte_seguridad_laravel_sistema_reniec.pdf | grep Pages
    echo ""
    echo "==================================="
    echo "REPORTE COMPLETADO"
    echo "52 vulnerabilidades documentadas"
    echo "12 CRÍTICAS | 18 ALTAS | 15 MEDIAS | 7 BAJAS"
    echo "==================================="
else
    echo ""
    echo "✗ Error al generar el PDF"
    echo "Revisar errores en el archivo .log"
    if [ -f "reporte_seguridad_laravel_sistema_reniec.log" ]; then
        echo ""
        echo "Últimos errores:"
        tail -20 reporte_seguridad_laravel_sistema_reniec.log
    fi
    exit 1
fi