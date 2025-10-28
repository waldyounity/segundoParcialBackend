# 🧩 Proyecto Backend - API Empleados (Laravel)

## 🚀 Descripción
Este proyecto implementa una **API REST** desarrollada en **Laravel** para la **gestión de empleados**. Incluye migraciones, modelo, seeder, controlador y rutas para realizar operaciones **CRUD** (crear, listar, actualizar y eliminar empleados). Está preparado para ser consumido desde **Postman** o desde un frontend en **Angular**.

---

## ⚙️ Requisitos previos
Asegúrate de tener instalados los siguientes componentes:
* PHP **8.2** o superior
* Composer
* MySQL o MariaDB
* Laravel CLI (opcional)
* Git

---

## 🧱 Instalación y configuración
1. **Clonar el repositorio y acceder al directorio**
    git clone https://github.com/waldyounity/segundoParcialBackend.git
    cd segundoParcialBackend

2. **Instalar dependencias**
    composer install

3. **Copiar el archivo de entorno**
    cp .env.example .env

4. **Configurar la base de datos** en el archivo .env:
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=segundoParcial
    DB_USERNAME=root
    DB_PASSWORD=

5. **Ejecutar migraciones y seeders**
    php artisan migrate --seed

6. **Iniciar el servidor local**
    php artisan serve