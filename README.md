# 🐳 Hola Mundo — PHP + MySQL + Docker Compose

Aplicación web "Hola Mundo" desarrollada en **PHP 8.2** con conexión a **MySQL 8.0**, orquestada con **Docker Compose**.

---

## 📁 Estructura del Proyecto

```
hola-mundo-docker/
├── src/
│   └── index.php          # Aplicación PHP (Hola Mundo + conexión MySQL)
├── docker-compose.yml     # Orquestación de servicios
├── Dockerfile             # Imagen del servidor PHP/Apache
├── init.sql               # Script de inicialización de la BD
├── .gitignore
└── README.md
```

---

## 🚀 Instrucciones para ejecutar

### Prerrequisitos
- [Docker](https://docs.docker.com/get-docker/) instalado
- [Docker Compose](https://docs.docker.com/compose/install/) instalado

### Pasos

```bash
# 1. Clonar el repositorio
git clone <URL_DEL_REPOSITORIO>
cd hola-mundo-docker

# 2. Levantar los servicios
docker compose up --build -d

# 3. Abrir en el navegador
# http://localhost:8080
```

### Detener los servicios

```bash
docker compose down

# Para eliminar también los volúmenes (borra los datos de MySQL)
docker compose down -v
```

---

## 🛠️ Servicios Docker

| Servicio | Imagen          | Puerto         | Descripción             |
|----------|-----------------|----------------|-------------------------|
| `app`    | PHP 8.2 Apache  | `8080 → 80`    | Servidor de aplicación  |
| `db`     | MySQL 8.0       | `3306 → 3306`  | Base de datos MySQL     |

---

## ⚙️ Variables de entorno

| Variable      | Valor por defecto |
|---------------|-------------------|
| `DB_HOST`     | `db`              |
| `DB_NAME`     | `holamundo`       |
| `DB_USER`     | `appuser`         |
| `DB_PASSWORD` | `apppassword`     |

---

## 🧑‍💻 Tecnologías utilizadas

- **PHP 8.2** + Apache
- **MySQL 8.0**
- **Docker & Docker Compose**
- **PDO** para conexión a base de datos
