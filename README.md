Sistema de satisfacción de clientes

Aplicación web desarrollada en Laravel para registrar y consultar las opiniones de los clientes sobre un servicio.

1. Tecnologías utilizadas

- PHP: php 8.5.13 (cli)
- Laravel: CLI 0.5.5
- MySQL: 8.4.13
- HTML5
- CSS3
- JavaScript
- Composer: 2.8.12
- Ubuntu Server: 26.04.1 LTS

2. Funcionalidades

La aplicación cuenta con dos pantallas principales:

**Formulario de registro**

- Permite registrar la opinión de un cliente.
- Captura la información relacionada con su satisfacción.
- Valida los datos antes de almacenarlos.
- Guarda la información en la base de datos.

**Listado de reseñas**

- Muestra las reseñas registradas.
- Permite consultar las opiniones almacenadas.

3. Requisitos previos

- Ubuntu Server.
- PHP y extensiones requeridas por Laravel.
- Composer.
- MySQL.
- Git.

4. Instalación y ejecución

4.1 Clonar el repositorio

```bash
git clone https://github.com/TU-USUARIO/satisfaccion-clientes.git

cd satisfaccion-clientes
```

4.2 Instalar dependencias

```bash
composer install
```

4.4 Configurar la base de datos

Crear una base de datos MySQL:

```sql
CREATE DATABASE satisfaccion_clientes;
```

Configurar las variables del archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=satisfaccion_clientes
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

Sustituir el usuario y contraseña por las credenciales correspondientes.

4.5 Ejecutar las migraciones

```bash
php artisan migrate
```

4.6 Iniciar la aplicación

```bash
php artisan serve
```

Abrir en el navegador:

```text
http://127.0.0.1:8000
```

5. Mis notas

### ¿En qué archivos o carpetas están el Modelo, la Vista y el Controlador de tu proyecto?

El modelo se encuentra en la carpeta `app/Models`.

Las vistas se encuentran en `resources/views/task`.

Los controladores se encuentran en `app/Http/Controllers`.

### ¿Por qué es importante validar en el backend aunque ya se valide en el frontend?

La validación en el frontend permite ofrecer una mejor experiencia al usuario y detectar errores antes de enviar la información.

Sin embargo, no es suficiente porque las validaciones del navegador pueden modificarse o evitarse. Por eso, la validación en el backend es necesaria para proteger la aplicación y garantizar que solamente se almacenen datos válidos.

### ¿Qué parte te costó más trabajo y cómo la resolviste?

### ¿Qué herramientas de IA usaste y para qué?

Chat GPT version gratuita

## 7. Autor

Arnoldo Vladimir Cerna Lara

Proyecto desarrollado como ejercicio de desarrollo web con Laravel.
