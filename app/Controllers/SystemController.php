<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database\Database;
use App\Traits\ApiResponse;
use Flight;
use Throwable;

class SystemController
{
    use ApiResponse;

    public function health(): void
    {
        $dbOk = false;

        try {
            Database::getInstance()->getConnection()->query('SELECT 1');
            $dbOk = true;
        } catch (Throwable) {
            $dbOk = false;
        }

        $payload = [
            'status' => $dbOk ? 'ok' : 'degraded',
            'database' => $dbOk ? 'up' : 'down',
            'timestamp' => gmdate('c'),
        ];

        $this->success($payload, getMessage('health_ok'), $dbOk ? 200 : 503);
    }

    public function apiRoot(): void
    {
        $this->success([
            'name' => 'php-crud-api-flight',
            'version' => 'v1',
            'docs' => '/docs',
        ], getMessage('api_welcome'));
    }

    public function docs(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Flight CRUD API Docs</title>
  <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
  <script>
    window.ui = SwaggerUIBundle({
      url: '/openapi.yaml',
      dom_id: '#swagger-ui'
    });
  </script>
</body>
</html>
HTML;

        Flight::response()
            ->status(200)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->write($html)
            ->send();
    }

    public function openapi(): void
    {
        $path = base_path('docs/openapi.yaml');
        $contents = is_file($path) ? (string) file_get_contents($path) : "openapi: 3.0.3\ninfo:\n  title: Missing\n  version: 0.0.0\n";

        Flight::response()
            ->status(200)
            ->header('Content-Type', 'application/yaml')
            ->write($contents)
            ->send();
    }
}
