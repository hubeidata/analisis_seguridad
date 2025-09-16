#!/bin/bash

# Script de generación simple de reporte - Laravel DIVSEDIG
echo "=== Generación Rápida - Reporte DIVSEDIG ==="

# Compilación simple sin logs detallados
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_divsedig.tex > /dev/null 2>&1
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_divsedig.tex > /dev/null 2>&1

if [ -f "reporte_seguridad_laravel_divsedig.pdf" ]; then
    echo "✅ Reporte generado: reporte_seguridad_laravel_divsedig.pdf"
    echo "📄 Tamaño: $(du -h reporte_seguridad_laravel_divsedig.pdf | cut -f1)"
else
    echo "❌ Error en la generación"
    exit 1
fi

# Limpiar archivos temporales
rm -f *.aux *.log *.out *.toc *.fls *.fdb_latexmk

echo "✅ Proceso completado"