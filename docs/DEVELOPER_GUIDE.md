# Developer Guide: Security Awareness Training Lab

This guide is for developers who want to extend the lab or modify its functionality.

## 🏗️ Architecture

The lab uses a simple, robust PHP architecture:
- **`index.php`**: The central router. It handles path-based routing (e.g., `/google`) and data capture logic.
- **`templates/`**: Modern, standalone PHP/HTML files for each scenario.
- **`assets/css/`**: Scoped CSS files to maintain high fidelity for each brand.
- **MariaDB**: Stores `login_attempts` in a flat table.

## ➕ Adding a New Scenario (e.g., LinkedIn)

1. **Create Template**: Add `templates/linkedin.php` based on an existing template.
2. **Add Styles**: Create `assets/css/linkedin.css`.
3. **Register Route**: In `index.php`, add the route to the `switch` statement:
   ```php
   case '/linkedin':
       captureData($db, 'linkedin');
       include 'templates/linkedin.php';
       break;
   ```
4. **Update Landing Page**: Add a card for LinkedIn in `templates/landing.php`.

## 🧪 Local Development

Run the PHP server directly for quick testing:
```bash
php -S localhost:8080 index.php
```
*Note: Ensure you have a local MariaDB instance or modify `index.php` to use a mock database if testing without Docker.*

## 🐳 Docker Workflow
- **Dockerfile**: Based on `php:8.2-apache`.
- **start.sh**: Handles MariaDB initialization and Apache launch. 
- **Modifying Schema**: If you add columns, update `docker/start.sh` and the corresponding `INSERT` statement in `index.php`.
