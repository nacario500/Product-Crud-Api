# ProductVault — PHP CRUD REST API

A complete **Create, Read, Update, Delete** REST API built with PHP and PDO + MySQL, plus a connected frontend.

---

## 📁 Project Structure

```
crud-api/
├── api/
│   ├── config/
│   │   └── database.php        # DB credentials + PDO connection
│   ├── endpoints/
│   │   ├── create.php          # POST   – add a product
│   │   ├── read.php            # GET    – list / get one product
│   │   ├── update.php          # PUT / PATCH – edit a product
│   │   └── delete.php          # DELETE – remove a product
│   ├── index.php               # Router – dispatches to endpoints
│   └── .htaccess               # Apache URL rewriting
├── frontend/
│   └── index.html              # Full frontend app (HTML/CSS/JS)
├── database.sql                # Schema + seed data
└── README.md
```

---

## 🚀 Setup

### Requirements
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.4+
- Apache with `mod_rewrite` enabled (XAMPP / WAMP / LAMP)

### 1. Import the database
```sql
-- In phpMyAdmin or MySQL CLI:
source database.sql;
```

### 2. Configure credentials
Edit `api/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'crud_api_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Place in web root
Copy the project folder into `htdocs/` (XAMPP) or `www/` (WAMP).

### 4. Open the frontend
```
http://localhost/crud-api/frontend/index.html
```

---

## 🔌 API Endpoints

| Method   | URL                       | File              | Description       |
|----------|---------------------------|-------------------|-------------------|
| `GET`    | `/api/products`           | `read.php`        | List all products |
| `GET`    | `/api/products/{id}`      | `read.php`        | Get one product   |
| `POST`   | `/api/products`           | `create.php`      | Create product    |
| `PUT`    | `/api/products/{id}`      | `update.php`      | Full update       |
| `PATCH`  | `/api/products/{id}`      | `update.php`      | Partial update    |
| `DELETE` | `/api/products/{id}`      | `delete.php`      | Delete product    |

### GET Query Parameters

| Param      | Description                                      |
|------------|--------------------------------------------------|
| `search`   | Search by name or description                    |
| `category` | Filter by category                               |
| `sort`     | Sort field: `id`, `name`, `price`, `stock`       |
| `order`    | `ASC` or `DESC`                                  |
| `page`     | Page number (default: 1)                         |
| `limit`    | Results per page (default: 10, max: 100)         |

### Sample Request Body (POST / PUT)
```json
{
  "name": "Wireless Headphones",
  "description": "Noise-cancelling, 30hr battery",
  "price": 89.99,
  "stock": 45,
  "category": "Electronics"
}
```

### Sample Response
```json
{
  "success": true,
  "message": "Product created successfully.",
  "data": {
    "id": 1,
    "name": "Wireless Headphones",
    "price": "89.99",
    "stock": 45,
    "category": "Electronics",
    "created_at": "2026-05-30 10:00:00"
  }
}
```

---

## 🖥️ Frontend Features

- Live search with debounce
- Category filter & sortable columns
- Pagination
- Add / Edit modal with validation
- Delete confirmation dialog
- Stats bar (total, average price, low stock)
- Toast notifications
- Fully responsive

---

## 🛠️ Tech Stack

| Layer    | Technology               |
|----------|--------------------------|
| Backend  | PHP 8.1, PDO             |
| Database | MySQL / MariaDB          |
| Frontend | HTML5, CSS3, Vanilla JS  |
| Server   | Apache + mod_rewrite     |

---

## 📝 License
MIT — free to use for academic and personal projects.
