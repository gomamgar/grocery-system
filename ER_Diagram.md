# Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ CART : has
    USERS ||--o{ WISHLIST : has
    USERS ||--o{ MESSAGE : sends
    PRODUCTS ||--o{ CART : contains
    PRODUCTS ||--o{ WISHLIST : contains

    USERS {
        int id PK
        varchar name
        varchar email
        varchar password
        varchar user_type
        varchar image
    }

    PRODUCTS {
        int id PK
        varchar name
        varchar category
        varchar details
        int price
        varchar image
    }

    ORDERS {
        int id PK
        int user_id FK
        varchar name
        varchar number
        varchar email
        varchar method
        varchar address
        varchar total_products
        int total_price
        varchar placed_on
        varchar payment_status
        varchar delivery_status
    }

    CART {
        int id PK
        int user_id FK
        int pid FK
        varchar name
        int price
        int quantity
        varchar image
    }

    WISHLIST {
        int id PK
        int user_id FK
        int pid FK
        varchar name
        int price
        varchar image
    }

    MESSAGE {
        int id PK
        int user_id FK
        varchar name
        varchar email
        varchar number
        varchar message
    }
```

## Relationships:
- **USERS to ORDERS**: One-to-Many (One user can place multiple orders)
- **USERS to CART**: One-to-Many (One user can have multiple cart items)
- **USERS to WISHLIST**: One-to-Many (One user can have multiple wishlist items)
- **USERS to MESSAGE**: One-to-Many (One user can send multiple messages)
- **PRODUCTS to CART**: One-to-Many (One product can be in multiple carts)
- **PRODUCTS to WISHLIST**: One-to-Many (One product can be in multiple wishlists)
