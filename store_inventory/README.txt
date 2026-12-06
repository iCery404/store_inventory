PROJECT TITLE: Store Inventory Tracker
COURSE: CCS112 - Application Development and Emerging Technologies
ACTIVITY: Prelim Laboratory 1 (CREATE and READ)
SELECTED DOMAIN: Product / Store Inventory Tracker
DATABASE NAME: store_inventory
TABLE NAME: products

STUDENT: Jhustine Carl F. Malawit
STUDENT NUMBER: 2404112
SECTION: 3IT-C

DESCRIPTION
A simple PHP and MySQL web application for a small store. The user can add a new product and view all saved products in a responsive table. Only CREATE and READ are included, as required by this laboratory.

TECHNOLOGIES
PHP (PDO with prepared statements), MySQL, HTML5, Bootstrap 5 (CDN), custom CSS3 and the Nunito font (Google Fonts).
An internet connection is needed for Bootstrap and the font to load.
The color theme (cream, sun yellow, coral and teal) follows the Kashneal POS app.

TABLE STRUCTURE (products)
id (INT, primary key, auto increment)
product_name (VARCHAR 100, NOT NULL)
category (VARCHAR 50, NOT NULL)
unit_price (DECIMAL 10,2, NOT NULL)
stock_quantity (INT, NOT NULL)
created_at (TIMESTAMP, default current timestamp)

SETUP INSTRUCTIONS (XAMPP)
1. Install XAMPP and open the XAMPP Control Panel.
2. Start Apache and MySQL.
3. Copy the store_inventory folder into C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin in your browser.
5. Click the Import tab, choose database/store_inventory.sql, then click Import.
   This creates the store_inventory database, the products table and six sample records.
6. Open db.php and check the connection settings. The default XAMPP settings are already set:
   host = localhost, username = root, password = (empty)
7. Open http://localhost/store_inventory/ in your browser.

HOW TO USE
1. The Products page (index.php) shows all saved records. If the table is empty, it shows "No records found."
2. Click Add Product to open the form (create.php).
3. Fill in the product name, category, unit price and stock quantity, then click Save Product.
4. If a field is missing or invalid, an error message is shown and nothing is saved.
5. If everything is valid, the product is saved and you are returned to the Products page with a success message.

FILES
index.php - READ: displays saved records
create.php - CREATE: form, validation and insertion
db.php - database connection
header.php and footer.php - shared page layout and navigation
assets/css/style.css - custom CSS theme
database/store_inventory.sql - database structure and sample data
