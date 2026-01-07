# Data Flow Diagram (DFD)

## Level 0 DFD (Context Diagram)

```mermaid
graph TB
    Customer((Customer))
    Admin((Admin))
    System[E-Commerce System]
    
    Customer -->|Product Requests, Orders, Payments| System
    System -->|Product Info, Order Status, Receipts| Customer
    
    Admin -->|Product Management, Order Updates| System
    System -->|Reports, Order Details, User Info| Admin
```

## Level 1 DFD

```mermaid
graph TB
    Customer((Customer))
    Admin((Admin))
    
    subgraph "E-Commerce System"
        P1[1.0 User Authentication]
        P2[2.0 Product Management]
        P3[3.0 Shopping Cart]
        P4[4.0 Order Processing]
        P5[5.0 Payment Processing]
        P6[6.0 Admin Management]
        P7[7.0 Message System]
    end
    
    subgraph "Data Stores"
        D1[(D1: Users)]
        D2[(D2: Products)]
        D3[(D3: Cart)]
        D4[(D4: Orders)]
        D5[(D5: Wishlist)]
        D6[(D6: Messages)]
    end
    
    Customer --> P1
    P1 --> D1
    D1 --> P1
    P1 --> Customer
    
    Customer --> P2
    P2 --> D2
    D2 --> P2
    P2 --> Customer
    
    Customer --> P3
    P3 --> D3
    D3 --> P3
    P3 --> Customer
    
    Customer --> P4
    P4 --> D4
    D4 --> P4
    P4 --> Customer
    
    Customer --> P5
    P5 --> P4
    
    Customer --> P7
    P7 --> D6
    
    Admin --> P6
    P6 --> D1
    P6 --> D2
    P6 --> D4
    P6 --> D6
    D1 --> P6
    D2 --> P6
    D4 --> P6
    D6 --> P6
    P6 --> Admin
    
    P3 --> D5
    D5 --> P3
```

## Level 2 DFD (Product Management Detail)

```mermaid
graph TB
    Customer((Customer))
    Admin((Admin))
    
    subgraph "2.0 Product Management"
        P21[2.1 Browse Products]
        P22[2.2 Search Products]
        P23[2.3 View Product Details]
        P24[2.4 Add Product]
        P25[2.5 Update Product]
        P26[2.6 Delete Product]
    end
    
    D2[(D2: Products)]
    
    Customer --> P21
    Customer --> P22
    Customer --> P23
    
    P21 --> D2
    P22 --> D2
    P23 --> D2
    
    D2 --> P21
    D2 --> P22
    D2 --> P23
    
    P21 --> Customer
    P22 --> Customer
    P23 --> Customer
    
    Admin --> P24
    Admin --> P25
    Admin --> P26
    
    P24 --> D2
    P25 --> D2
    P26 --> D2
    
    D2 --> P25
```

## Data Flow Descriptions:

### External Entities:
- **Customer**: End users who browse and purchase products
- **Admin**: System administrators who manage the platform

### Processes:
1. **User Authentication**: Login/registration validation
2. **Product Management**: Product CRUD operations
3. **Shopping Cart**: Cart item management
4. **Order Processing**: Order creation and management
5. **Payment Processing**: Payment validation and processing
6. **Admin Management**: Administrative operations
7. **Message System**: Customer support communication

### Data Stores:
- **D1: Users** - User account information
- **D2: Products** - Product catalog data
- **D3: Cart** - Shopping cart items
- **D4: Orders** - Order details and status
- **D5: Wishlist** - User wishlist items
- **D6: Messages** - Customer support messages

### Data Flows:
- **Customer to System**: Product requests, orders, payments, messages
- **System to Customer**: Product information, order status, confirmations
- **Admin to System**: Product updates, order management, user management
- **System to Admin**: Reports, analytics, order details, messages