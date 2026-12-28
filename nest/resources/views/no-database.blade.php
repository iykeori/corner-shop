<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Corner Shop: no database</title>
<style>body{font:18px/1.6 system-ui,sans-serif;max-width:36em;margin:12vh auto;padding:0 20px;color:#1c2b22}code{background:#eaf1ec;padding:2px 6px;border-radius:4px;overflow-wrap:anywhere}</style>
</head>
<body>
@if ($emptyDatabase)
<h1>The shop is open, but the shelves are empty</h1>
<p>The app reached the database, but there are no tables in it. The SQL file hasn’t been loaded yet.</p>
<p>If you’ve just built everything, wait a few minutes and reload. If this page stays, read the log on the Flyway server: <code>/var/log/cloud-init-output.log</code></p>
@else
<h1>The shop is open, but it can’t reach the database</h1>
<p>Check the address, name, user and password in the app’s <code>.env</code> file. If your database accepts only encrypted connections, <code>MYSQL_ATTR_SSL_CA</code> must point to Amazon’s certificate file.</p>
<p>The exact error is in <code>storage/logs/laravel.log</code>.</p>
@endif
</body>
</html>
