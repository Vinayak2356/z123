</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <h4><?= $site['name'] ?></h4>
      <p>Building Bright Futures with Strong Values since 2005. Safe campus, hostel facility, and dedicated teachers.</p>
    </div>
    <div>
      <h4>Quick Links</h4>
      <ul>
        <li><a href="about.php">About</a></li>
        <li><a href="admissions.php">Admissions</a></li>
        <li><a href="academics.php">Academics</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <p>📞 <a href="tel:<?= $site['phone'] ?>"><?= $site['phone'] ?></a></p>
      <p>📍 Varanasi, Uttar Pradesh</p>
      <p>✉️ info@merrycityschool.in</p>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">© <?= date('Y') ?> <?= $site['name'] ?>. All rights reserved.</div>
  </div>
</footer>
<script src="js/main.js"></script>
</body>
</html>
