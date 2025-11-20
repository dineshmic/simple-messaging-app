# Mini Messaging App

Simple PHP + MySQL messaging application with user registration, profiles, and real-time chat.

## Setup

1. **Create database:**
   ```sql
   -- Import db.sql or run:
   CREATE DATABASE msgb;
   ```

2. **Import schema:**
   - Use phpMyAdmin or MySQL CLI to import `db.sql`

3. **Configure database:**
   - Edit `config.php` if your MySQL credentials differ from defaults

4. **Set permissions:**
   - Ensure `uploads/` folders are writable

5. **Access:**
   - Open `http://localhost/msgb/` in your browser

## Features

- User registration with email validation
- Password hashing (bcrypt)
- Profile management with avatar upload
- Real-time messaging (AJAX polling every 3s)
- Message seen/unseen status
- Image messages
- Last message preview
- Unread message count

## File Structure

```
msgb/
├── index.php          # Main router
├── config.php         # Database & helpers
├── header.php         # Layout header
├── footer.php         # Layout footer (includes JS)
├── login.php          # Login page
├── register.php       # Registration page
├── profile.php        # Profile management
├── users.php          # Users list with previews
├── chat.php           # Chat interface
├── api.php            # AJAX endpoints
├── db.sql             # Database schema
└── uploads/           # User uploads
    ├── avatars/       # Profile pictures
    └── messages/      # Message images
```

## Default DB Config

- Host: 127.0.0.1
- User: root
- Pass: (empty)
- DB: msgb
