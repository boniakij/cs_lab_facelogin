#!/usr/bin/env bash
set -euo pipefail

mkdir -p /run/mysqld
chown -R mysql:mysql /run/mysqld /var/lib/mysql

if [ ! -d /var/lib/mysql/mysql ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql > /dev/null
fi

mariadbd \
    --user=mysql \
    --datadir=/var/lib/mysql \
    --socket=/run/mysqld/mysqld.sock \
    --bind-address=127.0.0.1 \
    --port=3306 &

for i in $(seq 1 30); do
    if mariadb -uroot -e "SELECT 1" > /dev/null 2>&1; then
        break
    fi
    sleep 1
done

mariadb -uroot <<'SQL'
CREATE DATABASE IF NOT EXISTS training_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'training_user'@'localhost' IDENTIFIED BY 'training_pass';
GRANT ALL PRIVILEGES ON training_lab.* TO 'training_user'@'localhost';
FLUSH PRIVILEGES;

USE training_lab;
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(50) NOT NULL,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    result VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SQL

exec apache2-foreground
