<?php
$pageTitle = "Contact Us | Merry City School";
$success=$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=trim($_POST['name']??''); $p=trim($_POST['phone']??''); $m=trim($_POST['message']??'');
  if(!$n||!$p||!$m) $error='Please fill all fields.';
  else { @file_put_contents(__DIR__.'/contact.log', date('c')." | $n | $p | ".str_replace("\n",' ',$m)."\n",FILE_APPEND); $success="Thanks $n, we'll be in touch."; $_POST=[]; }
}
include 'includes/header.php'; ?>

<div class="page-header"><h1>Contact Us</h1><p>We'd love to hear from you</p></div>

<section><div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:40px">
  <div class="form-card">
    <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <form method="post">
      <div class="form-row"><label>Name *</label><input name="name" required></div>
      <div class="form-row"><label>Phone *</label><input name="phone" required></div>
      <div class="form-row"><label>Message *</label><textarea name="message" required></textarea></div>
      <button class="btn btn-primary" style="width:100%">Send Message</button>
    </form>
  </div>
  <div>
    <h2 style="color:var(--primary);font-family:'Merriweather',serif;margin-bottom:16px">Reach Us</h2>
    <p style="margin-bottom:10px">📍 <strong>Address:</strong> Merry City School &amp; Hostel, Varanasi, Uttar Pradesh</p>
    <p style="margin-bottom:10px">📞 <strong>Phone:</strong> <a href="tel:<?= $site['phone'] ?>"><?= $site['phone'] ?></a></p>
    <p style="margin-bottom:10px">✉️ <strong>Email:</strong> info@merrycityschool.in</p>
    <p style="margin-bottom:10px">🕒 <strong>Hours:</strong> Mon–Sat, 8:00 AM – 4:00 PM</p>
    <div style="margin-top:20px;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow)">
      <iframe src="https://www.google.com/maps?q=Varanasi&output=embed" width="100%" height="280" style="border:0" loading="lazy"></iframe>
    </div>
  </div>
</div></section>

<?php include 'includes/footer.php'; ?>
