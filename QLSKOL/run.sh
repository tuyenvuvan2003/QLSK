#!/bin/bash

echo "Đang khởi động MySQL/MariaDB..."
# Khởi động MariaDB với skip-grant-tables để không bị lỗi phân quyền
mysqld --user=1000 --datadir=/var/lib/mysql --skip-grant-tables &

# Chờ MySQL sẵn sàng
echo "Chờ MySQL khởi động..."
sleep 5

# Tạo CSDL và import dữ liệu
echo "Đang nạp cơ sở dữ liệu qlskol..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS qlskol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root qlskol < /app/qlskol.sql

# Khởi chạy server PHP tích hợp của PHP 8
echo "Bắt đầu chạy server PHP trên cổng 7860..."
php -S 0.0.0.0:7860 -t /app
