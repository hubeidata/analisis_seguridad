# SonarQube Análisis para Proyectos Web

Este repositorio contiene scripts y configuraciones para analizar proyectos web usando SonarQube, con enfoque especial en la exclusión de archivos para evitar advertencias de duplicación excesivas.

## Estructura del repositorio

```
docker_sonarqube/
├── config/               # Configuraciones para SonarQube
│   ├── sonar-exclusions.properties       # Patrones de exclusión globales
│   ├── sonar-project-base.properties     # Configuración base para todos los proyectos
│   └── sonar-project-*.properties        # Configuraciones específicas por proyecto
├── data/                 # Datos generados durante el análisis
├── reports/              # Informes generados
│   └── security_issues/  # Informes de seguridad por proyecto
├── scripts/              # Scripts para automatizar análisis
└── www/                  # Código fuente a analizar
```

## Scripts disponibles

### Análisis completo
Para ejecutar un análisis completo de todos los proyectos con exclusiones para evitar duplicaciones:

```bash
./scripts/run_complete_analysis_improved.sh
```

Este script:
1. Verifica que SonarQube esté en funcionamiento
2. Analiza cada proyecto en la lista con las exclusiones configuradas
3. Genera informes de seguridad para cada proyecto

### Pruebas y experimentación

Para probar exclusiones en un proyecto específico:

```bash
./scripts/test_minimal_test.sh <nombre-proyecto>
```

Por ejemplo:
```bash
./scripts/test_minimal_test.sh Buh0_Servici0s
```

### Aplicar exclusiones a todos los proyectos

Para actualizar todas las configuraciones de proyectos con exclusiones mejoradas:

```bash
./scripts/apply_exclusions.sh
```

## Configuración de exclusiones

Las exclusiones principales se definen en `config/sonar-exclusions.properties` y incluyen:

- Archivos HTML, CSS y JavaScript
- Archivos minificados y bundled
- Directorios de assets, public, vendor, node_modules
- Archivos específicos con problemas conocidos de duplicación (GetDataSwPide*.php, conexion*.php)
- Directorios como demo, dist, bootstrap, plugins, fonts e imágenes

## Requisitos

- Docker y Docker Compose instalados
- SonarQube ejecutándose en contenedor Docker (generalmente en puerto 9000)

## Notas importantes

- Los análisis utilizan la red del host para garantizar la conectividad con SonarQube
- Se requiere un token válido de SonarQube configurado en `sonar-project-base.properties`
- Para excluir archivos o directorios adicionales, edite `config/sonar-exclusions.properties`

## Fecha de última actualización
13 de septiembre de 2025