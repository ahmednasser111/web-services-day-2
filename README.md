# Posts Management API

A very simple RESTful API built with pure PHP, OOP classes, JWT auth, and Composer.

## Requirements

- PHP 8.1+
- MySQL 5.7+
- Composer

## Setup

```bash
# 1. Install dependencies
composer install

# 2. Create the database and tables
mysql -u root -p < database/schema.sql

# 3. Edit config values directly
# file: config/config.php

# 4. Start the server
php -S localhost:8001 public/index.php
```
