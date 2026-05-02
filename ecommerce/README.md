================================================================================
                    YIP ECOMMERCE - PHP DEVELOPER ASSESSMENT
================================================================================

Submitted by: Omah
Position: PHP Developer
Company: YIP Online Limited

================================================================================
                              PROJECT OVERVIEW
================================================================================

A fully functional e-commerce website built with core PHP and MySQL,
fulfilling all requirements of the case study.

Features implemented:
✅ Product listing page with search functionality
✅ Product detail page
✅ Shopping cart (add, update, remove items)
✅ User registration and login system
✅ Checkout process with order placement
✅ Admin dashboard to manage orders
✅ Mobile-responsive design
✅ Stock management (auto-reduce on purchase)

================================================================================
                            TECHNOLOGIES USED
================================================================================

- PHP 8.0+ (Core PHP, no frameworks)
- MySQL (Database)
- HTML5
- CSS3 (Custom responsive design)
- Session-based authentication

================================================================================
                              SETUP INSTRUCTIONS
================================================================================

1. Copy the 'ecommerce' folder to your web server directory:
   - XAMPP: C:\xampp\htdocs\
   - WAMP: C:\wamp\www\
   - MAMP: /Applications/MAMP/htdocs/

2. Start your web server (Apache & MySQL)

3. Create the database:
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Click "New" to create a database
   - Name it: yip_ecommerce
   - Select "utf8_general_ci" as collation
   - Click "Create"

4. Import the database tables:
   - Click on the 'yip_ecommerce' database
   - Click the "Import" tab
   - Click "Choose File"
   - Select: sql/database.sql (from the project folder)
   - Scroll down and click "Import"

5. Configure database connection (if needed):
   - Open: includes/db.php
   - Update credentials if your MySQL username/password is different
   - Default: username = "root", password = "" (empty)

6. Access the website:
   - Open your browser
   - Go to: http://localhost/ecommerce/

================================================================================
                              LOGIN CREDENTIALS
================================================================================

ADMIN ACCESS (Full dashboard access):
┌─────────────────────────────────────────────────┐
│  Email:    admin@yipecommerce.com               │
│  Password: admin123                              │
└─────────────────────────────────────────────────┘

REGULAR USER ACCESS (Example account):
┌─────────────────────────────────────────────────┐
│  Email:    emmanuelu108@gmail.com               │
│  Password: 08060247282                           │
└─────────────────────────────────────────────────┘

Or register a new account at: http://localhost/ecommerce/register.php

================================================================================
                              HOW TO USE
================================================================================

FOR CUSTOMERS:
1. Browse products on the homepage or Products page
2. Click "View Details" to see product information
3. Click "Add to Cart" to add items
4. Go to Cart page to review items
5. Login or Register to proceed to checkout
6. Fill in shipping information and place order
7. View order confirmation

FOR ADMIN:
1. Login with admin credentials
2. Click the "Admin" link in the navigation bar
3. OR go directly to: http://localhost/ecommerce/admin/orders.php
4. View all customer orders
5. Update order status (Pending → Processing → Shipped → Delivered)
6. Click "View Items" to see order details

================================================================================
                            FILE STRUCTURE
================================================================================

ecommerce/
│
├── index.php              # Homepage
├── products.php           # Product listing with search
├── product-detail.php     # Individual product page
├── cart.php               # Shopping cart
├── checkout.php           # Checkout process
├── login.php              # User login
├── register.php           # User registration
├── logout.php             # Logout handler
├── order-confirmation.php # Order success page
│
├── admin/
│   └── orders.php         # Admin dashboard
│
├── includes/
│   ├── db.php             # Database connection
│   ├── auth.php           # Authentication functions
│   └── functions.php      # Helper functions
│
├── css/
│   └── style.css          # Responsive styles
│
└── sql/
    └── database.sql       # Database structure & sample data

================================================================================
                          SCREEN RECORDING CONTENT
================================================================================

The included screen recording demonstrates:

1. Product browsing and search
2. Adding items to cart
3. User registration process
4. User login
5. Complete checkout flow
6. Order placement
7. Admin login
8. Admin order management
9. Order status update
10. Mobile-responsive layout

================================================================================
                            ASSESSMENT NOTES
================================================================================

Security Implementations:
- Password hashing using bcrypt
- Prepared statements to prevent SQL injection
- Session-based authentication
- Admin route protection

Database:
- 6 tables: users, products, cart, orders, order_items
- Sample products pre-loaded
- Auto-increment order numbers

Time spent: Approximately 5-6 hours

================================================================================
                              CONTACT
================================================================================

For any questions or issues with setup, please contact me via email.

Thank you for reviewing my submission.

Best regards,
Omah

================================================================================