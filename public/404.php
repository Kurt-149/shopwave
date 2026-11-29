<?php
http_response_code(404);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found | ShopWave</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f8fafc;
            color: #0f172a;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        main { text-align: center; padding: 24px; }
        h1 { font-size: 3rem; margin: 0 0 8px; }
        p { margin: 8px 0; }
        a { color: #2563eb; }
    </style>
</head>
<body>
    <main>
        <h1>404</h1>
        <p>We couldn't find that page.</p>
        <p><a href="./">Back to the shop</a></p>
    </main>
</body>
</html>
