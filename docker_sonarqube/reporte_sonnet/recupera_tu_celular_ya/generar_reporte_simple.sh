#!/bin/bash
# generar_reporte_simple.sh
# Script simplificado para generar solo el reporte principal
# Analista: Vidal Alvarez Manuel

echo "=== Generador Simple - RecuperaTuCelularYa ==="
echo "Analista: Vidal Alvarez Manuel"
echo "Fecha: $(date '+%Y-%m-%d')"
echo ""

# Generar solo el reporte principal
echo "📄 Generando reporte principal..."
pdflatex -interaction=nonstopmode reporte_seguridad_recupera_celular.tex
pdflatex -interaction=nonstopmode reporte_seguridad_recupera_celular.tex

# Limpiar archivos auxiliares
rm -f *.aux *.log *.out *.toc

echo ""
echo "✓ Reporte generado: reporte_seguridad_recupera_celular.pdf"
echo "📊 Vulnerabilidades identificadas: 32 (8 críticas)"
echo "⚠️  Análisis limitado por falta de código backend"