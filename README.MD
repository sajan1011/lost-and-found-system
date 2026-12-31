# College Lost and Found System

A web application that helps students of Kathmandu BernHardt College report lost and found items and claim them. An admin reviews the claims.

## Features

**Students**
- Register and log in with a college email (`@kbc.edu.np`)
- Report lost or found items, with an optional image (JPG, PNG or WEBP, up to 5 MB)
- Browse items and submit claim requests for found items
- Edit and delete their own reports
- Track their claims

**Admin**
- Dashboard with totals for students, lost items, found items and pending claims
- Approve or reject claims
- Manage items and view registered students

## Technologies

HTML, CSS, PHP and MySQL

## Setup

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Clone the project into the `htdocs` folder:
   ```bash
   git clone https://github.com/sajan1011/lost-and-found-system.git
   ```
3. Open `http://localhost/phpmyadmin` and create a database named `lost_found_db`.
4. Import `database/lost_found_db.sql` into it.
5. Check the connection settings in `includes/db.php` (default: user `root`, empty password, port `3306`).
6. Visit `http://localhost/lost-and-found-system/`.

## Creating an admin account

1. Register a normal account on the website.
2. In phpMyAdmin, run this with your email:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'youremail@kbc.edu.np';
   ```
3. Log out and log in again.

## Folder structure

```
admin/      Admin pages
student/    Student pages
auth/       Login and registration handlers
includes/   Database connection and access checks
assets/     Stylesheets
uploads/    Uploaded item images
```

## Author

Sajan Shrestha, BCA semester project, Kathmandu BernHardt College (Tribhuvan University)