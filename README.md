# Security Awareness Training Lab

This project is a high-fidelity **phishing simulation environment** designed for security awareness training sessions. It provides realistic login portals for common services and captures metadata to help students learn about credential harvesting.

## Key Features

- **Multi-Platform Scenarios**: Authentic login simulations for Outlook, Google, and Facebook.
- **Two-Step Login**: Realistic email-then-password flow for Google scenarios.
- **Data Capture**: Records usernames, passwords, IP addresses, and User Agents for training review.
- **Educational Feedback**: Immediate "You've been phished" page with tips on spotting fake sites.
- **Admin Dashboard**: Centralized portal to monitor results and review phishing educational topics.

## 📖 Documentation

Detailed guides are available for different roles:

- **[User Guide](docs/USER_GUIDE.md)**: For students participating in the training.
- **[Administrator Guide](docs/ADMIN_GUIDE.md)**: For trainers and lab managers.
- **[Developer Guide](docs/DEVELOPER_GUIDE.md)**: For extending and maintaining the lab.
- **[Contribution Guide](CONTRIBUTING.md)**: For those looking to improve the project.

## Admin Access

To view the captured training results:

- **URL**: `http://localhost:8080/admin`
- **Password**: `admin123`

## Run Locally (Docker)

This is the recommended way to run the lab as it bundles PHP, Apache, and MariaDB:

1. **Build the image**:
   ```bash
   docker build -t boniyeamin/fake-login-lab .
   ```

2. **Run the container**:
   ```bash
   docker run -d -p 8080:8080 --name fake-login-lab boniyeamin/fake-login-lab
   ```

3. **Access the Hub**: Open `http://localhost:8080` in your browser.

## Database Details (Internal)

- **Database**: `training_lab`
- **User**: `training_user`
- **Pass**: `training_pass`

## Important Security Note

This application is designed to capture credentials in plain text for **educational and demonstration purposes only**. 
- **NEVER** use this in a production or public-facing environment.
- **NEVER** use real personal credentials during training sessions.
- Always use simulated "fake" passwords (e.g., `test123`, `password123`).

## Project Structure

- `index.php`: Central router and data capture logic.
- `templates/`: HTML templates for all scenarios and dashboards.
- `assets/css/`: Service-specific styling for high realism.
- `docker/`: Database initialization and startup scripts.
