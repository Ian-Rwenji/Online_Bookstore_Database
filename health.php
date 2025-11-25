<?php
require_once __DIR__ . '/config.php';
$ok = $conn->query("SELECT COUNT(*) AS c FROM book");
$row = $ok ? $ok->fetch_assoc() : ['c' => 0];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Health check</title></head>
<body>
<h1>DB OK</h1>
<p>Books count: <?= (int)$row['c'] ?></p>
</body>
</html>
