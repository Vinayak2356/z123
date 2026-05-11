<?php
session_start();
$pageTitle="Login | Merry City School";
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=trim($_POST['username']??''); $p=$_POST['password']??'';
  // Demo credentials
  if($u==='demo' && $p==='demo123'){ $_SESSION['user']=$u; header('Location: index.php'); exit; }
  $error='Invalid username or password. (Try demo / demo123)';
}
include 'includes/header.php'; ?>

<div class="page-header"><h1>Login</h1><p>Parent &amp; Student Portal</p></div>

<section><div class="container">
  <div class="form-card">
    <?php if($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="form-row"><label>Username</label><input name="username" required></div>
      <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
      <button class="btn btn-primary" style="width:100%">Login</button>
    </form>
    <p style="margin-top:14px;font-size:13px;color:var(--ink-soft);text-align:center">Demo: <code>demo</code> / <code>demo123</code></p>
  </div>
</div></section>

<?php include 'includes/footer.php'; ?>
