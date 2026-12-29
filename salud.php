<?php
require __DIR__ . '/db.php';
$ok = true;
try { db(); } catch(Throwable $e) { $ok = false; }
header('Content-Type: application/json');
echo json_encode(['ok'=>$ok,'hora'=>date('c')]);