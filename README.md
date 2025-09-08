#  Laravel Multi-Company API

A simple multi-tenant Laravel REST API built using Sanctum and MySQL.  
This API allows users to create and manage multiple companies, switch active companies, and ensures all operations are scoped to the active company.


## Setup Instructions

### 1. Clone the repository:

git clone https://github.com/your-username/your-repo-name.git
cd your-repo-name

2. Install dependencies:

composer install
3. Create .env file:

cp .env.example .env

4. Generate app key:
php artisan key:generate

5. Configure database in .env:
DB_DATABASE=mtenant
DB_USERNAME=root
DB_PASSWORD=

6. Run migrations:
php artisan migrate

7. Start the server:
php artisan serve


Authentication Endpoints

| Method | Endpoint  | Description             |
| ------ | --------- | ----------------------- |
| POST   | /register | Register a new user     |
| POST   | /login    | Login and receive token |
| POST   | /logout   | Logout the user         |


| Method | Endpoint               | Description                       |
| ------ | ---------------------- | --------------------------------- |
| GET    | /companies             | List companies for logged-in user |
| POST   | /companies             | Create a new company              |
| GET    | /companies/{id}        | View a specific company           |
| PUT    | /companies/{id}        | Update company details            |
| DELETE | /companies/{id}        | Delete (soft delete) a company    |
| POST   | /companies/active/{id} | Set active company                |


Multi-Tenant Logic:-

Each user can create and manage multiple companies.

users table has a column active_company_id.

A company can only be set as active if it belongs to the user.

All feature modules use active_company_id for data filtering.

Data Scoping

A user can only access and modify their own companies.

Data operations (e.g., future features like invoices, projects) are automatically scoped using the active company ID.
I am Giving Here the folder structure for refrence:-
app/
├── Http/
│   ├── Controllers/
│   │   ├── CompanyController.php
│   │   └── ActiveCompanyController.php
│   └── Middleware/
│       └── EnsureActiveCompanyIsSet.php

routes/
└── api.php

database/
└── migrations/
    ├── create_users_table.php
    ├── create_companies_table.php
    └── ...

Name: Shikha Pandey

GitHub:   https://github.com/rshikhaa/MultiTenant.git   
