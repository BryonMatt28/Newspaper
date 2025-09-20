CREATE TABLE school_publication_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    article_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(500) NULL,
    author_id INT NOT NULL,
    category_id INT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

-- Tracks notifications to users (e.g., deletions, requests, approvals)
CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message VARCHAR(1000) NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
);

-- Tracks edit requests from writers to article owners
CREATE TABLE edit_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    requester_id INT NOT NULL,
    owner_id INT NOT NULL,
    message VARCHAR(1000) NULL,
    status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(article_id) ON DELETE CASCADE,
    FOREIGN KEY (requester_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (owner_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
);

-- Grants shared edit access when a request is accepted
CREATE TABLE article_shared_access (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT NOT NULL,
    granted_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_article_user (article_id, user_id),
    FOREIGN KEY (article_id) REFERENCES articles(article_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES school_publication_users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (granted_by) REFERENCES school_publication_users(user_id) ON DELETE CASCADE
);

-- Insert default categories
INSERT INTO categories (name, description) VALUES 
('News Reports', 'Current events and news coverage'),
('Editorials', 'Opinion pieces from the editorial board'),
('Opinion', 'Personal opinions and viewpoints'),
('Sports', 'Sports news and coverage'),
('Entertainment', 'Entertainment news and reviews'),
('Technology', 'Technology news and updates'),
('Education', 'Educational content and school news'),
('Lifestyle', 'Lifestyle and culture articles');

-- Migration queries for existing databases
-- These ALTER statements handle cases where the database already exists
-- but is missing the categories table or category_id column

-- ========================================
-- FEATURE 1 & 2: CATEGORIES TABLE
-- ========================================
-- This table stores article categories that admins can create and students can use
-- Categories help organize articles (e.g., News Reports, Editorials, Opinion, etc.)
-- Admins can ADD categories, students can SELECT categories for their articles
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,  -- Unique identifier for each category
    name VARCHAR(100) NOT NULL UNIQUE,           -- Category name (e.g., "News Reports", "Editorials")
    description TEXT NULL,                       -- Optional description of the category
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- When the category was created
);

-- ========================================
-- FEATURE 2: ARTICLES TABLE MODIFICATION
-- ========================================
-- Add category_id column to articles table to link articles with categories
-- This allows students to assign categories to their articles
-- NULL means the article has no category assigned
ALTER TABLE articles ADD COLUMN IF NOT EXISTS category_id INT NULL AFTER author_id;

-- ========================================
-- FEATURE 2: FOREIGN KEY CONSTRAINT
-- ========================================
-- Create foreign key relationship between articles and categories
-- This ensures data integrity - articles can only reference existing categories
-- ON DELETE SET NULL means if a category is deleted, articles become uncategorized
SET @constraint_exists = (
    SELECT COUNT(*) 
    FROM information_schema.KEY_COLUMN_USAGE 
    WHERE TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'articles' 
    AND CONSTRAINT_NAME = 'fk_articles_category'
);

SET @sql = IF(@constraint_exists = 0, 
    'ALTER TABLE articles ADD CONSTRAINT fk_articles_category FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL',
    'SELECT "Foreign key constraint already exists" as message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ========================================
-- FEATURE 1: DEFAULT CATEGORIES
-- ========================================
-- Insert default categories that admins can use immediately
-- These are common categories for school newspapers
-- Students can select from these categories when creating articles
INSERT IGNORE INTO categories (name, description) VALUES
('News Reports', 'Current events and news coverage'),
('Editorials', 'Opinion pieces from the editorial board'),
('Opinion', 'Personal opinions and viewpoints'),
('Sports', 'Sports news and coverage'),
('Entertainment', 'Entertainment news and reviews'),
('Technology', 'Technology news and updates'),
('Education', 'Educational content and school news'),
('Lifestyle', 'Lifestyle and culture articles');