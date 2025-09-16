# Makefile para compilar el reporte de seguridad

# Variables
MAIN_TEX = reporte_seguridad_buh0_servicios
ANEXOS_TEX = anexos_vulnerabilidades
OUTPUT_DIR = output
PDF_OUTPUT = $(OUTPUT_DIR)/$(MAIN_TEX).pdf

# Compilador LaTeX
LATEX = pdflatex
LATEX_FLAGS = -interaction=nonstopmode -halt-on-error

.PHONY: all clean setup help

# Objetivo principal
all: setup $(PDF_OUTPUT)

# Crear directorio de salida
setup:
	@mkdir -p $(OUTPUT_DIR)

# Compilar el documento principal
$(PDF_OUTPUT): $(MAIN_TEX).tex $(ANEXOS_TEX).tex
	@echo "Compilando reporte de seguridad..."
	$(LATEX) $(LATEX_FLAGS) -output-directory=$(OUTPUT_DIR) $(MAIN_TEX).tex
	@echo "Primera pasada completada"
	$(LATEX) $(LATEX_FLAGS) -output-directory=$(OUTPUT_DIR) $(MAIN_TEX).tex
	@echo "Segunda pasada completada (referencias)"
	$(LATEX) $(LATEX_FLAGS) -output-directory=$(OUTPUT_DIR) $(MAIN_TEX).tex
	@echo "Tercera pasada completada (índices)"
	@echo "✓ Documento compilado exitosamente: $(PDF_OUTPUT)"

# Limpiar archivos temporales
clean:
	@echo "Limpiando archivos temporales..."
	rm -rf $(OUTPUT_DIR)/*.aux $(OUTPUT_DIR)/*.log $(OUTPUT_DIR)/*.toc $(OUTPUT_DIR)/*.out
	@echo "✓ Archivos temporales eliminados"

# Limpiar todo
clean-all:
	@echo "Eliminando directorio de salida..."
	rm -rf $(OUTPUT_DIR)
	@echo "✓ Directorio de salida eliminado"

# Mostrar ayuda
help:
	@echo "Comandos disponibles:"
	@echo "  make all       - Compilar el reporte completo"
	@echo "  make clean     - Limpiar archivos temporales"
	@echo "  make clean-all - Eliminar todo el directorio de salida"
	@echo "  make help      - Mostrar esta ayuda"

# Compilación rápida (una sola pasada)
quick: setup
	@echo "Compilación rápida..."
	$(LATEX) $(LATEX_FLAGS) -output-directory=$(OUTPUT_DIR) $(MAIN_TEX).tex
	@echo "✓ Compilación rápida completada"