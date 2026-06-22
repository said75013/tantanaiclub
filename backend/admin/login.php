<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — Tan-Tan AI Club</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Segoe UI',sans-serif;background:#0f172a;display:flex;align-items:center;justify-content:center;min-height:100vh}
  .card{background:#1e293b;border:1px solid #334155;border-radius:16px;padding:40px;width:100%;max-width:380px;box-shadow:0 25px 50px rgba(0,0,0,.5)}
  .logo{text-align:center;margin-bottom:28px}
  .logo img{height:72px;border-radius:12px;background:white;padding:6px}
  .logo h1{color:#fff;font-size:1.2rem;margin-top:12px;font-weight:700}
  .logo p{color:#94a3b8;font-size:.8rem;margin-top:4px}
  label{display:block;color:#94a3b8;font-size:.8rem;font-weight:600;margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em}
  input[type=password]{width:100%;padding:12px 16px;background:#0f172a;border:1px solid #334155;border-radius:10px;color:#fff;font-size:.9rem;outline:none;transition:.2s}
  input[type=password]:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.15)}
  .field{margin-bottom:20px}
  .btn{width:100%;padding:12px;background:linear-gradient(to right,#1d4ed8,#1e40af);color:#fff;font-weight:700;border:none;border-radius:10px;cursor:pointer;font-size:.95rem;transition:.2s}
  .btn:hover{opacity:.9}
  .error{background:#7f1d1d;border:1px solid #991b1b;color:#fca5a5;padding:10px 14px;border-radius:8px;font-size:.85rem;margin-bottom:18px}
</style>
</head>
<body>
<?php
session_start();

// Mot de passe admin — à changer et idéalement stocker dans une variable d'environnement
define('ADMIN_PASSWORD', 'TantanAI2024!');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pwd = $_POST['password'] ?? '';
    if ($pwd === ADMIN_PASSWORD) {
        session_regenerate_id(true);
        $_SESSION['admin_auth'] = true;
        $_SESSION['admin_ip']   = $_SERVER['REMOTE_ADDR'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Mot de passe incorrect.';
        sleep(1); // Ralentir les tentatives
    }
}
?>
<div class="card">
  <div class="logo">
    <img src="/logo.jpeg" alt="Logo">
    <h1>Panneau Admin</h1>
    <p>Tan-Tan AI Club</p>
  </div>
  <?php if ($error): ?>
    <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="field">
      <label>Mot de passe</label>
      <input type="password" name="password" autofocus placeholder="••••••••••" required>
    </div>
    <button type="submit" class="btn">Connexion →</button>
  </form>
</div>
</body>
</html>
