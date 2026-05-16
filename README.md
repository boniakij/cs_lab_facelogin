# Security Awareness Login Simulation (PHP)

This project is a **safe training demo** for login awareness sessions.

## What It Does

- Shows a responsive login simulation page
- Uses a fake credential check for training scenarios
- Runs as a single container image with Apache, PHP, and MariaDB
- Logs only safe simulation metadata (username + result), never passwords
- Shows a detailed report on the same page (totals + latest attempts)
- Clearly labels itself as a training environment

Demo credentials:

- Username: `trainee`
- Password: `demo123`

## Run Locally

From the project folder:

```bash
php -S localhost:8080
```

Open: http://localhost:8080

## Run With Docker

This image bundles everything in one container:

- Apache + PHP app
- MariaDB database
- Auto-initialized `training_lab` schema with `login_attempts` table

Build image:

```bash
docker build -t php-login-training .
```

Run container:

```bash
docker run --rm -p 8080:8080 php-login-training
```

Open: http://localhost:8080

Database defaults inside container:

- Host: `127.0.0.1`
- Database: `training_lab`
- User: `training_user`
- Password: `training_pass`

## Files

- `index.php` - PHP page + fake validation flow
- `assets/css/style.css` - responsive styling
- `Dockerfile` - image build definition for Apache + PHP + MariaDB
- `.dockerignore` - excludes unnecessary files from build context
- `docker/start.sh` - starts DB, initializes schema, launches Apache

## Important

Do not use this for credential collection or real authentication.
