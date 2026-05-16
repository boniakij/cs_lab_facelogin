# Security Awareness Login Simulation (PHP)

This project is a **safe training demo** for login awareness sessions.

## What It Does

- Shows a responsive login simulation page
- Uses a fake in-memory credential check only
- Does **not** write usernames/passwords to files or a database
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

Build image:

```bash
docker build -t php-login-training .
```

Run container:

```bash
docker run --rm -p 8080:8080 php-login-training
```

Open: http://localhost:8080

## Files

- `index.php` - PHP page + fake validation flow
- `assets/css/style.css` - responsive styling
- `Dockerfile` - image build definition for Apache + PHP
- `.dockerignore` - excludes unnecessary files from build context

## Important

Do not use this for credential collection or real authentication.
