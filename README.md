# mySpot

A small social media web app built with **PHP**, **MySQL** and plain **HTML/CSS**.
Users can sign up, publish posts, comment on posts and reply to comments.

---

## Features

**Authentication**
- Sign up with a username (3 to 50 characters) and a password (8 characters minimum)
- Passwords are hashed with `password_hash()` and checked with `password_verify()`
- Login / logout with PHP sessions (the session id is regenerated on login)
- Error messages for a wrong login and for a username that already exists

**Posts**
- Publish a post with an optional title and a content
- The home page shows all posts, newest first
- The author can delete their own posts

**Comments and replies**
- Comment on any post (logged-in users only)
- Reply to any comment, shown as `@user reply to @other : text date`
- The author can delete their own comments and replies
- Comment counter on each post ("No comment", "1 comment", "N comments")

**Profile page**
- Avatar with the first letter of the username, username, join date, number of posts
- List of the user's own posts with their date, comments and replies

**Interface**
- Navbar with an animated brand name and an avatar button
- Responsive design (tablet, phone, very small phones)
- Font Awesome icons and the Inter font

---

## Technologies

| Part | Technology |
|------|------------|
| Backend | PHP 8 (PDO, sessions) |
| Database | MySQL / MariaDB (utf8mb4) |
| Frontend | HTML5, CSS3 (variables, flexbox, media queries, animations) |
| Icons | Font Awesome 6.7.2 (CDN) |
| Font | Inter (Google Fonts) |
| Local server | XAMPP (Apache + MySQL) |

No framework and no JavaScript are used.

---

## Project structure

```
social-media/
├── actions/                       # Form handlers (POST only)
│   ├── comments-process.php         # add a comment
│   ├── comments-reply-process.php   # add a reply
│   ├── delete-comments-process.php  # delete a comment
│   ├── delete-post.php              # delete a post
│   ├── delete-response.php          # delete a reply
│   ├── login-process.php            # log in
│   ├── publish-process.php          # add a post
│   └── signup-process.php           # create an account
├── assets/
│   ├── css/
│   │   ├── global.css               # variables, reset, buttons, inputs
│   │   ├── nav.css                  # navbar
│   │   ├── index.css                # feed, posts, comments, replies
│   │   ├── profile.css              # profile page
│   │   ├── publish.css              # publish form
│   │   ├── login.css                # login form
│   │   └── signup.css               # signup form
│   ├── images/
│   └── js/
├── config/
│   └── database.php                 # PDO connection
├── database/
│   └── myspot.sql                   # database schema
├── includes/
│   ├── head.php                     # meta tags, global CSS, Font Awesome
│   └── nav.php                      # navbar
├── index.php                        # home feed
├── login.php
├── signup.php
├── publish.php
├── profile.php
├── logout.php
├── .gitignore
└── README.md
```

---

## Database

Database name: `myspot`

```
users ──< posts ──< comments ──< comment_responses
```

| Table | Columns |
|-------|---------|
| `users` | `id`, `username`, `password`, `created_at` |
| `posts` | `id_post`, `title`, `content`, `username`, `post_created_at` |
| `comments` | `id_comment`, `content`, `username`, `post_id` (FK), `comment_created_at` |
| `comment_responses` | `id_response`, `content`, `username`, `id_comment` (FK), `comment_created_at` |

Deleting a post must also delete its comments, and deleting a comment must delete its replies.
Use `ON DELETE CASCADE` on both foreign keys:

```sql
ALTER TABLE comments
  DROP FOREIGN KEY comments_ibfk_1,
  ADD CONSTRAINT comments_ibfk_1
    FOREIGN KEY (post_id) REFERENCES posts(id_post) ON DELETE CASCADE;

ALTER TABLE comment_responses
  DROP FOREIGN KEY comment_responses_ibfk_1,
  ADD CONSTRAINT comment_responses_ibfk_1
    FOREIGN KEY (id_comment) REFERENCES comments(id_comment) ON DELETE CASCADE;
```

---

## Installation

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy the project into `C:\xampp\htdocs\social-media`.
3. Open phpMyAdmin and import `database/myspot.sql`.
4. Check that the `posts` table has a `username` column and apply the `ON DELETE CASCADE` commands above.
5. Check the connection settings in `config/database.php`
   (default: `localhost`, user `root`, empty password, database `myspot`).
6. Open [http://localhost/social-media/](http://localhost/social-media/).

---

## How it works

1. Pages (`index.php`, `profile.php`, ...) load data with PDO and display it.
2. Forms send a `POST` request to a file in `actions/`.
3. The action file checks the session, runs a prepared SQL query, then redirects to the page.
4. The username of the logged-in user is stored in `$_SESSION["username"]`.

---

## Security

- SQL queries use prepared statements (protection against SQL injection)
- Passwords are hashed
- Output is escaped with `htmlspecialchars()` against XSS
- Posts can only be deleted by their author (`AND username = ?`)

---

## Author

**Younes**
