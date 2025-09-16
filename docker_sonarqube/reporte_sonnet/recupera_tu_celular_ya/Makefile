LATEX = pdflatex
BIBTEX = bibtex
DOCUMENT = reporte_seguridad_recupera_celular
ANNEXES = anexos_vulnerabilidades

.PHONY: all clean view help

all: $(DOCUMENT).pdf $(ANNEXES).pdf

$(DOCUMENT).pdf: $(DOCUMENT).tex $(ANNEXES).tex
	@echo "=========================================="
	@echo "Generando reporte de seguridad RecuperaTuCelularYa..."
	@echo "Analista: Vidal Alvarez Manuel"
	@echo "Sistema: RecuperaTuCelularYa"
	@echo "=========================================="
	@mkdir -p output
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	@if [ -f $(DOCUMENT).pdf ]; then \
		mv $(DOCUMENT).pdf output/; \
		echo "✓ Reporte principal generado: output/$(DOCUMENT).pdf"; \
	fi

$(ANNEXES).pdf: $(ANNEXES).tex
	@echo "Generando anexos técnicos..."
	$(LATEX) -interaction=nonstopmode $(ANNEXES).tex
	$(LATEX) -interaction=nonstopmode $(ANNEXES).tex
	$(LATEX) -interaction=nonstopmode $(ANNEXES).tex
	@if [ -f $(ANNEXES).pdf ]; then \
		mv $(ANNEXES).pdf output/; \
		echo "✓ Anexos técnicos generados: output/$(ANNEXES).pdf"; \
	fi
	@echo "=========================================="
	@echo "✓ Análisis RecuperaTuCelularYa completado"
	@echo "✓ 32 vulnerabilidades documentadas"
	@echo "⚠️  Análisis limitado por disponibilidad de código"
	@echo "📁 Documentos en: output/"
	@echo "=========================================="

clean:
	@echo "🧹 Limpiando archivos auxiliares..."
	rm -f *.aux *.log *.out *.toc *.lof *.lot *.bbl *.blg *.nav *.snm *.vrb
	@echo "✓ Archivos auxiliares eliminados"

distclean: clean
	rm -rf output/
	@echo "✓ Directorio output eliminado"

view: all
	@echo "📖 Abriendo reportes..."
	@if command -v xdg-open > /dev/null; then \
		xdg-open output/$(DOCUMENT).pdf & \
		sleep 2; \
		xdg-open output/$(ANNEXES).pdf & \
	elif command -v open > /dev/null; then \
		open output/$(DOCUMENT).pdf; \
		open output/$(ANNEXES).pdf; \
	else \
		echo "No se puede abrir automáticamente. Archivos en output/"; \
	fi

quick: $(DOCUMENT).tex
	@echo "🚀 Generación rápida del reporte principal..."
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	@mkdir -p output
	@if [ -f $(DOCUMENT).pdf ]; then \
		mv $(DOCUMENT).pdf output/; \
		echo "✓ Reporte rápido generado: output/$(DOCUMENT).pdf"; \
	fi
	@$(MAKE) clean

stats:
	@echo "=========================================="
	@echo "ESTADÍSTICAS DEL ANÁLISIS RecuperaTuCelularYa"
	@echo "=========================================="
	@echo "📊 Vulnerabilidades por severidad:"
	@echo "   • Críticas: 8"
	@echo "   • Altas: 12"
	@echo "   • Medias: 7"
	@echo "   • Bajas: 5"
	@echo "   • TOTAL: 32"
	@echo ""
	@echo "🔍 Aspectos analizados:"
	@echo "   • Frontend Vue.js compilado"
	@echo "   • JavaScript de la aplicación"
	@echo "   • Configuración Firebase"
	@echo "   • Endpoints API expuestos"
	@echo ""
	@echo "⚠️  Limitaciones:"
	@echo "   • Código backend Laravel no disponible"
	@echo "   • Configuraciones .env no accesibles"
	@echo "   • Controladores y modelos no analizados"
	@echo ""
	@echo "👤 Analista: Vidal Alvarez Manuel"
	@echo "📅 Fecha: $(shell date '+%Y-%m-%d')"
	@echo "=========================================="

help:
	@echo "Makefile para reporte de seguridad RecuperaTuCelularYa"
	@echo "Analista: Vidal Alvarez Manuel"
	@echo ""
	@echo "Objetivos disponibles:"
	@echo "  all       - Genera el reporte completo (principal + anexos)"
	@echo "  quick     - Genera solo el reporte principal (rápido)"
	@echo "  clean     - Limpia archivos auxiliares"
	@echo "  distclean - Limpia todo incluyendo PDFs"
	@echo "  view      - Genera y abre los reportes"
	@echo "  stats     - Muestra estadísticas del análisis"
	@echo "  help      - Muestra esta ayuda"
	@echo ""
	@echo "Uso típico:"
	@echo "  make        # Genera reporte completo"
	@echo "  make quick  # Generación rápida"
	@echo "  make view   # Genera y abre reportes"
	@echo "  make stats  # Ver estadísticas"
	@echo ""
	@echo "Sistema analizado: RecuperaTuCelularYa"
	@echo "Total vulnerabilidades: 32 (8 críticas)"