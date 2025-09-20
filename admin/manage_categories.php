<?php
require_once 'classloader.php';

if (!$userObj->isLoggedIn() || !$userObj->isAdmin()) {
    header("Location: login.php");
    exit;
}

$categories = $categoryObj->getCategoriesWithArticleCount();
$message = '';
$status = '';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $status = $_SESSION['status'];
    unset($_SESSION['message']);
    unset($_SESSION['status']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - School Newspaper Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary-color:#1a365d; --secondary-color:#2d3748; --accent-color:#3182ce; --text-color:#2d3748; --light-bg:#f7fafc; --border-color:#e2e8f0; }
        body { font-family:'Inter',sans-serif; line-height:1.6; color:var(--text-color); background-color:var(--light-bg); }
        .page-title { font-family:'Playfair Display',serif; font-size:2.5rem; font-weight:700; color:var(--primary-color); margin:2rem 0 1rem; text-align:center; }
        .form-block { background:#fff; border:1px solid var(--border-color); border-radius:12px; padding:1.5rem; box-shadow:0 4px 20px rgba(0,0,0,.08); }
        .article-card { background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; transition:.3s; margin-bottom:2rem; border:1px solid var(--border-color); }
        .article-card:hover { transform:translateY(-5px); box-shadow:0 8px 30px rgba(0,0,0,.12); }
        .btn-primary { background:var(--accent-color); border:none; color:white; padding:0.8rem 2rem; border-radius:25px; font-weight:600; transition:all 0.3s ease; }
        .btn-primary:hover { background:#2c5aa0; transform:translateY(-2px); }
        .btn-outline-primary { border:2px solid var(--accent-color); color:var(--accent-color); background:transparent; padding:0.5rem 1.5rem; border-radius:25px; transition:all 0.3s ease; }
        .btn-outline-primary:hover { background:var(--accent-color); color:white; }
        .btn-outline-danger { border:2px solid #e53e3e; color:#e53e3e; background:transparent; padding:0.5rem 1.5rem; border-radius:25px; transition:all 0.3s ease; }
        .btn-outline-danger:hover { background:#e53e3e; color:white; }
        .btn-outline-secondary { border:2px solid #718096; color:#718096; background:transparent; padding:0.5rem 1.5rem; border-radius:25px; transition:all 0.3s ease; }
        .form-control { border:2px solid var(--border-color); border-radius:8px; padding:0.8rem 1rem; font-size:1rem; transition:all 0.3s ease; }
        .form-control:focus { border-color:var(--accent-color); box-shadow:0 0 0 0.2rem rgba(49, 130, 206, 0.25); }
        .badge { border-radius:20px; padding:0.5rem 1rem; font-weight:500; }
        .badge.bg-info { background-color:var(--accent-color) !important; }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h1 class="page-title">Manage Categories</h1>
        
        <div class="form-block mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 style="color: var(--primary-color); margin-bottom: 0;"><i class="fas fa-tags"></i> Category Management</h4>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addCategoryModal">
                    <i class="fas fa-plus"></i> Add New Category
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $status == '200' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-block">
            <div class="table-responsive">
                <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Articles Count</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($categories)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No categories found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($categories as $category): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($category['category_id']); ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                                </td>
                                                <td><?php echo htmlspecialchars($category['description'] ?? 'No description'); ?></td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo $category['article_count']; ?></span>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                                            onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <?php if ($category['article_count'] == 0): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="deleteCategory(<?php echo $category['category_id']; ?>, '<?php echo htmlspecialchars($category['name']); ?>')">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete category with articles">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="core/handleForms.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Category</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="category_name" name="category_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="category_description" class="form-label">Description</label>
                            <textarea class="form-control" id="category_description" name="category_description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="addCategoryBtn" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="core/handleForms.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Category</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_category_id" name="category_id">
                        <div class="mb-3">
                            <label for="edit_category_name" class="form-label">Category Name *</label>
                            <input type="text" class="form-control" id="edit_category_name" name="category_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_category_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_category_description" name="category_description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="editCategoryBtn" class="btn btn-primary">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Category Modal -->
    <div class="modal fade" id="deleteCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="core/handleForms.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Category</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="delete_category_id" name="category_id">
                        <p>Are you sure you want to delete the category "<span id="delete_category_name"></span>"?</p>
                        <p class="text-danger"><strong>This action cannot be undone.</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="deleteCategoryBtn" class="btn btn-danger">Delete Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editCategory(category) {
            document.getElementById('edit_category_id').value = category.category_id;
            document.getElementById('edit_category_name').value = category.name;
            document.getElementById('edit_category_description').value = category.description || '';
            
            $('#editCategoryModal').modal('show');
        }

        function deleteCategory(categoryId, categoryName) {
            document.getElementById('delete_category_id').value = categoryId;
            document.getElementById('delete_category_name').textContent = categoryName;
            
            $('#deleteCategoryModal').modal('show');
        }
    </script>
</body>
</html>
