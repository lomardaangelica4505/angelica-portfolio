# My Portfolio Website

Hi! Welcome to my personal portfolio website. This project is part of my IT 110 Progressive Portfolio Project.

I created this website to introduce myself, share my skills and interests, and showcase some of the projects I've worked on. Visitors can also contact me through the contact form.

# Features

- Home page with a short introduction
- About Me section
- Skills section
- Projects section
- Education and experience section
- Contact form for visitors
- Admin login and dashboard
- Add, edit, view, and delete portfolio projects
- FormKit validation for project forms
- Laravel Form Requests for server-side validation
- Private contact inbox
- View, mark as read, and delete contact messages
- Owner-only access to the dashboard and management pages
- Responsive layout for desktop, tablet, and mobile screens

# Technologies Used

- Laravel
- Vue.js 3
- Inertia.js
- TypeScript
- Tailwind CSS
- FormKit
- PHP
- SQLite
- HTML and CSS

# Database Setup

This project uses SQLite as its database.

1. Make sure SQLite is enabled in your PHP installation.
2. Set the database connection in your `.env` file:

   DB_CONNECTION=sqlite

3. Create the SQLite database file if it does not exist:

   New-Item database/database.sqlite -ItemType File

4. Run the migrations:

   php artisan migrate

# How to Run the Project

1. Clone or download this repository.
2. Open the project folder in your terminal.
3. Install the PHP dependencies:

   composer install

4. Install the JavaScript dependencies:

   npm install

5. Set up your environment file:

   cp .env.example .env

6. Generate the application key:

   php artisan key:generate

7. Run the database migrations:

   php artisan migrate

8. Build the frontend:

   npm run build

9. Start the project:

   composer run dev

10. Open http://localhost:8000 in your browser.

# Owner Account Setup

Public registration is disabled. An owner account must be created manually.

1. Make sure the database is set up.
2. Open the terminal and run:

   php artisan tinker

3. Create the first user account using the following command:

   App\Models\User::create(['name' => 'Portfolio Owner', 'email' => 'owner@example.com', 'password' => Illuminate\Support\Facades\Hash::make('your-password')]);

4. Use the email and password you created to log in.

Note: The first user must have ID 1 because the owner access middleware checks this ID.

# Screenshots

## Public Portfolio

![Public Portfolio](screenshots/portfolio.png)

## Admin Dashboard

![Admin Dashboard](screenshots/dashboard.png)

# Browser Testing

The following features were tested:

- Public portfolio displays correctly.
- Projects can be added, edited, viewed, and deleted.
- Project changes appear on the public portfolio after refreshing.
- Required fields display validation messages.
- Only the owner can access management pages.
- Contact form submissions are saved.
- Contact messages can be viewed and deleted.
- Messages can be marked as read.
- Read status remains saved after refreshing.
- Layout works on desktop, tablet, and mobile screens.

# Author

**Angelica Lomarda**

CCIS BSIS Student

This project is created for academic purposes as part of the IT 110 Progressive Portfolio Project.