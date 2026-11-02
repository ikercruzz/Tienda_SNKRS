# 👟 Tienda SNKRS

Tienda en línea de tenis (sneakers) desarrollada en **PHP** siguiendo el patrón de arquitectura **MVC** (Modelo – Vista – Controlador).

> ⚠️ Completa las secciones marcadas con `TODO` según las funcionalidades reales de tu proyecto.

---

## 📋 Tabla de contenidos

- [Descripción](#-descripción)
- [Características](#-características)
- [Tecnologías](#-tecnologías)
- [Estructura del proyecto](#-estructura-del-proyecto)
- [Requisitos](#-requisitos)
- [Instalación](#-instalación)
- [Configuración](#-configuración)
- [Uso](#-uso)
- [Contribuir](#-contribuir)
- [Autor](#-autor)

---

## 📖 Descripción

**Tienda SNKRS** es una aplicación web de comercio electrónico orientada a la venta de sneakers. El proyecto separa la lógica de negocio, el acceso a datos y la presentación en capas independientes, lo que facilita su mantenimiento y escalabilidad.

## ✨ Características

> TODO: ajusta esta lista a lo que realmente implementa tu proyecto.

- Catálogo de productos (sneakers)
- Detalle de producto
- Carrito de compras
- Registro e inicio de sesión de usuarios
- Panel de administración de productos
- Arquitectura MVC con enrutamiento desde un único punto de entrada (`index.php`)

## 🛠️ Tecnologías

- **PHP** (backend)
- **MySQL / MariaDB** (base de datos) — *TODO: confirmar*
- **HTML5, CSS3 y JavaScript** (frontend)
- **Apache** (XAMPP / WAMP / Laragon) — *TODO: confirmar*

## 📁 Estructura del proyecto

```
Tienda_SNKRS/
├── config/         # Configuración (conexión a la base de datos, constantes, etc.)
├── controllers/    # Controladores: reciben las peticiones y coordinan modelos y vistas
├── models/         # Modelos: lógica de negocio y acceso a la base de datos
├── public/         # Recursos públicos (CSS, JS, imágenes)
├── utils/          # Funciones y clases auxiliares
├── views/          # Vistas: plantillas HTML/PHP que se muestran al usuario
├── .gitignore
└── index.php       # Punto de entrada de la aplicación
```

## ✅ Requisitos

- PHP 7.4 o superior (recomendado 8.x)
- Servidor web Apache (o el servidor integrado de PHP)
- MySQL o MariaDB
- Git

## 🚀 Instalación

1. **Clona el repositorio**

   ```bash
   git clone https://github.com/ikercruzz/Tienda_SNKRS.git
   cd Tienda_SNKRS
   ```

2. **Colócalo en tu servidor local**

   Copia la carpeta dentro del directorio público de tu servidor, por ejemplo:

   - XAMPP: `C:\xampp\htdocs\Tienda_SNKRS`
   - Linux/Mac: `/var/www/html/Tienda_SNKRS`

3. **Crea la base de datos**

   Crea una base de datos en MySQL (por ejemplo `tienda_snkrs`) e importa el script SQL.

   > TODO: añade el archivo `.sql` al repositorio e indica aquí su ruta.

## ⚙️ Configuración

Edita los archivos de la carpeta `config/` con los datos de tu entorno:

```php
// Ejemplo (ajusta a tu archivo real)
define('DB_HOST', 'localhost');
define('DB_NAME', 'tienda_snkrs');
define('DB_USER', 'root');
define('DB_PASS', '');
```

> 🔒 No subas credenciales reales al repositorio. Usa el `.gitignore` para excluir archivos sensibles.

## ▶️ Uso

**Con Apache (XAMPP, WAMP, etc.):**

Inicia Apache y MySQL, y abre en el navegador:

```
http://localhost/Tienda_SNKRS/
```

**Con el servidor integrado de PHP:**

```bash
php -S localhost:8000
```

Luego visita `http://localhost:8000`.

## 🤝 Contribuir

1. Haz un fork del proyecto
2. Crea una rama para tu mejora (`git checkout -b feature/nueva-funcionalidad`)
3. Haz commit de tus cambios (`git commit -m "Añade nueva funcionalidad"`)
4. Sube la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

## 👤 Autor

**Iker Cruz** — [@ikercruzz](https://github.com/ikercruzz)

---

⭐ Si te gustó el proyecto, ¡dale una estrella al repositorio!
