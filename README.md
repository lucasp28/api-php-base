# API REST de Publicaciones (PHP Nativo)

Este proyecto es una API básica para gestionar publicaciones, construida con PHP nativo bajo la arquitectura **MVC** y utilizando el patrón de diseño **Singleton** para la base de datos.

## 🛠️ Requisitos e Instalación
1. Clona el repositorio.
2. Crea una base de datos MySQL llamada `posts_api`.
3. Renombra `config/database.php.example` a `config/database.php` y configura tus credenciales.
4. Levanta tu servidor local (XAMPP/WAMP) y apunta a la carpeta raíz.

## 📡 Endpoints de la API
Asegúrate de enviar el encabezado `Content-Type: application/json`.

| Método | Endpoint | Descripción | Cuerpo (JSON) |
| :--- | :--- | :--- | :--- |
| **GET** | `/public/index.php` | Lista todas las publicaciones | No requiere |
| **POST** | `/public/index.php` | Crea una nueva publicación | `{"title": "...", "content": "...", "status": "..."}` |
| **PUT** | `/public/index.php` | Edita una publicación | `{"id": 1, "title": "...", "content": "..."}` |
| **DELETE** | `/public/index.php` | Elimina una publicación | `{"id": 1}` |

### Ejemplo de Body para POST
```json
{
  "title": "Mi primera publicación",
  "content": "Contenido de la publicación",
  "status": "draft"
}