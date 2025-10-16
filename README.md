🧩 Mini Issue Tracker 

A simple and modular Project Management System built with Laravel, designed to handle projects, issues, users, and labels with clean architecture and scalable relationships.

🚀 Features

Projects

Create, update, and archive projects

Each project can have multiple users

Users can have roles such as owner, developer, or viewer

Users

Each user can belong to multiple projects

Users can be assigned to specific issues

Issues

Create and manage issues (tasks) within a project

Each issue includes:

Title

Description

Status (todo, in_progress, done)

Priority (low, medium, high)

Assigned user

Unique code

Issues can have multiple labels

Labels

Custom labels for categorizing or tagging issues

Each issue can have multiple labels

🏗️ Technologies Used

Laravel 12

PHP 8.2+

MySQL (or any supported database)

Laravel Sanctum for authentication

Eloquent ORM for database relationships

📦 Installation

Clone the repository:

git clone https://github.com/moumenahl/mini-issue-tracker.git
cd mini-issue-tracker


Install dependencies:

composer install


Copy the environment file:

cp .env.example .env


Set up your database credentials in .env.

Run migrations:

php artisan migrate


Start the development server:

php artisan serve

🔑 Authentication

This project uses Laravel Sanctum.

Register or log in to receive an API token.

Include the token in your API requests as:

Authorization: Bearer {token}

📚 API Modules
Module	Description
Auth	Register, Login, Logout
Projects	CRUD operations, add users, view archived/active projects
Issues	CRUD operations, change status, assign users
Labels	Create and assign labels to issues
📁 Example Request (Create Issue)
POST /api/issues
Authorization: Bearer {token}
Content-Type: application/json

{
  "project_id": 1,
  "title": "Fix login bug",
  "description": "Error on user login form",
  "priority": "high",
  "assigned_to": 2,
  "status": "in_progress"
}

🧠 Project Structure (Main Parts)
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── ProjectController.php
│   │   ├── IssueController.php
│   │   └── LabelController.php
│   ├── Requests/
│   │   ├── IssueStoreRequest.php
│   │   ├── IssueUpdateRequest.php
│   │   └── ProjectStoreRequest.php
├── Models/
│   ├── Project.php
│   ├── Issue.php
│   ├── Label.php
│   └── User.php
└── Services/
    ├── ProjectService.php
    ├── IssueService.php
    └── LabelService.php