-- Tan-Tan AI Club — Base de données OVH MySQL
-- Exécuter ce script dans phpMyAdmin ou via MySQL CLI

CREATE TABLE IF NOT EXISTS articles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  content TEXT NOT NULL,
  excerpt VARCHAR(500),
  author VARCHAR(100) DEFAULT 'Équipe Tan-Tan AI',
  category VARCHAR(50) DEFAULT 'General',
  icon VARCHAR(10) DEFAULT '📄',
  published TINYINT(1) DEFAULT 0,
  featured TINYINT(1) DEFAULT 0,
  read_time VARCHAR(20) DEFAULT '5 min',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  city VARCHAR(100) DEFAULT 'Tan-Tan',
  level ENUM('debutant','intermediaire','avance','expert') DEFAULT 'debutant',
  interests TEXT,
  active TINYINT(1) DEFAULT 1,
  email_verified TINYINT(1) DEFAULT 0,
  registered_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(191) NOT NULL,
  subject VARCHAR(255),
  message TEXT NOT NULL,
  ip_address VARCHAR(45),
  read_status TINYINT(1) DEFAULT 0,
  sent_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ip_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(45) NOT NULL,
  page VARCHAR(255),
  user_agent VARCHAR(512),
  referer VARCHAR(512),
  country VARCHAR(100),
  visited_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip (ip_address),
  INDEX idx_visited (visited_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_info (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données initiales
INSERT IGNORE INTO site_info (setting_key, setting_value) VALUES
  ('club_name', 'Tan-Tan AI Club'),
  ('club_email', 'contact@tantanaiclub.ma'),
  ('club_phone', '+212 6XX XXX XXX'),
  ('club_city', 'Tan-Tan, Guelmim-Oued Noun'),
  ('club_description', 'Incubateur IA pour jeunes informaticiens du sud du Maroc'),
  ('members_count', '150'),
  ('formations_count', '12'),
  ('projects_count', '8'),
  ('hackathons_count', '3');

INSERT IGNORE INTO articles (title, slug, content, excerpt, author, category, icon, published, featured, read_time)
VALUES (
  'Introduction au Machine Learning avec Python',
  'intro-ml-python',
  'Le Machine Learning est un domaine fascinant de l\'intelligence artificielle...',
  'Découvrez les bases du Machine Learning avec Python et scikit-learn, par les membres du Tan-Tan AI Club.',
  'Équipe Tan-Tan AI',
  'Machine Learning',
  '🤖',
  1, 1, '8 min'
);
