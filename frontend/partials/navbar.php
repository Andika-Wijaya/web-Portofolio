<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar" id="sidebar">
    <h2 class="logo">A</h2>

    <ul>
        <li><a href="index.php" class="<?= ($current == 'index.php') ? 'active' : '' ?>">🏠 <span class="text">Home</span></a></li>
        <li><a href="about.php" class="<?= ($current == 'about.php') ? 'active' : '' ?>">👤 <span class="text">About</span></a></li>
        <li><a href="portfolio.php" class="<?= ($current == 'portfolio.php') ? 'active' : '' ?>">💼 <span class="text">Portfolio</span></a></li>
        <li><a href="experience.php" class="<?= ($current == 'experience.php') ? 'active' : '' ?>">📈 <span class="text">Experience</span></a></li>
        <li><a href="contact.php" class="<?= ($current == 'contact.php') ? 'active' : '' ?>">📞 <span class="text">Contact</span></a></li>
    </ul>
</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("collapsed");
}
</script>