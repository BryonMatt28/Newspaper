<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) { header("Location: login.php"); }
if ($userObj->isAdmin()) { header("Location: ../admin/index.php"); }
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Shared Articles - The School Gazette</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
      :root { --primary-color:#1a365d; --secondary-color:#2d3748; --accent-color:#3182ce; --text-color:#2d3748; --light-bg:#f7fafc; --border-color:#e2e8f0; }
      body { font-family:'Inter',sans-serif; line-height:1.6; color:var(--text-color); background:var(--light-bg); }
      .page-title { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:700; color:var(--primary-color); margin:2rem 0 1rem; text-align:center; }
      .article-card { background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; transition:.3s; margin-bottom:2rem; border:1px solid var(--border-color); }
      .article-card:hover { transform:translateY(-5px); box-shadow:0 8px 30px rgba(0,0,0,.12); }
      .article-image { width:100%; height:200px; object-fit:cover; }
      .article-content { padding:1.5rem; }
      .owner { color:#718096; }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container">
      <h1 class="page-title">Shared Articles</h1>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <?php $articles = $articleObj->getSharedArticlesForUser($_SESSION['user_id']); ?>
          <?php if (empty($articles)) { ?>
            <div class="alert alert-info">No shared articles yet.</div>
          <?php } ?>
          <?php foreach ($articles as $article) { ?>
            <article class="article-card">
              <?php if (!empty($article['image_path'])) { ?>
                <img src="<?php echo htmlspecialchars('../' . $article['image_path']); ?>" class="article-image" alt="Article Image">
              <?php } ?>
              <div class="article-content">
                <h3 style="margin:0;color:var(--primary-color);font-family:'Playfair Display',serif;font-weight:700;">
                  <?php echo htmlspecialchars($article['title']); ?>
                </h3>
                <small class="owner"><i class="fas fa-user"></i> Owner: <?php echo htmlspecialchars($article['username']); ?> • <i class="fas fa-clock"></i> <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                <?php if (!empty($article['category_name'])): ?> • <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?><?php endif; ?></small>
                <p class="mt-3"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
                <div class="mt-2">
                  <button class="btn btn-primary btn-sm" onclick="toggleEditForm(<?php echo (int)$article['article_id']; ?>)">Edit</button>
                </div>
                <div id="editForm-<?php echo (int)$article['article_id']; ?>" style="display:none;" class="mt-3">
                  <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                      <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                    </div>
                    <div class="form-group">
                      <label for="category_id_<?php echo (int)$article['article_id']; ?>" class="form-label">Category</label>
                      <select class="form-control" name="category_id" id="category_id_<?php echo (int)$article['article_id']; ?>">
                        <option value="">No category</option>
                        <?php 
                        $categories = $categoryObj->getCategories();
                        foreach ($categories as $category): 
                        ?>
                          <option value="<?php echo $category['category_id']; ?>" 
                                  <?php echo ($article['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <input type="file" class="form-control-file" name="article_image" accept="image/*">
                    </div>
                    <div class="form-group">
                      <textarea name="description" class="form-control" rows="6"><?php echo htmlspecialchars($article['content']); ?></textarea>
                      <input type="hidden" name="article_id" value="<?php echo (int)$article['article_id']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" name="editArticleBtn">Save Changes</button>
                  </form>
                </div>
              </div>
            </article>
          <?php } ?>
        </div>
      </div>
    </div>
  <script>
    function toggleEditForm(id){
      var el = document.getElementById('editForm-' + id);
      el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
  </script>
  </body>
  </html>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


