# 海洋生物觀察紀錄管理系統 v2

![海洋生物觀察紀錄管理系統：技術架構與建置指南](docs/architecture.png)

使用 **XAMPP + PHP + MySQL/MariaDB** 製作的簡單資料庫範例，包含帳號登入、權限、海洋生物觀察紀錄 CRUD、地圖、統計圖表與 CSV 匯出。

v2 參考了 GitHub 專案 [pc-kuo/port-db-system](https://github.com/pc-kuo/port-db-system) 的概念：儀表板 KPI、地圖、統計圖表、角色權限與操作紀錄。為了適合課堂展示，本專案只借用概念並簡化實作，沒有搬入該專案的 9 港開放資料同步、排程、18 張資料表或中央氣象署 API 設定，因此不需要申請 API 金鑰。

## 功能

- 帳號登入、登出，密碼以 `password_hash()` 雜湊儲存
- 兩種角色：
  - `admin` 管理員：可新增、查詢、修改、刪除、查看操作紀錄
  - `viewer` 檢視者：只能查詢、地圖、圖表與匯出，不能修改資料
- 新增、查詢、修改、刪除海洋生物觀察紀錄（CRUD）
- 依關鍵字、生物類別、海域、保育等級搜尋與篩選
- 總覽 KPI：紀錄筆數、觀察數量、物種／地點數、瀕危／極危紀錄
- 保育提醒：列出瀕危與極危物種
- Leaflet + OpenStreetMap 地圖：用經緯度顯示觀察地點
- Chart.js 統計圖表：生物類別、保育等級、海域、每月紀錄
- CSV 匯出：可匯出目前篩選結果，Excel 開啟中文不易亂碼
- 操作紀錄：記錄登入、新增、修改、刪除與匯出
- PDO Prepared Statement，降低 SQL Injection 風險
- 表單 CSRF 驗證與輸入資料驗證
- 核心 CRUD 只用原生 HTML/CSS；地圖與圖表使用 CDN，需要網路載入

## XAMPP 安裝步驟（全新安裝）

1. 開啟 XAMPP Control Panel，啟動 **Apache** 與 **MySQL**。
2. 將整個 `ocean_observation` 資料夾複製到：

   ```text
   C:\xampp\htdocs\ocean_observation
   ```

3. 瀏覽器開啟 `http://localhost/phpmyadmin`。
4. 在 phpMyAdmin 首頁點「匯入」，選擇專案中的 `database.sql` 後執行。
   - `database.sql` 會自動建立 `ocean_db` 資料庫，不需要先手動建資料庫。
   - 重新匯入會重建資料表並清除原有紀錄，請先備份需要的資料。
5. 瀏覽器開啟：

   ```text
   http://localhost/ocean_observation
   ```

6. 使用測試帳號登入：

   ```text
   管理員：admin / admin123
   檢視者：viewer / viewer123
   ```

## 從 v1 升級（保留原有紀錄）

如果你已經匯入舊版 `database.sql`，而且想保留自己新增的紀錄：

1. 先備份資料庫。
2. 用新版專案檔案取代舊版 `ocean_observation` 資料夾。
3. 在 phpMyAdmin 選擇 `ocean_db`，匯入 `upgrade_v2.sql` 一次。
4. 重新登入，確認地圖、統計圖表與 viewer 帳號可使用。

`upgrade_v2.sql` 只執行一次；如果出現欄位已存在錯誤，通常代表已經升級過。

## 如果測試帳號無法登入

開啟一次 `http://localhost/ocean_observation/install.php`，它會重建 `admin / admin123` 與 `viewer / viewer123` 測試帳號。

使用後請立刻刪除專案資料夾中的 `install.php`，避免別人重設帳號密碼。

## 資料庫設定

預設設定在 `config.php`，使用 XAMPP 常見預設值：

```php
$dbHost = 'localhost';
$dbName = 'ocean_db';
$dbUser = 'root';
$dbPass = '';
```

如果你的 MySQL `root` 帳號有密碼，請把 `$dbPass` 改成你的密碼。

## 檔案結構

```text
ocean_observation/
├─ assets/
│  └─ style.css                  前端樣式
├─ includes/
│  ├─ auth.php                   登入與權限檢查
│  ├─ functions.php              共用函式、驗證、CSRF、操作紀錄
│  ├─ header.php                 共用頁首與導覽列
│  ├─ footer.php                 共用頁尾
│  ├─ observation_filters.php    列表與 CSV 共用搜尋條件
│  └─ observation_form.php       新增／修改共用表單
├─ config.php                    資料庫連線與 Session
├─ index.php                     入口，自動導向登入或總覽
├─ login.php                     登入
├─ logout.php                    登出
├─ dashboard.php                 總覽 KPI 與保育提醒
├─ observations.php              紀錄列表、搜尋與篩選（Read）
├─ observation_add.php           新增紀錄（Create，管理員）
├─ observation_edit.php          修改紀錄（Update，管理員）
├─ observation_delete.php        刪除紀錄（Delete，管理員）
├─ map.php                       Leaflet 觀察地圖
├─ analytics.php                 Chart.js 統計圖表
├─ export.php                    CSV 匯出
├─ activity_logs.php             操作紀錄（管理員）
├─ install.php                   備用測試帳號建立工具，使用後刪除
├─ database.sql                  v2 資料庫、資料表與範例資料
├─ upgrade_v2.sql                v1 升級到 v2（保留紀錄時使用）
└─ README.md                     本說明文件
```

## 資料表

### users

| 欄位 | 說明 |
|---|---|
| id | 使用者編號 |
| username | 登入帳號 |
| password_hash | 雜湊後的密碼 |
| display_name | 顯示名稱 |
| role | `admin` 或 `viewer` |
| created_at | 建立時間 |

### observations

| 欄位 | 說明 |
|---|---|
| id | 紀錄編號 |
| species_name | 物種名稱 |
| scientific_name | 學名 |
| category | 生物類別 |
| sea_area | 海域 |
| location | 觀察地點 |
| latitude / longitude | 緯度／經度，地圖用，可留空 |
| observed_at | 觀察日期 |
| quantity | 觀察數量 |
| conservation_level | 保育等級 |
| observer | 觀察者 |
| notes | 備註 |
| created_at / updated_at | 建立／更新時間 |

### activity_logs

| 欄位 | 說明 |
|---|---|
| id | 紀錄編號 |
| user_id | 操作使用者 |
| action | login / create / update / delete / export |
| description | 操作說明 |
| created_at | 操作時間 |

## 展示流程建議

1. 先展示未登入時會被導向登入頁。
2. 用 `viewer / viewer123` 登入，展示檢視者只能查詢、沒有新增／修改／刪除按鈕。
3. 登出後用 `admin / admin123` 登入，展示總覽 KPI 與保育提醒。
4. 到「觀察紀錄」搜尋「綠蠵龜」，或篩選「海龜」與「南部海域」。
5. 新增一筆有經緯度的紀錄，回到列表確認出現，再到地圖查看標記。
6. 修改該筆數量或備註，再到統計圖表看分布變化。
7. 匯出 CSV，展示篩選結果可以下載。
8. 刪除測試紀錄，最後到操作紀錄確認新增、修改、刪除都有被記錄。
9. 登出，說明 Session 已清除。

## 常見問題

### 開啟網頁顯示資料庫連線失敗

確認 XAMPP 的 MySQL 已啟動，並且已成功匯入 `database.sql` 或 `upgrade_v2.sql`。若 MySQL root 有密碼，也要修改 `config.php` 的 `$dbPass`。

### 地圖或圖表空白

Leaflet、OpenStreetMap 圖磚與 Chart.js 需要網路載入。核心登入與 CRUD 不需要網路；地圖頁下方有紀錄列表，統計頁下方有數字備援表，沒網路時仍可展示資料。

### Apache 無法啟動

可能是 80 連接埠被其他程式占用。可以先關閉占用程式，或在 XAMPP 修改 Apache 連接埠；修改後網址也要加上對應連接埠。
