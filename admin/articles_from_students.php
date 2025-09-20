<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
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
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      :root { --primary-color:#1a365d; --secondary-color:#2d3748; --accent-color:#3182ce; --text-color:#2d3748; --light-bg:#f7fafc; --border-color:#e2e8f0; }
      body { font-family:'Inter',sans-serif; line-height:1.6; color:var(--text-color); background-color:var(--light-bg); }
      .page-title { font-family:'Playfair Display',serif; font-size:2.2rem; font-weight:700; color:var(--primary-color); margin:1.5rem 0; text-align:center; }
      .article-card { background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; transition:.3s; margin-bottom:1.5rem; border:1px solid var(--border-color); }
      .article-card:hover { transform:translateY(-3px); box-shadow:0 8px 30px rgba(0,0,0,.12); }
      .article-image { width:100%; height:200px; object-fit:cover; }
      .article-content { padding:1.25rem; }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container">
      <h1 class="page-title">Pending Articles</h1>
      <?php $articles = $articleObj->getArticles(); ?>
      <?php $hasPending = false; foreach ($articles as $a) { if ((int)$a['is_active'] === 0) { $hasPending = true; break; } } ?>
      <?php if (!$hasPending) { ?><div class="alert alert-info">No pending articles.</div><?php } ?>
      <?php foreach ($articles as $article) { if ((int)$article['is_active'] !== 0) { continue; } ?>
        <article class="article-card">
          <?php if (!empty($article['image_path'])) { ?>
            <img src="<?php echo htmlspecialchars('../' . $article['image_path']); ?>" class="article-image" alt="Article Image">
          <?php } ?>
          <div class="article-content">
            <h3 style="margin:0;color:var(--primary-color);font-family:'Playfair Display',serif;font-weight:700;"><?php echo htmlspecialchars($article['title']); ?></h3>
            <small style="color:#718096;"><strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('M j, Y', strtotime($article['created_at'])); ?></small>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>