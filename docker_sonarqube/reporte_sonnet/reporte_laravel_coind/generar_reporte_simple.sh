#!/bin/bash

# Script simplificado para generar reporte LaTeX de Laravel_Coind
# Version simple sin compilaciones múltiples

echo "=== Generación Simple de Reporte Laravel_Coind ==="

# Limpiar archivos previos
rm -f *.aux *.log *.out *.toc *.pdf

# Compilación única
echo "Compilando reporte..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_coind.tex

if [ -f "reporte_seguridad_laravel_coind.pdf" ]; then
    echo "✅ Reporte generado: reporte_seguridad_laravel_coind.pdf"
    ls -la reporte_seguridad_laravel_coind.pdf
else
    echo "❌ Error en la generación"
    if [ -f "reporte_seguridad_laravel_coind.log" ]; then
        echo "Últimos errores:"
        tail -10 reporte_seguridad_laravel_coind.log
    fi
fi

echo "=== Proceso completado ==="