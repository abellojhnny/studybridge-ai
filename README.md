# StudyBridge AI

StudyBridge AI is a custom PHP MVC learning-resource platform with authentication, secure uploads, document verification, search, bookmarks, reviews, and administration.

## Requirements

- macOS or Windows XAMPP
- PHP 8.2 or 8.3
- MariaDB or MySQL
- PHP ZIP, MBString, OpenSSL, XML, PDO MySQL, and optional cURL extensions
- Apache with `mod_rewrite`

## Installation on XAMPP

1. Place the project in `htdocs/studybridge-ai`.
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/studybridge.sql`.
5. Copy `.env.example` to `.env`.
6. Set the database and base URL values in `.env`.

Default local configuration:

```text
BASE_URL=http://localhost/studybridge-ai/public
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=studybridge_ai
DB_USER=root
DB_PASS=
```

Open `http://localhost/studybridge-ai/public`.

## Optional External AI

Add these values to `.env` to enable external AI document analysis:

```text
AI_API_KEY=your_server_side_key
AI_API_ENDPOINT=https://api.openai.com/v1/chat/completions
AI_API_MODEL=gpt-4o-mini
```

Without `AI_API_KEY`, the app uses a clearly labeled basic keyword fallback. API keys must remain server-side.

## Demo Accounts

These accounts are demonstration data and should be changed or removed before production:

- Student: `student@studybridge.test` / `NewHashPass10`
- Admin: `admin@studybridge.test` / `HashPass10`

## Application Structure

```text
app/controllers/  Request handling
app/models/       PDO database operations
app/views/        Server-rendered presentation
app/core/         Application router and MVC bases
app/middleware/   Authentication and role guards
app/services/     Extraction and document analysis
config/           Application and database configuration
database/         phpMyAdmin SQL import
public/           Web document root and static assets
storage/uploads/  Protected uploaded documents
storage/extracted/Protected extracted text
storage/logs/     Application logs
tests/            CLI smoke tests
```

## Run Smoke Tests

Start the PHP server:

```bash
/Applications/XAMPP/xamppfiles/bin/php -S 127.0.0.1:8088 -t public public/router.php
```

In another terminal:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/studybridge-ai
/Applications/XAMPP/xamppfiles/bin/php tests/smoke_test.php
```

## Main Test Areas

- Authentication: register, login, logout, password reset
- Resources: upload, edit, ownership delete, secure download
- AI: PDF, DOCX, PPTX extraction and verification history
- Discovery: search, filters, sorting
- Engagement: bookmarks, reviews, download history
- Administration: role/status changes, moderation, reports, organizations

## Security Notes

- Uploaded files stay outside `public/` and are served through PHP.
- CSRF tokens protect state-changing POST requests.
- Passwords use `password_hash()` and `password_verify()`.
- Database operations use PDO prepared statements.
- Upload names are randomized; original names are sanitized for downloads.
- External AI keys remain in `.env` and server configuration.
- AI verification is a recommendation, not proof of factual accuracy or copyright ownership.
