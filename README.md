# UpTask MVC

Aplicación web de gestión de proyectos y tareas desarrollada con PHP puro siguiendo el patrón **MVC** (Modelo-Vista-Controlador) sin frameworks externos. Proyecto educativo del curso *Desarrollo Web Completo* de Juan De la Torre.

---

## Características

- Registro de usuario con confirmación de cuenta por correo electrónico
- Inicio y cierre de sesión seguro con sesiones PHP
- Recuperación y restablecimiento de contraseña por token
- Edición de perfil y cambio de contraseña
- Creación y listado de proyectos
- Gestión de tareas por proyecto (crear, completar/pendiente, eliminar)
- API REST interna para operaciones CRUD de tareas vía `fetch`
- Modo oscuro (dark mode)
- Diseño responsive (mobile-first)

---

## Stack tecnológico

| Capa | Tecnología |
|---|---|
| Lenguaje | PHP 8+ |
| Base de datos | MySQL (`mysqli`) |
| ORM | ActiveRecord artesanal (sin dependencias) |
| Email | PHPMailer 7 + Mailtrap (sandbox) |
| CSS | SCSS compilado con Gulp + Dart Sass |
| JS | Vanilla JS minificado con Gulp Terser |
| Dependencias PHP | Composer |
| Dependencias Node | npm |

---

## Requisitos previos

- PHP 8.0 o superior
- MySQL 5.7 o superior
- Composer
- Node.js y npm

---

## Instalación y configuración local

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/uptask-mvc.git
cd uptask-mvc
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias Node

```bash
npm install
```

### 4. Configurar la base de datos

Crea una base de datos en MySQL llamada `uptask_mvc` y ejecuta el siguiente SQL para crear las tablas:

```sql
CREATE DATABASE uptask_mvc;
USE uptask_mvc;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    email VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    token VARCHAR(40),
    confirmado TINYINT(1) DEFAULT 0
);

CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proyecto VARCHAR(255) NOT NULL,
    url VARCHAR(32) NOT NULL UNIQUE,
    propietarioId INT NOT NULL,
    FOREIGN KEY (propietarioId) REFERENCES usuarios(id)
);

CREATE TABLE tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    estado TINYINT(1) DEFAULT 0,
    proyectoId INT NOT NULL,
    FOREIGN KEY (proyectoId) REFERENCES proyectos(id)
);
```

Si la contraseña de tu MySQL es diferente, actualiza el archivo `includes/database.php`:

```php
$db = mysqli_connect('localhost', 'root', 'TU_PASSWORD', 'uptask_mvc');
```

### 5. Configurar el servicio de email

La aplicación usa [Mailtrap](https://mailtrap.io) como sandbox de emails. En `classes/email.php` actualiza tus credenciales de Mailtrap:

```php
$mail->Username = 'tu_usuario_mailtrap';
$mail->Password = 'tu_password_mailtrap';
```

### 6. Compilar los assets

```bash
npm run dev
```

Este comando compila el SCSS a CSS, minifica el JavaScript y activa el modo **watch** para recompilar automáticamente al detectar cambios.

### 7. Levantar el servidor PHP

```bash
cd public
php -S localhost:3000
```

Abre tu navegador en [http://localhost:3000](http://localhost:3000).

---

## Scripts disponibles

| Comando | Descripción |
|---|---|
| `npm run dev` | Compila SCSS + JS y activa el watcher |

---

## Estructura del proyecto

```
├── public/
│   ├── index.php           # Punto de entrada (front controller)
│   └── build/              # CSS y JS compilados (no editar directamente)
├── Router.php              # Enrutador: mapea rutas a controladores
├── includes/
│   ├── app.php             # Bootstrap: carga librerías y conexión DB
│   ├── database.php        # Conexión mysqli a MySQL
│   └── funciones.php       # Helpers globales
├── controllers/            # Lógica de negocio por sección
├── models/                 # Modelos (ActiveRecord, Usuario, Proyecto, Tarea)
├── classes/                # Servicios (Email)
├── views/
│   ├── auth/               # Vistas de autenticación
│   ├── dashboard/          # Vistas del panel principal
│   └── templates/          # Parciales reutilizables (barra, sidebar, alertas)
├── src/
│   ├── scss/               # Fuentes SCSS (base, auth, dashboard, dark)
│   └── js/                 # Fuentes JavaScript
├── vendor/                 # Dependencias PHP (Composer)
├── composer.json
├── package.json
└── gulpfile.js
```

---

## Notas de seguridad

> Este proyecto tiene fines **educativos**. Antes de desplegarlo en producción considera:
> - Mover las credenciales de base de datos y SMTP a variables de entorno (`.env`)
> - Habilitar la verificación SSL del servidor SMTP
> - Usar HTTPS en producción
> - Aplicar protección CSRF en formularios
