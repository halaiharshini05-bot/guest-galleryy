# Architecture

## Stack
- **Frontend:** HTML5, CSS3, vanilla JavaScript. This keeps the interface lightweight and understandable.
- **Backend:** PHP with PDO prepared statements for server-side validation and database access.
- **Database:** MySQL/MariaDB with InnoDB foreign keys.
- **Runtime:** Apache + PHP through XAMPP on Windows.
- **Storage:** Local filesystem for image bytes; relational database for ownership, consent and metadata.

## Main components
- `visitor/`: registration, PIN login, upload, personal gallery and deletion requests.
- `admin/`: admin login, overview, visitor/photo management and deletion-request processing.
- `slideshow/`: full-screen shared display.
- `api/`: JSON feed and consent-checked image delivery for the slideshow.
- `config/`: database connection and shared bootstrap.
- `uploads/`: private image storage.

## Data model
```mermaid
erDiagram
  VISITORS ||--o{ PHOTOS : uploads
  VISITORS ||--o{ CONSENTS : records
  VISITORS ||--o{ DELETION_REQUESTS : submits
  PHOTOS ||--o{ DELETION_REQUESTS : requested_for
  VISITORS {
    bigint id PK
    varchar visitor_code UK
    varchar name
    varchar pin_hash
    boolean public_display
    boolean show_previous
  }
  PHOTOS {
    bigint id PK
    bigint visitor_id FK
    varchar stored_path
    varchar mime_type
    bigint file_size
    boolean public_display
    datetime created_at
  }
  ADMINS {
    bigint id PK
    varchar username UK
    varchar password_hash
  }
  CONSENTS {
    bigint id PK
    bigint visitor_id FK
    boolean public_display
    boolean show_previous
    datetime consented_at
  }
  DELETION_REQUESTS {
    bigint id PK
    bigint photo_id FK
    bigint visitor_id FK
    varchar status
    datetime requested_at
    datetime processed_at
  }
```

## Request flow
1. Visitor registration stores a hashed PIN and consent choice.
2. Authenticated visitor uploads a file; PHP validates it and stores the file in a non-public folder, then inserts metadata with the session visitor ID.
3. The slideshow fetches the FIFO list of photos marked for public display.
4. Each slideshow image request independently checks that the photo and visitor have public-display consent.
5. Visitor deletion requests enter a pending queue; admin approves/rejects them.
