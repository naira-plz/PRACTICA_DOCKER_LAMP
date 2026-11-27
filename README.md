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
## 4. Configuración del servidor

Se ha creado el archivo `.env` a partir de la plantilla `sample.env`, donde se han configurado las variables necesarias para el funcionamiento de los servicios.

Entre las principales variables configuradas se encuentran:

- `COMPOSE_PROJECT_NAME=smr`: identifica el proyecto Docker Compose.
- `HOST_MACHINE_UNSECURE_HOST_PORT=8081`: establece el puerto HTTP del servidor web.
- `HOST_MACHINE_PMA_PORT=8082`: establece el puerto de acceso a phpMyAdmin.
- `MYSQL_DATABASE=smr`: establece el nombre de la base de datos.

También se ha modificado el archivo `docker-compose.yml` para limitar los puertos publicados a la dirección local `127.0.0.1`, evitando que los servicios queden expuestos a otras interfaces de red.

Se han configurado las variables de entorno del servicio `webserver` para que PHP pueda acceder a las credenciales de MySQL sin incluirlas directamente en el código.

Por último, se ha comprobado la configuración mediante el comando:

```bash
docker compose config --quiet
```

La configuración se ha validado correctamente.

## 5. Despliegue de la infraestructura

Una vez configurados los servicios, se ha iniciado la infraestructura mediante Docker Compose utilizando:

```bash
docker compose up -d --build
```

Este comando construye las imágenes necesarias y pone en funcionamiento los contenedores en segundo plano.

Para comprobar su estado se ha ejecutado:

```bash
docker compose ps
```

El resultado ha mostrado los cuatro contenedores activos: `webserver`, `database`, `phpmyadmin` y `redis`.

### Tabla de servicios

| Servicio | Función | Puerto interno | Puerto externo |
|---|---|---:|---:|
| Apache/PHP | Servidor web y ejecución de PHP | 80 | 8081 |
| MySQL | Gestión de bases de datos | 3306 | 3306 |
| phpMyAdmin | Administración visual de MySQL | 80 | 8082 |
| Redis | Almacenamiento en memoria | 6379 | 6379 |

### Diferencias entre conceptos

**Imagen y contenedor:** una imagen es una plantilla que contiene los elementos necesarios para ejecutar un servicio. Un contenedor es una instancia en funcionamiento creada a partir de esa imagen.

**Puerto interno y externo:** el puerto interno pertenece al servicio dentro del contenedor, mientras que el externo permite acceder a ese servicio desde el equipo anfitrión.

**¿Por qué Apache funciona sin instalarlo directamente en Windows?**

Porque Apache se ejecuta dentro de un contenedor Docker que dispone de su propio entorno y de las dependencias necesarias. Docker permite utilizar el servicio sin instalarlo directamente en Windows.

## 6. Creación de una página web

Se ha personalizado el archivo `www/index.php` para crear una página principal propia del proyecto.

La página incluye:

- Título personalizado: Mi servidor LAMP.
- Identificación de la alumna y del módulo.
- Información sobre el servidor Apache.
- Versión de PHP instalada.
- Información de la base de datos MySQL.
- Comprobación de la conexión con MySQL.
- Enlaces a phpinfo(), phpMyAdmin y las pruebas de conexión mediante MySQLi y PDO.

Se ha utilizado HTML y PHP para mostrar información dinámica del entorno.

La página se ha comprobado correctamente desde el navegador mediante:

`http://localhost:8081`

También se han realizado pruebas de acceso a las diferentes herramientas del entorno.

## 7. Administración de MySQL

Se ha accedido a phpMyAdmin desde el navegador mediante:

`http://localhost:8082`

Una vez dentro, se ha seleccionado la base de datos `smr` para administrar su contenido.

Se ha creado la tabla `servicios` con tres campos:

- `id`: identificador numérico autoincremental y clave primaria.
- `nombre`: nombre del servicio, con tipo VARCHAR(50).
- `puerto`: número de puerto utilizado por el servicio, con tipo INT.

Posteriormente, se han insertado cinco registros:

| ID | Servicio | Puerto |
|---:|---|---:|
| 1 | Apache | 80 |
| 2 | MySQL | 3306 |
| 3 | phpMyAdmin | 80 |
| 4 | Redis | 6379 |
| 5 | SSH | 22 |

Se ha comprobado que los cinco registros se han insertado correctamente mediante la consulta SQL y la visualización de la tabla en phpMyAdmin.

Finalmente, se ha exportado la base de datos en formato SQL y se ha guardado el archivo `smr.sql` dentro de la carpeta `sql/` del proyecto.

## 8. Comunicación entre contenedores

Se ha creado el archivo `www/servicios.php` para comprobar la comunicación entre el contenedor webserver y el contenedor database.

El archivo utiliza PHP y la extensión MySQLi para establecer una conexión con MySQL mediante las variables de entorno:

- `MYSQL_USER`
- `MYSQL_PASSWORD`
- `MYSQL_DATABASE`

Para establecer la conexión se utiliza el nombre del servicio `database` como dirección del servidor, junto con el puerto interno 3306.

Una vez establecida la conexión, se ejecuta la consulta SQL:

```sql
SELECT * FROM servicios;
```

Los resultados obtenidos se muestran en una tabla HTML con el nombre de cada servicio y su puerto correspondiente.

Se ha comprobado el funcionamiento desde el navegador mediante:

`http://localhost:8081/servicios.php`

La prueba ha sido satisfactoria y se han mostrado correctamente los cinco registros almacenados en MySQL.

### Respuestas a las preguntas

**¿Por qué se utiliza `database` y no `localhost`?**

Porque `database` es el nombre del servicio MySQL definido en Docker Compose. Los contenedores comparten una red interna que permite comunicarse utilizando los nombres de sus servicios. Si se utilizara `localhost`, PHP intentaría conectarse a sí mismo en lugar de al contenedor MySQL.

**¿Qué contenedores se comunican?**

Principalmente se comunican `webserver` y `database`. El primero ejecuta Apache y PHP, mientras que el segundo ejecuta MySQL y almacena la base de datos. PHP realiza consultas a MySQL para obtener y mostrar los registros.

**¿Por qué utilizar variables de entorno para las credenciales?**

Porque permiten separar las credenciales de acceso del código fuente. De esta manera, se evita escribir directamente usuarios y contraseñas en los archivos PHP y se facilita modificar la configuración del entorno.

**¿Qué ocurre si MySQL deja de funcionar?**

Si MySQL deja de funcionar, PHP no podrá establecer la conexión ni realizar consultas a la base de datos. Como consecuencia, la página que muestra los servicios dejará de recuperar los registros hasta que el servicio MySQL vuelva a estar disponible.

La prueba de comunicación ha finalizado correctamente, mostrando los cinco registros de la tabla `servicios` en el navegador.
## 9. Ciclo de vida y persistencia

Para comprobar el ciclo de vida de los contenedores, se han ejecutado diferentes comandos de Docker Compose.

### Detención de los servicios

Se ha utilizado el comando `docker compose stop` para detener todos los servicios activos sin eliminar los contenedores.

Posteriormente, se ha comprobado desde el navegador que la página web dejó de estar disponible, mostrando el error `ERR_CONNECTION_REFUSED`.

![Servidor detenido](capturas/stop.png)

### Evidencias del ciclo de vida

![Ciclo de vida de los contenedores](capturas/ciclo-vida.png)
## Evidencias del proyecto

### Contenedores Docker
![Docker](capturas/docker.png)

### Página principal LAMP
![Servidor](capturas/servidor.png)

### Estructura de MySQL
![MySQL](capturas/mysql.png)

### Registros de servicios
![Servicios](capturas/servicios.png)

### Ciclo de vida de los contenedores
![Ciclo de vida](capturas/ciclo-vida.png)