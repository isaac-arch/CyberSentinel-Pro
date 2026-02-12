CREATE DATABASE cybersentinel;
USE cybersentinel;

CREATE TABLE incidents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    severity ENUM('Low','Medium','High','Critical'),
    source_ip VARCHAR(50),
    country VARCHAR(100),
    risk_score INT,
    status ENUM('Open','Investigating','Resolved') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE blacklist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(50),
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);