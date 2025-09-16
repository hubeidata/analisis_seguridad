# Makefile para generación de reporte de seguridad Laravel DIVSEDIG
# Autor: Vidal Alvarez Manuel

# Variables
MAIN_TEX = reporte_seguridad_laravel_divsedig.tex
PDF_NAME = reporte_seguridad_laravel_divsedig.pdf
LATEX_CMD = pdflatex
CLEAN_FILES = *.aux *.log *.out *.toc *.fls *.fdb_latexmk

# Regla por defecto
all: $(PDF_NAME)

# Generar PDF
$(PDF_NAME): $(MAIN_TEX) anexos_vulnerabilidades.tex
	@echo "📊 Generando reporte de seguridad Laravel DIVSEDIG..."
	$(LATEX_CMD) $(MAIN_TEX)
	$(LATEX_CMD) $(MAIN_TEX)
	@echo "✅ Reporte generado exitosamente"

# Compilación rápida
quick:
	@echo "⚡ Compilación rápida..."
	$(LATEX_CMD) -interaction=nonstopmode $(MAIN_TEX) > /dev/null
	@echo "✅ Compilación completada"

# Limpiar archivos temporales
clean:
	@echo "🧹 Limpiando archivos temporales..."
	rm -f $(CLEAN_FILES)
	@echo "✅ Limpieza completada"

# Limpiar todo incluyendo PDF
cleanall: clean
	rm -f $(PDF_NAME)
	@echo "🗑️ Todos los archivos eliminados"

# Ver información del archivo generado
info:
	@if [ -f $(PDF_NAME) ]; then \
		echo "📄 Archivo: $(PDF_NAME)"; \
		echo "📏 Tamaño: $$(du -h $(PDF_NAME) | cut -f1)"; \
		echo "📅 Fecha: $$(stat -c %y $(PDF_NAME))"; \
	else \
		echo "❌ Archivo PDF no encontrado"; \
	fi

# Abrir PDF (Linux)
view:
	@if [ -f $(PDF_NAME) ]; then \
		xdg-open $(PDF_NAME) 2>/dev/null || echo "❌ No se puede abrir el PDF"; \
	else \
		echo "❌ Archivo PDF no encontrado"; \
	fi

# Ayuda
help:
	@echo "📚 Comandos disponibles:"
	@echo "  make        - Generar reporte completo"
	@echo "  make quick  - Compilación rápida"
	@echo "  make clean  - Limpiar archivos temporales"
	@echo "  make cleanall - Limpiar todo"
	@echo "  make info   - Información del archivo"
	@echo "  make view   - Abrir PDF"
	@echo "  make help   - Mostrar esta ayuda"

# Declarar targets que no son archivos
.PHONY: all quick clean cleanall info view help