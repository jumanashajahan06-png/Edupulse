-- EduPulse Database Schema (InfinityFree Compatible)

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    course VARCHAR(100),
    year TINYINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ATTENDANCE TABLE (fixed: removed generated column)
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    total_classes INT NOT NULL,
    attended INT NOT NULL,
    percentage DECIMAL(5,2), -- calculate in PHP instead
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- STUDY DATA TABLE
CREATE TABLE IF NOT EXISTS study_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    study_date DATE NOT NULL,
    hours_studied DECIMAL(4,2) NOT NULL,
    notes TEXT,
    burnout_status ENUM('Normal','Moderate','High Stress') DEFAULT 'Normal',
    logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SAMPLE USER
INSERT INTO users (full_name, email, password, course, year)
VALUES (
    'Demo Student',
    'demo@edupulse.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Computer Science',
    2
);