<?php
require __DIR__ . '/db.php';

// Login: username "admin", password from the ADMIN_PASSWORD variable
// Login: username "admin", password from the ADMIN_PASSWORD variable
$password = trim((string) getenv('ADMIN_PASSWORD'));
$user  = $_SERVER['PHP_AUTH_USER'] ?? '';
$typed = $_SERVER['PHP_AUTH_PW'] ?? '';

if ($password === '' || $user !== 'admin' || !hash_equals($password, $typed)) {
    header('WWW-Authenticate: Basic realm="Admin"');
    http_response_code(401);
    echo 'Password set in Render: ' . ($password !== '' ? 'yes' : 'NO') . '<br>';
    echo 'Username correct: ' . ($user === 'admin' ? 'yes' : 'no') . '<br>';
    echo 'Password correct: ' . ($password !== '' && hash_equals($password, $typed) ? 'yes' : 'no');
    exit;
}

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$q = is_string($_GET['q'] ?? '') ? trim($_GET['q'] ?? '') : '';
$stmt = db()->prepare('SELECT * FROM registrations
    WHERE LOWER(name) LIKE LOWER(?) OR LOWER(email) LIKE LOWER(?)
       OR phone LIKE ? OR LOWER(course) LIKE LOWER(?)
    ORDER BY id DESC');
$stmt->execute(array_fill(0, 4, "%$q%"));
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submitted registrations</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .container { max-width: 1100px; }
    .search { display: flex; gap: 10px; margin-bottom: 16px; }
    .search button { flex: none; padding: 10px 20px; }
    .scroll { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: top; }
    th { background: #f5f6ff; color: #4a3f9f; white-space: nowrap; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Submitted registrations</h1>
    <form class="search" method="get">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search name, email, phone or course">
      <button type="submit">Search</button>
    </form>
    <p><?= count($rows) ?> found</p>
    <div class="scroll">
      <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Date of birth</th>
            <th>Gender</th><th>Course</th><th>Address</th><th>Submitted on</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td>REG<?= str_pad($r['id'], 5, '0', STR_PAD_LEFT) ?></td>
          <td><?= e($r['name']) ?></td>
          <td><?= e($r['email']) ?></td>
          <td><?= e($r['phone']) ?></td>
          <td><?= e($r['dob']) ?></td>
          <td><?= e($r['gender']) ?></td>
          <td><?= e($r['course']) ?></td>
          <td><?= nl2br(e($r['address'])) ?></td>
          <td><?= e($r['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</body>
</html>