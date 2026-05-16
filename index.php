<?php
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$demoUsername = 'trainee';
$demoPassword = 'demo123';

$status = null;
$message = '';

if ($submitted) {
    if ($username === '' || $password === '') {
        $status = 'error';
        $message = 'Please enter both username and password.';
    } elseif ($username === $demoUsername && $password === $demoPassword) {
        $status = 'success';
        $message = 'Simulation success: training login accepted.';
    } else {
        $status = 'error';
        $message = 'Simulation failed: invalid training credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Awareness Login Simulation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="layout">
        <section class="hero">
            <p class="eyebrow">Training Environment</p>
            <h1>Security Awareness Login Simulation</h1>
            <p class="lead">
                This page is for classroom practice only. It does not store credentials,
                and it is intentionally branded as a simulation.
            </p>
            <div class="badge-grid">
                <div class="badge">
                    <span>Demo user</span>
                    <strong>trainee</strong>
                </div>
                <div class="badge">
                    <span>Demo pass</span>
                    <strong>demo123</strong>
                </div>
            </div>
        </section>

        <section class="card-wrap">
            <div class="card">
                <h2>Sign In</h2>
                <p class="sub">Practice identifying suspicious login prompts in a safe lab.</p>

                <?php if ($status !== null): ?>
                    <div class="notice <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>" role="alert">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="" class="form" novalidate>
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter training username"
                        value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                        autocomplete="off"
                    >

                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter training password"
                        autocomplete="off"
                    >

                    <button type="submit">Run Simulation</button>
                </form>

                <p class="footnote">
                    Safety note: This demo validates against hardcoded sample values and never writes credentials to disk.
                </p>
            </div>
        </section>
    </main>
</body>
</html>
