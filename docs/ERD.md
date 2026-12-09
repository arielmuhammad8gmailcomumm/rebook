# ERD — REBOOK

5 tabel: `users`, `categories`, `books`, `orders`, `messages`.

## Diagram (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ BOOKS : "menjual"
    CATEGORIES ||--o{ BOOKS : "mengelompokkan"
    BOOKS ||--o{ ORDERS : "dipesan"
    USERS ||--o{ ORDERS : "membeli (buyer_id)"
    USERS ||--o{ ORDERS : "menjual (seller_id)"
    ORDERS ||--o{ MESSAGES : "punya percakapan"
    USERS ||--o{ MESSAGES : "mengirim (sender_id)"

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
        varchar phone
        varchar city
        text address
        varchar role
        datetime created_at
    }
    CATEGORIES {
        int id PK
        varchar name
    }
    BOOKS {
        int id PK
        int user_id FK
        int category_id FK
        varchar title
        varchar author
        text description
        int price
        varchar condition
        varchar image
        varchar status
        datetime created_at
    }
    ORDERS {
        int id PK
        int book_id FK
        int buyer_id FK
        int seller_id FK
        int price
        varchar status
        datetime created_at
    }
    MESSAGES {
        int id PK
        int order_id FK
        int sender_id FK
        text message
        varchar image
        datetime created_at
    }
```

## Catatan relasi

- `books.user_id` → `users.id` (penjual).
- `books.category_id` → `categories.id`.
- `orders.book_id` → `books.id`; `orders.buyer_id` & `orders.seller_id` → `users.id`.
- `messages.order_id` → `orders.id`; `messages.sender_id` → `users.id`.

## Enum / nilai status

| Entitas | Kolom | Nilai |
| --- | --- | --- |
| Buku | `status` | `available`, `reserved`, `sold` |
| Pesanan | `status` | `pending`, `accepted`, `rejected`, `completed`, `cancelled` |
| Buku | `condition` | Seperti Baru, Baik, Cukup, Ada Cacat |
| User | `role` | (mis. `user` / `admin`) |
