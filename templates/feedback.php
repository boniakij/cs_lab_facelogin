<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Alert - Security Awareness</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --primary: #f59e0b;
            --text: #f8fafc;
            --text-muted: #94a3b8;
        }
        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            width: 100%;
            background: var(--card);
            padding: 3rem;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid #334155;
            text-align: center;
        }
        .icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            background: rgba(245, 158, 11, 0.1);
            padding: 1.5rem;
            border-radius: 50%;
        }
        h1 {
            font-size: 2.25rem;
            margin: 0 0 1rem 0;
            color: var(--primary);
        }
        p {
            font-size: 1.125rem;
            line-height: 1.6;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }
        .lesson-box {
            background: rgba(15, 23, 42, 0.5);
            padding: 2rem;
            border-radius: 1rem;
            text-align: left;
            margin-bottom: 2.5rem;
            border: 1px solid #334155;
        }
        .lesson-box h3 {
            margin: 0 0 1rem 0;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .lesson-box ul {
            margin: 0;
            padding-left: 1.5rem;
            color: var(--text-muted);
        }
        .lesson-box li {
            margin-bottom: 0.75rem;
        }
        .button-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2.5rem;
        }
        .btn {
            display: inline-block;
            background: var(--primary);
            color: #000;
            text-decoration: none;
            padding: 0.875rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 700;
            transition: transform 0.2s, background 0.2s;
            flex: 1;
            max-width: 250px;
        }
        .btn.secondary {
            background: #334155;
            color: var(--text);
        }
        .btn:hover {
            transform: translateY(-2px);
            background: #d97706;
        }
        .btn.secondary:hover {
            background: #475569;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">⚠️</div>
        <h1>Security Alert!</h1>
        <p>This was a <strong>simulated phishing attack</strong> as part of your security awareness training.</p>
        
        <div class="lesson-box">
            <h3>🔍 How could you have known?</h3>
            <ul>
                <li><strong>Check the URL:</strong> Real login pages for <?php echo ucfirst(htmlspecialchars($_GET['platform'] ?? 'service')); ?> would never be hosted on <code><?php echo htmlspecialchars($_SERVER['HTTP_HOST']); ?></code>.</li>
                <li><strong>Sense of Urgency:</strong> Phishing often uses urgent language to trick you into acting without thinking.</li>
                <li><strong>HTTPS isn't enough:</strong> Even fake sites can have a "secure" padlock. Always verify the domain name.</li>
            </ul>
        </div>

        <p>By practicing in this safe environment, you're learning how to keep your real accounts secure.</p>
        
        <div class="button-group">
            <a href="/" class="btn secondary">Back to Scenarios</a>
            <?php
            $redirects = [
                'outlook' => 'https://outlook.live.com/owa/',
                'google' => 'https://accounts.google.com/',
                'facebook' => 'https://www.facebook.com/'
            ];
            $realUrl = $redirects[$_GET['platform'] ?? ''] ?? 'https://www.google.com';
            ?>
            <a href="<?php echo htmlspecialchars($realUrl); ?>" class="btn">Continue to <?php echo ucfirst(htmlspecialchars($_GET['platform'] ?? 'Service')); ?></a>
        </div>
    </div>
</body>
</html>
