<?php
session_start();
$clave = getenv('ADMIN_PASS') ?: 'Fede2026$kQ7!v';
$error = '';

if(isset($_POST['salir'])){ session_destroy(); header('Location: guard.php'); exit; }

if(isset($_POST['clave'])){
  if(hash_equals($clave, $_POST['clave'])){ $_SESSION['ok'] = 1; header('Location: admin.php'); exit; }
  $error = 'Clave incorrecta';
}

if(!empty($_SESSION['ok'])){ header('Location: admin.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#111318;color:#e8e9ec;display:flex;align-items:center;justify-content:center;min-height:100vh}
.caja{background:#1a1d24;border:1px solid #2a2e37;border-radius:12px;padding:34px 28px;width:340px;text-align:center}
h1{font-size:17px;margin:0 0 6px}
p{font-size:13px;color:#8d93a1;margin:0 0 20px}
input{width:100%;padding:12px;border-radius:8px;border:1px solid #2f343e;background:#12151b;color:#fff;font-size:14px;margin-bottom:12px;outline:none}
input:focus{border-color:#007550}
button{width:100%;padding:12px;border:0;border-radius:8px;background:#007550;color:#fff;font-weight:600;font-size:14px;cursor:pointer}
button:hover{background:#00593d}
.err{color:#ff7b72;font-size:12.5px;margin-top:10px}
</style>
</head>
<body>
<form class="caja" method="post">
  <h1>Acceso restringido</h1>
  <p>Ingresa la clave del panel</p>
  <input type="password" name="clave" placeholder="Clave" autofocus autocomplete="off">
  <button type="submit">Entrar</button>
  <?php if($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
</form>
</body>
</html>
