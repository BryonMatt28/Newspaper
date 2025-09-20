<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}

// Handle success/error messages
$message = '';
$messageType = '';
if (isset($_GET['success']) && $_GET['success'] == '1') {
  $message = 'Article status updated successfully!';
  $messageType = 'success';
} elseif (isset($_GET['error']) && $_GET['error'] == '1') {
  $message = 'There was an error updating the article status.';
  $messageType = 'danger';
}
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      :root { --primary-color:#1a365d; --secondary-color:#2d3748; --accent-color:#3182ce; --text-color:#2d3748; --light-bg:#f7fafc; --border-color:#e2e8f0; }
      body { font-family:'Inter',sans-serif; line-height:1.6; color:var(--text-color); background-color:var(--light-bg); }
      .page-title { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:700; color:var(--primary-color); margin:2rem 0 1rem; text-align:center; }
      .form-block { background:#fff; border:1px solid var(--border-color); border-radius:12px; padding:1.5rem; box-shadow:0 4px 20px rgba(0,0,0,.08); }
      .article-card { background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; transition:.3s; margin-bottom:2rem; border:1px solid var(--border-color); }
      .article-card:hover { transform:translateY(-5px); box-shadow:0 8px 30px rgba(0,0,0,.12); }
      .article-image { width:100%; height:200px; object-fit:cover; }
      .article-content { padding:1.5rem; }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container">
      <h1 class="page-title">Admin Dashboard</h1>
      
      <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
          <?php echo htmlspecialchars($message); ?>
          <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
          </button>
        </div>
      <?php endif; ?>

      <div class="form-block mb-4">
        <h4 style="color: var(--primary-color); margin-bottom: .5rem;"><i class="fas fa-hourglass-half"></i> Pending Articles</h4>
        <?php $allArticles = $articleObj->getArticles(); ?>
        <?php $hasPending = false; foreach ($allArticles as $a) { if ((int)$a['is_active'] === 0) { $hasPending = true; break; } } ?>
        <?php if (!$hasPending) { ?>
          <div class="alert alert-info mb-0">No pending articles.</div>
        <?php } ?>
        <?php foreach ($allArticles as $article) { if ((int)$article['is_active'] !== 0) { continue; } ?>
          <article class="article-card">
            <?php if (!empty($article['image_path'])) { ?>
              <img src="<?php echo htmlspecialchars('../' . $article['image_path']); ?>" class="article-image" alt="Article Image">
            <?php } ?>
            <div class="article-content">
              <h3 style="margin:0;color:var(--primary-color);font-family:'Playfair Display',serif;font-weight:700;"><?php echo htmlspecialchars($article['title']); ?></h3>
              <small style="color:#718096;"><strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
            <?php if (!empty($article['category_name'])): ?> • <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?><?php endif; ?></small>
              <p class="mt-3"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
              <div>
                <form method="POST" action="core/handleForms.php" style="display:inline-block;">
                  <input type="hidden" name="article_id" value="<?php echo (int)$article['article_id']; ?>">
                  <input type="hidden" name="status" value="1">
                  <button type="submit" name="updateArticleVisibility" class="btn btn-success">Accept</button>
                </form>
                <form method="POST" action="core/handleForms.php" style="display:inline-block;" onsubmit="return confirm('Deny (delete) this pending article?');">
                  <input type="hidden" name="article_id" value="<?php echo (int)$article['article_id']; ?>">
                  <button type="submit" name="deleteArticleBtn" class="btn btn-danger">Deny</button>
                </form>
              </div>
            </div>
          </article>
        <?php } ?>
      </div>

      <?php $articles = $articleObj->getActiveArticles(); ?>
      <?php foreach ($articles as $article) { ?>
        <article class="article-card">
          <?php if (!empty($article['image_path'])) { ?>
            <img src="<?php echo htmlspecialchars('../' . $article['image_path']); ?>" class="article-image" alt="Article Image">
          <?php } ?>
          <div class="article-content">
            <h3 style="margin:0;color:var(--primary-color);font-family:'Playfair Display',serif;font-weight:700;"><?php echo htmlspecialchars($article['title']); ?></h3>
            <?php if ($article['is_admin'] == 1) { ?>
              <p><small class="bg-primary text-white p-1">Message From Admin</small></p>
            <?php } ?>
            <small style="color:#718096;"><strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
            <?php if (!empty($article['category_name'])): ?> • <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?><?php endif; ?></small>
            <p class="mt-3"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            <form method="POST" action="core/handleForms.php" onsubmit="return confirm('Delete this article?');">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
              <button type="submit" name="deleteArticleBtn" class="btn btn-danger">Delete</button>
            </form>
          </div>
        </article>
      <?php } ?>
    </div>
  </body>
</html>