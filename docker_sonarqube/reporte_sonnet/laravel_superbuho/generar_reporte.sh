#!/bin/bash

# Generador de reporte de seguridad Laravel SuperBuho
# Analista: Vidal Alvarez Manuel
# Fecha: $(date +%Y-%m-%d)

echo "==================================="
echo "Generando reporte de seguridad"
echo "Sistema: Laravel SuperBuho"
echo "Analista: Vidal Alvarez Manuel"
echo "==================================="

# Verificar que estamos en el directorio correcto
if [ ! -f "reporte_seguridad_laravel_superbuho.tex" ]; then
    echo "Error: No se encuentra el archivo principal .tex"
    echo "Asegúrese de ejecutar desde /reporte_sonnet/laravel_superbuho/"
    exit 1
fi

# Limpiar archivos auxiliares previos
echo "Limpiando archivos auxiliares..."
rm -f *.aux *.log *.out *.toc *.pdf

# Compilar el documento LaTeX
echo "Compilando documento LaTeX..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_superbuho.tex

# Segunda pasada para referencias cruzadas
echo "Segunda compilación para referencias..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_superbuho.tex

# Tercera pasada para tabla de contenidos
echo "Tercera compilación para tabla de contenidos..."
pdflatex -interaction=nonstopmode reporte_seguridad_laravel_superbuho.tex

# Verificar si se generó el PDF correctamente
if [ -f "reporte_seguridad_laravel_superbuho.pdf" ]; then
    echo ""
    echo "✓ Reporte generado exitosamente:"
    echo "  → reporte_seguridad_laravel_superbuho.pdf"
    echo ""
    echo "Estadísticas del documento:"
    ls -lh reporte_seguridad_laravel_superbuho.pdf
    echo ""
    echo "Páginas del documento:"
    pdfinfo reporte_seguridad_laravel_superbuho.pdf | grep Pages
    echo ""
    echo "==================================="
    echo "REPORTE COMPLETADO"
    echo "47 vulnerabilidades documentadas"
    echo "14 CRÍTICAS | 16 ALTAS | 12 MEDIAS | 5 BAJAS"
    echo "Sistema de Monitoreo Electoral PNP"
    echo "==================================="
else
    echo ""
    echo "✗ Error al generar el PDF"
    echo "Revisar errores en el archivo .log"
    if [ -f "reporte_seguridad_laravel_superbuho.log" ]; then
        echo ""
        echo "Últimos errores:"
        tail -20 reporte_seguridad_laravel_superbuho.log
    fi
    exit 1
fi