# Use Case Diagram

```mermaid
graph TB
    Customer((Customer))
    Admin((Admin))
    
    subgraph "E-Commerce System"
        UC1[Register/Login]
        UC2[Browse Products]
        UC3[Search Products]
        UC4[Add to Cart]
        UC5[Add to Wishlist]
        UC6[Place Order]
        UC7[Make Payment]
        UC8[Track Order]
        UC9[Contact Support]
        UC10[View Order History]
        
        UC11[Admin Login]
        UC12[Manage Products]
        UC13[Manage Orders]
        UC14[Update Payment Status]
        UC15[Update Delivery Status]
        UC16[Manage Users]
        UC17[View Dashboard]
        UC18[View Messages]
        UC19[Generate Reports]
    end
    
    Customer --> UC1
    Customer --> UC2
    Customer --> UC3
    Customer --> UC4
    Customer --> UC5
    Customer --> UC6
    Customer --> UC7
    Customer --> UC8
    Customer --> UC9
    Customer --> UC10
    
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
    Admin --> UC17
    Admin --> UC18
    Admin --> UC19
    
    UC6 --> UC7
    UC7 --> UC8
```

## Use Case Descriptions:

### Customer Use Cases:
1. **Register/Login**: User authentication and account creation
2. **Browse Products**: View available products by category
3. **Search Products**: Find specific products
4. **Add to Cart**: Add products to shopping cart
5. **Add to Wishlist**: Save products for later
6. **Place Order**: Complete purchase process
7. **Make Payment**: Process payment for orders
8. **Track Order**: Monitor order and delivery status
9. **Contact Support**: Send messages to admin
10. **View Order History**: See past orders

### Admin Use Cases:
1. **Admin Login**: Administrative access
2. **Manage Products**: CRUD operations on products
3. **Manage Orders**: View and process orders
4. **Update Payment Status**: Change payment status
5. **Update Delivery Status**: Track delivery progress
6. **Manage Users**: View and manage user accounts
7. **View Dashboard**: See system statistics
8. **View Messages**: Read customer messages
9. **Generate Reports**: View business analytics