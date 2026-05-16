<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Security Lab</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-card">
        <h1>Admin <span>Access</span></h1>
        <p>Enter your credentials to view the training results.</p>
        <form method="POST">
            <div class="input-group">
                <label for="admin_password">Password</label>
                <input type="password" name="admin_password" id="admin_password" placeholder="••••••••" required>
            </div>
            <button type="submit">Sign In</button>
            <?php if (isset($_POST['admin_password'])): ?>
                <p class="error">Invalid password. Please try again.</p>
            <?php endif; ?>
        </form>
        <a href="/" class="back">← Back to Scenarios</a>
    </div>
</body>
</html>
