# Resumen de Análisis de Vulnerabilidades

## Visión General
Fecha del análisis: 2025-09-14 00:59:36
Proyectos analizados: 8
Incidencias totales: 3372

## Vulnerabilidades de Seguridad Críticas

Se han encontrado 6 vulnerabilidades de seguridad críticas, que pertenecen principalmente a dos categorías:

1. **Credenciales Comprometidas (php:S6437)**
   - Encontradas en 5 archivos diferentes del proyecto buh0
   - Severidad: BLOCKER
   - Todos corresponden a contraseñas codificadas directamente en el código
   - Ejemplo: Credenciales encontradas en funciones de conexión a base de datos en archivos PHP

2. **Claves de Servicio Expuestas (secrets:S6335)**
   - Encontrada en 1 archivo del proyecto topic-subscriber
   - Severidad: BLOCKER
   - Se trata de una clave de cuenta de servicio para Firebase
   - La clave privada completa se encuentra en el archivo serviceAccountKey.json

## Detalle de las Vulnerabilidades

### Proyecto: buh0 (5 vulnerabilidades)

Las cinco vulnerabilidades están relacionadas con contraseñas codificadas directamente en el código:

1. Archivo: `www/html/Buh0_Servici0s/1GetDataSwPide.php`
   - Línea 1453: Credenciales de base de datos en función `GetDataSidpol`
   - Problema: Contraseña "Edison831.1" hardcodeada para usuario "usuario_bedoya"

2. Archivo: `www/html/Buh0_Servici0s/1GetDataSwPidemigraciones.php`
   - Problema similar al anterior

3. Archivo: `www/html/Buh0_Servici0s/copiaGetDataSwPide.php` 
   - Problema similar al anterior

4. Archivo: `www/html/Buh0_Servici0s/probarconexion_sqlserver.php`
   - Problema similar al anterior

5. Archivo: `www/html/Buh0_Servici0s/pruebaconexion.php`
   - Problema similar al anterior

### Proyecto: topic-subscriber (1 vulnerabilidad)

1. Archivo: `www/html/topic-subscriber-node/serviceAccountKey.json`
   - Línea 5: Clave privada de cuenta de servicio de Firebase
   - Problema: Clave privada completa expuesta en el código
   - Proyecto: "notificacionesvehiculos-e5b0b"
   - Email de la cuenta: "firebase-adminsdk-fbsvc@notificacionesvehiculos-e5b0b.iam.gserviceaccount.com"

## Recomendaciones

1. **Para credenciales de base de datos:**
   - Remover todas las contraseñas codificadas directamente en el código
   - Implementar un sistema de variables de entorno o archivos de configuración externos
   - Considerar el uso de gestores de secretos

2. **Para clave de servicio de Firebase:**
   - Revocar inmediatamente la clave de servicio comprometida
   - Generar una nueva clave de servicio
   - Almacenar la clave en una ubicación segura, fuera del control de código

3. **Medidas generales:**
   - Implementar una revisión de código para detectar credenciales antes de realizar commits
   - Establecer políticas de desarrollo que prohíban las credenciales en el código fuente
   - Realizar auditorías periódicas de seguridad
   - Considerar herramientas como git-secrets para evitar que se cometan credenciales

## Otros problemas detectados

Además de las vulnerabilidades críticas de seguridad, se han detectado:
- 39 incidencias bloqueantes
- 1519 incidencias críticas
- 535 bugs
- 2831 code smells

Las reglas más comunes que generaron alertas son:
1. javascript:S3504 (1349 incidencias)
2. php:S103 (549 incidencias)
3. css:S4666 (457 incidencias)