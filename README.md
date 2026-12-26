# Personal Portfolio with Admin Dashboard

Lyndy Fe B. Salise

Final project 

IT 110 - Web Systems and Technologies 

Mr. El Villacampa


A public portfolio with a private page where the owner can add, edit, and delete projects.

## Features

- Public portfolio with profile, skills, and saved projects
- Manage Projects page in the sidebar for adding, editing, and deleting projects
- Server-side validation with Laravel Form Requests
- Project management restricted to one owner

Built with the Laravel Vue Starter Kit, Inertia, Vue, and FormKit.

## Setup

Requires PHP 8.4.1 or newer, Composer, and Node.js.

1. Clone the repository and open its folder.
2. Run `composer run setup`. This installs the packages, creates `.env`, generates the app key, runs the migrations, and builds the frontend.

## Database

This project uses SQLite, so no separate database server is needed. PHP's SQLite extension (`pdo_sqlite`) must be enabled.

`.env` should contain:

    DB_CONNECTION=sqlite

The database file is `database/database.sqlite`. If it's missing, create an empty file with that name, then run `php artisan migrate`. The table definitions are in `database/migrations`, and the sample data is in `database/seeders`.

## Create the demo owner account

1. In `.env`, set your own values:

       OWNER_EMAIL="owner@example.com"
       OWNER_PASSWORD="choose-a-password"

2. Run `php artisan db:seed`. This creates the owner account and three sample projects.

## Run

Run `composer run dev`, then open http://localhost:8000. Sign in at http://localhost:8000/login and open **Manage Projects** from the sidebar.

## Screenshots

![Public portfolio](screenshots/portfolio.png)

![Dashboard with Manage Projects](screenshots/dashboard.png)

## Browser checks

| Check | Result |
|---|---|
| Add, edit, and delete a project, then refresh the public portfolio | / Passed: each change appeared after a refresh |
| Submit a project without a title | / Passed: an error appeared and nothing was saved |
| Open Manage Projects while signed out | / Passed: the login page appeared |
| Open Manage Projects as a non-owner | / Passed: access was denied (403) |
| Phone and desktop widths | / Passed: both pages were usable |

## Video demonstration

Video link --> https://drive.google.com/drive/folders/1KJc1MH-dRablaRMelcLQkYS7ypjaanX5?usp=sharing
