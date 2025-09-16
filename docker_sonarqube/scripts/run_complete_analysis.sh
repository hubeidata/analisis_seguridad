#!/bin/bash

# Script final para ejecutar el análisis completo con todas las exclusiones

# Colores para la salida
GREEN="\033[0;32m"
YELLOW="\033[1;33m"
RED="\033[0;31m"
RESET="\033[0m"

# Verificar que SonarQube esté en funcionamiento
echo -e "${YELLOW}Verificando que SonarQube esté en funcionamiento...${RESET}"
if ! curl -s http://localhost:9000/api/system/status > /dev/null; then
    echo -e "${RED}Error: SonarQube no parece estar en funcionamiento.${RESET}"
    echo -e "${YELLOW}Inicie los contenedores de SonarQube con:${RESET}"
    echo "  cd /home/server/ant/docker_sonarqube && docker-compose up -d"
    exit 1
fi

# Obtener la IP del host para la conectividad del contenedor
HOST_IP=$(ip route get 1 | awk '{print $(NF-2);exit}')
echo -e "${YELLOW}Usando IP del host para conectividad del contenedor: ${HOST_IP}${RESET}"

# Ejecutar análisis para cada proyecto
cd /home/server/ant/docker_sonarqube

echo -e "${GREEN}Ejecutando análisis con exclusiones mejoradas...${RESET}"

# Usar el script de análisis mejorado
./scripts/run_all_analyses.sh

echo -e "${GREEN}Análisis completado.${RESET}"
echo -e "${YELLOW}Los resultados están disponibles en http://localhost:9000${RESET}"

# Generar informes de seguridad
echo -e "${GREEN}Generando informes de seguridad...${RESET}"
./scripts/generate_security_reports.sh

echo -e "${GREEN}¡Proceso completado!${RESET}"
echo -e "${YELLOW}Los informes de seguridad están disponibles en:${RESET}"
echo -e "  /home/server/ant/docker_sonarqube/reports/security_issues/\n"
echo -e "${YELLOW}Resumen de archivos excluidos:${RESET}"
echo -e "  - HTML, CSS, JavaScript y archivos minificados"
echo -e "  - Archivos en directorios de assets y public"
echo -e "  - Archivos de GetDataSwPide y conexiones"
echo -e "  - Directorios de demo, dist, bootstrap, plugins, fonts e imágenes"