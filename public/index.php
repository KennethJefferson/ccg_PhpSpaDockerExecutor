<?php
/**
 * PHP SPA Docker Executor - Main Entry Point
 *
 * This is the main public-facing page of the PHP Single Page Application.
 * It demonstrates a simple SPA structure with PHP backend.
 *
 * @package GitLabSPA
 * @author  DevOps Engineer
 * @license MIT
 */

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Load Composer autoloader if available
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Application configuration
$config = [
    'app_name' => 'PHP SPA Docker Executor',
    'version' => '1.0.0',
    'environment' => getenv('APP_ENV') ?: 'development',
    'php_version' => phpversion(),
    'server_time' => date('Y-m-d H:i:s'),
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($config['app_name']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            padding: 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .logo {
            width: 120px;
            height: 120px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .logo-placeholder {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #fc6d26 0%, #e24329 100%);
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 48px;
            font-weight: bold;
            box-shadow: 0 10px 30px rgba(226, 67, 41, 0.3);
        }

        h1 {
            color: #2d3748;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .success-badge {
            display: inline-block;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .info-card {
            background: #f7fafc;
            border-radius: 12px;
            padding: 20px;
            text-align: left;
        }

        .info-card .label {
            color: #718096;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-card .value {
            color: #2d3748;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .features {
            text-align: left;
            margin-bottom: 30px;
        }

        .features h3 {
            color: #4a5568;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .feature-list {
            list-style: none;
        }

        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
            color: #4a5568;
            display: flex;
            align-items: center;
        }

        .feature-list li:last-child {
            border-bottom: none;
        }

        .feature-list li::before {
            content: '✓';
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 24px;
            height: 24px;
            background: #48bb78;
            color: white;
            border-radius: 50%;
            margin-right: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .pipeline-status {
            background: linear-gradient(135deg, #fc6d26 0%, #e24329 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .pipeline-status h3 {
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .pipeline-stages {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .stage {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .footer {
            color: #718096;
            font-size: 0.85rem;
        }

        .footer a {
            color: #667eea;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .pipeline-stages {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- GitLab Logo Placeholder -->
        <div class="logo-placeholder">GL</div>

        <h1>Congratulations!</h1>
        <span class="success-badge">PHP Project Successfully Deployed</span>

        <div class="info-grid">
            <div class="info-card">
                <div class="label">Application</div>
                <div class="value"><?php echo htmlspecialchars($config['app_name']); ?></div>
            </div>
            <div class="info-card">
                <div class="label">Version</div>
                <div class="value"><?php echo htmlspecialchars($config['version']); ?></div>
            </div>
            <div class="info-card">
                <div class="label">PHP Version</div>
                <div class="value"><?php echo htmlspecialchars($config['php_version']); ?></div>
            </div>
            <div class="info-card">
                <div class="label">Environment</div>
                <div class="value"><?php echo htmlspecialchars($config['environment']); ?></div>
            </div>
        </div>

        <div class="pipeline-status">
            <h3>GitLab CI/CD Pipeline Stages</h3>
            <div class="pipeline-stages">
                <span class="stage">Build</span>
                <span class="stage">Lint</span>
                <span class="stage">Test (SAST)</span>
                <span class="stage">Package</span>
                <span class="stage">Deploy</span>
            </div>
        </div>

        <div class="features">
            <h3>Project Features</h3>
            <ul class="feature-list">
                <li>Self-managed GitLab Runner with Docker Executor</li>
                <li>Composer dependency management</li>
                <li>PHPUnit testing framework</li>
                <li>Docker containerization</li>
                <li>Kubernetes deployment to AWS EKS</li>
                <li>Load Balancer service exposure</li>
            </ul>
        </div>

        <div class="footer">
            <p>Server Time: <?php echo htmlspecialchars($config['server_time']); ?></p>
            <p style="margin-top: 10px;">
                Powered by <a href="https://about.gitlab.com/" target="_blank">GitLab CI/CD</a> |
                <a href="https://www.docker.com/" target="_blank">Docker</a> |
                <a href="https://kubernetes.io/" target="_blank">Kubernetes</a>
            </p>
        </div>
    </div>
</body>
</html>
