# Práctica: Despliegue y administración de un servidor LAMP con Docker Compose

**Alumna:** Naira Pérez López  
**Módulo:** Servicios en Red  
**Ciclo:** 2.º SMR  
**Fecha:** 26 de noviembre de 2026

## 1. Introducción

El objetivo de esta práctica es desplegar y administrar una infraestructura LAMP mediante Docker Compose. Para ello, se utilizarán diferentes servicios que permitirán ejecutar un servidor web, gestionar una base de datos y comprobar la comunicación entre los distintos contenedores.

El proyecto parte de una infraestructura de código abierto descargada desde GitHub, cuyos archivos se modificarán para adaptarlos a los requisitos de la actividad.

## 2. Estructura del proyecto

| Archivo o carpeta | Función |
|---|---|
| `docker-compose.yml` | Define los servicios, contenedores, redes, puertos y volúmenes. |
| `sample.env` | Contiene una plantilla con las variables de entorno para configurar los servicios. |
| `www/` | Almacena los archivos de la página web, incluyendo documentos PHP y HTML. |
| `bin/` | Contiene scripts y herramientas auxiliares para administrar Docker. |
| `config/` | Almacena los archivos de configuración de los servicios. |
| `data/` | Guarda los datos utilizados por los servicios para permitir su persistencia. |
| `logs/` | Almacena los registros de actividad y funcionamiento. |
| `.gitignore` | Indica qué archivos y carpetas deben excluirse del seguimiento de Git. |

## 3. Obtención del proyecto

Se ha descargado el proyecto original desde GitHub mediante la opción Download ZIP y se ha extraído en una carpeta local.

Posteriormente, se ha inicializado un nuevo repositorio Git para gestionar el trabajo mediante commits propios, sin conservar el historial de los desarrolladores originales.