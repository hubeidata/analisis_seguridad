#!/bin/bash

# Script para compilar la presentación Beamer
# Análisis de Seguridad DIRIN-PNP

echo "=================================="
echo "  COMPILACIÓN PRESENTACIÓN BEAMER"
echo "  Análisis de Seguridad DIRIN-PNP"
echo "=================================="
echo ""

# Verificar que existe el archivo principal
if [ ! -f "presentacion_analisis_seguridad.tex" ]; then
    echo "❌ Error: No se encuentra el archivo presentacion_analisis_seguridad.tex"
    exit 1
fi

echo "📄 Compilando presentación..."
echo ""

# Primera compilación
pdflatex -interaction=nonstopmode presentacion_analisis_seguridad.tex

# Segunda compilación para referencias
pdflatex -interaction=nonstopmode presentacion_analisis_seguridad.tex

# Verificar si se generó el PDF
if [ -f "presentacion_analisis_seguridad.pdf" ]; then
    echo "✅ Presentación compilada exitosamente"
    echo ""
    echo "📊 INFORMACIÓN DE LA PRESENTACIÓN:"
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
    echo "• Archivo: presentacion_analisis_seguridad.pdf"
    echo "• Sistemas analizados: 9"
    echo "• Total de vulnerabilidades: 244"
    echo "• Vulnerabilidades críticas: 63"
    echo "• Formato: Beamer (16:9)"
    echo "• Clasificación: CONFIDENCIAL"
    echo ""
    
    # Mostrar tamaño del archivo
    SIZE=$(ls -lh presentacion_analisis_seguridad.pdf | awk '{print $5}')
    echo "• Tamaño del archivo: $SIZE"
    
    # Contar páginas aproximadamente
    PAGES=$(pdfinfo presentacion_analisis_seguridad.pdf 2>/dev/null | grep Pages | awk '{print $2}')
    if [ ! -z "$PAGES" ]; then
        echo "• Número de slides: $PAGES"
    fi
    
    echo ""
    echo "🎯 La presentación está lista para ser utilizada en:"
    echo "   • Briefings ejecutivos"
    echo "   • Reuniones de alto nivel"
    echo "   • Presentaciones al comando PNP"
    echo "   • Sesiones técnicas de seguridad"
    echo ""
    echo "📋 ESTRUCTURA DE LA PRESENTACIÓN:"
    echo "   1. Portada y contexto"
    echo "   2. Resumen ejecutivo con estadísticas"
    echo "   3. Análisis detallado por sistema"
    echo "   4. Matriz de riesgo consolidada"
    echo "   5. Recomendaciones prioritarias"
    echo "   6. Roadmap de implementación"
    echo "   7. Conclusiones y próximos pasos"
    echo ""
    
else
    echo "❌ Error al generar el PDF"
    echo "Revisar errores en el archivo .log"
    if [ -f "presentacion_analisis_seguridad.log" ]; then
        echo ""
        echo "Últimos errores:"
        tail -20 presentacion_analisis_seguridad.log
    fi
    exit 1
fi

# Limpiar archivos auxiliares
echo "🧹 Limpiando archivos temporales..."
rm -f *.aux *.log *.nav *.out *.snm *.toc *.vrb

echo ""
echo "🎉 ¡Compilación completada exitosamente!"
echo "📁 Archivo generado: presentacion_analisis_seguridad.pdf"
echo ""
echo "⚠️  RECORDATORIO DE SEGURIDAD:"
echo "   Esta presentación contiene información CONFIDENCIAL"
echo "   Solo debe ser compartida con personal autorizado"
echo "   Cumplir protocolos de manejo de información clasificada"
echo ""