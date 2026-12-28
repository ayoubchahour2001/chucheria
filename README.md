# Chucheria

Small web app to manage the products of a sweet shop: add, edit, list and delete products. Every form submission is also saved to a CSV history.

## Features

- Add a product, or update one by its ID
- List and delete products
- CSV history page
- SQL prepared statements for all changes to the database

## Built with

PHP 8.2, MySQL 8, HTML, CSS and Docker Compose.

## Run it

```bash
docker compose up -d --build
```

Open phpMyAdmin at http://localhost:7006 (user `root`, password `secret`, local use only), choose the database `zoo_db` and create the table:

```sql
CREATE TABLE chuches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Info VARCHAR(255) NOT NULL,
    Precio DECIMAL(5,2) NOT NULL
);
```

Then open the app at http://localhost:7005.

The interface is in Spanish.
