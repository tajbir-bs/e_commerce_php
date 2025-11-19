# E-Commerce Website

```
e_commerce/
├── app/
│   ├── controllers/        # Controller classes
│   ├── core/              # Core framework classes
│   ├── models/            # Model classes
│   └── views/             # View templates
├── config/                # Configuration files
├── public/                # Public assets
└── index.php             # Entry point
```


### Setup Instructions

1. **Clone or Download the Project**
   ```bash
   cd /path/to/your/webserver/htdocs/
   ```

2. **Create Database**
   - Open phpMyAdmin or MySQL command line
   - Import the database schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   Or manually execute the SQL file in phpMyAdmin

3. **Configure Database Connection**
   - Edit `config/Config.php`
   - Update database credentials if needed:
   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'ecommerce_db';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```

4. **Update Base URL**
   - Edit `config/Config.php` and set your base URL:
   ```php
   const BASE_URL = '/e_commerce'; 
   ```
   - Also update in `index.php` if needed

5. **Access the Application**
   - Open your browser and navigate to:
   ```
   http://localhost/e_commerce/
   ```

## Default Credentials

### Admin Account
- **Username**: admin
- **Email**: admin@example.com
- **Password**: password

### Customer Account
- **Username**: customer
- **Email**: customer@example.com
- **Password**: password