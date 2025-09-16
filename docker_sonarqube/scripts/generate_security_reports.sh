#!/bin/bash
# Script para obtener las incidencias de seguridad de SonarQube y generar archivos JSON

# Colores para la salida
GREEN="\033[0;32m"
YELLOW="\033[1;33m"
RED="\033[0;31m"
RESET="\033[0m"

# Directorios base
BASE_DIR="/home/server/ant/docker_sonarqube"
CONFIG_DIR="${BASE_DIR}/config"
REPORTS_DIR="${BASE_DIR}/reports"

# Crear directorio para los informes si no existe
mkdir -p ${REPORTS_DIR}/security_issues

# Obtener la IP del host para la conectividad
HOST_IP=$(ip route get 1 | awk '{print $(NF-2);exit}')
echo -e "${YELLOW}Usando IP del host: ${HOST_IP}${RESET}"

# Variables de configuración de SonarQube
SONAR_HOST="http://${HOST_IP}:9000"

# Verificar que el archivo de configuración base exista
if [ -f "${CONFIG_DIR}/sonar-project-base.properties" ]; then
    SONAR_TOKEN=$(grep "sonar.token" ${CONFIG_DIR}/sonar-project-base.properties | cut -d'=' -f2)
    if [ -z "$SONAR_TOKEN" ]; then
        echo -e "${RED}Error: No se encontró el token de SonarQube en la configuración.${RESET}"
        echo -e "${YELLOW}Verificar el archivo ${CONFIG_DIR}/sonar-project-base.properties${RESET}"
        exit 1
    else
        echo -e "${GREEN}Token de SonarQube encontrado.${RESET}"
    fi
else
    echo -e "${RED}Error: No se encontró el archivo de configuración base.${RESET}"
    # Intentar recuperar el token del archivo temporal de propiedades si existe
    if [ -f "/home/server/ant/docker_sonarqube/tmp/sonar-project-buh0.properties" ]; then
        SONAR_TOKEN=$(grep "sonar.token" /home/server/ant/docker_sonarqube/tmp/sonar-project-buh0.properties | cut -d'=' -f2 || \
                    grep "sonar.login" /home/server/ant/docker_sonarqube/tmp/sonar-project-buh0.properties | cut -d'=' -f2)
        if [ -z "$SONAR_TOKEN" ]; then
            # Token hardcodeado como último recurso
            SONAR_TOKEN="squ_bb568416e0480dda18176606abf2a44371dc4994"
            echo -e "${YELLOW}Usando token de SonarQube por defecto.${RESET}"
        else
            echo -e "${GREEN}Token de SonarQube recuperado de archivo temporal.${RESET}"
        fi
    else
        # Token hardcodeado como último recurso
        SONAR_TOKEN="squ_bb568416e0480dda18176606abf2a44371dc4994"
        echo -e "${YELLOW}Usando token de SonarQube por defecto.${RESET}"
    fi
fi

# Verificar que SonarQube esté disponible
echo -e "${YELLOW}Verificando que SonarQube esté disponible...${RESET}"
max_attempts=10
attempt=1

while [ $attempt -le $max_attempts ]; do
    if curl -s -f -u "${SONAR_TOKEN}:" "${SONAR_HOST}/api/system/status" > /dev/null; then
        echo -e "${GREEN}SonarQube está disponible.${RESET}"
        
        # Verificar si hay análisis en progreso
        ce_status=$(curl -s -u "${SONAR_TOKEN}:" "${SONAR_HOST}/api/ce/activity?status=IN_PROGRESS")
        in_progress=$(echo "$ce_status" | jq '.tasks | length')
        
        if [ "$in_progress" -gt 0 ]; then
            echo -e "${YELLOW}Hay $in_progress análisis en progreso. Esperando a que terminen...${RESET}"
            sleep 30
        else
            echo -e "${GREEN}No hay análisis en progreso. Continuando...${RESET}"
            break
        fi
    else
        echo -e "${YELLOW}Intento $attempt de $max_attempts: SonarQube no está disponible. Reintentando en 10 segundos...${RESET}"
        sleep 10
    fi
    
    attempt=$((attempt+1))
done

if [ $attempt -gt $max_attempts ]; then
    echo -e "${RED}Error: No se pudo conectar a SonarQube después de $max_attempts intentos.${RESET}"
    echo -e "${YELLOW}Verifique que SonarQube esté en funcionamiento en ${SONAR_HOST}${RESET}"
    exit 1
fi

# Función para obtener incidencias de seguridad para un proyecto
get_security_issues() {
    local project_key=$1
    local output_file="${REPORTS_DIR}/security_issues/${project_key}-security-issues.json"
    
    echo -e "${YELLOW}Obteniendo incidencias de seguridad para el proyecto: $project_key${RESET}"
    
    # Usar curl para obtener las incidencias de seguridad a través de la API de SonarQube
    # Filtrar por:
    # - types=VULNERABILITY,BUG,CODE_SMELL (problemas de seguridad y otros importantes)
    # - severities=BLOCKER,CRITICAL,MAJOR (solo incidencias de alta severidad)
    # - ps=500 (hasta 500 resultados por página)
    curl -s -u "${SONAR_TOKEN}:" \
        "${SONAR_HOST}/api/issues/search?componentKeys=${project_key}&types=VULNERABILITY,BUG,CODE_SMELL&severities=BLOCKER,CRITICAL,MAJOR&ps=500" \
        > $output_file
    
    # Contar incidencias
    local issue_count=$(jq '.issues | length' $output_file)
    echo -e "${GREEN}  ✓ Se encontraron $issue_count incidencias de seguridad y calidad${RESET}"
    
    # Para cada incidencia, obtener detalles adicionales incluyendo las líneas de código
    echo -e "${GREEN}  ✓ Procesando detalles de las incidencias y obteniendo líneas de código...${RESET}"
    
    # Crear un array temporal para almacenar todas las incidencias procesadas
    echo "[" > "${output_file}.tmp"
    
    # Procesar cada incidencia individualmente para obtener detalles adicionales
    local issues=$(jq -c '.issues[]' $output_file)
    local first_issue=true
    
    while IFS= read -r issue; do
        # Obtener key de la incidencia y componente
        local issue_key=$(echo "$issue" | jq -r '.key')
        local component=$(echo "$issue" | jq -r '.component')
        local line=$(echo "$issue" | jq -r '.line')
        
        if [ "$first_issue" = false ]; then
            echo "," >> "${output_file}.tmp"
        else
            first_issue=false
        fi
        
        # Obtener detalles adicionales de la incidencia
        local issue_details=$(curl -s -u "${SONAR_TOKEN}:" \
            "${SONAR_HOST}/api/issues/search?issues=${issue_key}&additionalFields=comments,users,rules,sources")
        
        # Extraer el código fuente relacionado
        local source_code=""
        if [ "$line" != "null" ]; then
            # Obtener un fragmento de código centrado en la línea afectada (5 líneas antes y después)
            local from_line=$((line > 5 ? line - 5 : 1))
            local to_line=$((line + 5))
            
            local source_response=$(curl -s -u "${SONAR_TOKEN}:" \
                "${SONAR_HOST}/api/sources/lines?key=${component}&from=${from_line}&to=${to_line}")
            
            source_code=$(echo "$source_response" | jq -c '.sources')
        else
            source_code="null"
        fi
        
        # Combinar la incidencia original con los detalles adicionales y el código fuente
        echo "$issue" | jq --argjson src "$source_code" \
            --arg rule_description "$(echo "$issue_details" | jq -r '.rules[0].name // "N/A"')" \
            --arg rule_html "$(echo "$issue_details" | jq -r '.rules[0].htmlDesc // "N/A"' | sed 's/"/\\"/g')" \
            '{
                key: .key,
                rule: .rule,
                severity: .severity,
                component: .component,
                project: .project,
                line: .line,
                message: .message,
                status: .status,
                creationDate: .creationDate,
                updateDate: .updateDate,
                type: .type,
                rule_description: $rule_description,
                rule_html_description: $rule_html,
                source_code: $src,
                effort: .effort,
                debt: .debt,
                author: .author
            }' >> "${output_file}.tmp"
    done <<< "$issues"
    
    echo "]" >> "${output_file}.tmp"
    
    # Generar el archivo final con toda la información
    jq --arg key "$project_key" --arg count "$issue_count" '{
        projectKey: $key,
        total: ($count | tonumber),
        issues: .
    }' "${output_file}.tmp" > "${output_file}"
    
    # Limpiar archivo temporal
    rm "${output_file}.tmp"
    
    echo -e "${GREEN}  ✓ Archivo JSON detallado generado: $(basename $output_file)${RESET}"
}

# Obtener la lista de proyectos analizados
if [ -f "${BASE_DIR}/data/analyzed_projects.txt" ]; then
    read -r -a projects <<< "$(cat ${BASE_DIR}/data/analyzed_projects.txt)"
else
    # Si no existe el archivo, buscar todos los archivos de propiedades
    projects=()
    for config_file in ${CONFIG_DIR}/sonar-project-*.properties; do
        # Omitir el archivo base y los backups
        if [[ $config_file == *"base"* || $config_file == *"backup"* || $config_file == *"exclusions"* ]]; then
            continue
        fi
        
        # Obtener el nombre del proyecto
        project_name=$(basename "$config_file" | sed 's/sonar-project-//g' | sed 's/.properties//g')
        projects+=("$project_name")
    done
fi

# Procesar cada proyecto
echo -e "${YELLOW}Generando informes JSON de incidencias de seguridad...${RESET}"
for project in "${projects[@]}"; do
    # Usar directamente el project como project_key, ya que analyzed_projects.txt contiene las claves
    project_key=$project
    
    get_security_issues "$project_key"
done

echo -e "${GREEN}Proceso completado. Los archivos JSON se encuentran en ${REPORTS_DIR}/security_issues/${RESET}"

# Crear un informe consolidado
echo -e "${YELLOW}Generando informe consolidado de todas las incidencias...${RESET}"

# Verificar si hay archivos para consolidar
if ls ${REPORTS_DIR}/security_issues/*-security-issues.json 1> /dev/null 2>&1; then
    CURRENT_DATE=$(date +"%Y-%m-%d %H:%M:%S")
    
    jq -s --arg date "$CURRENT_DATE" '{
        date: $date,
        totalProjects: length,
        totalIssues: [.[] | .total] | add,
        statistics: {
            bySeverity: {
                blocker: [.[] | .issues[] | select(.severity == "BLOCKER")] | length,
                critical: [.[] | .issues[] | select(.severity == "CRITICAL")] | length,
                major: [.[] | .issues[] | select(.severity == "MAJOR")] | length
            },
            byType: {
                vulnerability: [.[] | .issues[] | select(.type == "VULNERABILITY")] | length,
                bug: [.[] | .issues[] | select(.type == "BUG")] | length,
                codeSmell: [.[] | .issues[] | select(.type == "CODE_SMELL")] | length
            },
            mostCommonRules: ([.[] | .issues[] | .rule] | group_by(.) | map({rule: .[0], count: length}) | sort_by(-.count) | .[0:10])
        },
        projects: [.[] | {
            projectKey: .projectKey,
            totalIssues: .total,
            issuesBySeverity: {
                blocker: [.issues[] | select(.severity == "BLOCKER")] | length,
                critical: [.issues[] | select(.severity == "CRITICAL")] | length,
                major: [.issues[] | select(.severity == "MAJOR")] | length
            },
            issuesByType: {
                vulnerability: [.issues[] | select(.type == "VULNERABILITY")] | length,
                bug: [.issues[] | select(.type == "BUG")] | length,
                codeSmell: [.issues[] | select(.type == "CODE_SMELL")] | length
            },
            securityIssues: .issues
        }]
    }' ${REPORTS_DIR}/security_issues/*-security-issues.json > ${REPORTS_DIR}/security_issues/consolidated-security-report.json
    
    # Crear un resumen ejecutivo en formato markdown
    SUMMARY_FILE="${REPORTS_DIR}/security_issues/security-summary.md"
    
    total_issues=$(jq '.totalIssues' ${REPORTS_DIR}/security_issues/consolidated-security-report.json)
    blocker_issues=$(jq '.statistics.bySeverity.blocker' ${REPORTS_DIR}/security_issues/consolidated-security-report.json)
    critical_issues=$(jq '.statistics.bySeverity.critical' ${REPORTS_DIR}/security_issues/consolidated-security-report.json)
    vuln_issues=$(jq '.statistics.byType.vulnerability' ${REPORTS_DIR}/security_issues/consolidated-security-report.json)
    projects_count=$(jq '.totalProjects' ${REPORTS_DIR}/security_issues/consolidated-security-report.json)
    
    cat > "$SUMMARY_FILE" << EOF
# Resumen de Análisis de Seguridad
**Fecha:** ${CURRENT_DATE}

## Estadísticas Generales
- **Proyectos Analizados:** ${projects_count}
- **Total de Incidencias:** ${total_issues}
- **Incidencias Bloqueantes:** ${blocker_issues}
- **Incidencias Críticas:** ${critical_issues}
- **Vulnerabilidades de Seguridad:** ${vuln_issues}

## Desglose por Proyecto

| Proyecto | Total | Bloqueantes | Críticas | Vulnerabilidades |
|----------|-------|-------------|----------|-----------------|
EOF
    
    # Añadir filas para cada proyecto
    jq -r '.projects[] | "\(.projectKey) | \(.totalIssues) | \(.issuesBySeverity.blocker) | \(.issuesBySeverity.critical) | \(.issuesByType.vulnerability)"' ${REPORTS_DIR}/security_issues/consolidated-security-report.json | \
    while read line; do
        echo "| $line |" >> "$SUMMARY_FILE"
    done
    
    cat >> "$SUMMARY_FILE" << EOF

## Reglas Más Comunes
EOF
    
    # Añadir las reglas más comunes
    jq -r '.statistics.mostCommonRules[] | "- **\(.rule)**: \(.count) incidencias"' ${REPORTS_DIR}/security_issues/consolidated-security-report.json >> "$SUMMARY_FILE"
    
    echo -e "${GREEN}Informe consolidado generado en ${REPORTS_DIR}/security_issues/consolidated-security-report.json${RESET}"
    echo -e "${GREEN}Resumen ejecutivo generado en ${REPORTS_DIR}/security_issues/security-summary.md${RESET}"
else
    echo -e "${YELLOW}No se encontraron archivos de incidencias para consolidar.${RESET}"
    echo -e "${GREEN}Creando informe vacío...${RESET}"
    
    CURRENT_DATE=$(date +"%Y-%m-%d %H:%M:%S")
    
    cat > ${REPORTS_DIR}/security_issues/consolidated-security-report.json << EOF
{
    "date": "$CURRENT_DATE",
    "totalProjects": 0,
    "totalIssues": 0,
    "statistics": {
        "bySeverity": {
            "blocker": 0,
            "critical": 0,
            "major": 0
        },
        "byType": {
            "vulnerability": 0,
            "bug": 0,
            "codeSmell": 0
        },
        "mostCommonRules": []
    },
    "projects": []
}
EOF

    # Crear un resumen ejecutivo vacío
    SUMMARY_FILE="${REPORTS_DIR}/security_issues/security-summary.md"
    
    cat > "$SUMMARY_FILE" << EOF
# Resumen de Análisis de Seguridad
**Fecha:** ${CURRENT_DATE}

No se encontraron proyectos para analizar o no se detectaron incidencias de seguridad.
EOF
    
    echo -e "${GREEN}Informe vacío generado en ${REPORTS_DIR}/security_issues/consolidated-security-report.json${RESET}"
    echo -e "${GREEN}Resumen ejecutivo generado en ${REPORTS_DIR}/security_issues/security-summary.md${RESET}"
fi