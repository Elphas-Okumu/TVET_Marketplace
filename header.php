<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVET Marketplace Demo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f7fb; color: #333; }
        .container { max-width: 960px; margin: 24px auto; padding: 24px; background: #fff; border-radius: 12px; box-shadow: 0 20px 35px rgba(0,0,0,.08); }
        .grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        h1, h2 { color: #1f3b64; }
        label { display: block; margin-bottom: 12px; }
        input[type="text"], input[type="password"], input[type="tel"], input[type="number"] { width: 100%; padding: 10px 12px; margin-top: 6px; border: 1px solid #d1d9e6; border-radius: 8px; }
        button { background: #2469ec; border: none; color: #fff; padding: 12px 18px; border-radius: 8px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #1b52d1; }
        .button { display: inline-block; text-decoration: none; margin-top: 12px; }
        .button-secondary { background: #6c7a93; }
        .alert { padding: 14px 18px; border-radius: 10px; margin: 18px 0; }
        .alert-error { background: #ffe6e6; color: #b30000; }
        .alert-success { background: #e7f8ec; color: #1e7a3f; }
        .info-card { margin-top: 24px; background: #eef4ff; padding: 18px; border-radius: 12px; }
        .preview-box { background: #fcfcff; border: 1px solid #d8deed; padding: 18px; border-radius: 12px; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
