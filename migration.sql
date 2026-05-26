-- ============================================================
-- Migration file 
-- Project: Bulakenyo's Admin Dashboard
-- ============================================================

-- admins
-- Referenced in index.php: SELECT id, password_hash FROM admins WHERE username = ?
CREATE TABLE IF NOT EXISTS admins (
    id            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    username      VARCHAR(100)    NOT NULL UNIQUE,
    password_hash VARCHAR(255)    NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- menu
-- Referenced in dashboard-create.php, dashboard-edit.php, dashboard-menu.php
-- bind_param uses 'ssdss' → foodName/foodDesc = string, price = double, foodType/imgFile = string
CREATE TABLE IF NOT EXISTS menu (
    foodId    INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    foodName  VARCHAR(255)      NOT NULL,
    foodDesc  TEXT,
    price     DECIMAL(10, 2)    NOT NULL,
    foodType  VARCHAR(100),
    imgFile   VARCHAR(255),
    PRIMARY KEY (foodId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- reviewsPending
-- Referenced in dashboard-reviews.php and dashboard.php
-- id is treated as string (bind_param 's') so UUID-friendly; kept as VARCHAR
CREATE TABLE IF NOT EXISTS reviewsPending (
    id                VARCHAR(64)     NOT NULL,
    username          VARCHAR(100)    NOT NULL,
    email             VARCHAR(255),
    message           TEXT,
    imgFile           VARCHAR(255),
    reviewSubmitted   DATETIME        DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- reviewsApproved
-- Same structure as reviewsPending; rows are moved here on approval
CREATE TABLE IF NOT EXISTS reviewsApproved (
    id                VARCHAR(64)     NOT NULL,
    username          VARCHAR(100)    NOT NULL,
    email             VARCHAR(255),
    message           TEXT,
    imgFile           VARCHAR(255),
    reviewSubmitted   DATETIME        DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Seed: default admin account
-- Default credentials: username = admin, password = changeme123
-- After first login, update your password with:
--
--   UPDATE admins
--   SET password_hash = '<new_bcrypt_hash>'
--   WHERE username = 'admin';
--
-- Generate a new hash by running in your terminal:
--   python3 -c "import bcrypt; print(bcrypt.hashpw(b'yourpassword', bcrypt.gensalt(12)).decode())"
-- Or using PHP:
--   php -r "echo password_hash('yourpassword', PASSWORD_DEFAULT);"
-- ============================================================
INSERT IGNORE INTO admins (username, password_hash)
VALUES (
    'admin',
    '$2b$12$7vkFGc9Z7KuXAgEdY9JABeRTPfMKC6S3SQ80zSiqPOXkK/7NqcOC2'
);