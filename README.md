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
