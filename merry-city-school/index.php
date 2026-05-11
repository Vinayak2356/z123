<?php $pageTitle="Merry City School & Hostel | Varanasi"; include 'includes/header.php'; ?>

<section class="hero">
  <h1>Merry City School &amp; Hostel</h1>
  <h2>Building Bright Futures with Strong Values</h2>
  <p>Strong academics, safe campus life, caring teachers, hostel support, and activities that help every child grow with confidence.</p>
  <div class="hero-cta">
    <a href="admissions.php" class="btn btn-primary">📝 Apply for Admission</a>
    <a href="live-classes.php" class="btn btn-outline">▶ Live Classes</a>
  </div>
  <p style="font-size:15px">Call us: <a href="tel:<?= $site['phone'] ?>" style="color:#fff;font-weight:600;text-decoration:underline"><?= $site['phone'] ?></a></p>
</section>

<section>
  <div class="container">
    <div class="admissions-block">
      <div>
        <h2 class="section-title" style="text-align:left;margin-bottom:8px">Admissions Open Now</h2>
        <p style="color:var(--ink-soft);margin-bottom:16px">Give your child the right start with quality education and strong values.</p>
        <h3 style="color:var(--primary);margin-bottom:10px">Simple Admission Process:</h3>
        <div class="steps">
          <div class="step"><div class="step-num">1</div><div>Visit the school</div></div>
          <div class="step"><div class="step-num">2</div><div>Fill the admission form</div></div>
          <div class="step"><div class="step-num">3</div><div>Student interaction</div></div>
          <div class="step"><div class="step-num">4</div><div>Admission confirmation</div></div>
        </div>
      </div>
      <div class="qr-card">
        <h3 style="color:var(--primary);margin-bottom:14px">Apply Online</h3>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=<?= urlencode($site['apply_url']) ?>" alt="Admission QR" width="240" height="240">
        <p style="font-size:13px;color:var(--ink-soft);margin-bottom:14px">Scan QR or click below</p>
        <a href="admissions.php" class="btn btn-dark">Apply Now Online</a>
        <p style="margin-top:10px;font-size:13px">📞 <a href="tel:<?= $site['phone'] ?>"><?= $site['phone'] ?></a></p>
      </div>
    </div>
  </div>
</section>

<section class="foundation">
  <div class="container foundation-inner">
    <span class="badge">✨ New Launch</span>
    <h2 class="section-title">IIT-JEE &amp; NEET Foundation</h2>
    <p>Start early preparation with structured coaching support inside school. Expert faculty, study material, regular tests, and daily doubt sessions — all under one roof.</p>
    <div class="foundation-tags">
      <span class="tag">JEE Foundation</span>
      <span class="tag">NEET Foundation</span>
    </div>
    <a href="foundation.php" class="btn btn-primary">Read More →</a>
  </div>
</section>

<div class="trust-strip">
  <div class="container trust-grid">
    <div class="trust-item">Recognized &amp; Trusted School</div>
    <div class="trust-item">Safe &amp; Secure Campus with CCTV</div>
    <div class="trust-item">Experienced &amp; Dedicated Teachers</div>
    <div class="trust-item">Focus on Discipline &amp; Strong Basics</div>
    <div class="trust-item">Personal Attention for Every Student</div>
    <div class="trust-item">Trusted by Parents Since 2005</div>
  </div>
</div>

<section>
  <div class="container">
    <h2 class="section-title">Why Parents Trust Merry City School?</h2>
    <p class="section-sub">Merry City School &amp; Hostel is not just a school — it is a place where children grow with confidence, discipline, and strong values. Since 2005, we have been helping students build strong academics while developing character and life skills.</p>
    <div style="text-align:center"><a href="contact.php" class="btn btn-dark">Visit Our School Today</a></div>
  </div>
</section>

<section style="background:var(--bg-soft)">
  <div class="container">
    <h2 class="section-title">Results That Build Confidence</h2>
    <p class="section-sub">We don't just promise — we deliver real results.</p>
    <div class="stats-grid">
      <div class="stat-card"><div class="stat-value">100%</div><div class="stat-label">CBSE Result</div><div class="stat-sub">Last Academic Year</div></div>
      <div class="stat-card"><div class="stat-value">96%</div><div class="stat-label">Highest Score</div><div class="stat-sub">in Class 12</div></div>
      <div class="stat-card"><div class="stat-value">🏆</div><div class="stat-label">CBSE Cluster Sports</div><div class="stat-sub">Award Winner</div></div>
      <div class="stat-card"><div class="stat-value">✅</div><div class="stat-label">Top Companies</div><div class="stat-sub">Alumni placed</div></div>
    </div>
  </div>
</section>

<section class="toppers-section">
  <div class="container">
    <p style="text-align:center;color:var(--accent-2);font-weight:600;margin-bottom:6px">CBSE Class 10 Board Exam Results 2025-26</p>
    <h2 class="section-title">Congratulations to Our Toppers 🎉</h2>
    <p class="section-sub">Proudly Celebrating Academic Excellence</p>
    <div class="toppers-grid">
      <?php
      $toppers = [
        ['Anjali Patel','95.6','🥇 School Topper','A'],
        ['RG Saumya','93.2','🥈 2nd Rank','R'],
        ['Parakh Yaduvansh','92.4','🥉 3rd Rank','P'],
        ['Priya Sonkar','91.0','4th Rank','P'],
        ['Jay Singh','90.0','5th Rank','J'],
        ['Naumit Singh','88.8','6th Rank','N'],
        ['Utkarsh Singh','83.6','7th Rank','U'],
        ['Muskan Tripathi','83.4','8th Rank','M'],
      ];
      foreach($toppers as $t): ?>
        <div class="topper-card">
          <div class="topper-avatar"><?= $t[3] ?></div>
          <div class="topper-name"><?= $t[0] ?></div>
          <div class="topper-score"><?= $t[1] ?>%</div>
          <div class="topper-rank"><?= $t[2] ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="scholarship-banner">
      🌟 Special Scholarship Offer: <strong>50% OFF</strong> on admission for all students with 90% &amp; above (validated by CBSE Topper list)! · Admission Open for 2026-27 Session!
    </div>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="section-title">Why Parents Choose Merry City School</h2>
    <div class="reasons-grid">
      <div class="reason-card"><h3>Safe &amp; Secure</h3><p>CCTV monitored campus and trained staff ensure a safe learning environment.</p></div>
      <div class="reason-card"><h3>Experienced Teachers</h3><p>Dedicated educators with personal attention to each student.</p></div>
      <div class="reason-card"><h3>Strong Discipline</h3><p>Building character through values, discipline and respect.</p></div>
      <div class="reason-card"><h3>Overall Development</h3><p>Sports, arts, and co-curricular activities for holistic growth.</p></div>
      <div class="reason-card"><h3>Hostel Facility</h3><p>Supportive hostel life with caring wardens and homely meals.</p></div>
      <div class="reason-card"><h3>Modern Facilities</h3><p>Smart classrooms, labs, library, and play area for every child.</p></div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <h2>Admissions Open Now!</h2>
    <p>Scan QR or click button to apply</p>
    <div class="qr-card">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?= urlencode($site['apply_url']) ?>" alt="Apply QR" width="220" height="220">
    </div>
    <div style="margin-top:24px"><a href="admissions.php" class="btn btn-dark">Apply Now</a></div>
    <p style="margin-top:14px;font-weight:600">Limited seats available — Apply today!</p>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
