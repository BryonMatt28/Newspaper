<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Writer Dashboard - The School Gazette</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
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
        
        /* Header */
        .writer-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .welcome-text {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: var(--primary-color);
            border-color: white;
        }
        
        /* Navigation */
        .writer-nav {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 0.5rem 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 2rem;
        }
        
        .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 0;
            border-bottom: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            color: var(--accent-color);
            border-bottom-color: var(--accent-color);
        }
        
        /* Main Content */
        .main-content {
            padding: 2rem 0;
        }
        
        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        /* Article Form */
        .article-form {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid var(--border-color);
        }
        
        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(49, 130, 206, 0.25);
        }
        
        .btn-primary {
            background: var(--accent-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #2c5aa0;
            transform: translateY(-2px);
        }
        
        /* Article Cards */
        .article-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }
        
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .article-content {
            padding: 1.5rem;
        }
        
        .article-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #718096;
        }
        
        .article-meta .author {
            font-weight: 600;
            color: var(--accent-color);
        }
        
        .article-meta .date {
            color: #a0aec0;
        }
        
        .article-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        
        .article-excerpt {
            color: #4a5568;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .admin-badge {
            background: linear-gradient(45deg, #e53e3e, #fc8181);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .btn-secondary {
            background: #718096;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #4a5568;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="writer-header">
        <div class="container">
            <div class="header-content">
                <a href="../index.php" class="logo">
                    <i class="fas fa-newspaper"></i> The School Gazette
                </a>
                <div class="user-info">
                    <?php $unread = isset($_SESSION['user_id']) ? $articleObj->getUnreadNotificationCount($_SESSION['user_id']) : 0; ?>
                    <div class="dropdown">
                        <a href="#" class="btn-outline-light dropdown-toggle" id="notifDropdownTop" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bell"></i> <?php if ($unread > 0) { ?><span class="badge badge-light" style="color:var(--primary-color); margin-left:4px;"><?php echo $unread; ?></span><?php } ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifDropdownTop" style="min-width:320px; max-height: 360px; overflow:auto;">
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
                    <div class="welcome-text">
                        Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    </div>
                    <a href="core/handleForms.php?logoutUserBtn=1" class="btn-outline-light">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="writer-nav">
        <div class="container">
            <ul class="nav-links">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="articles_submitted.php">My Articles</a></li>
                <li><a href="articles_submitted.php?shared=1">Shared Articles</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">Writer Dashboard</h1>
            
            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="alert alert-info" style="border-radius: 12px; border: 1px solid var(--border-color); background: white; color: var(--text-color); box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-pen-fancy" style="font-size: 1.5rem; margin-right: 1rem; color: var(--accent-color);"></i>
                            <div>
                                <h5 style="margin: 0; font-weight: 600; font-family: 'Inter', sans-serif; color: var(--primary-color);">Ready to share your story?</h5>
                                <p style="margin: 0.5rem 0 0 0; color: var(--text-color); font-size: 0.95rem;">Create new articles and manage your submissions on the <a href="articles_submitted.php" style="color: var(--accent-color); text-decoration: none; font-weight: 600; transition: all 0.3s ease; border-bottom: 2px solid transparent;" onmouseover="this.style.borderBottomColor='var(--accent-color)'" onmouseout="this.style.borderBottomColor='transparent'">My Articles</a> page.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Edit Requests for Me -->
            <?php if ($userObj->isLoggedIn()) { ?>
            <h2 class="page-title">Pending Edit Requests</h2>
            <?php $requests = $articleObj->getPendingEditRequestsForOwner($_SESSION['user_id']); ?>
            <?php if (!empty($requests)) { ?>
                <div class="row">
                    <?php foreach ($requests as $req): ?>
                    <div class="col-md-6 mb-4">
                        <div class="article-card">
                            <div class="article-content">
                                <h5 style="margin:0;color:var(--primary-color);font-weight:700;">Request to edit: <?php echo htmlspecialchars($req['title']); ?></h5>
                                <small style="color:#718096;">From: <?php echo htmlspecialchars($req['requester_username']); ?> • <?php echo date('M j, Y', strtotime($req['created_at'])); ?></small>
                                <?php if (!empty($req['message'])) { ?><p class="mt-2"><?php echo nl2br(htmlspecialchars($req['message'])); ?></p><?php } ?>
                                <div class="mt-2">
                                    <button class="btn btn-primary btn-sm" onclick="respondEditRequest(<?php echo (int)$req['request_id']; ?>, true)">Accept</button>
                                    <button class="btn btn-secondary btn-sm" onclick="respondEditRequest(<?php echo (int)$req['request_id']; ?>, false)">Reject</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php } else { ?>
                <div class="text-center" style="padding: 1rem; color: #718096;">No pending requests.</div>
            <?php } ?>
            <?php } ?>

            <!-- Latest Articles -->
            <h2 class="page-title">Latest Articles</h2>
            
            <?php $articles = $articleObj->getActiveArticles(); ?>
            <?php if (empty($articles)): ?>
                <div class="text-center" style="padding: 3rem; color: #718096;">
                    <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <h3>No articles yet!</h3>
                    <p>Be the first to share a story with our school community.</p>
                    <a href="articles_submitted.php" class="btn btn-primary mt-3" style="background: var(--accent-color); border: none; color: white; padding: 0.8rem 2rem; border-radius: 25px; font-weight: 600; transition: all 0.3s ease; text-decoration: none; display: inline-block;" onmouseover="this.style.background='#2c5aa0'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='var(--accent-color)'; this.style.transform='translateY(0)'">
                        <i class="fas fa-pen-fancy"></i> Create Your First Article
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($articles as $article): ?>
                        <div class="col-md-6 mb-4">
                            <article class="article-card">
                                <?php if (!empty($article['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars('../' . $article['image_path']); ?>" 
                                         alt="Article Image" class="article-image">
                                <?php endif; ?>
                                
                                <div class="article-content">
                                    <?php if ($article['is_admin'] == 1): ?>
                                        <span class="admin-badge">
                                            <i class="fas fa-crown"></i> Official Announcement
                                        </span>
                                    <?php endif; ?>
                                    
                                    <div class="article-meta">
                                        <span class="author">
                                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($article['username']); ?>
                                        </span>
                                        <span class="date">
                                            <i class="fas fa-clock"></i> <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                        </span>
                                    </div>
                                    
                                    <h3 class="article-title">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </h3>
                                    
                                    <p class="article-excerpt">
                                        <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                                    </p>
                                    <a href="../article.php?id=<?php echo (int)$article['article_id']; ?>" class="read-more">
                                        Read Full Article <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <?php if ($article['author_id'] != $_SESSION['user_id'] && !$articleObj->userHasEditAccess((int)$article['article_id'], (int)$_SESSION['user_id'])): ?>
                                        <div class="text-right">
                                            <button class="btn btn-secondary" onclick="requestEdit(<?php echo $article['article_id']; ?>)">
                                                <i class="fas fa-handshake"></i> Request Edit Access
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Edit Request Modal -->
    <div class="modal fade" id="editRequestModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Edit Access</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editRequestForm">
                        <input type="hidden" id="requestArticleId" name="article_id">
                        <div class="form-group">
                            <label for="requestMessage">Why do you want to edit this article?</label>
                            <textarea class="form-control" id="requestMessage" name="message" rows="4" 
                                      placeholder="Explain why you'd like to edit this article..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitEditRequest()">Send Request</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function requestEdit(articleId) {
            document.getElementById('requestArticleId').value = articleId;
            $('#editRequestModal').modal('show');
        }
        
        function submitEditRequest() {
            const articleId = document.getElementById('requestArticleId').value;
            const message = document.getElementById('requestMessage').value;
            
            if (!message.trim()) {
                alert('Please provide a reason for your edit request.');
                return;
            }
            
            // Submit the request
            fetch('core/handleForms.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `requestEditBtn=1&article_id=${articleId}&message=${encodeURIComponent(message)}`
            })
            .then(response => response.text())
            .then(data => {
                $('#editRequestModal').modal('hide');
                alert('Edit request sent successfully!');
                location.reload();
            })
            .catch(error => {
                alert('Error sending request. Please try again.');
            });
        }

        function respondEditRequest(requestId, accept) {
            const body = accept ?
                `acceptEditRequestBtn=1&request_id=${requestId}` :
                `rejectEditRequestBtn=1&request_id=${requestId}`;
            fetch('core/handleForms.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body
            })
            .then(r => r.text())
            .then(() => { location.reload(); })
            .catch(() => alert('Action failed.'));
        }
    </script>
</body>
</html>