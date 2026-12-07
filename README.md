# Laravel Notes REST API

A secure, token-authenticated RESTful API for personal note management. Features Sanctum Bearer token authentication, user-isolated data storage, Eloquent ORM relationships, API Resource transformers, and PHPUnit test coverage.

---

## Features

* **Authentication via Laravel Sanctum:** Secure user registration, login, and Bearer token issuing.
* **Strict User Isolation:** Authenticated users can only read, create, update, and delete their own notes.
* **API Resource Transformers:** Normalized JSON response structure separated from database schema.
* **Data Validation:** Strict payload validation with standardized HTTP status codes (201, 204, 401, 403, 422).
* **Automated Feature Testing:** PHPUnit test suite covering authentication flows and isolated CRUD operations.

---

## API Endpoints

### Public Routes
* `POST /api/register` - Create user account and receive Bearer token
* `POST /api/login` - Authenticate user credentials and receive Bearer token

### Protected Routes (Requires `Authorization: Bearer <token>`)
* `POST /api/logout` - Revoke current access token
* `GET /api/user` - Get current authenticated user profile
* `GET /api/notes` - List notes belonging to the authenticated user
* `POST /api/notes` - Create a new note
* `GET /api/notes/{id}` - View specific note
* `PUT /api/notes/{id}` - Update existing note
* `DELETE /api/notes/{id}` - Delete note

---

## Example Requests

### Register
```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Developer",
    "email": "dev@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Create Note (Authenticated)
```bash
curl -X POST http://127.0.0.1:8000/api/notes \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <your-token>" \
  -d '{
    "title": "Architecture Overview",
    "content": "Verify Sanctum middleware security",
    "is_pinned": true
  }'
```

---

## License

MIT License.