<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('admin/index.php');
$pageTitle = 'LGU Login';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) $error = 'Invalid session.';
    else {
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        $stmt = db()->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($pass, $u['password_hash'])) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['full_name'],'role'=>$u['role']];
            redirect('admin/index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <div class="container">
    <h1 class="section-title">LGU Dashboard Login</h1>
    <p class="section-sub">Authorized staff only. Residents can use the site without an account.</p>
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form class="form-card" method="post">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-group"><label>Email</label><input type="email" name="email" required value="admin@disasterready.ph"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="Admin@123"></div>
      <button type="submit" class="btn btn-primary">Sign in</button>
    </form>
    <p class="small" style="text-align:center;margin-top:12px;color:var(--gray)">Default demo login: admin@disasterready.ph / Admin@123</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>