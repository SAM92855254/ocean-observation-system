-- 海洋生物觀察紀錄管理系統：v1 升級到 v2
-- 只有「已經匯入舊版 database.sql、而且想保留原有紀錄」時才需要執行。
-- 全新安裝請直接匯入 database.sql，不要再執行本檔。
-- 本檔只執行一次；若欄位已存在，MySQL 會顯示錯誤，代表已升級過。

USE ocean_db;

ALTER TABLE users
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'viewer' AFTER display_name;

UPDATE users SET role = 'admin' WHERE username = 'admin';

INSERT INTO users (username, password_hash, display_name, role) VALUES
('viewer', '$2y$12$FOFBJiRIex4.Fv9O5MZ6LuLywSvG.zvZ9t2K4Jh8.fNDULhsYT5uS', '一般檢視者', 'viewer')
ON DUPLICATE KEY UPDATE
    password_hash = VALUES(password_hash),
    display_name = VALUES(display_name),
    role = VALUES(role);

ALTER TABLE observations
    ADD COLUMN sea_area VARCHAR(50) NOT NULL DEFAULT '其他' AFTER category,
    ADD COLUMN latitude DECIMAL(10,7) NULL AFTER location,
    ADD COLUMN longitude DECIMAL(10,7) NULL AFTER latitude,
    ADD INDEX idx_sea_area (sea_area);

CREATE TABLE IF NOT EXISTS activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at),
    CONSTRAINT fk_activity_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 補上範例資料的海域與座標；自訂紀錄可在修改頁自行填寫。
UPDATE observations SET sea_area = '南部海域', latitude = 22.3490000, longitude = 120.3650000 WHERE species_name = '綠蠵龜' AND location = '小琉球花瓶岩';
UPDATE observations SET sea_area = '南部海域', latitude = 21.9450000, longitude = 120.7450000 WHERE species_name = '小丑魚' AND location = '墾丁後壁湖';
UPDATE observations SET sea_area = '東部海域', latitude = 22.6610000, longitude = 121.4910000 WHERE species_name = '鹿角珊瑚' AND location = '綠島石朗潛水區';
UPDATE observations SET sea_area = '東部海域', latitude = 23.9900000, longitude = 121.6500000 WHERE species_name = '瓶鼻海豚' AND location = '花蓮外海';
UPDATE observations SET sea_area = '離島海域', latitude = 22.0300000, longitude = 121.5700000 WHERE species_name = '玳瑁' AND location = '蘭嶼八代灣';
UPDATE observations SET sea_area = '北部海域', latitude = 25.1040000, longitude = 121.9180000 WHERE species_name = '龍蝦' AND location = '東北角龍洞';
UPDATE observations SET sea_area = '離島海域', latitude = 23.3700000, longitude = 119.5000000 WHERE species_name = '硨磲貝' AND location = '澎湖望安';
UPDATE observations SET sea_area = '北部海域', latitude = 25.1440000, longitude = 121.8030000 WHERE species_name = '藍紋章魚' AND location = '基隆潮境公園';
