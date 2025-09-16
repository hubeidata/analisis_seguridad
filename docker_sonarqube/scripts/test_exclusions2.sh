#!/bin/bash

# Script para probar las exclusiones mejoradas en un proyecto específico

# Verificar que se pasó un proyecto
if [ $# -lt 1 ]; then
    echo "Uso: $0 <nombre-proyecto>"
    echo "Ejemplo: $0 laravel-superbuho"
    exit 1
fi

PROJECT_NAME=$1
CONFIG_FILE="/home/server/ant/docker_sonarqube/config/sonar-project-${PROJECT_NAME}.properties"

if [ ! -f "$CONFIG_FILE" ]; then
    echo "El archivo de configuración $CONFIG_FILE no existe."
    exit 1
fi

echo "Ejecutando análisis para $PROJECT_NAME con exclusiones mejoradas..."

# Ejecutar sonar-scanner con opciones de debug para ver exclusiones
docker run --rm \
    --network docker_sonarqube_sonarqube_network \
    -v "/home/server/ant:/usr/src" \
    -w /usr/src \
    sonarsource/sonar-scanner-cli:4.8 \
    -Dsonar.host.url=http://sonarqube_server:9000 \
    -Dsonar.projectBaseDir=/usr/src \
    -Dproject.settings=$CONFIG_FILE \
    -X

echo "Análisis completado. Revisa la salida para confirmar las exclusiones."
echo "Puedes verificar los resultados en http://localhost:9000/dashboard?id=${PROJECT_NAME}"