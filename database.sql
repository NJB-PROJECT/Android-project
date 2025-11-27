-- Users Table (Admin and Regular Users)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
);

-- Apps Table
CREATE TABLE apps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    developer VARCHAR(100) NOT NULL,
    category_id INT,
    icon_url VARCHAR(255) NOT NULL,
    download_link VARCHAR(255) NOT NULL,
    short_description TEXT,
    description TEXT,
    version VARCHAR(20),
    file_size VARCHAR(20),
    total_downloads INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- App Screenshots Table
CREATE TABLE screenshots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    app_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    app_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Admin User (password: admin123)
-- Note: In production, use password_hash() in PHP. This is just a placeholder or needs to be hashed manually.
-- I'll handle the initial admin creation via a setup script or manual insert with hash.
-- INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@example.com', '$2y$10$abcdefg...', 'admin');

-- Insert Default Categories
INSERT INTO categories (name, slug) VALUES
('Games', 'games'),
('Productivity', 'productivity'),
('Social', 'social'),
('Tools', 'tools'),
('Entertainment', 'entertainment');
