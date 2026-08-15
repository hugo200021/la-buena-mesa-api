# 🍽️ La Buena Mesa API

API REST desarrollada con Laravel para la gestión de elementos de un menú.

## ⚙️ Requisitos Previos

Antes de instalar el proyecto, asegúrate de tener:

* **PHP >= 8.2**
* **Composer >= 2.0**
* **Laravel Herd** o un servidor local como XAMPP / `php artisan serve`
* **MySQL o SQLite**
* **Git**
* Un cliente HTTP como **Thunder Client, Postman o Insomnia**

## 🚀 Instrucciones de Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/hugo200021/la-buena-mesa-api.git
cd la-buena-mesa-api
```

### 2. Instalar las dependencias

```bash
composer install
```

### 3. Configurar el archivo `.env`

Copia el archivo `.env.example`:

```bash
cp .env.example .env
```

Genera la clave de la aplicación:

```bash
php artisan key:generate
```

### 4. Configurar la base de datos

Para utilizar SQLite:

```env
DB_CONNECTION=sqlite
```

Para utilizar MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=la_buena_mesa_api
DB_USERNAME=root
DB_PASSWORD=
```

Asegúrate de que la base de datos exista antes de ejecutar las migraciones.

### 5. Ejecutar migraciones y datos de prueba

```bash
php artisan migrate:fresh --seed
```

### 6. Ejecutar la aplicación

#### Laravel Herd

Si utilizas Laravel Herd, el proyecto estará disponible en:

```text
http://la-buena-mesa-api.test
```

#### Laravel Artisan

También puedes ejecutar:

```bash
php artisan serve
```

La API estará disponible en:

```text
http://127.0.0.1:8000
```

---

## 📖 Documentación de Endpoints

Todos los endpoints de la API utilizan el prefijo `/api`.

| Método      | Endpoint                              | Descripción                                      | Body |
| ----------- | ------------------------------------- | ------------------------------------------------ | ---- |
| GET         | `/api/menu-items`                     | Obtiene la lista paginada de elementos del menú. | No   |
| GET         | `/api/menu-items/{id}`                | Obtiene un elemento específico por su ID.        | No   |
| POST        | `/api/menu-items`                     | Crea un nuevo elemento del menú.                 | Sí   |
| PUT / PATCH | `/api/menu-items/{id}`                | Actualiza un elemento existente.                 | Sí   |
| DELETE      | `/api/menu-items/{id}`                | Elimina un elemento del menú.                    | No   |
| GET         | `/api/menu-items/category/{category}` | Filtra elementos por categoría.                  | No   |

---

## 🧪 Ejemplos de Uso de la API

### 1. Listar elementos del menú

**GET**

```text
/api/menu-items
```

Ejemplo:

```text
http://la-buena-mesa-api.test/api/menu-items
```

**Respuesta `200 OK`:**

```json
{
    "data": [
        {
            "id": 1,
            "name": "Pizza Margherita",
            "description": "Salsa de tomate, mozzarella fresca y albahaca.",
            "price": 12.5,
            "category": "Platos Fuertes",
            "is_available": true,
            "created_at": "2026-08-15T02:51:17+00:00",
            "updated_at": "2026-08-15T02:51:17+00:00"
        },
        {
            "id": 2,
            "name": "Hamburguesa Clásica",
            "description": "Carne de res, queso cheddar, lechuga y tomate.",
            "price": 8.99,
            "category": "Platos Fuertes",
            "is_available": true,
            "created_at": "2026-08-15T02:51:17+00:00",
            "updated_at": "2026-08-15T02:51:17+00:00"
        }
    ]
}
```

---

### 2. Obtener un elemento por ID

**GET**

```text
/api/menu-items/{id}
```

Ejemplo:

```text
http://la-buena-mesa-api.test/api/menu-items/1
```

**Respuesta `200 OK`:**

```json
{
    "data": {
        "id": 1,
        "name": "Pizza Margherita",
        "description": "Salsa de tomate, mozzarella fresca y albahaca.",
        "price": 12.5,
        "category": "Platos Fuertes",
        "is_available": true,
        "created_at": "2026-08-15T02:51:17+00:00",
        "updated_at": "2026-08-15T02:51:17+00:00"
    }
}
```

---

### 3. Crear un elemento

**POST**

```text
/api/menu-items
```

**Headers:**

```text
Content-Type: application/json
```

**Body:**

```json
{
    "name": "Tacos al Pastor",
    "description": "Tortillas de maíz con carne marinada, piña, cilantro y cebolla.",
    "price": 6.50,
    "category": "Platos Fuertes",
    "is_available": true
}
```

**Respuesta `201 Created`:**

```json
{
    "data": {
        "id": 4,
        "name": "Tacos al Pastor",
        "description": "Tortillas de maíz con carne marinada, piña, cilantro y cebolla.",
        "price": 6.5,
        "category": "Platos Fuertes",
        "is_available": true
    }
}
```

---

### 4. Actualizar un elemento

**PUT**

```text
/api/menu-items/{id}
```

Ejemplo:

```text
http://la-buena-mesa-api.test/api/menu-items/1
```

**Headers:**

```text
Content-Type: application/json
```

**Body:**

```json
{
    "name": "Pizza Margherita Gourmet",
    "description": "Salsa de tomate San Marzano, mozzarella fior di latte y albahaca fresca.",
    "price": 14.00,
    "category": "Platos Fuertes",
    "is_available": true
}
```

**Respuesta `200 OK`:**

```json
{
    "data": {
        "id": 1,
        "name": "Pizza Margherita Gourmet",
        "description": "Salsa de tomate San Marzano, mozzarella fior di latte y albahaca fresca.",
        "price": 14,
        "category": "Platos Fuertes",
        "is_available": true
    }
}
```

---

### 5. Eliminar un elemento

**DELETE**

```text
/api/menu-items/{id}
```

Ejemplo:

```text
http://la-buena-mesa-api.test/api/menu-items/1
```

**Respuesta `200 OK`:**

```json
{
    "message": "Elemento del menú eliminado correctamente."
}
```

---

### 6. Filtrar por categoría

**GET**

```text
/api/menu-items/category/{category}
```

Ejemplo:

```text
http://la-buena-mesa-api.test/api/menu-items/category/Bebidas
```

**Respuesta `200 OK`:**

```json
{
    "data": [
        {
            "id": 3,
            "name": "Limonada Natural",
            "description": "Bebida refrescante con limón recién exprimido.",
            "price": 2.5,
            "category": "Bebidas",
            "is_available": true,
            "created_at": "2026-08-15T02:51:17+00:00",
            "updated_at": "2026-08-15T02:51:17+00:00"
        }
    ]
}
```

---

## 📁 Estructura del Proyecto

```text
la-buena-mesa-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── MenuItemController.php
│   │   └── Resources/
│   │       └── MenuItemResource.php
│   └── Models/
│       └── MenuItem.php
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── routes/
│   ├── api.php
│   └── web.php
│
├── config/
├── public/
├── resources/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

### Descripción de las principales carpetas

* **`app/Models`**: contiene los modelos Eloquent utilizados para interactuar con la base de datos.
* **`app/Http/Controllers`**: contiene la lógica de los endpoints de la API.
* **`app/Http/Resources`**: permite estructurar las respuestas JSON de la API.
* **`database/migrations`**: contiene las migraciones de la base de datos.
* **`database/seeders`**: contiene los datos iniciales o de prueba.
* **`routes/api.php`**: contiene las rutas de la API REST.
* **`tests`**: contiene las pruebas automatizadas del proyecto.
* **`.env`**: contiene la configuración del entorno y de la base de datos.

---

## 🛠️ Tecnologías Utilizadas

* **Framework:** Laravel 11
* **Lenguaje:** PHP 8.2+
* **Servidor local:** Laravel Herd
* **Base de datos:** MySQL / SQLite
* **ORM:** Eloquent
* **Cliente HTTP:** Thunder Client / Postman / Insomnia
* **Control de versiones:** Git y GitHub

---

## 👨‍💻 Autor

Desarrollado por **hugo200021**.

Repositorio:

https://github.com/hugo200021/la-buena-mesa-api
