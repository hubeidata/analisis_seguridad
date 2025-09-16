LATEX = pdflatex
BIBTEX = bibtex
DOCUMENT = reporte_seguridad_laravel_superbuho

.PHONY: all clean view

all: $(DOCUMENT).pdf

$(DOCUMENT).pdf: $(DOCUMENT).tex anexos_vulnerabilidades.tex
	@echo "Generando reporte de seguridad Laravel SuperBuho..."
	@echo "Analista: Vidal Alvarez Manuel"
	@echo "=========================================="
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	$(LATEX) -interaction=nonstopmode $(DOCUMENT).tex
	@echo "=========================================="
	@echo "✓ Reporte generado: $(DOCUMENT).pdf"
	@echo "✓ 47 vulnerabilidades documentadas"
	@echo "✓ Sistema Electoral SuperBuho analizado"
	@echo "✓ 14 CRÍTICAS | 16 ALTAS | 12 MEDIAS | 5 BAJAS"
	@echo "=========================================="

clean:
	@echo "Limpiando archivos auxiliares..."
	rm -f *.aux *.log *.out *.toc *.lof *.lot *.bbl *.blg *.nav *.snm *.vrb
	@echo "✓ Archivos auxiliares eliminados"

distclean: clean
	rm -f $(DOCUMENT).pdf
	@echo "✓ PDF eliminado"

view: $(DOCUMENT).pdf
	@if command -v xdg-open > /dev/null; then \
		xdg-open $(DOCUMENT).pdf; \
	elif command -v open > /dev/null; then \
		open $(DOCUMENT).pdf; \
	else \
		echo "No se puede abrir el PDF automáticamente"; \
		echo "Abra manualmente: $(DOCUMENT).pdf"; \
	fi

help:
	@echo "Makefile para reporte de seguridad Laravel SuperBuho"
	@echo "Analista: Vidal Alvarez Manuel"
	@echo ""
	@echo "Objetivos disponibles:"
	@echo "  all      - Genera el reporte PDF completo"
	@echo "  clean    - Limpia archivos auxiliares"
	@echo "  distclean- Limpia todo incluyendo PDF"
	@echo "  view     - Abre el PDF generado"
	@echo "  help     - Muestra esta ayuda"
	@echo ""
	@echo "Uso típico:"
	@echo "  make        # Genera el reporte"
	@echo "  make view   # Abre el reporte"
	@echo "  make clean  # Limpia archivos auxiliares"