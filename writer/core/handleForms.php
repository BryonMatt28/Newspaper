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
	header("Location: ../index.php");
}

// ========================================
// FEATURE 2: STUDENT ARTICLE CREATION WITH CATEGORY
// ========================================
// This section handles when a student submits a new article with a category
if (isset($_POST['insertArticleBtn'])) {
	// Get form data
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	// Handle category selection - convert to integer if provided, null if empty
	// This allows students to add a category to their article
	$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
	
	// Check if user is logged in
	if (!isset($_SESSION['user_id'])) {
		header("Location: ../login.php?error=session_expired");
		exit;
	}
	$image_path = null;
	if (!empty($_FILES['article_image']['name'])) {
		$uploadDir = dirname(__DIR__) . '/uploads';
		if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
		$safeName = uniqid('', true) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','_', $_FILES['article_image']['name']);
		$targetPath = $uploadDir . '/' . $safeName;
		if (move_uploaded_file($_FILES['article_image']['tmp_name'], $targetPath)) {
			$image_path = 'writer/uploads/' . $safeName;
		}
	}
	// Create the article with the provided data
	$result = $articleObj->createArticle($title, $description, $author_id, $image_path, $category_id);
	
	if ($result) {
		// Success: redirect to articles page with success message
		header("Location: ../articles_submitted.php?success=1");
		exit;
	} else {
		// Failure: cleanup uploaded file and redirect with error message
		if ($image_path) {
			@unlink(dirname(__DIR__) . '/' . basename($image_path));
		}
		header("Location: ../articles_submitted.php?error=1");
		exit;
	}
}

// ========================================
// FEATURE 2: STUDENT ARTICLE UPDATE WITH CATEGORY CHANGE
// ========================================
// This section handles when a student updates their article and changes the category
if (isset($_POST['editArticleBtn'])) {
	// Get form data
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	// Handle category update - convert to integer if provided, null if empty
	// This allows students to update/change the category of their article
	$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
	// Permission check: owner or shared access only
	if (!$articleObj->userHasEditAccess($article_id, $_SESSION['user_id'])) {
		header("Location: ../articles_submitted.php");
		exit;
	}
	$image_path = null;
	if (!empty($_FILES['article_image']['name'])) {
		$uploadDir = dirname(__DIR__) . '/uploads';
		if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
		$safeName = uniqid('', true) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','_', $_FILES['article_image']['name']);
		$targetPath = $uploadDir . '/' . $safeName;
		if (move_uploaded_file($_FILES['article_image']['tmp_name'], $targetPath)) {
			$image_path = 'writer/uploads/' . $safeName;
		}
	}
	if ($articleObj->updateArticle($article_id, $title, $description, $image_path, $category_id)) {
		// Redirect back to referring page (could be shared_articles or my articles)
		$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../articles_submitted.php';
		header("Location: $ref");
	} else {
		if ($image_path) {
			@unlink(dirname(__DIR__) . '/' . basename($image_path));
		}
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	echo $articleObj->deleteArticle($article_id);
}

// Mark all notifications as read
if (isset($_POST['markAllRead'])) {
	if ($userObj->isLoggedIn()) {
		$articleObj->markAllNotificationsRead($_SESSION['user_id']);
	}
	header('Location: ' . $_SERVER['HTTP_REFERER']);
	exit;
}

// Submit edit request for an article
if (isset($_POST['requestEditBtn'])) {
	$article_id = (int)$_POST['article_id'];
	$message = isset($_POST['message']) ? trim($_POST['message']) : '';
	$requester_id = $_SESSION['user_id'];
	$article = $articleObj->getArticleById($article_id);
	if ($article) {
		$owner_id = (int)$article['author_id'];
		$articleObj->createEditRequest($article_id, $requester_id, $owner_id, $message);
		$note = "You have a new edit request for article #" . $article_id . " from user #" . $requester_id;
		$articleObj->createNotification($owner_id, $note);
		echo 1; exit;
	}
	echo 0; exit;
}

// Accept an edit request
if (isset($_POST['acceptEditRequestBtn'])) {
	$request_id = (int)$_POST['request_id'];
	// fetch request
	$req = $articleObj->getEditRequestById($request_id);
	if ($req && (int)$req['owner_id'] === (int)$_SESSION['user_id']) {
		$articleObj->setEditRequestStatus($request_id, 'accepted');
		$articleObj->grantSharedAccess((int)$req['article_id'], (int)$req['requester_id'], (int)$req['owner_id']);
		$note = "Your edit request for article #" . $req['article_id'] . " was accepted.";
		$articleObj->createNotification((int)$req['requester_id'], $note);
		echo 1; exit;
	}
	echo 0; exit;
}

// Reject an edit request
if (isset($_POST['rejectEditRequestBtn'])) {
	$request_id = (int)$_POST['request_id'];
	$req = $articleObj->getEditRequestById($request_id);
	if ($req && (int)$req['owner_id'] === (int)$_SESSION['user_id']) {
		$articleObj->setEditRequestStatus($request_id, 'rejected');
		$note = "Your edit request for article #" . $req['article_id'] . " was rejected.";
		$articleObj->createNotification((int)$req['requester_id'], $note);
		echo 1; exit;
	}
	echo 0; exit;
}

// If no form was submitted, redirect back to articles page
header("Location: ../articles_submitted.php");
exit;