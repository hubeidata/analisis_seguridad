#!/bin/bash

# Script mejorado para probar las exclusiones en un proyecto específico

# Colores para la salida
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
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

# Verificar que SonarQube esté en funcionamiento
echo -e "${YELLOW}Verificando que SonarQube esté en funcionamiento...${NC}"
if ! curl -s http://localhost:9000/api/system/status > /dev/null; then
    echo -e "${RED}Error: SonarQube no parece estar en funcionamiento.${NC}"
    echo -e "${YELLOW}Inicie los contenedores de SonarQube con:${NC}"
    echo "  cd /home/server/ant/docker_sonarqube && docker-compose up -d"
    exit 1
fi

# Obtener la IP del host para la conectividad del contenedor
HOST_IP=$(ip route get 1 | awk '{print $(NF-2);exit}')
echo -e "${YELLOW}Usando IP del host: ${HOST_IP}${NC}"

echo -e "${GREEN}Ejecutando análisis para $PROJECT_NAME con exclusiones mejoradas...${NC}"

# Obtener el token desde el archivo de configuración base
TOKEN=$(grep "sonar.token" /home/server/ant/docker_sonarqube/config/sonar-project-base.properties | cut -d'=' -f2)
echo -e "${YELLOW}Usando token: $TOKEN${NC}"

# Ejecutar sonar-scanner con opciones de debug para ver exclusiones
docker run --rm \
    --network host \
    -v "/home/server/ant:/usr/src" \
    -w /usr/src \
    sonarsource/sonar-scanner-cli:4.8 \
    -Dsonar.host.url=http://${HOST_IP}:9000 \
    -Dsonar.token=$TOKEN \
    -Dsonar.projectBaseDir=/usr/src \
    -Dproject.settings=$CONFIG_FILE \
    -X

echo -e "${GREEN}Análisis completado. Revisa la salida para confirmar las exclusiones.${NC}"
echo -e "${GREEN}Puedes verificar los resultados en http://localhost:9000/dashboard?id=${PROJECT_NAME}${NC}"