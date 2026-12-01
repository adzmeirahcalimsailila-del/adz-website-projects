-- TABLE 1: Users (para sa login — Mini Project only)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'viewer') DEFAULT 'viewer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- TABLE 2: Folders (Mini Project — Case Study 1, 2, etc.)
CREATE TABLE folders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    folder_name VARCHAR(255) NOT NULL UNIQUE,
    live_link VARCHAR(500),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- TABLE 3: Files (lahat ng files — Mini Project, Quizzes, Assignment)
CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section ENUM('mini_project', 'quizzes', 'assignment') NOT NULL,
    folder_id INT DEFAULT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    file_extension VARCHAR(10),
    file_size INT,
    description TEXT,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (folder_id) REFERENCES folders(id) ON DELETE CASCADE
);

-- ============================================
-- INITIAL ADMIN ACCOUNT
-- Username: adzmeirah
-- Password: 
-- ============================================
INSERT INTO users (username, password_hash, role) VALUES (
    'adzmeirah',
    'PLACEHOLDER_HASH',
    'admin'
);

-- ============================================
-- SAMPLE FOLDERS (optional)
-- ============================================
INSERT INTO folders (folder_name, live_link) VALUES
('Case Study 1', ''),
('Case Study 2', ''),
('Case Study 3', ''),
('Case Study 4', ''),
('Case Study 5', '');