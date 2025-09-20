<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>The School Gazette - Latest News & Updates</title>
    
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: #ffffff;
        }
        
        /* Header Styles */
        .main-header {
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
        
        .logo-section {
            display: flex;
            align-items: center;
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            margin-right: 2rem;
        }
        
        .logo:hover {
            color: #e2e8f0;
            text-decoration: none;
        }
        
        .tagline {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 0.2rem;
        }
        
        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 500;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: var(--primary-color);
            border-color: white;
        }
        
        /* Navigation */
        .main-nav {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 0;
        }
        
        .nav-container {
            display: flex;
            justify-content: center;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-links li {
            margin: 0 2rem;
        }
        
        .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            font-weight: 500;
            padding: 1rem 0;
            display: block;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover {
            color: var(--accent-color);
            border-bottom-color: var(--accent-color);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(26, 54, 93, 0.8), rgba(45, 55, 72, 0.8)), 
                        url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 4rem 0;
            text-align: center;
        }
        
        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .hero-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-primary {
            background: var(--accent-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #2c5aa0;
            transform: translateY(-2px);
        }
        
        /* Main Content */
        .main-content {
            padding: 3rem 0;
        }
        
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2rem;
            text-align: center;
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
        
        .read-more {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .read-more:hover {
            color: #2c5aa0;
            text-decoration: none;
        }
        
        /* Admin Badge */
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
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #718096;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Footer */
        .footer {
            background: var(--primary-color);
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
        }
        
        .footer-content {
            text-align: center;
        }
        
        .footer p {
            margin: 0;
            opacity: 0.8;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                flex-direction: column;
                width: 100%;
            }
            
            .nav-links li {
                margin: 0;
                text-align: center;
            }
            
            .hero-actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <a href="#" class="logo">
                        <i class="fas fa-newspaper"></i> The School Gazette
                    </a>
                    <div class="tagline">Your Voice, Your News, Your School</div>
                </div>
                <div class="header-actions">
                    <a href="writer/login.php" class="btn-outline-light">
                        <i class="fas fa-sign-in-alt"></i> Writer Login
                    </a>
                    <a href="admin/login.php" class="btn-outline-light">
                        <i class="fas fa-cog"></i> Admin Login
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <div class="nav-container">
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#news">Latest News</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1>Stay Informed, Stay Connected</h1>
                <p>Discover the latest news, events, and stories from our school community</p>
                <div class="hero-actions">
                    <a href="writer/register.php" class="btn btn-primary">
                        <i class="fas fa-pen-fancy"></i> Become a Writer
                    </a>
                    <a href="#news" class="btn btn-outline-light">
                        <i class="fas fa-arrow-down"></i> Read Latest News
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2 class="section-title" id="news">Latest Articles</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <?php $articles = $articleObj->getActiveArticles(); ?>
                    <?php if (empty($articles)): ?>
                        <div class="empty-state">
                            <i class="fas fa-newspaper"></i>
                            <h3>No articles yet!</h3>
                            <p>Be the first to share a story with our school community.</p>
                            <a href="writer/register.php" class="btn btn-primary mt-3">
                                <i class="fas fa-pen-fancy"></i> Start Writing
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($articles as $article): ?>
                            <article class="article-card">
                                <?php if (!empty($article['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($article['image_path']); ?>" 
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
                                        <?php if (!empty($article['category_name'])): ?>
                                            <span class="category">
                                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($article['category_name']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h3 class="article-title">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </h3>
                                    
                                    <p class="article-excerpt">
                                        <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                                    </p>
                                    
                                    <a href="article.php?id=<?php echo (int)$article['article_id']; ?>" class="read-more">
                                        Read Full Article <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="article-card">
                        <div class="article-content">
                            <h4 style="color: var(--primary-color); margin-bottom: 1rem;">
                                <i class="fas fa-users"></i> Join Our Team
                            </h4>
                            <p>Want to contribute to our school newspaper? Join our team of writers and share your stories with the community.</p>
                            <a href="writer/register.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-pen-fancy"></i> Become a Writer
                            </a>
                        </div>
                    </div>
                    
                    <div class="article-card">
                        <div class="article-content">
                            <h4 style="color: var(--primary-color); margin-bottom: 1rem;">
                                <i class="fas fa-bullhorn"></i> Submit News
                            </h4>
                            <p>Have a story to share? Submit your articles and help keep our school community informed.</p>
                            <a href="writer/login.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-upload"></i> Submit Article
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content"></div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>