# Agrovet System

A Laravel-based application to manage agrovet shop operations — including product/stock management, point of sales (POS) in batch mode, category management, user management, and comprehensive sales analytics.

---

## Features

- **Stock/Product Management**
  - Add, edit, or delete products
  - Track product inventory levels
  - Stock in/out operations
  - Low stock alerts

- **Sales Management**
  - Batch mode point of sale (POS)
  - Record and view sales transactions
  - Daily and monthly sales reporting
  - Customer receipts
  - Return/refund handling

- **Category Management**
  - Create, edit, or remove product categories
  - Assign products to categories
  - Category-based sales and stock analytics

- **User Management**
  - Admin can manage users (add, edit, delete)
  - Role-based access

- **Analytics Dashboard**
  - Visualize sales trends
  - View daily/monthly sales analytics

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/softcode-artisan/code-artisan/agrovet-system.git
cd agrovet-system
```

### 2. Install Dependencies

```bash
composer install npm install npm run dev
composer require barryvdh/laravel-dompdf
```

### 3. Configure Environment

```
DB_DATABASE=agrovet
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password
```

### 4. Create the Database

Create a MySQL database named `agrovet`:

```sql
CREATE DATABASE agrovet;
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Seed the Database

Populate the database with sample data, including admin and user credentials (see `database/seeders/UserTableSeeder.php` for credentials):

```bash
php artisan db:seed
```

Alternatively, you can run migrations and seeders together:

```bash
php artisan migrate --seed
```

### 7. Run the Application

```bash
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000) in your browser.

---

## Default Admin Credentials

After seeding, check `database/seeders/UserTableSeeder.php` for the default admin and user login details. Use these to log in as an admin and manage users, products, categories, and sales.

---

## Database Structure (simplified)

- `users` — User accounts and roles
- `products` — Product records (linked to categories)
- `categories` — Product categories
- `sales` — Sales transactions
- `sale_items` — Items per sale
- (other supporting tables as needed)

---

## Usage

- **Admin:** Manage users, products, categories, and view analytics.
- **Cashier/User:** Process sales, view inventory, and generate receipts.
- **Dashboard:** Visualize daily and monthly sales and inventory analytics.

---

## Contributing

1. Fork the repo
2. Create your feature branch (`git checkout -b feature/my-feature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/my-feature`)
5. Create a new Pull Request

---

## License

[MIT](LICENSE)

---

## Author

- [softcode-artisan](https://github.com/softcode-artisan)
