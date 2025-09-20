<style>
  :root {
    --primary-color: #1a365d;
    --secondary-color: #2d3748;
    --accent-color: #3182ce;
    --text-color: #2d3748;
    --border-color: #e2e8f0;
  }
  .writer-header { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: #fff; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
  .writer-header .header-content { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
  .writer-header .logo { font-family:'Playfair Display', serif; font-size:1.8rem; font-weight:700; color:#fff; text-decoration:none; }
  .writer-header .user-info { display:flex; align-items:center; gap:1rem; }
  .writer-header .btn-outline-light { border:2px solid rgba(255,255,255,0.3); color:#fff; padding:0.4rem 1rem; border-radius:20px; text-decoration:none; transition:.3s; font-weight:500; font-size:.9rem; }
  .writer-header .btn-outline-light:hover { background:#fff; color:var(--primary-color); }
  .writer-nav { background:#fff; border-bottom:1px solid var(--border-color); padding:.5rem 0; }
  .writer-nav .nav-links { display:flex; list-style:none; gap:2rem; margin:0; padding:0; }
  .writer-nav .nav-links a { color:var(--text-color); text-decoration:none; font-weight:500; padding:.5rem 0; border-bottom:2px solid transparent; transition:.3s; }
  .writer-nav .nav-links a:hover, .writer-nav .nav-links a.active { color:var(--accent-color); border-bottom-color:var(--accent-color); }
</style>

<header class="writer-header">
  <div class="container">
    <div class="header-content">
      <a href="../index.php" class="logo"><i class="fas fa-newspaper"></i> The School Gazette</a>
      <div class="user-info">
        <?php $unread = isset($_SESSION['user_id']) ? $articleObj->getUnreadNotificationCount($_SESSION['user_id']) : 0; ?>
        <div class="dropdown">
          <a href="#" class="btn-outline-light dropdown-toggle" id="notifDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-bell"></i> <?php if ($unread > 0) { ?><span class="badge badge-light" style="color:var(--primary-color); margin-left:4px;"><?php echo $unread; ?></span><?php } ?>
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifDropdown" style="min-width:320px; max-height: 360px; overflow:auto;">
            <h6 class="dropdown-header">Notifications</h6>
            <?php $notifs = isset($_SESSION['user_id']) ? $articleObj->getRecentNotifications($_SESSION['user_id'], 20) : []; ?>
            <?php if (empty($notifs)) { ?>
              <span class="dropdown-item-text" style="color:#718096;">No notifications</span>
            <?php } else { foreach ($notifs as $n) { ?>
              <div class="dropdown-item-text" style="white-space:normal;">
                <div><?php echo htmlspecialchars($n['message']); ?></div>
                <small style="color:#718096;"><?php echo date('M j, Y g:i a', strtotime($n['created_at'])); ?> <?php if (!$n['is_read']) { ?><span class="badge badge-primary">New</span><?php } ?></small>
              </div>
              <div class="dropdown-divider"></div>
            <?php } } ?>
            <?php if (!empty($notifs)) { ?>
            <form method="POST" action="core/handleForms.php" class="px-3 pb-2">
              <button type="submit" name="markAllRead" class="btn btn-sm btn-outline-secondary btn-block">Mark all as read</button>
            </form>
            <?php } ?>
          </div>
        </div>
        <div class="welcome-text">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></div>
        <a href="core/handleForms.php?logoutUserBtn=1" class="btn-outline-light"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
  </div>
</header>
<nav class="writer-nav">
  <div class="container">
    <ul class="nav-links">
      <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='index.php'?'active':''; ?>">Dashboard</a></li>
      <li><a href="articles_submitted.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='articles_submitted.php'?'active':''; ?>">My Articles</a></li>
      <li><a href="shared_articles.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='shared_articles.php'?'active':''; ?>">Shared Articles</a></li>
    </ul>
  </div>
</nav>