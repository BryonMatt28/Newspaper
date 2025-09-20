<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}

// Handle success/error messages
$message = '';
$messageType = '';
if (isset($_GET['success']) && $_GET['success'] == '1') {
  $message = 'Article created successfully!';
  $messageType = 'success';
} elseif (isset($_GET['error']) && $_GET['error'] == '1') {
  $message = 'There was an error creating your article. Please try again.';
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
      :root {
        --primary-color: #1a365d;
        --secondary-color: #2d3748;
        --accent-color: #3182ce;
        --text-color: #2d3748;
        --light-bg: #f7fafc;
        --border-color: #e2e8f0;
      }

      body {
        font-family: 'Inter', sans-serif;
        line-height: 1.6;
        color: var(--text-color);
        background-color: var(--light-bg);
      }

      .page-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 2rem 0 1rem;
        text-align: center;
      }

      .article-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
        border: 1px solid var(--border-color);
      }
      .article-card:hover { transform: translateY(-5px); box-shadow: 0 8px 30px rgba(0,0,0,0.12); }
      .article-image { width: 100%; height: 200px; object-fit: cover; }
      .article-content { padding: 1.5rem; }

      .status-badge { font-weight: 700; padding: 0.25rem 0.6rem; border-radius: 9999px; font-size: .8rem; }
      .status-pending { background: #fed7d7; color: #9b2c2c; }
      .status-active { background: #c6f6d5; color: #276749; }

      .form-block { background: white; border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container">
      <h1 class="page-title">My Articles</h1>
      
      <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert" style="margin-bottom: 2rem; border-radius: 8px; font-weight: 500;">
          <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
          <?php echo htmlspecialchars($message); ?>
          <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
          </button>
        </div>
      <?php endif; ?>

      <div class="form-block mb-4">
        <h4 style="color: var(--primary-color); margin-bottom: 1rem;"><i class="fas fa-plus-circle"></i> Create New Article</h4>
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <input type="text" class="form-control" name="title" placeholder="Enter a compelling title" required>
          </div>
          <!-- ========================================
               FEATURE 2: STUDENT CATEGORY SELECTION
               ========================================
               This section allows students to ADD A CATEGORY to their article
               when creating a new article. Categories help organize content. -->
          <div class="form-group">
            <label for="category_id" class="form-label">Category</label>
            <!-- Dropdown to select a category for the article -->
            <select class="form-control" name="category_id" id="category_id">
              <!-- Default option - no category selected -->
              <option value="">Select a category (optional)</option>
              <?php 
              // Fetch all available categories from the database
              // This gets categories that were created by admins
              $categories = $categoryObj->getCategories();
              // Loop through each category and create an option
              foreach ($categories as $category): 
              ?>
                <!-- Create option for each category with its ID as value -->
                <option value="<?php echo $category['category_id']; ?>">
                  <?php echo htmlspecialchars($category['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
            <!-- Help text to guide the student -->
            <small class="form-text text-muted">Choose a category to help organize your article</small>
          </div>
          <div class="form-group">
            <input type="file" class="form-control-file" name="article_image" accept="image/*">
            <small class="form-text text-muted">Optional image to enrich your article</small>
          </div>
          <div class="form-group">
            <textarea name="description" class="form-control" rows="6" placeholder="Write your article content..." required></textarea>
          </div>
          <button type="submit" name="insertArticleBtn" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Article</button>
        </form>
      </div>

      <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
      <?php if (empty($articles)) { ?>
        <div class="alert alert-info">You have not created any articles yet.</div>
      <?php } ?>
      <?php foreach ($articles as $article) { ?>
        <article class="article-card articleCard">
          <?php if (!empty($article['image_path'])) { ?>
            <img src="<?php echo htmlspecialchars('../' . $article['image_path']); ?>" alt="Article Image" class="article-image">
          <?php } ?>
          <div class="article-content">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
              <h3 style="margin:0;color:var(--primary-color);font-family:'Playfair Display',serif;font-weight:700;"><?php echo htmlspecialchars($article['title']); ?></h3>
              <?php if ($article['is_active'] == 0) { ?>
                <span class="status-badge status-pending">Pending</span>
              <?php } else { ?>
                <span class="status-badge status-active">Active</span>
              <?php } ?>
            </div>
            <small style="color:#718096;"><i class="fas fa-user"></i> <?php echo htmlspecialchars($article['username']); ?> • <i class="fas fa-clock"></i> <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
            <?php if (!empty($article['category_name'])): ?> • <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?><?php endif; ?></small>
            <p class="mt-3"><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>

            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="btn btn-danger mb-2 deleteArticleBtn" value="Delete">
            </form>

            <div class="updateArticleForm d-none">
              <h5 style="color:var(--primary-color);font-weight:700;">Edit the article</h5>
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="form-group mt-3">
                  <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                </div>
                <!-- ========================================
                     FEATURE 2: STUDENT CATEGORY UPDATE
                     ========================================
                     This section allows students to UPDATE THE CATEGORY of their
                     existing article. They can change from one category to another. -->
                <div class="form-group">
                  <label for="category_id_<?php echo $article['article_id']; ?>" class="form-label">Category</label>
                  <!-- Dropdown to select/change category for the article -->
                  <select class="form-control" name="category_id" id="category_id_<?php echo $article['article_id']; ?>">
                    <!-- Option to remove category (set to no category) -->
                    <option value="">No category</option>
                    <?php 
                    // Fetch all available categories from the database
                    $categories = $categoryObj->getCategories();
                    // Loop through each category and create an option
                    foreach ($categories as $category): 
                    ?>
                      <!-- Create option for each category, marking current category as selected -->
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
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                </div>
                <button type="submit" class="btn btn-primary" name="editArticleBtn">Save Changes</button>
              </form>
            </div>
          </div>
        </article>
      <?php } ?>
    </div>
    <script>
      $('.articleCard').on('dblclick', function (event) {
        var updateArticleForm = $(this).find('.updateArticleForm');
        updateArticleForm.toggleClass('d-none');
      });

      $('.deleteArticleForm').on('submit', function (event) {
        event.preventDefault();
        var formData = {
          article_id: $(this).find('.article_id').val(),
          deleteArticleBtn: 1
        }
        if (confirm("Are you sure you want to delete this article?")) {
          $.ajax({
            type:"POST",
            url: "core/handleForms.php",
            data:formData,
            success: function (data) {
              if (data) {
                location.reload();
              }
              else{
                alert("Deletion failed");
              }
            }
          })
        }
      })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if ($message): ?>
    <script>
      // Show alert for success/error messages
      alert('<?php echo addslashes($message); ?>');
    </script>
    <?php endif; ?>
  </body>
</html>