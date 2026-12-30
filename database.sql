-- 海洋生物觀察紀錄管理系統 v2
-- 在 phpMyAdmin 首頁選擇「匯入」並選擇此檔案即可。
-- 此 SQL 會自動建立 ocean_db 資料庫，並重建下列資料表。

CREATE DATABASE IF NOT EXISTS ocean_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ocean_db;

DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS observations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'viewer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE observations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    species_name VARCHAR(100) NOT NULL,
    scientific_name VARCHAR(150) NULL,
    category VARCHAR(50) NOT NULL,
    sea_area VARCHAR(50) NOT NULL DEFAULT '其他',
    location VARCHAR(150) NOT NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    observed_at DATE NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    conservation_level VARCHAR(50) NOT NULL DEFAULT '一般',
    observer VARCHAR(100) NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_observed_at (observed_at),
    INDEX idx_category (category),
    INDEX idx_sea_area (sea_area),
    INDEX idx_conservation_level (conservation_level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_logs (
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

-- 測試帳號：admin / admin123（管理員，可 CRUD）
-- 測試帳號：viewer / viewer123（檢視者，只能查詢）
-- 密碼已用 bcrypt 雜湊儲存，資料庫裡看不到明文。
INSERT INTO users (username, password_hash, display_name, role) VALUES
('admin', '$2y$12$SXJoeiKAre.X/7O.dY1TL.0/xBMRl5XAKsgMGYRSRi807lbMTQtFW', '系統管理員', 'admin'),
('viewer', '$2y$12$FOFBJiRIex4.Fv9O5MZ6LuLywSvG.zvZ9t2K4Jh8.fNDULhsYT5uS', '一般檢視者', 'viewer');

INSERT INTO observations
    (species_name, scientific_name, category, sea_area, location, latitude, longitude, observed_at, quantity, conservation_level, observer, notes)
VALUES
    ('綠蠵龜', 'Chelonia mydas', '海龜', '南部海域', '小琉球花瓶岩', 22.3490000, 120.3650000, '2026-12-20', 3, '瀕危', '系統管理員', '在礁岩附近覓食，活動狀況良好。'),
    ('小丑魚', 'Amphiprion ocellaris', '魚類', '南部海域', '墾丁後壁湖', 21.9450000, 120.7450000, '2026-12-18', 12, '一般', '系統管理員', '與海葵共生。'),
    ('鹿角珊瑚', 'Acropora spp.', '珊瑚', '東部海域', '綠島石朗潛水區', 22.6610000, 121.4910000, '2026-12-15', 25, '易危', '系統管理員', '部分枝條顏色較淡，建議持續追蹤。'),
    ('瓶鼻海豚', 'Tursiops truncatus', '海洋哺乳類', '東部海域', '花蓮外海', 23.9900000, 121.6500000, '2026-12-12', 8, '一般', '系統管理員', '成群游動，包含幼年個體。'),
    ('玳瑁', 'Eretmochelys imbricata', '海龜', '離島海域', '蘭嶼八代灣', 22.0300000, 121.5700000, '2026-12-10', 1, '極危', '系統管理員', '在珊瑚礁區緩慢游動。'),
    ('龍蝦', 'Panulirus spp.', '甲殼類', '北部海域', '東北角龍洞', 25.1040000, 121.9180000, '2026-12-08', 4, '資料不足', '系統管理員', '躲藏在岩縫中。'),
    ('硨磲貝', 'Tridacna spp.', '軟體動物', '離島海域', '澎湖望安', 23.3700000, 119.5000000, '2026-12-05', 6, '易危', '系統管理員', '外套膜顏色鮮明。'),
    ('藍紋章魚', 'Hapalochlaena spp.', '軟體動物', '北部海域', '基隆潮境公園', 25.1440000, 121.8030000, '2026-12-02', 1, '資料不足', '系統管理員', '僅遠距離觀察，未接觸。');
