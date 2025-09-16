#!/bin/bash

# Script minimalista para probar el análisis de SonarQube

# Colores para la salida
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Verificar que se pasó un proyecto
if [ $# -lt 1 ]; then
    echo -e "${YELLOW}Uso: $0 <nombre-proyecto>${NC}"
    echo -e "${YELLOW}Ejemplo: $0 buh0${NC}"
    exit 1
fi

PROJECT_NAME=$1

# Obtener la IP del host para la conectividad del contenedor
HOST_IP=$(ip route get 1 | awk '{print $(NF-2);exit}')
echo -e "${YELLOW}Usando IP del host: ${HOST_IP}${NC}"

# Obtener el token desde el archivo de configuración base
TOKEN=$(grep "sonar.token" /home/server/ant/docker_sonarqube/config/sonar-project-base.properties | cut -d'=' -f2)
echo -e "${YELLOW}Usando token: $TOKEN${NC}"

echo -e "${GREEN}Ejecutando análisis minimalista para $PROJECT_NAME...${NC}"

# Crear un archivo temporal de propiedades
TEMP_PROPS=$(mktemp)
cat > $TEMP_PROPS << EOF
sonar.projectKey=$PROJECT_NAME-test
sonar.projectName=$PROJECT_NAME Test
sonar.projectVersion=1.0
sonar.sources=/usr/src/www/html/$PROJECT_NAME
sonar.sourceEncoding=UTF-8
sonar.language=php
sonar.php.file.suffixes=.php,.phtml,.inc
sonar.exclusions=**/vendor/**,**/node_modules/**,**/*.min.js,**/*.min.css,**/*.html,**/assets/**,**/public/**
sonar.cpd.exclusions=**/*.html,**/*.js,**/*.css
sonar.host.url=http://localhost:9000
sonar.login=$TOKEN
EOF

echo -e "${GREEN}Archivo de propiedades temporal creado:${NC}"
cat $TEMP_PROPS

# Ejecutar sonar-scanner
docker run --rm \
    --network host \
    -v "/home/server/ant:/usr/src" \
    -v "$TEMP_PROPS:/usr/src/sonar-project.properties" \
    -w /usr/src \
    sonarsource/sonar-scanner-cli:4.8 \
    -Dsonar.host.url=http://$HOST_IP:9000 \
    -Dsonar.login=$TOKEN

rm $TEMP_PROPS

echo -e "${GREEN}Análisis completado.${NC}"
echo -e "${GREEN}Puedes verificar los resultados en http://localhost:9000/dashboard?id=${PROJECT_NAME}-test${NC}"