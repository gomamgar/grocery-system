# System Flowchart

```mermaid
flowchart TD
    A[Start] --> B[User Access System]
    B --> C{User Type?}
    
    C -->|Customer| D[Customer Registration/Login]
    C -->|Admin| E[Admin Login]
    
    D --> F[Browse Products]
    F --> G{Action?}
    
    G -->|View Details| H[Product Details]
    G -->|Add to Cart| I[Shopping Cart]
    G -->|Add to Wishlist| J[Wishlist]
    G -->|Search| K[Search Results]
    
    H --> G
    K --> G
    J --> G
    
    I --> L{Checkout?}
    L -->|Yes| M[Checkout Process]
    L -->|No| G
    
    M --> N[Enter Shipping Details]
    N --> O[Select Payment Method]
    O --> P[Place Order]
    P --> Q[Order Confirmation]
    Q --> R[Order Tracking]
    
    E --> S[Admin Dashboard]
    S --> T{Admin Action?}
    
    T -->|Manage Products| U[Product Management]
    T -->|Manage Orders| V[Order Management]
    T -->|Manage Users| W[User Management]
    T -->|View Messages| X[Message Management]
    T -->|View Reports| Y[Reports & Analytics]
    
    U --> Z[Add/Edit/Delete Products]
    V --> AA[Update Payment/Delivery Status]
    W --> BB[View User Details]
    X --> CC[Respond to Messages]
    Y --> DD[View Statistics]
    
    Z --> T
    AA --> T
    BB --> T
    CC --> T
    DD --> T
    
    R --> EE[End]
    T -->|Logout| EE
    G -->|Logout| EE
```

## Process Flow Description:

### Customer Flow:
1. **Access System** → User enters the e-commerce website
2. **Registration/Login** → Customer creates account or logs in
3. **Browse Products** → View product catalog
4. **Product Actions** → Add to cart, wishlist, or view details
5. **Checkout Process** → Complete purchase with shipping and payment
6. **Order Tracking** → Monitor order status and delivery

### Admin Flow:
1. **Admin Login** → Administrative access to system
2. **Dashboard** → View system overview and statistics
3. **Management Actions** → Manage products, orders, users, messages
4. **Status Updates** → Update payment and delivery status
5. **Reports** → View business analytics and reports

### Key Decision Points:
- **User Type**: Determines access level (Customer vs Admin)
- **Customer Actions**: Browse, cart, wishlist, checkout decisions
- **Admin Actions**: Management task selection
- **Checkout Decision**: Continue shopping or proceed to payment