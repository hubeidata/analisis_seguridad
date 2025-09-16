#!/bin/bash
# Script para ejecutar el análisis de SonarQube para todos los proyectos

# Colores para la salida
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Lista para almacenar los nombres de los proyectos analizados
projects=()

# Verificar si SonarQube está funcionando
echo -e "${YELLOW}Verificando que SonarQube esté en funcionamiento...${NC}"
if ! curl -s http://localhost:9000/api/system/status > /dev/null; then
    echo -e "${RED}Error: SonarQube no parece estar en funcionamiento. Inicie SonarQube primero.${NC}"
    exit 1
fi

# Obtener la IP del host para la conectividad del contenedor
HOST_IP=$(ip route get 1 | awk '{print $(NF-2);exit}')
echo -e "${YELLOW}Usando IP del host: ${HOST_IP}${NC}"

# Buscar todos los archivos de propiedades de SonarQube
for config_file in /home/server/ant/docker_sonarqube/config/sonar-project-*.properties; do
    # Omitir el archivo base y los backups
    if [[ $config_file == *"base"* || $config_file == *"backup"* || $config_file == *"exclusions"* ]]; then
        continue
    fi
    
    # Obtener el nombre del proyecto (sin la ruta y la extensión)
    project_name=$(basename "$config_file" | sed 's/sonar-project-//g' | sed 's/.properties//g')
    projects+=("$project_name")
    
    echo -e "${GREEN}===================================================="
    echo -e "Ejecutando análisis para el proyecto: $project_name"
    echo -e "Usando configuración: $(basename "$config_file")"
    echo -e "====================================================${NC}"
    
    # Obtener el token desde el archivo de configuración base
    TOKEN=$(grep "sonar.token" /home/server/ant/docker_sonarqube/config/sonar-project-base.properties | cut -d'=' -f2)
    
    # Ejecutar el análisis de SonarQube usando Docker
    docker run --rm \
        --network host \
        -v "/home/server/ant:/usr/src" \
        -w /usr/src \
        sonarsource/sonar-scanner-cli:4.8 \
        -Dsonar.host.url=http://${HOST_IP}:9000 \
        -Dsonar.token=$TOKEN \
        -Dsonar.projectBaseDir=/usr/src \
        -Dproject.settings=$config_file || echo -e "${RED}Error en el análisis de $project_name${NC}"
    
    echo -e "${GREEN}Análisis completado para $project_name${NC}"
    echo ""
done

# Guardar la lista de proyectos analizados para uso posterior
mkdir -p /home/server/ant/docker_sonarqube/data
echo "${projects[@]}" > /home/server/ant/docker_sonarqube/data/analyzed_projects.txt

echo -e "${GREEN}Se han analizado ${#projects[@]} proyectos.${NC}"