#!/bin/bash

# Script para generar reporte de seguridad PDF (versión simple)
# Analista: Vidal Alvarez Manuel
# Servicio: Buh0_Servici0s

echo "================================================"
echo " GENERADOR DE REPORTE DE SEGURIDAD - DIRIN PNP"
echo "================================================"
echo " Analista: Vidal Alvarez Manuel"
echo " Servicio: Buh0_Servici0s"
echo " Fecha: $(date)"
echo "================================================"
echo

# Crear directorio de salida si no existe
mkdir -p output

# Verificar si existe el archivo principal
if [ ! -f "reporte_seguridad_buh0_servicios_simple.tex" ]; then
    echo "ERROR: Archivo reporte_seguridad_buh0_servicios_simple.tex no encontrado"
    exit 1
fi

# Crear archivo de anexos si no existe
if [ ! -f "anexos_vulnerabilidades.tex" ]; then
    echo "Creando archivo de anexos básico..."
    cat > anexos_vulnerabilidades.tex << 'EOF'
\subsection{Lista Completa de Vulnerabilidades}

\begin{longtable}{|p{3cm}|p{2cm}|p{3cm}|p{5cm}|}
\hline
\textbf{ID} & \textbf{Riesgo} & \textbf{Archivo} & \textbf{Descripcion} \\
\hline
\endhead

V001 & \textcolor{critico}{CRITICO} & conexion.inc.php & Credenciales hardcodeadas \\
\hline
V002 & \textcolor{critico}{CRITICO} & login.php & Inyeccion SQL \\
\hline
V003 & \textcolor{critico}{CRITICO} & buscar.php & Cross-Site Scripting \\
\hline
V004 & \textcolor{alto}{ALTO} & auth.php & Autenticacion debil \\
\hline
V005 & \textcolor{alto}{ALTO} & upload.php & Subida insegura de archivos \\
\hline

\end{longtable}
EOF
fi

echo "Compilando documento LaTeX..."

# Primera pasada
echo "Ejecutando primera pasada..."
pdflatex -output-directory=output -interaction=nonstopmode reporte_seguridad_buh0_servicios_simple.tex

# Segunda pasada
echo "Ejecutando segunda pasada..."
pdflatex -output-directory=output -interaction=nonstopmode reporte_seguridad_buh0_servicios_simple.tex

# Tercera pasada
echo "Ejecutando tercera pasada..."
pdflatex -output-directory=output -interaction=nonstopmode reporte_seguridad_buh0_servicios_simple.tex

# Verificar si se generó el PDF
if [ -f "output/reporte_seguridad_buh0_servicios_simple.pdf" ]; then
    echo
    echo "================================================"
    echo " ¡REPORTE GENERADO EXITOSAMENTE!"
    echo "================================================"
    echo " Archivo: output/reporte_seguridad_buh0_servicios_simple.pdf"
    echo " Tamaño: $(du -h output/reporte_seguridad_buh0_servicios_simple.pdf | cut -f1)"
    echo "================================================"
    
    # Limpiar archivos temporales
    rm -f output/*.aux output/*.log output/*.out output/*.toc 2>/dev/null
    
else
    echo "ERROR: No se pudo generar el archivo PDF"
    echo "Revisar log en: output/reporte_seguridad_buh0_servicios_simple.log"
    exit 1
fi