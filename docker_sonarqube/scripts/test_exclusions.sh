#!/bin/bash
# Script para probar las exclusiones de SonarQube en un proyecto específico

# Verificar que se proporcione un proyecto
if [ $# -lt 1 ]; then
    echo "Uso: $0 <nombre-proyecto>"
    echo "Ejemplo: $0 laravel-dircri"
    exit 1
fi

PROJECT_NAME=$1
CONFIG_FILE="/usr/src/config/sonar-project-${PROJECT_NAME}.properties"

# Verificar si el archivo de configuración existe
if [ ! -f "$CONFIG_FILE" ]; then
    echo "Error: No se encontró el archivo de configuración para el proyecto $PROJECT_NAME"
    echo "El archivo $CONFIG_FILE no existe"
    exit 1
fi

echo "===================================================="
echo "Ejecutando análisis de prueba para: $PROJECT_NAME"
echo "Usando configuración: $(basename "$CONFIG_FILE")"
echo "Con las nuevas exclusiones configuradas"
echo "===================================================="

# Ejecutar el análisis
sonar-scanner -Dproject.settings="$CONFIG_FILE" -X

echo "Análisis completado para $PROJECT_NAME con las nuevas exclusiones"

# Contar cuántos archivos se analizaron realmente
echo "===================================================="
echo "Archivos analizados (estimado):"
grep -i "INFO.*Sensor SonarCSS Rules" -A 50 /opt/sonar-scanner/logs/sonar.log | grep "INFO.*files indexed" || echo "No se encontró información sobre archivos indexados"

echo "===================================================="
echo "Verificar si hay mensajes 'Too many duplication references':"
grep -c "Too many duplication references" /opt/sonar-scanner/logs/sonar.log

echo "===================================================="
echo "Para ver más detalles, revise el log completo: /opt/sonar-scanner/logs/sonar.log"