# 🌐 Guía de despliegue en InfinityFree

Esta guía lleva el proyecto **BookManager** desde el entorno local hasta una URL pública gratuita.

---

## 1. Crear la cuenta y el sitio

1. Entra a <https://www.infinityfree.net> y regístrate con un correo válido.
2. Confirma el correo y accede al **Client Area**.
3. Pulsa **Create Account**.
4. Elige un subdominio gratuito, por ejemplo `milibreria.rf.gd` (o uno de los dominios disponibles).
5. Selecciona el plan gratuito y finaliza la creación. El panel puede tardar unos minutos en activarse.

Anota tu **URL pública**: `http://milibreria.rf.gd`.

---

## 2. Crear la base de datos

1. En el Client Area, abre tu cuenta y entra a **Vista Panel**.
2. Busca **MySQL Databases**.
3. Escribe un nombre para la base, por ejemplo `dblibreria`.
4. Pulsa **Create Database**.
5. Anota los cuatro datos que muestra el panel:

| Dato | Ejemplo |
|------|---------|
| MySQL Host Name | `sql123.infinityfree.com` |
| Database Name | `epiz_12345678_dblibreria` |
| Username | `epiz_12345678` |
| Password | `tu_contraseña_remota` |

> El nombre real de la base y el usuario llevan el prefijo de tu cuenta (`epiz_...`). No los inventes: cópialos tal cual.

---

## 3. Importar el esquema y los datos

1. En Vista Panel, abre **phpMyAdmin**.
2. En la lista izquierda selecciona tu base de datos (`epiz_..._dblibreria`).
3. Ve a la pestaña **Importar**.
4. Selecciona el archivo `database/dblibreria.sql` del proyecto.
5. Pulsa **Continuar**.

El archivo ya está preparado para importarse dentro de una base existente: **no contiene `CREATE DATABASE` ni `USE`**, por lo que funciona sin errores de permisos.

> Si phpMyAdmin rechaza el archivo por tamaño, comprímelo en `.zip` o `.gz` y vuelve a importarlo. El proyecto pesa muy pocos KB, así que normalmente no habrá problema.

Verifica que aparezcan las tablas: `publicadores`, `tiendas`, `titulos`, `autores` y `titulo_autor`.

---

## 4. Actualizar las credenciales

Abre `config/database.php` y sustituye las constantes:

```php
private const HOST   = 'sql123.infinityfree.com';
private const PORT   = 3306;
private const DBNAME = 'epiz_12345678_dblibreria';
private const USER   = 'epiz_12345678';
private const PASS   = 'tu_contraseña_remota';
```

Después abre `includes/bootstrap.php` y desactiva el modo de depuración:

```php
define('APP_DEBUG', false);
```

Con `APP_DEBUG = false` el usuario no ve detalles internos si ocurre un error.

---

## 5. Subir los archivos

### Opción A · Online File Manager

1. En Vista Panel, abre **Online File Manager**.
2. Entra en la carpeta `htdocs`.
3. Elimina el archivo `index2.html` o `default.php` que InfinityFree coloca por defecto.
4. Sube **el contenido** del proyecto (no la carpeta contenedora):
   - `assets/`
   - `config/`
   - `models/`
   - `views/`
   - `includes/`
   - `database/`
   - `docs/`
   - `index.php`
   - `.htaccess`
   - `README.md`

### Opción B · FTP (recomendada para muchos archivos)

1. Descarga **FileZilla**.
2. Conecta con los datos de **FTP Accounts** del panel:
   - Host: `ftpupload.net`
   - Usuario: `epiz_12345678`
   - Contraseña: la de tu cuenta FTP
   - Puerto: `21`
3. Arrastra el contenido del proyecto a `/htdocs`.

> La carpeta `htdocs` es la raíz pública del sitio. Debe contener directamente `index.php`, `assets/`, etc.

---

## 6. Probar la aplicación

1. Visita `http://milibreria.rf.gd`.
2. Comprueba el dashboard.
3. Entra a **Tiendas** y crea un registro nuevo.
4. Entra a **Títulos**, verifica que el select de editoriales se llena y crea un libro.
5. Edita y elimina un registro para confirmar la escritura en la base remota.

Si todo funciona, guarda las capturas del panel y de la aplicación para el informe PDF.

---

## 7. Publicar el código en GitHub

Desde la carpeta del proyecto:

```bash
git init
git add .
git commit -m "BookManager: sistema de gestión de librería en PHP OOP y MySQL"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/bookmanager.git
git push -u origin main
```

> **Importante:** si subes las credenciales reales de InfinityFree, cualquiera podrá verlas. Para el repositorio público deja los valores locales (`127.0.0.1`, `root`, contraseña vacía) y documenta las credenciales remotas solo en el informe.

---

## 8. Problemas frecuentes

| Problema | Causa | Solución |
|----------|-------|----------|
| `Error establishing a database connection` | Host o credenciales incorrectas | Copia de nuevo los datos de MySQL Databases; el host **no** es `localhost` |
| `Unknown database` | Nombre sin prefijo | Usa el nombre completo `epiz_..._dblibreria` |
| `Access denied` | Usuario o contraseña erróneos | Restablece la contraseña desde el panel |
| Página en blanco o error 500 | Error de PHP o `APP_DEBUG` | Revisa los **Error Logs** del panel; temporalmente activa `APP_DEBUG` |
| Sin estilos | Archivos subidos en una subcarpeta | Asegúrate de que `assets/` esté directamente en `htdocs` |
| `403 Forbidden` en el sitio | `.htaccess` mal ubicado | Debe estar en `htdocs`, junto a `index.php` |
| Imágenes/íconos rotos | Mezcla de HTTP y HTTPS | Usa siempre `https://` en la URL pública |
| No se puede importar el SQL | Límite de subida | Comprime el archivo o impórtalo por partes |

---

## 9. Checklist de la Semana 3

- [ ] Cuenta de InfinityFree creada.
- [ ] Subdominio gratuito activo.
- [ ] Base de datos creada en MySQL Databases.
- [ ] `dblibreria.sql` importado en phpMyAdmin.
- [ ] `config/database.php` con credenciales remotas.
- [ ] `APP_DEBUG` en `false`.
- [ ] Archivos subidos a `htdocs`.
- [ ] URL pública probada (crear, editar y eliminar).
- [ ] Repositorio de GitHub con el código.
- [ ] Capturas del panel de InfinityFree.
- [ ] PDF de 2–3 páginas generado.
