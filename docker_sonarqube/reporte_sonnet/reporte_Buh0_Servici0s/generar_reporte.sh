#!/bin/bash

# Script para generar el reporte de seguridad
# Autor: Vidal Alvarez Manuel
# Fecha: 14 de septiembre de 2025

set -e  # Salir en caso de error

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para mostrar mensajes
print_header() {
    echo -e "${BLUE}================================================${NC}"
    echo -e "${BLUE} GENERADOR DE REPORTE DE SEGURIDAD - DIRIN PNP${NC}"
    echo -e "${BLUE}================================================${NC}"
    echo -e "${YELLOW} Analista: Vidal Alvarez Manuel${NC}"
    echo -e "${YELLOW} Servicio: Buh0_Servici0s${NC}"
    echo -e "${YELLOW} Fecha: $(date)${NC}"
    echo -e "${BLUE}================================================${NC}"
    echo
}

print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Verificar dependencias
check_dependencies() {
    print_status "Verificando dependencias..."
    
    if ! command -v pdflatex &> /dev/null; then
        print_error "pdflatex no está instalado"
        echo "Instalar con:"
        echo "  Ubuntu/Debian: sudo apt-get install texlive-full"
        echo "  CentOS/RHEL: sudo yum install texlive-scheme-full"
        echo "  Arch Linux: sudo pacman -S texlive-most"
        exit 1
    fi
    
    print_status "✓ pdflatex encontrado"
}

# Verificar archivos fuente
check_source_files() {
    print_status "Verificando archivos fuente..."
    
    if [[ ! -f "reporte_seguridad_buh0_servicios.tex" ]]; then
        print_error "Archivo principal no encontrado: reporte_seguridad_buh0_servicios.tex"
        exit 1
    fi
    
    if [[ ! -f "anexos_vulnerabilidades.tex" ]]; then
        print_warning "Archivo de anexos no encontrado: anexos_vulnerabilidades.tex"
    fi
    
    print_status "✓ Archivos fuente verificados"
}

# Crear directorio de salida
setup_output_dir() {
    print_status "Configurando directorio de salida..."
    mkdir -p output
    print_status "✓ Directorio output/ creado"
}

# Compilar documento
compile_document() {
    print_status "Iniciando compilación del documento..."
    
    # Primera pasada
    print_status "Ejecutando primera pasada..."
    if pdflatex -interaction=nonstopmode -halt-on-error -output-directory=output reporte_seguridad_buh0_servicios.tex > /dev/null 2>&1; then
        print_status "✓ Primera pasada completada"
    else
        print_error "Error en la primera pasada"
        print_error "Revisar log: output/reporte_seguridad_buh0_servicios.log"
        exit 1
    fi
    
    # Segunda pasada (para referencias)
    print_status "Ejecutando segunda pasada (referencias)..."
    if pdflatex -interaction=nonstopmode -halt-on-error -output-directory=output reporte_seguridad_buh0_servicios.tex > /dev/null 2>&1; then
        print_status "✓ Segunda pasada completada"
    else
        print_error "Error en la segunda pasada"
        exit 1
    fi
    
    # Tercera pasada (para índices)
    print_status "Ejecutando tercera pasada (índices)..."
    if pdflatex -interaction=nonstopmode -halt-on-error -output-directory=output reporte_seguridad_buh0_servicios.tex > /dev/null 2>&1; then
        print_status "✓ Tercera pasada completada"
    else
        print_error "Error en la tercera pasada"
        exit 1
    fi
}

# Verificar archivo de salida
verify_output() {
    local pdf_file="output/reporte_seguridad_buh0_servicios.pdf"
    
    if [[ -f "$pdf_file" ]]; then
        local file_size=$(du -h "$pdf_file" | cut -f1)
        print_status "✓ PDF generado exitosamente"
        print_status "✓ Ubicación: $pdf_file"
        print_status "✓ Tamaño: $file_size"
        
        # Verificar que el PDF no esté corrupto
        if command -v pdfinfo &> /dev/null; then
            if pdfinfo "$pdf_file" > /dev/null 2>&1; then
                local pages=$(pdfinfo "$pdf_file" | grep "Pages:" | awk '{print $2}')
                print_status "✓ PDF válido ($pages páginas)"
            else
                print_warning "El PDF podría estar corrupto"
            fi
        fi
    else
        print_error "El archivo PDF no fue generado"
        exit 1
    fi
}

# Limpiar archivos temporales
cleanup() {
    print_status "Limpiando archivos temporales..."
    rm -f output/*.aux output/*.log output/*.toc output/*.out
    print_status "✓ Archivos temporales eliminados"
}

# Mostrar resumen final
show_summary() {
    echo
    echo -e "${GREEN}================================================${NC}"
    echo -e "${GREEN} REPORTE GENERADO EXITOSAMENTE${NC}"
    echo -e "${GREEN}================================================${NC}"
    echo -e "${YELLOW} Archivo de salida:${NC} output/reporte_seguridad_buh0_servicios.pdf"
    echo -e "${YELLOW} Clasificación:${NC} RESERVADO - Solo personal autorizado"
    echo -e "${YELLOW} Analista:${NC} Vidal Alvarez Manuel"
    echo -e "${YELLOW} Institución:${NC} DIRIN - PNP"
    echo
    echo -e "${RED}⚠️  VULNERABILIDADES CRÍTICAS IDENTIFICADAS${NC}"
    echo -e "${RED}   Acción inmediata requerida${NC}"
    echo
    echo -e "${GREEN}================================================${NC}"
}

# Función principal
main() {
    print_header
    check_dependencies
    check_source_files
    setup_output_dir
    compile_document
    verify_output
    cleanup
    show_summary
}

# Ejecutar si se llama directamente
if [[ "${BASH_SOURCE[0]}" == "${0}" ]]; then
    main "$@"
fi