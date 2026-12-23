<?php
require 'common/functions.php';
db('')->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$t=[
'users(id INT AUTO_INCREMENT PRIMARY KEY,mobile VARCHAR(11) NOT NULL UNIQUE,status TINYINT DEFAULT 1,created_at DATETIME DEFAULT CURRENT_TIMESTAMP)',
'admin(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) UNIQUE,password VARCHAR(255),must_change TINYINT DEFAULT 1)',
'otp_logs(id INT AUTO_INCREMENT PRIMARY KEY,mobile VARCHAR(11),otp_hash VARCHAR(255),attempts INT DEFAULT 0,expires_at DATETIME,INDEX(mobile))',
'attempts(k VARCHAR(80),created_at DATETIME DEFAULT CURRENT_TIMESTAMP,INDEX(k,created_at))',
'categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) UNIQUE)',
'dramas(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT,title VARCHAR(200),cover_image VARCHAR(80),description TEXT,created_at DATETIME DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(category_id) REFERENCES categories(id))',
'episodes(id INT AUTO_INCREMENT PRIMARY KEY,drama_id INT,episode_number INT,title VARCHAR(200),video_provider VARCHAR(10),video_id VARCHAR(64),is_free TINYINT,UNIQUE(drama_id,episode_number),FOREIGN KEY(drama_id) REFERENCES dramas(id) ON DELETE CASCADE)',
'subscriptions(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,status VARCHAR(20),current_period_end DATETIME,INDEX(user_id))'];
foreach($t as $x)db()->exec("CREATE TABLE IF NOT EXISTS $x ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
if(q('SELECT COUNT(*) FROM admin')->fetchColumn())exit('আগেই ইনস্টল করা হয়েছে।');
q('INSERT INTO admin(username,password) VALUES(?,?)',['admin',password_hash('admin123',PASSWORD_DEFAULT)]);
go('admin/index.php');
