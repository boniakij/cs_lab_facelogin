<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Security Lab</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <nav class="top-nav">
        <div class="nav-container">
            <span class="logo">Admin <span>Portal</span></span>
            <div class="nav-links">
                <a href="/">Scenarios</a>
                <a href="?logout=1" class="logout">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <header class="dashboard-header">
            <div>
                <h1>Training <span>Results</span></h1>
                <p>Monitor captured credentials and student attempts in real-time.</p>
            </div>
            <div class="stats">
                <div class="stat-item">
                    <span class="label">Total Attempts</span>
                    <span class="value"><?php echo count($attempts); ?></span>
                </div>
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Platform</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>IP Address</th>
                        <th>Metadata</th>
                        <th>Timestamp</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($attempts)): ?>
                        <tr>
                            <td colspan="7" class="empty">No attempts recorded yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($attempts as $attempt): ?>
                            <tr>
                                <td>
                                    <span class="platform-badge <?php echo htmlspecialchars($attempt['platform']); ?>">
                                        <?php echo ucfirst(htmlspecialchars($attempt['platform'])); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($attempt['username']); ?></td>
                                <td><code class="password"><?php echo $attempt['password'] ? htmlspecialchars($attempt['password']) : '<em>(Empty)</em>'; ?></code></td>
                                <td class="ip"><?php echo htmlspecialchars($attempt['ip_address'] ?? '-'); ?></td>
                                <td class="ua">
                                    <span class="ua-trigger" title="<?php echo htmlspecialchars($attempt['user_agent'] ?? '-'); ?>">View Agent</span>
                                </td>
                                <td class="timestamp"><?php echo htmlspecialchars($attempt['created_at']); ?></td>
                                <td>
                                    <span class="status-pill <?php echo htmlspecialchars($attempt['result']); ?>">
                                        <?php echo htmlspecialchars($attempt['result']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <section class="education-toggle-card" id="resource-toggle">
            <div class="toggle-content">
                <span class="icon">🎓</span>
                <div>
                    <h3>Phishing Education Resources</h3>
                    <p>Click to view training topics and recommendations.</p>
                </div>
            </div>
            <button class="toggle-btn">Show</button>
        </section>

        <section class="education-resources hidden" id="resource-section">
            <h2>Phishing Education <span>Resources</span></h2>
            <div class="resource-grid">
                <div class="resource-card">
                    <h3>💡 Key Phishing Topics</h3>
                    <ul>
                        <li><strong>Domain Spoofing:</strong> How attackers use look-alike domains (e.g., g00gle.com).</li>
                        <li><strong>Credential Harvesting:</strong> The process of capturing usernames and passwords via fake portals.</li>
                        <li><strong>Session Hijacking:</strong> Explaining how even MFA can be bypassed by advanced phishing.</li>
                    </ul>
                </div>
                <div class="resource-card">
                    <h3>🛡️ Recommendations</h3>
                    <ul>
                        <li><strong>Always Check URLs:</strong> Train students to inspect the address bar before entering data.</li>
                        <li><strong>Use Password Managers:</strong> They won't auto-fill on suspicious domains.</li>
                        <li><strong>Report Suspicious Activity:</strong> Encourage a culture of reporting rather than just deleting.</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <script>
        const toggleCard = document.getElementById('resource-toggle');
        const section = document.getElementById('resource-section');
        const toggleBtn = toggleCard.querySelector('.toggle-btn');

        toggleCard.addEventListener('click', () => {
            const isHidden = section.classList.toggle('hidden');
            toggleBtn.textContent = isHidden ? 'Show' : 'Hide';
            if (!isHidden) {
                section.scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
</body>
</html>
