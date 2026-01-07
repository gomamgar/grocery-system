# E-Commerce System Diagrams

## 1. Data Flow Diagram (DFD)

### Level 0 DFD (Context Diagram)
```
[Customer] -----> E-Commerce System <----- [Admin]
    |                    |                    |
    v                    v                    v
- Browse Products    - Order Processing   - Manage Products
- Place Orders      - Payment Processing - Manage Orders
- View Orders       - User Management    - View Reports
- Contact           - Product Management - Manage Users
```

### Level 1 DFD
```
                    E-COMMERCE SYSTEM
    
Customer -----> 1.0 Product Management <-----> Products DB
    |              |
    |              v
    |           2.0 User Authentication <-----> Users DB
    |              |
    |              v
    |           3.0 Shopping Cart <-----> Cart DB
    |              |
    |              v
    |           4.0 Order Processing <-----> Orders DB
    |              |
    |              v
    |           5.0 Payment Processing
    |              |
    v              v
6.0 Contact System <-----> Messages DB
    ^
    |
Admin -----> 7.0 Admin Management
                |
                v
            Wishlist DB
```

## 2. Entity Relationship (ER) Diagram

```
USERS                    ORDERS                   PRODUCTS
+----------+            +----------+             +----------+
| id (PK)  |            | id (PK)  |             | id (PK)  |
| name     |     1      | user_id  |      M      | name     |
| email    |  ------>   | name     |  <-------   | category |
| password |            | number   |             | details  |
| user_type|            | email    |             | price    |
| image    |            | method   |             | image    |
+----------+            | address  |             +----------+
                        | total_products |            |
                        | total_price    |            |
                        | placed_on      |            | M
                        | payment_status |            |
                        | delivery_status|            v
                        +----------+             CART
                                                +----------+
WISHLIST                                        | id (PK)  |
+----------+                                    | user_id  |
| id (PK)  |                                    | pid      |
| user_id  |                                    | name     |
| pid      |                                    | price    |
| name     |                                    | quantity |
| price    |                                    | image    |
| image    |                                    +----------+
+----------+

MESSAGE
+----------+
| id (PK)  |
| user_id  |
| name     |
| email    |
| number   |
| message  |
+----------+
```

## 3. System Flowchart

```
START
  |
  v
User Registration/Login
  |
  v
[User Type?] -----> ADMIN -----> Admin Dashboard
  |                               |
  v                               v
CUSTOMER                    - Manage Products
  |                         - Manage Orders
  v                         - Manage Users
Browse Products             - View Reports
  |                         - Update Delivery Status
  v
[Add to Cart/Wishlist?]
  |
  v
Shopping Cart
  |
  v
Checkout Process
  |
  v
Order Placement
  |
  v
Payment Processing
  |
  v
Order Confirmation
  |
  v
[Admin Updates] -----> Order Status Update
  |                         |
  v                         v
Order Tracking         Delivery Status
  |
  v
END
```

## 4. Use Case Diagram

### Actors: Customer, Admin

### Customer Use Cases:
```
Customer
├── Register/Login
├── Browse Products
│   ├── Search Products
│   ├── Filter by Category
│   └── View Product Details
├── Shopping Cart Management
│   ├── Add to Cart
│   ├── Update Quantity
│   └── Remove from Cart
├── Wishlist Management
│   ├── Add to Wishlist
│   └── Remove from Wishlist
├── Order Management
│   ├── Place Order
│   ├── View Order History
│   └── Track Order Status
├── Payment Processing
└── Contact Support
```

### Admin Use Cases:
```
Admin
├── Login
├── Dashboard Management
│   ├── View Statistics
│   ├── View Pending Orders
│   └── View Completed Orders
├── Product Management
│   ├── Add Product
│   ├── Update Product
│   ├── Delete Product
│   └── View All Products
├── Order Management
│   ├── View All Orders
│   ├── Update Payment Status
│   ├── Update Delivery Status
│   └── Delete Order
├── User Management
│   ├── View All Users
│   ├── View User Details
│   └── Manage User Accounts
└── Message Management
    ├── View Messages
    └── Respond to Queries
```

## 5. Database Schema

### Tables Structure:
1. **users** - User authentication and profile
2. **products** - Product catalog
3. **cart** - Shopping cart items
4. **wishlist** - User wishlist items
5. **orders** - Order details and status
6. **message** - Customer support messages

### Relationships:
- users (1) -----> (M) orders
- users (1) -----> (M) cart
- users (1) -----> (M) wishlist
- users (1) -----> (M) message
- products (1) -----> (M) cart
- products (1) -----> (M) wishlist

## 6. System Architecture

```
PRESENTATION LAYER
├── User Interface (PHP/HTML/CSS/JS)
├── Admin Interface
└── Responsive Design

BUSINESS LOGIC LAYER
├── User Authentication
├── Product Management
├── Order Processing
├── Payment Processing
└── Admin Operations

DATA ACCESS LAYER
├── Database Connection (PDO)
├── CRUD Operations
└── Data Validation

DATABASE LAYER
└── MySQL Database (shop_db)
```