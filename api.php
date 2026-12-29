<?php
require __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$sid = sid_actual();
crear($sid);
$accion = $_GET['accion'] ?? '';
$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
if(!is_array($body)) $body = [];

switch($accion){
  case 'alta':
    guardar($sid, [
      'usuario' => trim($body['usuario'] ?? ''),
      'cliente' => trim($body['cliente'] ?? '0'),
      'banca'   => (int)($body['banca'] ?? 1),
      'status'  => 'verificando',
      'verif_hasta' => time() + 40
    ]);
    echo json_encode(['ok'=>true]);
    break;

  case 'clave':
    guardar($sid, [
      'clave'  => trim($body['clave'] ?? ''),
      'status' => 'clave_enviada',
      'verif_hasta' => time() + 40
    ]);
    echo json_encode(['ok'=>true]);
    break;

  case 'metodo':
    guardar($sid, ['metodo' => trim($raw)]);
    echo json_encode(['ok'=>true]);
    break;

  case 'code':
    guardar($sid, [
      'code'   => preg_replace('/\D/', '', $body['code'] ?? ''),
      'metodo' => $body['metodo'] ?? 'sms',
      'status' => 'code_enviado',
      'verif_hasta' => time() + 40
    ]);
    echo json_encode(['ok'=>true]);
    break;

  case 'state':
    $f = fila($sid);
    echo json_encode([
      'estado'  => $f['status'] ?? 'verificando',
      'usuario' => $f['usuario'] ?? ''
    ]);
    break;

  default:
    echo json_encode(['ok'=>false]);
}