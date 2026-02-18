-- ============================================
-- LIBRARY MANAGEMENT SYSTEM - MySQL Workbench
-- ============================================

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Users Table
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    username VARCHAR(191) NOT NULL UNIQUE,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(191) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    avatar VARCHAR(191) NULL,
    preferences JSON NULL COMMENT 'User reading preferences/genres',
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Library Items Table (Books, Articles, Papers, etc.)
CREATE TABLE library_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(191) NOT NULL,
    author VARCHAR(191) NOT NULL,
    isbn VARCHAR(50) NULL,
    type ENUM('book','article','paper','magazine','journal','ebook') DEFAULT 'book',
    genre VARCHAR(100) NULL,
    description TEXT NULL,
    cover_image VARCHAR(191) NULL,
    publisher VARCHAR(191) NULL,
    published_year YEAR NULL,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    language VARCHAR(50) DEFAULT 'English',
    pages INT NULL,
    tags JSON NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Reading Progress Table
CREATE TABLE reading_progress (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    library_item_id BIGINT UNSIGNED NOT NULL,
    status ENUM('reading','completed','wishlist','dropped') DEFAULT 'reading',
    progress_percent INT DEFAULT 0,
    current_page INT DEFAULT 0,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    rating TINYINT NULL COMMENT '1-5 stars',
    review TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (library_item_id) REFERENCES library_items(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_item (user_id, library_item_id)
);

-- Book Requests Table
CREATE TABLE book_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(191) NOT NULL,
    author VARCHAR(191) NULL,
    type ENUM('book','article','paper','magazine','journal','ebook') DEFAULT 'book',
    reason TEXT NULL,
    status ENUM('pending','approved','rejected','fulfilled') DEFAULT 'pending',
    admin_note TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Notifications Table
CREATE TABLE notifications (
    id CHAR(36) PRIMARY KEY,
    type VARCHAR(191) NOT NULL,
    notifiable_type VARCHAR(191) NOT NULL,
    notifiable_id BIGINT UNSIGNED NOT NULL,
    data TEXT NOT NULL,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_notifiable (notifiable_type, notifiable_id)
);

-- Email Broadcasts Table (Admin sends emails to users)
CREATE TABLE email_broadcasts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id BIGINT UNSIGNED NOT NULL,
    subject VARCHAR(191) NOT NULL,
    message TEXT NOT NULL,
    recipients ENUM('all','specific') DEFAULT 'all',
    recipient_ids JSON NULL,
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Borrow Records Table
CREATE TABLE borrow_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    library_item_id BIGINT UNSIGNED NOT NULL,
    borrowed_at TIMESTAMP NULL,
    due_date TIMESTAMP NULL,
    returned_at TIMESTAMP NULL,
    status ENUM('borrowed','returned','overdue') DEFAULT 'borrowed',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (library_item_id) REFERENCES library_items(id) ON DELETE CASCADE
);

-- Sample Admin User (password: admin123)
INSERT INTO users (name, username, email, password, role, created_at, updated_at) VALUES
('Admin User', 'admin', 'admin@library.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW());

-- Sample Library Items
INSERT INTO library_items (title, author, type, genre, description, total_copies, available_copies, published_year, pages, created_at, updated_at) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 'book', 'Fiction', 'A story of the fabulously wealthy Jay Gatsby.', 5, 5, 1925, 180, NOW(), NOW()),
('To Kill a Mockingbird', 'Harper Lee', 'book', 'Fiction', 'A classic of modern American literature.', 3, 3, 1960, 281, NOW(), NOW()),
('1984', 'George Orwell', 'book', 'Dystopian', 'A dystopian social science fiction novel.', 4, 4, 1949, 328, NOW(), NOW()),
('A Brief History of Time', 'Stephen Hawking', 'book', 'Science', 'From the Big Bang to Black Holes.', 2, 2, 1988, 212, NOW(), NOW()),
('Nature Climate Change', 'Various Authors', 'journal', 'Science', 'Peer-reviewed scientific journal.', 1, 1, 2023, 50, NOW(), NOW()),
('Machine Learning Basics', 'Andrew Ng', 'paper', 'Technology', 'Introduction to ML concepts.', 1, 1, 2022, 30, NOW(), NOW()),
('The Alchemist', 'Paulo Coelho', 'book', 'Fiction', 'A philosophical novel about a young shepherd.', 6, 6, 1988, 208, NOW(), NOW()),
('Sapiens', 'Yuval Noah Harari', 'book', 'History', 'A brief history of humankind.', 3, 3, 2011, 443, NOW(), NOW());
