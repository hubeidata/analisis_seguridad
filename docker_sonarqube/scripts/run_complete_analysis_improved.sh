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

# Obtener el token desde el archivo de configuración base
TOKEN=$(grep "sonar.token" /home/server/ant/docker_sonarqube/config/sonar-project-base.properties | cut -d'=' -f2)

# Lista de proyectos a analizar
PROJECTS=(
    "Buh0_Servici0s:/usr/src/www/html/Buh0_Servici0s:buh0"
    "laravel_coind:/usr/src/www/html/laravel_coind:laravel-coind"
    "laravel_dircri:/usr/src/www/html/laravel_dircri:laravel-dircri"
    "laravel_divsedig:/usr/src/www/html/laravel_divsedig:laravel-divsedig"
    "laravel_sistema-reniec:/usr/src/www/html/laravel_sistema-reniec:laravel-sistema-reniec"
    "laravel_superbuho:/usr/src/www/html/laravel_superbuho:laravel-superbuho"
    "RecuperaTuCelularYa:/usr/src/www/html/RecuperaTuCelularYa:recupera-celular"
    "topic-subscriber-node:/usr/src/www/html/topic-subscriber-node:topic-subscriber"
)

# Lista para almacenar los nombres de los proyectos analizados
analyzed_projects=()

echo -e "${GREEN}Ejecutando análisis con exclusiones mejoradas...${RESET}"

# Crear directorio para archivos temporales
mkdir -p /home/server/ant/docker_sonarqube/tmp
TMP_DIR="/home/server/ant/docker_sonarqube/tmp"

# Recorrer la lista de proyectos y analizarlos
for project_info in "${PROJECTS[@]}"; do
    # Separar información del proyecto
    IFS=':' read -r project_name project_path project_key <<< "$project_info"
    
    echo -e "${GREEN}===================================================${RESET}"
    echo -e "${GREEN}Analizando proyecto: $project_name${RESET}"
    echo -e "${GREEN}===================================================${RESET}"
    
    # Crear un archivo temporal de propiedades para este proyecto
    TEMP_PROPS="$TMP_DIR/sonar-project-$project_key.properties"
    
    cat > $TEMP_PROPS << EOF
sonar.projectKey=$project_key
sonar.projectName=$project_name
sonar.projectVersion=1.0
sonar.sources=$project_path
sonar.sourceEncoding=UTF-8
sonar.language=php
sonar.php.file.suffixes=.php,.phtml,.inc

# Exclusiones generales
sonar.exclusions=**/vendor/**,**/node_modules/**,**/storage/**,**/bootstrap/cache/**,**/*.min.js,**/*.min.css,**/demo*/**,**/public/assets/**,**/public/js/**,**/public/css/**,**/*.html,**/*.bundle.js,**/*.bundle.css,**/*.map,**/dist/**,**/GetDataSwPide*.php,**/conexion*.php,**/funciones.php,**/assets/**,**/plugins/**,**/fonts/**,**/images/**

# Configuraciones adicionales para reducir duplicados
sonar.cpd.exclusions=**/*.html,**/*.css,**/*.js,**/assets/**,**/public/**,**/vendor/**,**/GetDataSwPide*.php,**/conexion*.php
sonar.coverage.exclusions=**/tests/**,**/*.spec.js,**/*.test.js,**/demo*/**,**/public/assets/**

# Límites para análisis
sonar.javascript.maxFileSize=1000000
sonar.php.exclusions=**/public/**/*.html,**/resources/views/**/*.blade.php
sonar.cpd.javascript.minimumTokens=150
sonar.cpd.php.minimumTokens=100
EOF
    
    # Ejecutar SonarQube Scanner para este proyecto
    docker run --rm \
        --network host \
        -v "/home/server/ant:/usr/src" \
        -v "$TEMP_PROPS:/usr/src/sonar-project.properties" \
        -w /usr/src \
        sonarsource/sonar-scanner-cli:4.8 \
        -Dsonar.host.url=http://$HOST_IP:9000 \
        -Dsonar.token=$TOKEN
    
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}Análisis completado para $project_name${RESET}"
        analyzed_projects+=("$project_key")
    else
        echo -e "${RED}Error en el análisis de $project_name${RESET}"
    fi
    
    echo ""
done

# Guardar la lista de proyectos analizados para uso posterior
mkdir -p /home/server/ant/docker_sonarqube/data
echo "${analyzed_projects[@]}" > /home/server/ant/docker_sonarqube/data/analyzed_projects.txt

echo -e "${GREEN}Análisis completado.${RESET}"
echo -e "${YELLOW}Los resultados están disponibles en http://localhost:9000${RESET}"

# Esperar un poco para que SonarQube procese los resultados
echo -e "${YELLOW}Esperando a que SonarQube procese los resultados (30 segundos)...${RESET}"
sleep 30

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

# Limpiar archivos temporales
rm -f $TMP_DIR/*.properties