<style>
  :root { --primary-color:#1a365d; --secondary-color:#2d3748; --accent-color:#3182ce; --text-color:#2d3748; --border-color:#e2e8f0; }
  .admin-header { background:linear-gradient(135deg,var(--primary-color) 0%, var(--secondary-color) 100%); color:#fff; padding:1rem 0; box-shadow:0 2px 10px rgba(0,0,0,.1); }
  .admin-header .header-content { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
  .admin-header .logo { font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:700; color:#fff; text-decoration:none; }
  .admin-header .btn-outline-light { border:2px solid rgba(255,255,255,.3); color:#fff; padding:.4rem 1rem; border-radius:20px; text-decoration:none; transition:.3s; font-weight:500; font-size:.9rem; }
  .admin-header .btn-outline-light:hover { background:#fff; color:var(--primary-color); }
  .admin-nav { background:#fff; border-bottom:1px solid var(--border-color); padding:.5rem 0; }
  .admin-nav .nav-links { display:flex; list-style:none; gap:2rem; margin:0; padding:0; }
  .admin-nav .nav-links a { color:var(--text-color); text-decoration:none; font-weight:500; padding:.5rem 0; border-bottom:2px solid transparent; transition:.3s; }
  .admin-nav .nav-links a:hover, .admin-nav .nav-links a.active { color:var(--accent-color); border-bottom-color:var(--accent-color); }
</style>

<header class="admin-header">
  <div class="container">
    <div class="header-content">
      <a href="../index.php" class="logo"><i class="fas fa-newspaper"></i> The School Gazette</a>
      <a href="core/handleForms.php?logoutUserBtn=1" class="btn-outline-light"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
</header>
<nav class="admin-nav">
  <div class="container">
    <ul class="nav-links">
      <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='index.php'?'active':''; ?>">Dashboard</a></li>
      <li><a href="articles_from_students.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='articles_from_students.php'?'active':''; ?>">Pending Articles</a></li>
      <li><a href="articles_submitted.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='articles_submitted.php'?'active':''; ?>">All Articles</a></li>
      <li><a href="manage_categories.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='manage_categories.php'?'active':''; ?>">Categories</a></li>
    </ul>
  </div>
</nav>

