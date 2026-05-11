<?php
$pageTitle = "Admissions | Merry City School & Hostel";
$success = $error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??'');
  $email=trim($_POST['email']??''); $class=trim($_POST['class']??'');
  $msg=trim($_POST['message']??'');
  if(!$name||!$phone||!$class){ $error='Please fill name, phone, and class.'; }
  elseif(!preg_match('/^[0-9]{10}$/',$phone)){ $error='Enter a valid 10-digit phone number.'; }
  else{
    $line = date('Y-m-d H:i:s')." | $name | $phone | $email | $class | ".str_replace(["\n","\r"],' ',$msg)."\n";
    @file_put_contents(__DIR__.'/admissions.log', $line, FILE_APPEND);
    $success = "Thank you, $name! We have received your enquiry and will call you on $phone shortly.";
    $_POST=[];
  }
}
include 'includes/header.php'; ?>

<div class="page-header">
  <h1>Admissions</h1>
  <p>Open for 2026-27 Academic Session</p>
</div>

<section>
  <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start">
    <div>
      <h2 class="section-title" style="text-align:left">Admission Enquiry Form</h2>
      <p style="color:var(--ink-soft);margin-bottom:24px">Fill the form below and our admissions team will reach out shortly.</p>
      <div class="form-card">
        <?php if($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
          <div class="form-row"><label>Student / Parent Name *</label><input name="name" required value="<?= htmlspecialchars($_POST['name']??'') ?>"></div>
          <div class="form-row"><label>Phone Number *</label><input name="phone" required pattern="[0-9]{10}" value="<?= htmlspecialchars($_POST['phone']??'') ?>"></div>
          <div class="form-row"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($_POST['email']??'') ?>"></div>
          <div class="form-row"><label>Class for Admission *</label>
            <select name="class" required>
              <option value="">— Select Class —</option>
              <?php foreach(['Nursery','LKG','UKG','1','2','3','4','5','6','7','8','9','10','11','12'] as $c): ?>
                <option <?= ($_POST['class']??'')===$c?'selected':'' ?>>Class <?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-row"><label>Message</label><textarea name="message"><?= htmlspecialchars($_POST['message']??'') ?></textarea></div>
          <button type="submit" class="btn btn-primary" style="width:100%">Submit Enquiry</button>
        </form>
      </div>
    </div>
    <div>
      <div class="qr-card">
        <h3 style="color:var(--primary);margin-bottom:12px">Quick Apply via Google Form</h3>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=<?= urlencode($site['apply_url']) ?>" alt="QR" width="260" height="260">
        <a href="<?= $site['apply_url'] ?>" target="_blank" class="btn btn-dark" style="margin-top:14px">Open Google Form</a>
      </div>
      <div style="margin-top:24px;background:var(--card);padding:24px;border-radius:var(--radius);box-shadow:var(--shadow)">
        <h3 style="color:var(--primary);margin-bottom:12px">Admission Process</h3>
        <ol style="padding-left:18px;line-height:2;color:var(--ink-soft)">
          <li>Visit the school</li>
          <li>Fill the admission form</li>
          <li>Student interaction</li>
          <li>Admission confirmation</li>
        </ol>
        <p style="margin-top:14px">📞 Call: <a href="tel:<?= $site['phone'] ?>"><?= $site['phone'] ?></a></p>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
