# 📚 BookManager

Sistema de gestión de librería desarrollado con **PHP 8 orientado a objetos**, **MySQL** y una plantilla de dashboard basada en **Bootstrap 5**.

Permite administrar el inventario de libros (`titulos`), la red de distribución (`tiendas`) y las editoriales (`publicadores`) mediante operaciones CRUD completas, validaciones en servidor y consultas preparadas con PDO.

---

## ✨ Características

- **CRUD completo de Tiendas**: listar, buscar, crear, editar y eliminar con confirmación.
- **CRUD completo de Títulos**: filtros por categoría y editorial, búsqueda y paginación.
- **Select de editoriales** cargado dinámicamente desde la tabla `publicadores` con el método `Titulo::getPublicadores()`.
- **Dashboard** con indicadores, valor del inventario, distribución por categoría y accesos rápidos.
- **Diseño responsive** con sidebar, topbar, tarjetas, tablas y formularios Bootstrap 5 (assets locales, sin depender de CDN).
- **Validaciones en PHP**: precio no negativo, nombre de tienda obligatorio, códigos únicos, formato de estado y código postal, fechas válidas, etc.
- **Seguridad**: PDO con sentencias preparadas reales, escape de salida con `htmlspecialchars`, tokens CSRF, patrón POST/Redirect/GET, `.htaccess` para bloquear carpetas internas.
- **Manejo de errores amigable** si la base de datos no está disponible.

---

## 🧰 Tecnologías

| Capa | Tecnología |
|------|------------|
| Backend | PHP 8.2 (POO, PDO, sesiones) |
| Base de datos | MySQL 8 / MariaDB 10.4+ |
| Frontend | Bootstrap 5.3, Bootstrap Icons, CSS propio |
| Servidor local | XAMPP / Laragon / PHP built-in server |
| Producción | InfinityFree (Apache + MySQL + PHP) |

---

## 📂 Estructura del proyecto

```text
bookmanager/
├── assets/
│   ├── css/style.css                 # Estilos del dashboard
│   ├── img/favicon.svg
│   ├── js/app.js                     # Interacciones (sidebar, alertas, mayúsculas)
│   └── vendor/                       # Bootstrap 5.3 e iconos (locales)
├── config/
│   └── database.php                  # Clase Database (PDO + Singleton)
├── models/
│   ├── Model.php                     # Modelo base (hereda la conexión PDO)
│   ├── Tienda.php                    # CRUD + validación de tiendas
│   ├── Titulo.php                    # CRUD + validación + getPublicadores()
│   └── Publicador.php                # Consultas de editoriales
├── views/
│   ├── tiendas/
│   │   ├── index.php                 # Listado con búsqueda y paginación
│   │   ├── crear.php                 # Formulario de alta
│   │   ├── editar.php                # Formulario precargado
│   │   ├── eliminar.php              # Confirmación y ejecución
│   │   └── _form.php                 # Formulario compartido
│   └── titulos/
│       ├── index.php
│       ├── crear.php
│       ├── editar.php
│       ├── eliminar.php
│       └── _form.php
├── includes/
│   ├── bootstrap.php                 # Arranque, autoloader, sesión y conexión
│   ├── functions.php                 # Helpers (e, url, flash, CSRF, money…)
│   ├── header.php                    # <head>, sidebar y topbar
│   ├── footer.php                    # Cierre de HTML y scripts
│   └── db-error.php                  # Página de error de conexión
├── database/
│   ├── crear_base_local.sql          # Crea la base dblibreria
│   └── dblibreria.sql                # Tablas + datos de ejemplo (importable)
├── docs/
│   ├── documentacion.html            # Documento para generar el PDF
│   ├── GUIA_INFINITYFREE.md          # Despliegue paso a paso
│   └── capturas/                     # Capturas del sistema
├── index.php                         # Dashboard principal
├── .htaccess
└── README.md
```



---

## 🚀 Instalación local

### 1. Requisitos

- PHP 8.0 o superior con las extensiones `pdo_mysql` y `mbstring`.
- MySQL 8 / MariaDB 10.4 o superior.
- Apache (XAMPP) o el servidor integrado de PHP.

### 2. Crear la base de datos

**Opción A · phpMyAdmin**

1. Abre `http://localhost/phpmyadmin`.
2. Pestaña **SQL** → pega el contenido de `database/crear_base_local.sql` → **Continuar**.
3. Selecciona la base `dblibreria` → pestaña **Importar** → sube `database/dblibreria.sql`.

**Opción B · Línea de comandos**

```bash
mysql -u root -p < database/crear_base_local.sql
mysql -u root -p dblibreria < database/dblibreria.sql
```

### 3. Configurar las credenciales

Edita `config/database.php`:

```php
private const HOST   = '127.0.0.1';
private const PORT   = 3307;
private const DBNAME = 'dblibreria';
private const USER   = 'root';
private const PASS   = 'tu_contraseña';
```

> En este equipo el MySQL de XAMPP está configurado en el puerto **3307** (el 3306 lo ocupa otra instancia). Si tu MySQL escucha en el puerto estándar, cambia `PORT` a `3306` y arranca el servicio desde el panel de XAMPP.

### 4. Ejecutar la aplicación

**Con XAMPP:** inicia **Apache** y **MySQL** desde el panel de control, copia la carpeta del proyecto dentro de `C:\xampp\htdocs\` y visita:

```text
http://localhost/bookmanager
```

**Con el servidor integrado de PHP:**

```bash
php -S localhost:8000 -t .
```

Luego abre `http://localhost:8000`.

> El proyecto detecta automáticamente su URL base, por lo que funciona tanto en la raíz del dominio como dentro de una subcarpeta.

---

## 🧠 Arquitectura POO

```text
index.php / views/*.php
        │
        ├── includes/bootstrap.php   → sesión, autoloader, BASE_URL, $db
        │
        ├── Database (Singleton)     → una única conexión PDO
        │
        └── Model (abstracto)
              ├── Tienda             → CRUD + validar()
              ├── Titulo             → CRUD + validar() + getPublicadores()
              └── Publicador         → consultas de editoriales
```

### Decisiones de diseño

1. **`Database`** implementa el patrón **Singleton**: el constructor es privado y `Database::getConnection()` devuelve siempre la misma instancia de `PDO`. Esto evita abrir conexiones redundantes.
2. **`Model`** es una clase abstracta que recibe la conexión por constructor (`new Tienda($db)`) y la expone como propiedad protegida. Los modelos concretos heredan de ella.
3. **Encapsulamiento**: `Tienda` y `Titulo` declaran sus columnas como propiedades privadas, con getters, `cargar()` y `toArray()`. Los datos nunca se manipulan directamente desde la vista.
4. **Sentencias preparadas**: todas las consultas usan `prepare()` + parámetros vinculados. `PDO::ATTR_EMULATE_PREPARES => false` garantiza preparación real en MySQL.
5. **Validación en el modelo**: `validar()` devuelve un arreglo `campo => mensaje`, que la vista usa para marcar los campos con `is-invalid` y mostrar el error correspondiente.
6. **Vistas con patrón PRG** (POST → Redirect → GET): tras guardar o eliminar se redirige con un mensaje flash, evitando reenvíos accidentales del formulario.
7. **Autoloader PSR-4 simplificado** para el namespace `BookManager\Models`, sin dependencias externas (Composer no es necesario en InfinityFree).
8. **CSRF**: cada formulario incluye `csrf_field()` y el servidor valida el token con `hash_equals()` antes de escribir en la base de datos.

### Relaciones de la base de datos

El proyecto trabaja sobre el esquema original `dblibreria` (11 tablas):

```text
publicadores (1) ───< (N) titulos
titulos (N) >───< (N) autores        (tabla puente titulo_autor)
tiendas                               (red de distribución independiente)
```

`titulos.id_pub` es una llave foránea con `ON UPDATE CASCADE` y `ON DELETE RESTRICT`.

> El volcado original (`Base Datos Libreria.sql`) era MyISAM/latin1. En `database/dblibreria.sql` se conservan las columnas, tipos y registros, y solo se actualizó el motor a InnoDB, el charset a `utf8mb4` y se añadieron índices de apoyo.

---

## 🛡️ Validaciones implementadas

| Campo | Regla |
|-------|-------|
| `tiendas.id_tienda` | Obligatorio, 4 caracteres alfanuméricos, único |
| `tiendas.nombre_tienda` | Obligatorio, máximo 40 caracteres |
| `tiendas.ciudad` | Máximo 15 caracteres |
| `tiendas.estado` | 2 letras (ej. CA) |
| `tiendas.pais` | Obligatorio, 3 letras (ej. USA) |
| `tiendas.cod_postal` | 5 dígitos |
| `tiendas.terminos` | Debe ser Net 30, Net 60 o Net 90 |
| `titulos.id_titulo` | Obligatorio, hasta 6 caracteres, único |
| `titulos.titulo` | Obligatorio, máximo 60 caracteres |
| `titulos.tipo` | Debe pertenecer a las categorías válidas |
| `titulos.id_pub` | Obligatorio y debe existir en `publicadores` |
| `titulos.precio` | Obligatorio, numérico, **no negativo** |
| `titulos.avance` | Numérico y no negativo (opcional) |
| `titulos.total_ventas` | Entero no negativo (opcional) |
| `titulos.fecha_pub` | Obligatoria, fecha válida `Y-m-d` |
| `titulos.contrato` | Obligatorio, `1` (firmado) o `0` (sin contrato) |
| `titulos.notas` | Máximo 255 caracteres |

---

## 🐙 Publicar en GitHub

```bash
git init
git add .
git commit -m "BookManager: CRUD de tiendas y títulos con PHP OOP y MySQL"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/bookmanager.git
git push -u origin main
```

---

## 🧪 Pruebas rápidas

1. **Tiendas → Nueva tienda**: crear `9100 / Librería del Centro / Av. Juárez 10 / CDMX / DF / MEX / 06000 / Net 30`.
2. Intentar crear otra con el mismo código → debe mostrar *“Ya existe una tienda con ese código”*.
3. Editar el nombre y guardar → mensaje de éxito y cambio visible en el listado.
4. **Títulos → Nuevo título**: verificar que el select de editoriales se llena con las 3 editoriales de `publicadores`.
5. Intentar un precio negativo → el navegador y PHP deben impedirlo.
6. Eliminar un título → confirmación y desaparición del listado.

---

## 🆘 Solución de problemas

| Síntoma | Causa probable | Solución |
|---------|----------------|----------|
| “No fue posible conectar con la base de datos” | MySQL apagado o credenciales incorrectas | Inicia MySQL y revisa `config/database.php` |
| `Unknown database 'dblibreria'` | No se creó/importó la base | Ejecuta `crear_base_local.sql` y luego `dblibreria.sql` |
| `Access denied for user` | Usuario/contraseña incorrectos | Ajusta `USER` y `PASS` |
| Los estilos no cargan | `BASE_URL` mal calculado | Verifica que el proyecto esté dentro del `DocumentRoot` |
| Error 500 en InfinityFree | `APP_DEBUG` en `true` o ruta incorrecta | Revisa los logs del panel y desactiva el debug |
| No se puede importar el `.sql` | Archivo mayor al límite de subida | Importa por partes o usa phpMyAdmin con compresión |

---

## 📄 Documentación y PDF

- `docs/documentacion.html` contiene el informe con la explicación de la arquitectura y los espacios para las capturas.
- Para generar el PDF: abre el archivo en un navegador y usa **Imprimir → Guardar como PDF**, o ejecuta:

```bash
msedge --headless --disable-gpu --print-to-pdf="docs/documentacion.pdf" "file:///ruta/al/proyecto/docs/documentacion.html"
```

---

## 👨‍💻 Autor

Proyecto académico de **Programación Orientada a Objetos en PHP**.
