#!/bin/bash

# Script de generación de reporte LaTeX - Laravel DIVSEDIG
# Autor: Vidal Alvarez Manuel
# Fecha: $(date +%Y-%m-%d)

echo "=== Iniciando generación de reporte de seguridad Laravel DIVSEDIG ==="
echo "📊 Compilando documento LaTeX..."

# Verificar si pdflatex está disponible
if ! command -v pdflatex &> /dev/null; then
    echo "❌ Error: pdflatex no está instalado"
    echo "Instala con: sudo apt-get install texlive-latex-extra"
    exit 1
fi

# Limpiar archivos previos
echo "🧹 Limpiando archivos auxiliares..."
rm -f *.aux *.log *.out *.toc *.fls *.fdb_latexmk

# Primera compilación
echo "📝 Primera compilación..."
pdflatex reporte_seguridad_laravel_divsedig.tex

# Segunda compilación para referencias
echo "📝 Segunda compilación para referencias..."
pdflatex reporte_seguridad_laravel_divsedig.tex

# Verificar si el PDF se generó correctamente
if [ -f "reporte_seguridad_laravel_divsedig.pdf" ]; then
    echo "✅ Reporte generado exitosamente: reporte_seguridad_laravel_divsedig.pdf"
    echo "📄 Tamaño del archivo: $(du -h reporte_seguridad_laravel_divsedig.pdf | cut -f1)"
    echo "📅 Fecha de generación: $(date)"
else
    echo "❌ Error: No se pudo generar el PDF"
    echo "Revisa el archivo .log para más detalles"
    exit 1
fi

# Limpiar archivos auxiliares
echo "Limpiando archivos auxiliares..."
rm -f *.aux *.log *.out *.toc *.fls *.fdb_latexmk

echo "=== Proceso completado ==="