<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — Tan-Tan AI Club</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Segoe UI',Tahoma,sans-serif;background:#0f172a;color:#e2e8f0;min-height:100vh}
  /* Layout */
  .sidebar{position:fixed;top:0;left:0;width:240px;height:100vh;background:#1e293b;border-right:1px solid #334155;padding:20px 0;overflow-y:auto}
  .main{margin-left:240px;padding:32px}
  /* Sidebar */
  .sidebar-logo{padding:0 20px 20px;border-bottom:1px solid #334155;margin-bottom:16px}
  .sidebar-logo img{height:52px;border-radius:10px;background:white;padding:4px}
  .sidebar-logo h2{font-size:.85rem;color:#94a3b8;margin-top:8px;font-weight:600}
  .nav-item{display:flex;align-items:center;gap:10px;padding:10px 20px;color:#94a3b8;cursor:pointer;border-left:3px solid transparent;transition:.15s;font-size:.9rem;text-decoration:none}
  .nav-item:hover,.nav-item.active{color:#fff;background:#0f172a;border-left-color:#3b82f6}
  .nav-section{padding:14px 20px 6px;font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#475569;font-weight:700}
  /* Stats cards */
  .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:32px}
  .stat-card{background:#1e293b;border:1px solid #334155;border-radius:12px;padding:20px}
  .stat-card .value{font-size:2rem;font-weight:800;color:#fff;line-height:1}
  .stat-card .label{color:#94a3b8;font-size:.8rem;margin-top:6px}
  .stat-card .icon{font-size:1.5rem;margin-bottom:8px}
  /* Tables */
  .section-card{background:#1e293b;border:1px solid #334155;border-radius:12px;margin-bottom:24px;overflow:hidden}
  .section-header{padding:16px 20px;border-bottom:1px solid #334155;display:flex;justify-content:space-between;align-items:center}
  .section-header h3{font-weight:700;font-size:.95rem}
  table{width:100%;border-collapse:collapse}
  th{background:#0f172a;padding:10px 16px;text-align:left;font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b;font-weight:700}
  td{padding:12px 16px;border-top:1px solid #1e293b;font-size:.85rem;vertical-align:middle}
  tr:hover td{background:#0f172a20}
  /* Badges */
  .badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:700;border:1px solid}
  .badge-blue{background:#1e3a8a20;color:#60a5fa;border-color:#1e40af40}
  .badge-amber{background:#78350f20;color:#fbbf24;border-color:#92400e40}
  .badge-green{background:#14532d20;color:#4ade80;border-color:#15803d40}
  .badge-red{background:#7f1d1d20;color:#f87171;border-color:#991b1b40}
  /* Buttons */
  .btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;font-size:.8rem;font-weight:600;cursor:pointer;border:none;transition:.15s}
  .btn-primary{background:#1d4ed8;color:#fff}.btn-primary:hover{background:#1e40af}
  .btn-danger{background:#7f1d1d;color:#fca5a5;border:1px solid #991b1b}.btn-danger:hover{background:#991b1b}
  .btn-sm{padding:4px 10px;font-size:.75rem}
  /* Forms */
  input[type=text],input[type=email],textarea,select{background:#0f172a;border:1px solid #334155;color:#e2e8f0;padding:8px 12px;border-radius:8px;font-size:.85rem;width:100%;outline:none}
  input:focus,textarea:focus,select:focus{border-color:#3b82f6}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px}
  .form-group{margin-bottom:12px}
  .form-group label{display:block;font-size:.78rem;color:#94a3b8;margin-bottom:4px;font-weight:600}
  textarea{resize:vertical;min-height:80px}
  /* Modal */
  .modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:100;align-items:center;justify-content:center}
  .modal.open{display:flex}
  .modal-box{background:#1e293b;border:1px solid #334155;border-radius:16px;padding:28px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto}
  .modal-box h3{font-weight:700;margin-bottom:20px}
  /* Nav top */
  .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
  .topbar h1{font-size:1.4rem;font-weight:800}
  .alert{padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:.85rem}
  .alert-success{background:#14532d20;border:1px solid #15803d40;color:#4ade80}
  .alert-error{background:#7f1d1d20;border:1px solid #991b1b40;color:#f87171}
  a{color:inherit;text-decoration:none}
  .truncate{max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  @media(max-width:768px){.sidebar{display:none}.main{margin-left:0}}
</style>
</head>
<body>
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Auth check
if (empty($_SESSION['admin_auth'])) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$tab = $_GET['tab'] ?? 'dashboard';
$msg = '';
$err = '';

// ---------- Actions POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Publier / dépublier article
    if ($action === 'toggle_article') {
        $aid = (int)$_POST['id'];
        $pub = (int)$_POST['published'] ? 0 : 1;
        $db->prepare('UPDATE articles SET published=? WHERE id=?')->execute([$pub,$aid]);
        $msg = 'Statut de l\'article mis à jour.';
        $tab = 'articles';
    }
    // Supprimer article
    if ($action === 'delete_article') {
        $aid = (int)$_POST['id'];
        $db->prepare('DELETE FROM articles WHERE id=?')->execute([$aid]);
        $msg = 'Article supprimé.';
        $tab = 'articles';
    }
    // Créer article
    if ($action === 'create_article') {
        $t  = trim($_POST['title'] ?? '');
        $sl = preg_replace('/[^a-z0-9]+/','-',strtolower(iconv('UTF-8','ASCII//TRANSLIT',$t)));
        $c  = trim($_POST['content'] ?? '');
        $ex = trim($_POST['excerpt'] ?? '');
        $au = trim($_POST['author'] ?? 'Équipe Tan-Tan AI');
        $ca = trim($_POST['category'] ?? 'General');
        $ic = trim($_POST['icon'] ?? '📄');
        $rt = trim($_POST['read_time'] ?? '5 min');
        $pub = isset($_POST['published']) ? 1 : 0;
        $ft  = isset($_POST['featured']) ? 1 : 0;
        if ($t && $c) {
            try {
                $db->prepare('INSERT INTO articles (title,slug,content,excerpt,author,category,icon,read_time,published,featured)VALUES(?,?,?,?,?,?,?,?,?,?)')
                   ->execute([$t,$sl,$c,$ex,$au,$ca,$ic,$rt,$pub,$ft]);
                $msg = 'Article créé avec succès.';
            } catch(Exception $e) {
                $err = 'Erreur: slug déjà existant, changez le titre.';
            }
        } else { $err = 'Titre et contenu sont requis.'; }
        $tab = 'articles';
    }
    // Activer/désactiver membre
    if ($action === 'toggle_member') {
        $mid = (int)$_POST['id'];
        $act = (int)$_POST['active'] ? 0 : 1;
        $db->prepare('UPDATE members SET active=? WHERE id=?')->execute([$act,$mid]);
        $msg = 'Statut du membre mis à jour.';
        $tab = 'members';
    }
    // Marquer message lu
    if ($action === 'mark_read') {
        $cid = (int)$_POST['id'];
        $db->prepare('UPDATE contact_messages SET read_status=1 WHERE id=?')->execute([$cid]);
        $tab = 'messages';
    }
    // Supprimer message
    if ($action === 'delete_message') {
        $cid = (int)$_POST['id'];
        $db->prepare('DELETE FROM contact_messages WHERE id=?')->execute([$cid]);
        $msg = 'Message supprimé.';
        $tab = 'messages';
    }
    // Vider logs IP
    if ($action === 'clear_logs') {
        $days = max(1, (int)($_POST['days'] ?? 7));
        $db->prepare('DELETE FROM ip_logs WHERE visited_at < DATE_SUB(NOW(), INTERVAL ? DAY)')->execute([$days]);
        $msg = "Logs de plus de $days jours supprimés.";
        $tab = 'logs';
    }
    // Sauvegarder site_info
    if ($action === 'save_settings') {
        foreach ($_POST as $k => $v) {
            if ($k === 'action') continue;
            $db->prepare('INSERT INTO site_info (setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=?')
               ->execute([$k,$v,$v]);
        }
        $msg = 'Paramètres sauvegardés.';
        $tab = 'settings';
    }
    header('Location: index.php?tab=' . $tab . ($msg ? '&msg=1' : '') . ($err ? '&err=1' : ''));
    exit;
}

if (isset($_GET['msg'])) $msg = 'Opération effectuée avec succès.';
if (isset($_GET['err'])) $err = 'Une erreur est survenue.';

// ---------- Data ----------
$stats = [
    'articles' => $db->query('SELECT COUNT(*) FROM articles WHERE published=1')->fetchColumn(),
    'members'  => $db->query('SELECT COUNT(*) FROM members WHERE active=1')->fetchColumn(),
    'messages' => $db->query('SELECT COUNT(*) FROM contact_messages WHERE read_status=0')->fetchColumn(),
    'visits'   => $db->query('SELECT COUNT(*) FROM ip_logs WHERE visited_at > DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetchColumn(),
];
?>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="/logo.jpeg" alt="Logo">
    <h2>Panneau Admin</h2>
  </div>
  <div class="nav-section">Navigation</div>
  <a href="?tab=dashboard" class="nav-item <?= $tab==='dashboard'?'active':'' ?>">📊 Dashboard</a>
  <a href="?tab=articles"  class="nav-item <?= $tab==='articles' ?'active':'' ?>">📝 Articles</a>
  <a href="?tab=members"   class="nav-item <?= $tab==='members'  ?'active':'' ?>">👥 Membres</a>
  <a href="?tab=messages"  class="nav-item <?= $tab==='messages' ?'active':'' ?>">
    ✉️ Messages <?= $stats['messages']>0 ? '<span class="badge badge-red" style="margin-left:auto">'.$stats['messages'].'</span>' : '' ?>
  </a>
  <a href="?tab=logs"      class="nav-item <?= $tab==='logs'     ?'active':'' ?>">🌐 Logs IP</a>
  <a href="?tab=settings"  class="nav-item <?= $tab==='settings' ?'active':'' ?>">⚙️ Paramètres</a>
  <div class="nav-section" style="margin-top:auto"></div>
  <a href="logout.php" class="nav-item" style="color:#f87171">🚪 Déconnexion</a>
</div>

<!-- Main -->
<div class="main">
  <div class="topbar">
    <h1><?= ['dashboard'=>'Dashboard','articles'=>'Articles','members'=>'Membres','messages'=>'Messages','logs'=>'Logs IP','settings'=>'Paramètres'][$tab] ?? 'Admin' ?></h1>
    <span style="color:#64748b;font-size:.8rem">Tan-Tan AI Club · <?= date('d/m/Y') ?></span>
  </div>

  <?php if($msg): ?><div class="alert alert-success">✅ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if($err): ?><div class="alert alert-error">⚠️ <?= htmlspecialchars($err) ?></div><?php endif; ?>

  <?php if($tab === 'dashboard'): ?>
  <!-- DASHBOARD -->
  <div class="stats-grid">
    <div class="stat-card"><div class="icon">📝</div><div class="value"><?= $stats['articles'] ?></div><div class="label">Articles publiés</div></div>
    <div class="stat-card"><div class="icon">👥</div><div class="value"><?= $stats['members'] ?></div><div class="label">Membres actifs</div></div>
    <div class="stat-card"><div class="icon">✉️</div><div class="value"><?= $stats['messages'] ?></div><div class="label">Messages non lus</div></div>
    <div class="stat-card"><div class="icon">🌐</div><div class="value"><?= $stats['visits'] ?></div><div class="label">Visites (7 jours)</div></div>
  </div>
  <!-- Top IPs -->
  <div class="section-card">
    <div class="section-header"><h3>Top IP (derniers 7 jours)</h3></div>
    <table>
      <tr><th>IP</th><th>Visites</th><th>Dernière visite</th></tr>
      <?php
      $rows = $db->query('SELECT ip_address, COUNT(*) as cnt, MAX(visited_at) as last FROM ip_logs WHERE visited_at > DATE_SUB(NOW(),INTERVAL 7 DAY) GROUP BY ip_address ORDER BY cnt DESC LIMIT 10')->fetchAll();
      foreach($rows as $r): ?>
      <tr><td><?= htmlspecialchars($r['ip_address']) ?></td><td><?= $r['cnt'] ?></td><td style="color:#64748b;font-size:.8rem"><?= $r['last'] ?></td></tr>
      <?php endforeach; ?>
    </table>
  </div>

  <?php elseif($tab === 'articles'): ?>
  <!-- ARTICLES -->
  <div class="section-card" style="margin-bottom:20px">
    <div class="section-header">
      <h3>Tous les articles</h3>
      <button class="btn btn-primary" onclick="document.getElementById('modal-article').classList.add('open')">+ Nouvel article</button>
    </div>
    <table>
      <tr><th>Icône</th><th>Titre</th><th>Catégorie</th><th>Auteur</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
      <?php
      $arts = $db->query('SELECT * FROM articles ORDER BY created_at DESC')->fetchAll();
      foreach($arts as $a): ?>
      <tr>
        <td><?= $a['icon'] ?></td>
        <td class="truncate" style="max-width:220px;font-weight:600"><?= htmlspecialchars($a['title']) ?></td>
        <td><span class="badge badge-blue"><?= htmlspecialchars($a['category']) ?></span></td>
        <td style="color:#94a3b8"><?= htmlspecialchars($a['author']) ?></td>
        <td>
          <?php if($a['published']): ?>
            <span class="badge badge-green">Publié <?= $a['featured'] ? '⭐' : '' ?></span>
          <?php else: ?>
            <span class="badge badge-amber">Brouillon</span>
          <?php endif; ?>
        </td>
        <td style="color:#64748b;font-size:.78rem"><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
        <td>
          <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="toggle_article">
            <input type="hidden" name="id" value="<?= $a['id'] ?>">
            <input type="hidden" name="published" value="<?= $a['published'] ?>">
            <button class="btn btn-sm" style="background:#0f172a;border:1px solid #334155"><?= $a['published'] ? 'Dépublier' : 'Publier' ?></button>
          </form>
          <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cet article ?')">
            <input type="hidden" name="action" value="delete_article">
            <input type="hidden" name="id" value="<?= $a['id'] ?>">
            <button class="btn btn-sm btn-danger">🗑</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <!-- Modal: Nouvel article -->
  <div class="modal" id="modal-article">
    <div class="modal-box">
      <h3>✏️ Nouvel article</h3>
      <form method="POST">
        <input type="hidden" name="action" value="create_article">
        <div class="form-row">
          <div class="form-group"><label>Titre *</label><input type="text" name="title" required></div>
          <div class="form-group"><label>Icône</label><input type="text" name="icon" value="📄" maxlength="4"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Catégorie</label>
            <select name="category">
              <?php foreach(['Machine Learning','Deep Learning','NLP','Computer Vision','Web Dev','Data Science','General'] as $c): ?>
              <option><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label>Auteur</label><input type="text" name="author" value="Équipe Tan-Tan AI"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Temps de lecture</label><input type="text" name="read_time" value="5 min"></div>
          <div class="form-group" style="display:flex;align-items:center;gap:16px;padding-top:20px">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer"><input type="checkbox" name="published"> Publier</label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer"><input type="checkbox" name="featured"> À la une</label>
          </div>
        </div>
        <div class="form-group"><label>Extrait</label><textarea name="excerpt" rows="2"></textarea></div>
        <div class="form-group"><label>Contenu *</label><textarea name="content" rows="6" required></textarea></div>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px">
          <button type="button" class="btn" style="background:#334155" onclick="document.getElementById('modal-article').classList.remove('open')">Annuler</button>
          <button type="submit" class="btn btn-primary">Créer l'article</button>
        </div>
      </form>
    </div>
  </div>

  <?php elseif($tab === 'members'): ?>
  <!-- MEMBRES -->
  <div class="section-card">
    <div class="section-header"><h3>Membres inscrits (<?= $db->query('SELECT COUNT(*) FROM members')->fetchColumn() ?>)</h3></div>
    <table>
      <tr><th>Nom</th><th>Email</th><th>Niveau</th><th>Ville</th><th>Inscrit le</th><th>Statut</th><th>Action</th></tr>
      <?php
      $members = $db->query('SELECT * FROM members ORDER BY registered_at DESC')->fetchAll();
      $levelLabels = ['debutant'=>'Débutant','intermediaire'=>'Intermédiaire','avance'=>'Avancé','expert'=>'Expert'];
      foreach($members as $m): ?>
      <tr>
        <td style="font-weight:600"><?= htmlspecialchars($m['full_name']) ?></td>
        <td style="color:#94a3b8"><?= htmlspecialchars($m['email']) ?></td>
        <td><span class="badge badge-blue"><?= $levelLabels[$m['level']] ?? $m['level'] ?></span></td>
        <td><?= htmlspecialchars($m['city']) ?></td>
        <td style="color:#64748b;font-size:.78rem"><?= date('d/m/Y', strtotime($m['registered_at'])) ?></td>
        <td><?= $m['active'] ? '<span class="badge badge-green">Actif</span>' : '<span class="badge badge-red">Inactif</span>' ?></td>
        <td>
          <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="toggle_member">
            <input type="hidden" name="id" value="<?= $m['id'] ?>">
            <input type="hidden" name="active" value="<?= $m['active'] ?>">
            <button class="btn btn-sm" style="background:#0f172a;border:1px solid #334155"><?= $m['active'] ? 'Désactiver' : 'Activer' ?></button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <?php elseif($tab === 'messages'): ?>
  <!-- MESSAGES -->
  <div class="section-card">
    <div class="section-header"><h3>Messages de contact</h3></div>
    <table>
      <tr><th>Nom</th><th>Email</th><th>Sujet</th><th>Message</th><th>IP</th><th>Date</th><th>Actions</th></tr>
      <?php
      $msgs = $db->query('SELECT * FROM contact_messages ORDER BY sent_at DESC LIMIT 100')->fetchAll();
      foreach($msgs as $cm): ?>
      <tr style="<?= $cm['read_status'] ? 'opacity:.6' : '' ?>">
        <td style="font-weight:600"><?= htmlspecialchars($cm['name']) ?></td>
        <td style="color:#94a3b8;font-size:.8rem"><?= htmlspecialchars($cm['email']) ?></td>
        <td><?= htmlspecialchars(substr($cm['subject'],0,30)) ?></td>
        <td class="truncate" style="max-width:180px;color:#94a3b8"><?= htmlspecialchars($cm['message']) ?></td>
        <td style="font-size:.78rem;color:#475569"><?= htmlspecialchars($cm['ip_address']) ?></td>
        <td style="font-size:.78rem;color:#64748b"><?= date('d/m H:i', strtotime($cm['sent_at'])) ?></td>
        <td>
          <?php if(!$cm['read_status']): ?>
          <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="mark_read">
            <input type="hidden" name="id" value="<?= $cm['id'] ?>">
            <button class="btn btn-sm" style="background:#0f172a;border:1px solid #334155">✓ Lu</button>
          </form>
          <?php endif; ?>
          <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer ?')">
            <input type="hidden" name="action" value="delete_message">
            <input type="hidden" name="id" value="<?= $cm['id'] ?>">
            <button class="btn btn-sm btn-danger">🗑</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <?php elseif($tab === 'logs'): ?>
  <!-- LOGS IP -->
  <div class="section-card" style="margin-bottom:20px">
    <div class="section-header">
      <h3>Logs de visites (<?= $db->query('SELECT COUNT(*) FROM ip_logs')->fetchColumn() ?> entrées)</h3>
      <form method="POST" style="display:flex;align-items:center;gap:8px">
        <input type="hidden" name="action" value="clear_logs">
        <select name="days" style="width:auto;padding:6px 10px">
          <option value="7">7 jours</option>
          <option value="30">30 jours</option>
          <option value="90">90 jours</option>
        </select>
        <button class="btn btn-sm btn-danger" onclick="return confirm('Vider les logs ?')">🗑 Vider</button>
      </form>
    </div>
    <table>
      <tr><th>IP</th><th>Page</th><th>User-Agent</th><th>Date</th></tr>
      <?php
      $logs = $db->query('SELECT * FROM ip_logs ORDER BY visited_at DESC LIMIT 200')->fetchAll();
      foreach($logs as $l): ?>
      <tr>
        <td><?= htmlspecialchars($l['ip_address']) ?></td>
        <td><?= htmlspecialchars($l['page']) ?></td>
        <td class="truncate" style="max-width:220px;color:#64748b;font-size:.78rem"><?= htmlspecialchars($l['user_agent']) ?></td>
        <td style="font-size:.78rem;color:#64748b"><?= date('d/m H:i:s', strtotime($l['visited_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <?php elseif($tab === 'settings'): ?>
  <!-- PARAMÈTRES -->
  <div class="section-card">
    <div class="section-header"><h3>Informations du site</h3></div>
    <div style="padding:24px">
      <?php
      $settings_rows = $db->query('SELECT setting_key, setting_value FROM site_info ORDER BY setting_key')->fetchAll();
      $settings = array_column($settings_rows, 'setting_value', 'setting_key');
      $labels = ['club_name'=>'Nom du club','club_email'=>'Email','club_phone'=>'Téléphone','club_city'=>'Ville','club_description'=>'Description','members_count'=>'Membres','formations_count'=>'Formations','projects_count'=>'Projets','hackathons_count'=>'Hackathons'];
      ?>
      <form method="POST">
        <input type="hidden" name="action" value="save_settings">
        <div class="form-row">
        <?php $i=0; foreach($labels as $key => $label): $i++;?>
          <div class="form-group">
            <label><?= $label ?></label>
            <input type="text" name="<?= $key ?>" value="<?= htmlspecialchars($settings[$key] ?? '') ?>">
          </div>
          <?php if($i % 2 === 0): ?></div><div class="form-row"><?php endif; ?>
        <?php endforeach; ?>
        </div>
        <div style="text-align:right;margin-top:8px">
          <button type="submit" class="btn btn-primary">💾 Sauvegarder</button>
        </div>
      </form>
    </div>
  </div>

  <?php endif; ?>
</div>
</body>
</html>
