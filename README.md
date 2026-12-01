# CPAD: Core PHP + Apache + MySQL + phpMyAdmin (Docker)

**CPAD** is a **core (plain) PHP** project running on **Apache** (`php:8.4-apache`) inside Docker, with MySQL 8.0 and phpMyAdmin alongside it.

> **Intended use: local development.** This setup is designed for developing and testing on your own machine. The credentials are simple defaults and the stack is not hardened for production.

No framework is required: put your `.php` files in the project root and Apache serves them directly at `http://localhost:8000`. Apache's `mod_rewrite` is enabled and Composer is installed if you want to add packages.

## Stack

| Service      | Image / Build                             | Container name              | Host port → Container port |
|--------------|-------------------------------------------|-----------------------------|----------------------------|
| `php`        | Built from `docker/php/Dockerfile` (`php:8.4-apache`) | `cpad_php_container`        | `8000` → `80` |
| `mysql`      | `mysql:8.0`                               | `cpad_mysql_container`      | `3306` → `3306` |
| `phpmyadmin` | `phpmyadmin/phpmyadmin`                   | `cpad_phpmyadmin_container` | `8080` → `80` |

All services share a bridge network called `app-network`, so they reach each other by service name (`mysql`, `php`, `phpmyadmin`).

**PHP image includes:** Apache with `mod_rewrite`, `pdo_mysql`, `mysqli`, `mbstring`, `bcmath`, `intl`, `zip`, Git, unzip, and Composer 2.

## Prerequisites

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/) (bundled with Docker Desktop)

```bash
docker --version
docker compose version
```

## Project structure

```
.
├── .env.example
├── .gitignore
├── docker-compose.yml
├── index.php
├── README.md
└── docker/
    ├── apache/
    │   └── 000-default.conf
    └── php/
        ├── Dockerfile
        └── php.ini
```

> Composer is included in the PHP image, but `composer.json` is currently not present. Add it before running `composer install` or `composer require`.

## Quick start

```bash
# 1. Build images and start everything in the background
docker compose up -d --build

# 2. Open in your browser
#    PHP app     -> http://localhost:8000
#    phpMyAdmin  -> http://localhost:8080

# 3. Stop everything when done
docker compose down
```

## Docker commands

> On older installs, replace `docker compose` with `docker-compose`.

### Start / build

| Command | What it does |
|---------|--------------|
| `docker compose up` | Start all services in the foreground (`Ctrl+C` stops them) |
| `docker compose up -d` | Start all services in the background (detached) |
| `docker compose up -d --build` | Rebuild images, then start in the background (use after changing `docker/php/Dockerfile`) |
| `docker compose up -d --force-recreate` | Recreate containers even if nothing changed |
| `docker compose up -d php` | Start only the `php` service (and its dependency `mysql`) |
| `docker compose build` | Build images without starting containers |
| `docker compose build --no-cache` | Rebuild images from scratch, ignoring the cache |

### Stop / remove

| Command | What it does |
|---------|--------------|
| `docker compose stop` | Stop containers but keep them (and data) |
| `docker compose start` | Start containers that were previously stopped |
| `docker compose restart` | Restart all services |
| `docker compose restart php` | Restart a single service |
| `docker compose down` | Stop and remove containers and the network. **Database data is kept.** |
| `docker compose down -v` | Same as above **and delete volumes**, which wipes all MySQL data |
| `docker compose down --rmi all` | Also remove the images used by the services |
| `docker compose down --remove-orphans` | Also remove containers for services no longer in the compose file |

### Status / logs

| Command | What it does |
|---------|--------------|
| `docker compose ps` | List this project's containers and their status |
| `docker compose ps -a` | Include stopped containers |
| `docker compose logs` | Show logs for all services |
| `docker compose logs -f` | Follow logs live |
| `docker compose logs -f php` | Follow logs for one service (Apache access/error logs) |
| `docker compose logs --tail=50 mysql` | Show only the last 50 lines |
| `docker compose top` | Show running processes in each container |
| `docker compose config` | Validate and print the resolved compose file |

### Run commands inside containers

| Command | What it does |
|---------|--------------|
| `docker compose exec php bash` | Open a shell in the running PHP container |
| `docker compose exec php php -v` | Check the PHP version |
| `docker compose exec php php -m` | List installed PHP extensions |
| `docker compose exec php apache2ctl -M` | List loaded Apache modules (confirm `rewrite_module`) |
| `docker compose exec php composer install` | Install Composer dependencies |
| `docker compose exec php composer require vendor/package` | Add a package |
| `docker compose exec php composer update` | Update dependencies |
| `docker compose exec mysql mysql -u root -p` | Open a MySQL shell as root (password: `root`) |
| `docker compose exec mysql mysql -u sandesh_mysql -p test_db` | Open a MySQL shell as the app user |
| `docker compose run --rm php php script.php` | Run a one-off PHP script in a temporary container |

### Database backup / restore

```bash
# Backup
docker compose exec mysql mysqldump -u root -proot test_db > backup.sql

# Restore
docker compose exec -T mysql mysql -u root -proot test_db < backup.sql
```

### Volumes, networks and images

Docker Compose prefixes volume and network names with the project (folder) name. Run `docker volume ls` to see the exact names.

| Command | What it does |
|---------|--------------|
| `docker volume ls` | List volumes (look for `<project>_mysql_data`) |
| `docker volume inspect <project>_mysql_data` | Show where a volume is stored |
| `docker volume rm <project>_mysql_data` | Delete the MySQL data volume (containers must be removed first) |
| `docker network ls` | List networks |
| `docker network inspect <project>_app-network` | See which containers are on the network |
| `docker images` | List local images |
| `docker image prune` | Remove dangling (unused) images |

### Plain Docker equivalents (by container name)

| Command | What it does |
|---------|--------------|
| `docker ps` | List running containers |
| `docker ps -a` | List all containers |
| `docker logs -f cpad_php_container` | Follow logs for the PHP container |
| `docker exec -it cpad_php_container bash` | Shell into the PHP container |
| `docker exec -it cpad_mysql_container mysql -u root -p` | MySQL shell |
| `docker stop cpad_php_container` / `docker start cpad_php_container` | Stop / start a single container |
| `docker rm -f cpad_php_container` | Force-remove a container |
| `docker stats` | Live CPU and memory usage |

### Cleanup

| Command | What it does |
|---------|--------------|
| `docker system df` | Show Docker disk usage |
| `docker system prune` | Remove stopped containers, unused networks and dangling images |
| `docker system prune -a --volumes` | **Aggressive:** remove all unused images, networks and volumes (including data) |

## Database credentials

| Setting                   | Value |
|---------------------------|-------|
| Host (from PHP container) | `mysql` |
| Host (from your machine)  | `127.0.0.1` / `localhost` |
| Port                      | `3306` |
| Database                  | `test_db` |
| User                      | `sandesh_mysql` |
| Password                  | `Sandesh@123` |
| Root password             | `root` |

> ⚠️ These credentials are for **local development only**. For anything shared or deployed, move secrets to a `.env` file and add it to `.gitignore`.

### Connecting from PHP

Inside the PHP container, use the service name `mysql` as the host, **not** `localhost`:

```php
<?php
$dsn  = 'mysql:host=mysql;port=3306;dbname=test_db;charset=utf8mb4';
$user = 'sandesh_mysql';
$pass = 'Sandesh@123';

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo 'Connected successfully!';
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
```

### Logging in to phpMyAdmin

Go to http://localhost:8080 and sign in with:

- **Server:** `mysql` (pre-filled via `PMA_HOST`; `PMA_ARBITRARY=1` also lets you type a different host)
- **Username:** `root` (password `root`) or `sandesh_mysql` (password `Sandesh@123`)

## Data persistence

MySQL data is stored in the named Docker volume **`mysql_data`**, so it survives container restarts and removal.

- Stop containers but **keep** data: `docker compose down`
- Stop containers and **delete** all database data: `docker compose down -v`

The `MYSQL_*` environment variables (database, user, passwords) are only applied the **first time** the volume is initialised. If you change them later, run `docker compose down -v`, then start again.

## How it works

- **Live code reload:** the project folder is mounted into the container at `/var/www/html` (`.:/var/www/html`), Apache's document root. Edits on your machine show up immediately with no rebuild.
- **Apache:** serves PHP on container port 80, mapped to `http://localhost:8000`. `mod_rewrite` is enabled for clean URLs.
- **Startup order:** `depends_on` starts `mysql` before `php` and `phpmyadmin`, but does not wait for MySQL to be *ready*. If your app fails on the very first boot, wait a few seconds and retry (or add a `healthcheck`).

## Troubleshooting

| Problem | Fix |
|---------|-----|
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL is still starting. Wait a few seconds, and confirm the host is `mysql`, not `localhost`. |
| `Port is already allocated` | Another process is using `8000`, `3306`, or `8080`. Stop it or change the host side of the mapping (e.g. `3307:3306`). |
| `Access denied for user` | Credentials changed after the volume was created. Run `docker compose down -v` and start again. |
| `vendor/` folder missing | Add a `composer.json` file, then run `docker compose exec php composer install` to install dependencies on the mounted project folder. |
| `.htaccess` rules ignored | Confirm `docker/apache/000-default.conf` sets `AllowOverride All`; it is copied to Apache by `docker/php/Dockerfile`. Restart with `docker compose restart php`. |
| `Dockerfile` changes not applied | Rebuild with `docker compose up -d --build` after changing `docker/php/Dockerfile`. |
| Container exits immediately | Check `docker compose logs php` for the error. |

## Notes

- Consider adding a `.dockerignore` (e.g. `vendor/`, `.git/`) to keep the build context small.
- Add a `healthcheck` to the `mysql` service (with `depends_on: condition: service_healthy`) if you need reliable startup ordering.

## Environment configuration

Copy `.env.example` to `.env` to customize ports and database credentials:

```bash
cp .env.example .env
```

On Windows PowerShell, use `Copy-Item .env.example .env`.

The `.env` file is ignored by Git. Change `MYSQL_*` values before the first MySQL volume initialization. If credentials change after initialization, run `docker compose down -v` and start again to recreate the database data.
