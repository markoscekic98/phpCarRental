# Kola — Windows setup (one page)

Run the PHP car rental site with **Docker Desktop** on Windows. No local PHP or MySQL install required.

## Prerequisites

1. **Git for Windows** — https://git-scm.com/download/win  
2. **Docker Desktop** — https://www.docker.com/products/docker-desktop/  
   - After install, open Docker Desktop and wait until it says **Docker is running**.  
   - WSL 2 backend is recommended when the installer asks.

## 1. Get the code

```powershell
cd $env:USERPROFILE\Projects
git clone https://github.com/markoscekicexternal-maker/phpCarRental.git
cd phpCarRental
git checkout cursor/php-car-rental-improvements-e936
```

Use your own fork URL if different.

## 2. Start the stack

From the project folder in **PowerShell** or **Git Bash**:

```bash
docker compose up -d --build
```

First run can take a few minutes (MySQL image download + schema import).

- **App:** http://localhost:8080/index.html  
- **Vehicles:** http://localhost:8080/products.php  
- **Login:** http://localhost:8080/login.php  

To use another port, copy `.env.example` to `.env` and set `APP_PORT=9000`, then run `docker compose up -d` again.

## 3. Demo accounts

| Role  | Username  | Password  | Notes |
|-------|-----------|-----------|--------|
| Admin | `admin01` | `admin123` | On login, enable **Admin login**, then open Admin panel |
| User  | `demo99`  | `demo123`  | Normal account only |

Rules enforced by the app: usernames/passwords are **lowercase letters and digits** only (see registration page).

New registrations use **bcrypt** passwords. Seed users above are pre-loaded from `database/schema.sql`.

## 4. Verify database

Schema and seed data load automatically on the **first** MySQL container start via `database/schema.sql`.

```bash
docker compose exec db mysql -ukola -pkola kola -e "SELECT COUNT(*) AS cars FROM car; SELECT username FROM user;"
```

You should see 4 cars and users `admin01`, `demo99`.

## 5. Stop / reset

```bash
# Stop containers (keep data)
docker compose down

# Stop and delete database volume (fresh schema on next up)
docker compose down -v
```

## Troubleshooting

| Problem | What to try |
|---------|-------------|
| `docker` not recognized | Install Docker Desktop; restart the terminal |
| Port 8080 in use | Set `APP_PORT=8081` in `.env` |
| Blank page / DB error | `docker compose logs db web`; ensure `db` is healthy: `docker compose ps` |
| Schema not applied | You may have an old volume — `docker compose down -v` then `docker compose up -d` |
| Login fails for seed users | Use exact usernames/passwords; admin needs **Admin login** checked |

## Without Docker (optional)

1. Install **PHP 8.1+** and **MySQL 8**.  
2. Import `database/schema.sql` into MySQL.  
3. Copy `config.example.php` → `config.local.php` and set DB credentials.  
4. From the project root: `php -S localhost:8080`

---

Database diagram source (optional): `kolaDiagram.mwb`. Portable setup uses **`database/schema.sql`** only.