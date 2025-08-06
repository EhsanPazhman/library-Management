# 📚 Library Management System – Custom PHP MVC Project

This is a personal project built with plain PHP as a way to practice and understand **Object-Oriented Programming (OOP)**, basic **MVC architecture**, and how web applications are structured under the hood — especially before transitioning into frameworks like **Laravel**.

The main focus of this project has been on the **backend logic**, with minimal emphasis on frontend styling. It's a work-in-progress and may be extended in the future using Laravel and improved UI/UX practices.

---

## 🔑 Key Features (So Far)

- Custom-built MVC structure (no framework)
- User authentication (register/login)
- Manage books, members, categories, borrowing records
- Server-side form validation
- Modular views with reusable layout components
- Structured routing system using custom Router class
- Basic error pages: 403, 404, 500
- Clean and organized project architecture

> 📌 *Note: Although there's a placeholder for "recent activity" in the dashboard, it hasn't been fully developed yet. This might be added in future versions.*

---

## 🧠 Folder Structure Overview

```text
├── App/
│   ├── Controllers/       → Auth & admin area logic
│   ├── Models/            → Book, Member, Category, Borrowing, etc.
│   ├── Views/             → Modular PHP views (auth, admin, errors)
│   └── Utils/             → Validation and helper classes
├── bootstrap/             → App initializer
├── config/                → DB configuration
├── core/                  → Custom Request, Route, and Router classes
├── routes/                → Application routes (web.php)
├── database/              → SQL dump file for setup
├── public/                → Entry point + CSS/JS assets
├── helpers/               → Global helper functions
├── storage/               → File uploads
├── autoload.php           → Custom class autoloader
└── index.php              → Main entry point
```

---

## ⚙️ Technologies Used

- PHP 7+
- MySQL
- Custom OOP MVC Pattern
- HTML/CSS/JS (simple UI, no frontend frameworks)
- Apache / `.htaccess` for routing

---

## 🔧 Setup Instructions

1. Clone or download the project:
   ```bash
   git clone https://github.com/EhsanPazhman/library-Management.git
   ```

2. Place the project inside your server root (`htdocs/`, `www/`, etc.)

3. Import the database:
   - Create a new MySQL database
   - Import the SQL file from:
     ```
     /database/librarymanagement.sql
     ```

4. Update your DB credentials in:
   ```
   config/Database.php
   ```

5. Access the project from your browser:
   ```
   http://localhost/library-Management/public/
   ```

---

## ✍️ Future Plans

- Rewriting this system using **Laravel** for better structure and scalability
- Adding dashboard analytics (like recent activity, borrowing stats)
- Improving UI using a frontend framework or template (e.g., Bootstrap or Tailwind)
- API support (possibly RESTful or JSON endpoints)
- Role-based access control (admin vs. user)

---

## 🙋‍♂️ Why I Built This

As a backend learner with a background in PHP, I wanted to go beyond tutorials and build something practical from scratch. This project helped me understand:
- The real-world flow of web apps
- Organizing code in an MVC-like way
- Preparing for more advanced tools like Laravel

---

## 📄 License

This project is open-source and free to use under the [MIT License](LICENSE).

---

## 👤 Author

Developed by [Ehsan Pazhman](https://github.com/EhsanPazhman)
