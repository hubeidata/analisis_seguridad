# Makefile para generar reporte de seguridad Laravel_Dircri
# Autor: Vidal Alvarez Manuel
# DIRIN - PNP

TEXFILE = reporte_seguridad_laravel_dircri
PDFFILE = $(TEXFILE).pdf

# Objetivo principal
all: $(PDFFILE)

# Generar PDF
$(PDFFILE): $(TEXFILE).tex
	@echo "=== Compilando reporte de seguridad Laravel_Dircri ==="
	pdflatex $(TEXFILE).tex
	pdflatex $(TEXFILE).tex
	pdflatex $(TEXFILE).tex
	@echo "✅ Reporte generado: $(PDFFILE)"

# Compilación simple
simple:
	@echo "=== Compilación simple ==="
	pdflatex -interaction=nonstopmode $(TEXFILE).tex
	@if [ -f "$(PDFFILE)" ]; then \
		echo "✅ Reporte generado: $(PDFFILE)"; \
		ls -la $(PDFFILE); \
	else \
		echo "❌ Error en la generación"; \
	fi

# Limpiar archivos auxiliares
clean:
	@echo "Limpiando archivos auxiliares..."
	rm -f *.aux *.log *.out *.toc *.fdb_latexmk *.fls *.synctex.gz
	@echo "✅ Archivos auxiliares eliminados"

# Limpiar todo incluyendo PDF
clean-all: clean
	rm -f $(PDFFILE)
	@echo "✅ Todos los archivos eliminados"

# Ver el PDF generado
view: $(PDFFILE)
	@if command -v evince >/dev/null 2>&1; then \
		evince $(PDFFILE) & \
	elif command -v xdg-open >/dev/null 2>&1; then \
		xdg-open $(PDFFILE) & \
	else \
		echo "No se encontró visor de PDF disponible"; \
	fi

# Verificar dependencias
check:
	@echo "Verificando dependencias LaTeX..."
	@which pdflatex >/dev/null || (echo "❌ pdflatex no encontrado" && exit 1)
	@echo "✅ pdflatex disponible"
	@echo "✅ Todas las dependencias están disponibles"

# Información del proyecto
info:
	@echo "=== Información del Proyecto ==="
	@echo "Proyecto: Análisis de Seguridad Laravel_Dircri"
	@echo "Analista: Vidal Alvarez Manuel"
	@echo "Organización: DIRIN - PNP"
	@echo "Sistema: Dirección de Criminalística (CIMS)"
	@echo "Archivo principal: $(TEXFILE).tex"
	@echo "Archivo de salida: $(PDFFILE)"
	@echo "=== Comandos disponibles ==="
	@echo "make          - Compilar reporte completo"
	@echo "make simple   - Compilación simple"
	@echo "make clean    - Limpiar archivos auxiliares"
	@echo "make clean-all- Limpiar todo"
	@echo "make view     - Ver PDF generado"
	@echo "make check    - Verificar dependencias"
	@echo "make info     - Mostrar esta información"

.PHONY: all simple clean clean-all view check info