# DevPulse - Independent Technology & Code Platform

DevPulse is a professional, lightweight technology blog platform designed for developers to publish code notes, architecture thoughts, and technical tutorials.

Built with **HTML5, CSS3, JavaScript**, **PHP**, and **MySQL**.

---

Key Features

1. **Editorial Tech Identity**:
   - Clean serif typography (`Playfair Display`), crisp body text (`DM Sans`), and syntax-highlighted code blocks (`Fira Code`).
   - Featured article showcase hero grid + responsive story grid.

2. **User Authentication & Authorization**:
   - User registration, login, and logout.
   - Passwords hashed with BCrypt (`password_hash()`).
   - CSRF security token verification on all POST actions.
   - Author ownership protection (authors can edit and delete only their own published stories).

3. **Author Dashboard (`my-blogs.php`)**:
   - Clean management table displaying published articles, creation/updated timestamps, and instant action controls.

4. **Cover Image Support**:
   - Accepts both local image uploads (saved in `uploads/`) and external image URLs.

5. **Environment Configuration (`.env`)**:
   - Database credentials managed via `.env` environment variables and `.env.example` template.

## Database Architecture

- **`user` Table**: `id`, `username`, `email`, `password`, `role`, `created_at`
- **`blogPost` Table**: `id`, `user_id`, `title`, `content`, `cover_image`, `created_at`, `updated_at`

## Demo Author Accounts

- Username: `dahamidias` | Password: `Password123`
- Username: `ayodyadias` | Password: `Password456`
