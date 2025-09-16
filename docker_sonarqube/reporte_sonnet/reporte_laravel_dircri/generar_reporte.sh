#!/bin/bash

# Script para generar el reporte de seguridad Laravel_Dircri
# Autor: Vidal Alvarez Manuel
# Fecha: $(date)

echo "=== Generando Reporte de Seguridad Laravel_Dircri ==="

# Limpiar archivos auxiliares previos
rm -f *.aux *.log *.out *.toc *.fdb_latexmk *.fls *.synctex.gz

# Compilar el documento LaTeX
echo "Compilando documento LaTeX..."
pdflatex reporte_seguridad_laravel_dircri.tex

# Segunda compilación para referencias cruzadas
echo "Segunda compilación para referencias..."
pdflatex reporte_seguridad_laravel_dircri.tex

# Tercera compilación para tabla de contenidos
echo "Tercera compilación para tabla de contenidos..."
pdflatex reporte_seguridad_laravel_dircri.tex

# Verificar si se generó el PDF
if [ -f "reporte_seguridad_laravel_dircri.pdf" ]; then
    echo "✅ Reporte generado exitosamente: reporte_seguridad_laravel_dircri.pdf"
    echo "📄 Tamaño del archivo: $(ls -lh reporte_seguridad_laravel_dircri.pdf | awk '{print $5}')"
    echo "📅 Fecha de generación: $(date)"
else
    echo "❌ Error al generar el reporte PDF"
    echo "Revise los logs de errores:"
    cat reporte_seguridad_laravel_dircri.log | tail -20
    exit 1
fi

# Limpiar archivos auxiliares
echo "Limpiando archivos auxiliares..."
rm -f *.aux *.log *.out *.toc *.fdb_latexmk *.fls *.synctex.gz

echo "=== Proceso completado ==="