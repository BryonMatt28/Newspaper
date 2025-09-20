<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../login.php");
}

if (isset($_POST['insertAdminArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
	$image_path = null;
	if (!empty($_FILES['article_image']['name'])) {
		$uploadDir = dirname(__DIR__) . '/uploads';
		if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
		$safeName = uniqid('', true) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','_', $_FILES['article_image']['name']);
		$targetPath = $uploadDir . '/' . $safeName;
		if (move_uploaded_file($_FILES['article_image']['tmp_name'], $targetPath)) {
			$image_path = 'admin/uploads/' . $safeName;
		}
	}
	if ($articleObj->createArticle($title, $description, $author_id, $image_path, $category_id)) {
		header("Location: ../index.php");
	} else {
		if ($image_path) {
			@unlink(dirname(__DIR__) . '/' . basename($image_path));
		}
	}

}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
	$image_path = null;
	if (!empty($_FILES['article_image']['name'])) {
		$uploadDir = dirname(__DIR__) . '/uploads';
		if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
		$safeName = uniqid('', true) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','_', $_FILES['article_image']['name']);
		$targetPath = $uploadDir . '/' . $safeName;
		if (move_uploaded_file($_FILES['article_image']['tmp_name'], $targetPath)) {
			$image_path = 'admin/uploads/' . $safeName;
		}
	}
	if ($articleObj->updateArticle($article_id, $title, $description, $image_path, $category_id)) {
		header("Location: ../articles_submitted.php");
	} else {
		if ($image_path) {
			@unlink(dirname(__DIR__) . '/' . basename($image_path));
		}
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = (int)$_POST['article_id'];
	$article = $articleObj->getArticleById($article_id);
	$result = $articleObj->deleteArticle($article_id);
	if ($result && $article) {
		$note = "Your article '" . $article['title'] . "' (ID #" . $article_id . ") was deleted by an admin.";
		$articleObj->createNotification((int)$article['author_id'], $note);
		// Delete associated image file if it exists
		if (!empty($article['image_path'])) {
			$fullPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . $article['image_path'];
			if (file_exists($fullPath)) { @unlink($fullPath); }
		}
	}
	header("Location: ../index.php");
	exit;
}

if (isset($_POST['updateArticleVisibility'])) {
	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	$result = $articleObj->updateArticleVisibility($article_id,$status);
	if ($result) {
		header("Location: ../index.php?success=1");
	} else {
		header("Location: ../index.php?error=1");
	}
	exit;
}

// ========================================
// FEATURE 1: ADMIN CATEGORY MANAGEMENT
// ========================================
// This section handles the admin's ability to ADD NEW CATEGORIES to the system
// Categories help organize articles (e.g., News Reports, Editorials, Opinion, etc.)

// Handle form submission for adding a new category
if (isset($_POST['addCategoryBtn'])) {
	// Sanitize input data to prevent XSS attacks
	$name = htmlspecialchars(trim($_POST['category_name']));
	$description = htmlspecialchars(trim($_POST['category_description']));

	// Validate that category name is not empty
	if (!empty($name)) {
		// Check if a category with this name already exists to prevent duplicates
		if (!$categoryObj->categoryNameExists($name)) {
			// Attempt to create the new category in the database
			if ($categoryObj->createCategory($name, $description)) {
				// Success: Set success message for display on the page
				$_SESSION['message'] = "Category '$name' created successfully!";
				$_SESSION['status'] = '200';
			} else {
				// Database error: Set error message
				$_SESSION['message'] = "An error occurred while creating the category.";
				$_SESSION['status'] = '400';
			}
		} else {
			// Duplicate name: Set error message
			$_SESSION['message'] = "A category with the name '$name' already exists.";
			$_SESSION['status'] = '400';
		}
	} else {
		// Empty name: Set error message
		$_SESSION['message'] = "Category name is required.";
		$_SESSION['status'] = '400';
	}
	// Redirect back to the category management page to show the result
	header("Location: ../manage_categories.php");
	exit;
}

// Handle form submission for editing an existing category
if (isset($_POST['editCategoryBtn'])) {
	// Get the category ID from the form
	$category_id = (int)$_POST['category_id'];
	// Sanitize input data to prevent XSS attacks
	$name = htmlspecialchars(trim($_POST['category_name']));
	$description = htmlspecialchars(trim($_POST['category_description']));

	// Validate that category name is not empty
	if (!empty($name)) {
		// Check if a category with this name already exists (excluding current category)
		if (!$categoryObj->categoryNameExists($name, $category_id)) {
			// Attempt to update the category in the database
			if ($categoryObj->updateCategory($category_id, $name, $description)) {
				// Success: Set success message for display on the page
				$_SESSION['message'] = "Category updated successfully!";
				$_SESSION['status'] = '200';
			} else {
				// Database error: Set error message
				$_SESSION['message'] = "An error occurred while updating the category.";
				$_SESSION['status'] = '400';
			}
		} else {
			// Duplicate name: Set error message
			$_SESSION['message'] = "A category with the name '$name' already exists.";
			$_SESSION['status'] = '400';
		}
	} else {
		// Empty name: Set error message
		$_SESSION['message'] = "Category name is required.";
		$_SESSION['status'] = '400';
	}
	// Redirect back to the category management page to show the result
	header("Location: ../manage_categories.php");
	exit;
}

// Handle form submission for deleting a category
if (isset($_POST['deleteCategoryBtn'])) {
	// Get the category ID from the form and cast to integer for security
	$category_id = (int)$_POST['category_id'];
	// Attempt to delete the category from the database
	if ($categoryObj->deleteCategory($category_id)) {
		// Success: Set success message for display on the page
		$_SESSION['message'] = "Category deleted successfully!";
		$_SESSION['status'] = '200';
	} else {
		// Database error: Set error message
		$_SESSION['message'] = "An error occurred while deleting the category.";
		$_SESSION['status'] = '400';
	}
	// Redirect back to the category management page to show the result
	header("Location: ../manage_categories.php");
	exit;
}

// If no form was submitted, redirect back to admin index
header("Location: ../index.php");
exit;