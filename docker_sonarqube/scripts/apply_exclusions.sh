#!/bin/bash

# Script simplificado para aplicar exclusiones de SonarQube a todos los proyectos

# Función para aplicar exclusiones a un archivo de propiedades
apply_exclusions() {
    local config_file=$1
    local project_name=$(basename "$config_file" | sed 's/sonar-project-//g' | sed 's/.properties//g')
    
    echo "Procesando: $project_name"
    
    # Crear un respaldo del archivo de configuración
    cp "$config_file" "${config_file}.backup"
    
    # Leer el contenido actual
    local content=$(cat "$config_file")
    
    # Verificar si ya incluye el archivo de exclusiones
    if ! grep -q "@/usr/src/docker_sonarqube/config/sonar-exclusions.properties" "$config_file"; then
        # Actualizar el archivo de configuración para incluir las exclusiones
        cat > "$config_file" << EOF
sonar.projectKey=$project_name
sonar.projectName=$project_name
sonar.projectVersion=1.0
sonar.sources=/usr/src/www/html/${project_name/laravel-/laravel_}
sonar.sourceEncoding=UTF-8
sonar.language=php

# Incluir archivo de configuraciones base y exclusiones
sonar.projectBaseDir=/usr/src
@/usr/src/docker_sonarqube/config/sonar-project-base.properties
@/usr/src/docker_sonarqube/config/sonar-exclusions.properties
EOF
        echo "Archivo de configuración actualizado con exclusiones."
    else
        echo "El archivo ya incluye las exclusiones."
    fi
}

# Procesar todos los archivos de configuración de proyectos
echo "Aplicando exclusiones a todos los archivos de configuración..."

for config_file in /home/server/ant/docker_sonarqube/config/sonar-project-*.properties; do
    # Omitir el archivo base y los backups
    if [[ $config_file == *"base"* || $config_file == *"backup"* || $config_file == *"exclusions"* ]]; then
        continue
    fi
    
    apply_exclusions "$config_file"
done

echo "Proceso completado. Todos los archivos de configuración han sido actualizados con las exclusiones."