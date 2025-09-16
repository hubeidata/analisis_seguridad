#!/bin/bash

# Script simplificado para generar reporte LaTeX de Laravel_Dircri
# Version simple sin compilaciones múltiples

echo "=== Generación Simple de Reporte Laravel_Dircri ==="

# Limpiar archivos previos
rm -f *.aux *.log *.out *.toc *.pdf

# Compilación única
echo "Compilando reporte..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_dircri.tex

if [ -f "reporte_seguridad_laravel_dircri.pdf" ]; then
    echo "✅ Reporte generado: reporte_seguridad_laravel_dircri.pdf"
    ls -la reporte_seguridad_laravel_dircri.pdf
else
    echo "❌ Error en la generación"
    if [ -f "reporte_seguridad_laravel_dircri.log" ]; then
        echo "Últimos errores:"
        tail -10 reporte_seguridad_laravel_dircri.log
    fi
fi

echo "=== Proceso completado ==="