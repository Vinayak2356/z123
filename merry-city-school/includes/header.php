<?php
$current = basename($_SERVER['PHP_SELF'], '.php');
$site = [
  'name' => 'Merry City School & Hostel',
  'location' => 'Varanasi',
  'phone' => '9765773798',
  'apply_url' => 'https://forms.gle/jC5E3ydeB7QHJQhPA'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? $site['name']) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc ?? 'Merry City School & Hostel, Varanasi - Building Bright Futures with Strong Values since 2005.') ?>">
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
</head>
<body>
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-left">
      <a href="#main">Skip to Main Content</a> | <a href="#">Screen Reader Access</a>
    </div>
    <div class="topbar-right">
      <a href="login.php">Login</a>
      <button class="ts-btn" data-size="up">A+</button>
      <button class="ts-btn" data-size="reset">A</button>
      <button class="ts-btn" data-size="down">A−</button>
      <button id="darkToggle" class="ts-btn">🌙 Dark</button>
    </div>
  </div>
</div>

<header class="navbar">
  <div class="container nav-inner">
    <a class="brand" href="index.php">
      <div class="brand-logo">M</div>
      <div>
        <div class="brand-title"><?= $site['name'] ?></div>
        <div class="brand-sub"><?= $site['location'] ?></div>
      </div>
    </a>
    <button class="hamburger" id="hamburger" aria-label="Menu">☰</button>
    <nav class="nav-links" id="navLinks">
      <?php
      $links = [
        'index'=>'Home','about'=>'About','academics'=>'Academics','foundation'=>'JEE/NEET',
        'leadership'=>'Leadership','admissions'=>'Admissions','facilities'=>'Facilities',
        'gallery'=>'Gallery','live-classes'=>'Live Classes','careers'=>'Careers','contact'=>'Contact'
      ];
      foreach($links as $slug=>$label):
        $active = ($current===$slug) ? 'active' : '';
      ?>
        <a class="<?= $active ?>" href="<?= $slug ?>.php"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main id="main">
