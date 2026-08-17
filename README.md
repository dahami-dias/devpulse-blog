# DevPulse - Independent Technology & Code Platform

DevPulse is a professional, lightweight technology blog platform designed for developers to publish code notes, architecture thoughts, and technical tutorials.

Built with **HTML5, CSS3, JavaScript**, **PHP**, and **MySQL**.

---

## 🚀 Key Features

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

---

## 🗄️ Database Architecture

- **`user` Table**: `id`, `username`, `email`, `password`, `role`, `created_at`
- **`blogPost` Table**: `id`, `user_id`, `title`, `content`, `cover_image`, `created_at`, `updated_at`

---

## 🛠️ Quick Local Setup

1. Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```

2. Configure database credentials in `.env`:
   ```ini
   DB_HOST=localhost
   DB_NAME=tech_blog_db
   DB_USER=root
   DB_PASS=
   ```

3. Import `database/schema.sql` into MySQL:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

4. Serve the application:
   ```bash
   php -S localhost:8000
   ```
   Or place in XAMPP `htdocs` directory and open `http://localhost/blog-app/`.

---

## 🔑 Demo Author Accounts

- Username: `alex_dev` | Password: `Password123!`
- Username: `sarah_code` | Password: `Password123!`
