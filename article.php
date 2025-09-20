<?php require_once 'writer/classloader.php'; ?>
<?php 
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  $article = $id ? $articleObj->getActiveArticles($id) : null;
  if (!$article) {
    http_response_code(404);
  }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?php echo $article ? htmlspecialchars($article['title']) . ' - The School Gazette' : 'Article Not Found'; ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root { --primary-color:#1a365d; --secondary-color:#2d3748; --accent-color:#3182ce; --text-color:#2d3748; --light-bg:#f7fafc; --border-color:#e2e8f0; }
    body { font-family:'Inter',sans-serif; line-height:1.6; color:var(--text-color); background:#fff; }
    .page-title { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:700; color:var(--primary-color); margin:2rem 0 1rem; text-align:center; }
    .article-card { background:#fff; border:1px solid var(--border-color); border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; }
    .article-image { width:100%; height:360px; object-fit:cover; }
    .article-content { padding:1.5rem; }
  </style>
</head>
<body>
  <div class="container">
    <?php if (!$article) { ?>
      <h1 class="page-title">Article Not Found</h1>
      <div class="alert alert-warning">This article does not exist or is no longer available.</div>
    <?php } else { ?>
      <h1 class="page-title"><?php echo htmlspecialchars($article['title']); ?></h1>
      <div class="article-card">
        <?php if (!empty($article['image_path'])) { ?>
          <img src="<?php echo htmlspecialchars($article['image_path']); ?>" class="article-image" alt="Article Image">
        <?php } ?>
        <div class="article-content">
          <small style="color:#718096;"><i class="fas fa-user"></i> <?php echo htmlspecialchars($article['username']); ?> • <i class="fas fa-clock"></i> <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
          <?php if (!empty($article['category_name'])): ?> • <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?><?php endif; ?></small>
          <div class="mt-3"><?php echo nl2br(htmlspecialchars($article['content'])); ?></div>
        </div>
      </div>
      <div class="mt-4 text-center">
        <a href="index.php#news" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back to Latest</a>
      </div>
    <?php } ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


