#!/bin/bash

# Script para probar las exclusiones mejoradas en un proyecto específico

# Colores para la salida
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Verificar que se pasó un proyecto
if [ $# -lt 1 ]; then
    echo -e "${YELLOW}Uso: $0 <nombre-proyecto>${NC}"
    echo -e "${YELLOW}Ejemplo: $0 laravel-superbuho${NC}"
    exit 1
fi

PROJECT_NAME=$1
CONFIG_FILE="/home/server/ant/docker_sonarqube/config/sonar-project-${PROJECT_NAME}.properties"

if [ ! -f "$CONFIG_FILE" ]; then
    echo -e "${YELLOW}El archivo de configuración $CONFIG_FILE no existe.${NC}"
    exit 1
fi

echo -e "${GREEN}Ejecutando análisis para $PROJECT_NAME con exclusiones mejoradas...${NC}"

    # Ejecutar sonar-scanner con opciones de debug para ver exclusiones
docker run --rm \
    --network docker_sonarqube_sonarqube_network \
    -v "/home/server/ant:/usr/src" \
    -w /usr/src \
    sonarsource/sonar-scanner-cli:4.8 \
    -Dsonar.projectBaseDir=/usr/src \
    -Dproject.settings=$CONFIG_FILE \
    -X \
    -Dsonar.verbose=trueecho -e "${GREEN}Análisis completado. Revisa la salida para confirmar las exclusiones.${NC}"
echo -e "${GREEN}Puedes verificar los resultados en http://localhost:9000/dashboard?id=${PROJECT_NAME}${NC}"