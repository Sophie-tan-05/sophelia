# Sophielia Aura — UML Diagrams

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        int id PK
        varchar full_name
        varchar email UK
        varchar password
        varchar phone
        text address
        enum role
        int reward_points
        timestamp created_at
    }

    ORDERS {
        int id PK
        int user_id FK
        varchar customer_name
        varchar customer_email
        varchar customer_contact
        text delivery_address
        decimal total_amount
        timestamp created_at
    }

    ORDER_ITEMS {
        int id PK
        int order_id FK
        varchar product_name
        decimal unit_price
        int quantity
    }

    USERS ||--o{ ORDERS : "places (user_id SET NULL on delete)"
    ORDERS ||--|{ ORDER_ITEMS : "contains (CASCADE on delete)"
```

---

## 2. Use Case Diagram

```mermaid
graph LR
    Guest(["👤 Guest"])
    User(["🔐 Logged-in User"])
    Admin(["🛡️ Admin"])

    subgraph System ["Sophielia Aura System"]
        UC1["Browse Shop & Categories"]
        UC2["Add Items to Cart"]
        UC3["Checkout as Guest"]
        UC4["Register Account"]
        UC5["Login"]

        UC6["Checkout & Save Order to DB"]
        UC7["Earn Reward Points"]
        UC8["View Order History"]
        UC9["Edit Profile & Password"]
        UC10["View Dashboard"]
        UC11["Logout"]

        UC12["View All Users"]
        UC13["Edit Any User"]
        UC14["Delete User"]
        UC15["View All Orders"]
        UC16["Delete Order"]
    end

    Guest --> UC1
    Guest --> UC2
    Guest --> UC3
    Guest --> UC4
    Guest --> UC5

    User --> UC1
    User --> UC2
    User --> UC6
    User --> UC7
    User --> UC8
    User --> UC9
    User --> UC10
    User --> UC11

    Admin --> UC1
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
```

---

## 3. Sequence Diagram — User Login Flow

```mermaid
sequenceDiagram
    actor User
    participant login.php
    participant session_check.php
    participant db.php
    participant MySQL

    User->>login.php: POST email + password
    login.php->>db.php: getDB()
    db.php->>MySQL: Connect (127.0.0.1:3306)
    MySQL-->>db.php: PDO connection
    db.php-->>login.php: $pdo

    login.php->>MySQL: SELECT id, full_name, password, role WHERE email = ?
    MySQL-->>login.php: User row (or false)

    alt Credentials valid
        login.php->>login.php: password_verify($input, $hash)
        login.php->>login.php: session_regenerate_id(true)
        login.php->>login.php: Store user_id, user_name, role, last_activity in $_SESSION
        alt role = admin
            login.php-->>User: Redirect → admin.php
        else role = user
            login.php-->>User: Redirect → dashboard.php
        end
    else Credentials invalid
        login.php-->>User: Show error message
    end
```

---

## 4. Sequence Diagram — User Registration Flow

```mermaid
sequenceDiagram
    actor User
    participant register.php
    participant db.php
    participant MySQL

    User->>register.php: GET (visit page)
    register.php-->>User: Display registration form

    User->>register.php: POST full_name, email, phone, address, password, password2

    register.php->>register.php: Validate full_name (min 2 chars)
    register.php->>register.php: Validate email (filter_var)
    register.php->>db.php: getDB()
    db.php->>MySQL: Connect
    register.php->>MySQL: SELECT id WHERE email = ? (duplicate check)
    MySQL-->>register.php: Row or empty

    register.php->>register.php: Validate phone (regex)
    register.php->>register.php: Validate address (not empty)
    register.php->>register.php: Validate password (min 8, uppercase, number)
    register.php->>register.php: Check passwords match

    alt Validation passed
        register.php->>register.php: password_hash($password, PASSWORD_DEFAULT)
        register.php->>MySQL: INSERT INTO users (full_name, email, password, phone, address)
        MySQL-->>register.php: Success
        register.php-->>User: Show success message + link to login
    else Validation failed
        register.php-->>User: Re-render form with field-level error messages
    end
```

---

## 5. Sequence Diagram — Checkout & Order Saving Flow

```mermaid
sequenceDiagram
    actor User
    participant cart.php
    participant db.php
    participant MySQL

    User->>cart.php: GET (view cart)
    cart.php->>cart.php: Read $_SESSION['cart']

    alt User is logged in
        cart.php->>MySQL: SELECT full_name, email, phone, address WHERE id = ?
        MySQL-->>cart.php: User data for pre-fill
    end

    cart.php-->>User: Display cart items + pre-filled checkout form

    User->>cart.php: POST checkout form
    cart.php->>cart.php: Validate name, email, contact, address

    alt Validation passed
        cart.php->>cart.php: Calculate shipping (free if >= RM150)
        cart.php->>db.php: getDB()
        db.php->>MySQL: Connect
        cart.php->>MySQL: BEGIN TRANSACTION
        cart.php->>MySQL: INSERT INTO orders (user_id, name, email, contact, address, total)
        MySQL-->>cart.php: $orderId (lastInsertId)

        loop For each cart item
            cart.php->>MySQL: INSERT INTO order_items (order_id, product_name, unit_price, qty)
        end

        alt User is logged in
            cart.php->>MySQL: UPDATE users SET reward_points = reward_points + floor(total)
        end

        cart.php->>MySQL: COMMIT
        cart.php->>cart.php: Clear $_SESSION['cart']
        cart.php-->>User: Show order confirmation + points earned
    else Validation failed
        cart.php-->>User: Show error messages, keep cart intact
    end
```

---

## 6. Sequence Diagram — Session Timeout Flow

```mermaid
sequenceDiagram
    actor User
    participant AnyPage
    participant session_check.php

    User->>AnyPage: Visit protected page (after inactivity)
    AnyPage->>session_check.php: checkSessionTimeout()
    session_check.php->>session_check.php: time() - $_SESSION['last_activity'] > 1800?

    alt Session timed out (> 30 minutes)
        session_check.php->>session_check.php: session_unset()
        session_check.php->>session_check.php: session_destroy()
        session_check.php-->>User: Redirect → login.php?timeout=1&next=[current_url]
        User->>login.php: Views timeout warning message
    else Session still active
        session_check.php->>session_check.php: Update $_SESSION['last_activity'] = time()
        session_check.php-->>AnyPage: Continue loading page
        AnyPage-->>User: Display page normally
    end
```

---

## 7. System Component / Page Flow Diagram

```mermaid
graph TD
    A["index.php\n(Homepage)"]
    B["shop.php\n(Browse Products)"]
    C["cart.php\n(Cart + Checkout)"]
    D["cart_actions.php\n(Add / Remove / Clear)"]
    E["login.php"]
    F["register.php"]
    G["logout.php"]
    H["dashboard.php\n(User Account)"]
    I["admin.php\n(Admin Panel)"]
    J["admin_edit_user.php\n(Edit User)"]

    subgraph Shared ["Shared Includes"]
        K["header.php"]
        L["footer.php"]
        M["db.php"]
        N["session_check.php"]
    end

    A -->|"Shop Now"| B
    B -->|"Add to Cart POST"| D
    D -->|"Redirect back"| B
    B -->|"Cart icon"| C
    C -->|"Checkout POST"| C
    C -->|"Not logged in"| E
    E -->|"role=user"| H
    E -->|"role=admin"| I
    E -->|"New user?"| F
    F -->|"Success"| E
    H -->|"Logout"| G
    I -->|"Edit user"| J
    J -->|"Save / Back"| I
    I -->|"Logout"| G
    G -->|"Redirect"| E

    K -.->|"included by"| A
    K -.->|"included by"| B
    K -.->|"included by"| C
    K -.->|"included by"| H
    K -.->|"included by"| I
    M -.->|"required by"| C
    M -.->|"required by"| H
    M -.->|"required by"| I
    N -.->|"required by"| H
    N -.->|"required by"| I
    N -.->|"required by"| C
```

---

## 8. Admin Panel — Activity Diagram

```mermaid
flowchart TD
    Start([Admin visits admin.php]) --> AuthCheck{Is user admin?}
    AuthCheck -->|No| Redirect[Redirect to dashboard.php]
    AuthCheck -->|Yes| TimeoutCheck{Session timed out?}
    TimeoutCheck -->|Yes| LoginRedirect[Redirect to login.php]
    TimeoutCheck -->|No| LoadPanel[Load admin panel]

    LoadPanel --> FetchUsers[Fetch all users from DB]
    LoadPanel --> FetchOrders[Fetch all orders from DB]

    FetchUsers --> DisplayPanel[Display stats + tables]
    FetchOrders --> DisplayPanel

    DisplayPanel --> AdminAction{Admin clicks...}

    AdminAction -->|Edit User| EditPage[Go to admin_edit_user.php]
    EditPage --> EditForm[Show edit form with current data]
    EditForm --> SubmitEdit{Submit edit form}
    SubmitEdit -->|Validation fails| EditForm
    SubmitEdit -->|Validation passes| SaveUser[UPDATE users in DB]
    SaveUser --> BackToAdmin[Redirect back to admin.php]

    AdminAction -->|Delete User| ConfirmDelete{JS confirm dialog}
    ConfirmDelete -->|Cancel| DisplayPanel
    ConfirmDelete -->|Confirm| CheckSelf{Deleting self?}
    CheckSelf -->|Yes - blocked| DisplayPanel
    CheckSelf -->|No| DeleteUser[DELETE FROM users WHERE id]
    DeleteUser --> BackToAdmin

    AdminAction -->|Delete Order| ConfirmOrderDelete{JS confirm dialog}
    ConfirmOrderDelete -->|Cancel| DisplayPanel
    ConfirmOrderDelete -->|Confirm| DeleteOrder[DELETE FROM orders WHERE id]
    DeleteOrder --> BackToAdmin

    BackToAdmin --> LoadPanel
```
