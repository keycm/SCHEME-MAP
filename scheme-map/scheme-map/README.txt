Clickable Scheme Map - PHP + MySQL

SETUP
1. Copy the "scheme-map" folder to C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Create/import the database using schema.sql in phpMyAdmin.
4. Open http://localhost/scheme-map/

FILES
- index.php      Main page with SVG clickable lots
- db.php         Database connection
- get_lot.php    Loads lot details into modal
- save_lot.php   Saves edited lot details
- schema.sql     Database and sample data
- map.png        Background scheme map image
- assets/        CSS and JavaScript

IMPORTANT
- The package includes only 4 sample clickable lots.
- To make the full map clickable, add more records in the lots table with the correct polygon points.
- Polygon points format: x1,y1 x2,y2 x3,y3 x4,y4
