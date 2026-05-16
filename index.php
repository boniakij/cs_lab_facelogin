<?php
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$demoUsername = 'trainee';
$demoPassword = 'demo123';

$status = null;
$message = '';

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'training_user';
$dbPass = getenv('DB_PASS') ?: 'training_pass';
$dbName = getenv('DB_NAME') ?: 'training_lab';
$dbConnected = false;
$attemptCount = null;
$successCount = 0;
$errorCount = 0;
$latestAttempts = [];

$db = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if (!$db->connect_errno) {
    $dbConnected = true;
    $db->set_charset('utf8mb4');
}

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

    if ($dbConnected) {
        $stmt = $db->prepare('INSERT INTO login_attempts (username, result) VALUES (?, ?)');
        if ($stmt) {
            $stmt->bind_param('ss', $username, $status);
            $stmt->execute();
            $stmt->close();
        }
    }
}

if ($dbConnected) {
    $result = $db->query('SELECT COUNT(*) AS total FROM login_attempts');
    if ($result) {
        $row = $result->fetch_assoc();
        $attemptCount = (int) ($row['total'] ?? 0);
        $result->free();
    }

    $summary = $db->query("SELECT result, COUNT(*) AS total FROM login_attempts GROUP BY result");
    if ($summary) {
        while ($row = $summary->fetch_assoc()) {
            if (($row['result'] ?? '') === 'success') {
                $successCount = (int) ($row['total'] ?? 0);
            }
            if (($row['result'] ?? '') === 'error') {
                $errorCount = (int) ($row['total'] ?? 0);
            }
        }
        $summary->free();
    }

    $attemptRows = $db->query('SELECT id, username, result, created_at FROM login_attempts ORDER BY id DESC LIMIT 20');
    if ($attemptRows) {
        while ($row = $attemptRows->fetch_assoc()) {
            $latestAttempts[] = $row;
        }
        $attemptRows->free();
    }

    $db->close();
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

                <p class="sub">
                    Database status:
                    <?php echo $dbConnected ? 'connected' : 'offline'; ?>
                    <?php if ($attemptCount !== null): ?>
                        | Total simulation attempts: <?php echo htmlspecialchars((string) $attemptCount, ENT_QUOTES, 'UTF-8'); ?>
                    <?php endif; ?>
                </p>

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
                    Safety note: This demo validates hardcoded sample values and never stores passwords.
                </p>

                <section class="report" aria-label="Simulation report">
                    <h3>Detailed Report</h3>
                    <?php if (!$dbConnected): ?>
                        <p class="report-empty">Database is offline, so report data is not available.</p>
                    <?php else: ?>
                        <div class="report-stats">
                            <div class="stat-box">
                                <span>Total</span>
                                <strong><?php echo htmlspecialchars((string) ($attemptCount ?? 0), ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <div class="stat-box success">
                                <span>Success</span>
                                <strong><?php echo htmlspecialchars((string) $successCount, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <div class="stat-box error">
                                <span>Failed</span>
                                <strong><?php echo htmlspecialchars((string) $errorCount, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                        </div>

                        <?php if (count($latestAttempts) === 0): ?>
                            <p class="report-empty">No attempts recorded yet.</p>
                        <?php else: ?>
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Username</th>
                                            <th>Result</th>
                                            <th>Timestamp</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($latestAttempts as $attempt): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars((string) ($attempt['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars((string) ($attempt['username'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td>
                                                    <span class="result-pill <?php echo (($attempt['result'] ?? '') === 'success') ? 'success' : 'error'; ?>">
                                                        <?php echo htmlspecialchars((string) ($attempt['result'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars((string) ($attempt['created_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>
            </div>
        </section>
    </main>
</body>
</html>
