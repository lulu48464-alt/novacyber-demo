<?php
// NovaCyber Security Audit Viewer
$admin_password = "novacyber2024";

if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $authenticated = true;
    } else {
        $error = "Access Denied: Invalid security token";
    }
}

if (!isset($authenticated) || !$authenticated) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>NovaCyber • Security Console</title>
    <style>
        body {
            font-family: 'Inter', monospace;
            background: #0a0a0f;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-box {
            background: rgba(18, 18, 26, 0.95);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(156, 66, 245, 0.3);
            width: 350px;
        }
        h2 {
            color: #9c42f5;
            margin-bottom: 20px;
            font-size: 24px;
        }
        input {
            width: 100%;
            padding: 12px;
            background: rgba(10, 10, 15, 0.8);
            border: 1px solid rgba(156, 66, 245, 0.3);
            border-radius: 10px;
            color: white;
            margin: 10px 0;
            font-family: monospace;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #9c42f5, #646cff);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        .error {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔐 NovaCyber Console</h2>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter security token" required>
            <button type="submit">Authenticate</button>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

// Display audit logs
?>
<!DOCTYPE html>
<html>
<head>
    <title>NovaCyber • Security Audit Logs</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #0a0a0f;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, #9c42f5, #646cff);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: white;
            font-size: 28px;
        }
        .header p {
            color: rgba(255,255,255,0.8);
        }
        .stats {
            background: rgba(18, 18, 26, 0.95);
            border: 1px solid rgba(156, 66, 245, 0.3);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .entry {
            background: rgba(18, 18, 26, 0.95);
            border-left: 4px solid #9c42f5;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            font-size: 12px;
        }
        button {
            background: #9c42f5;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 10px;
        }
        button:hover {
            background: #7a32c5;
        }
        .warning {
            background: rgba(156, 66, 245, 0.1);
            border: 1px solid #9c42f5;
            padding: 12px;
            border-radius: 8px;
            color: #9c42f5;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 NovaCyber Security Console</h1>
            <p>Live Audit Logs • Intrusion Detection Simulation</p>
        </div>
        
        <div class="stats">
            <strong>📊 Security Metrics</strong><br>
            <?php
            $log_dir = 'logs';
            if (file_exists($log_dir)) {
                $files = glob($log_dir . '/*.log');
                echo "Active logs: " . count($files) . "<br>";
                $total = 0;
                foreach ($files as $file) {
                    $content = file_get_contents($file);
                    $total += substr_count($content, "═══════════════════════════════════════════════════════════");
                }
                echo "Total authentication events: " . floor($total / 2) . "<br>";
            }
            ?>
        </div>
        
        <div style="margin-bottom: 20px;">
            <button onclick="window.location.reload()">⟳ Refresh</button>
            <button onclick="if(confirm('Clear all audit logs?')) window.location.href='?clear=true'">🗑️ Clear Logs</button>
        </div>
        
        <?php
        if (isset($_GET['clear']) && $_GET['clear'] == 'true') {
            array_map('unlink', glob($log_dir . '/*.log'));
            echo "<div class='warning'>✓ Audit logs cleared successfully</div>";
        }
        
        if (file_exists($log_dir . '/all_audit_logs.txt')) {
            $logs = file_get_contents($log_dir . '/all_audit_logs.txt');
            if (trim($logs) == '') {
                echo "<div class='entry'>⏳ No security events detected. Monitoring active...</div>";
            } else {
                $entries = explode("═══════════════════════════════════════════════════════════\n\n", $logs);
                foreach (array_reverse($entries) as $entry) {
                    if (trim($entry) != '') {
                        echo "<div class='entry'>";
                        echo nl2br(htmlspecialchars($entry));
                        echo "</div>";
                    }
                }
            }
        } else {
            echo "<div class='entry'>⏳ Security monitoring active. Awaiting authentication events...</div>";
        }
        ?>
    </div>
</body>
</html>