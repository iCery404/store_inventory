PROJECT TITLE: Store Inventory Tracker
COURSE: CCS112 - Application Development and Emerging Technologies
ACTIVITY: Prelim Laboratory 1 (CREATE and READ)
SELECTED DOMAIN: Product / Store Inventory Tracker
SECTION: 3IT-C
PROFESSOR: Albert Q. Alforja

GROUP 5 MEMBERS
Malawit, Jhustine Carl F. - 2404112
Aparice, Jose Paul L. - 2404035
Bolaños, Rain Mariel Ane G. - 2404671

LIVE LINK: https://group5-itc.ct.ws/
GITHUB REPOSITORY: https://github.com/iCery404/store_inventory.git

DATABASE NAME: store_inventory
TABLE NAME: products

DESCRIPTION
A PHP and MySQL web application for a small store. The user can add a new product and view all saved products in a responsive table. Only CREATE and READ are included, as required by this laboratory.

TECHNOLOGIES
PHP (PDO with prepared statements), MySQL, HTML5, Bootstrap 5 (CDN), custom CSS3 and the Nunito font (Google Fonts).
An internet connection is needed for Bootstrap and the font to load.

TABLE STRUCTURE (products)
id - INT, primary key, auto increment
product_name - VARCHAR(100), NOT NULL
category - VARCHAR(50), NOT NULL
unit_price - DECIMAL(10,2), NOT NULL
stock_quantity - INT, NOT NULL
created_at - TIMESTAMP, default current timestamp

FILES
index.php - READ: displays saved records
create.php - CREATE: form, validation and insertion
db.php - database connection
header.php and footer.php - shared page layout and navigation
assets/css/style.css - custom CSS theme
database/store_inventory.sql - table structure and six sample records

SETUP INSTRUCTIONS (XAMPP)
1. Install XAMPP and open the XAMPP Control Panel.
2. Start Apache and MySQL.
3. Copy the store_inventory folder into C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin in your browser.
5. Click New and create a database named store_inventory.
6. Select the store_inventory database, click the Import tab, choose database/store_inventory.sql, then click Import.
   This creates the products table and six sample records.
7. Open db.php and check the connection settings. The default XAMPP settings are:
   host = localhost, database = store_inventory, username = root, password = (empty)

SETUP INSTRUCTIONS (ONLINE HOSTING, INFINITYFREE)
1. Create a MySQL database in the hosting control panel (MySQL Databases).
2. Open phpMyAdmin for that database and import database/store_inventory.sql.
3. Open db.php and replace the host, database name, username and password with the details shown in the control panel.
4. Upload all project files to the htdocs folder of the hosting account. index.php must be directly inside htdocs.
5. Open the live link in a browser.

STEPS FOR RUNNING THE APPLICATION
1. Open http://localhost/store_inventory/ (or the live link).
2. The Products page (index.php) shows all saved records with the totals for In Stock, Low Stock and Out of Stock. If the table is empty, it shows "No records found."
3. Click Add Product to open the form (create.php).
4. Fill in the product name, category, unit price and stock quantity, then click Save Product.
5. If a field is missing or invalid, an error message is shown and nothing is saved.
6. If everything is valid, the product is saved with a prepared statement and the Products page opens with a success message.

STOCK STATUS RULES
Out of Stock - quantity is 0
Low Stock - quantity is 1 to 10
In Stock - quantity is more than 10

VALIDATION RULES
Product name - required, 2 to 100 characters
Category - required, must be one of the listed categories
Unit price - required, a number greater than 0 and not more than 999,999.99
Stock quantity - required, a whole number from 0 to 100,000

SECURITY
All INSERT queries use PDO prepared statements.
All displayed values are escaped with htmlspecialchars to prevent cross-site scripting.
