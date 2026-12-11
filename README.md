# Blood Donor Finder and Request Management System
A web-based Blood Donor Finder and Request Management System developed to help connect blood donors with individuals who urgently need blood. The system provides donor registration, blood requests, donor search, notifications, and administrative management through a centralized web application.

## About the Project
The Blood Donor Finder System aims to make the process of finding blood donors more organized and efficient. It allows donors to register their information and availability, while requesters can search for matching donors and submit blood requests.
The system also includes an admin panel to manage users and monitor blood requests.

## Features
### 1. User Registration and Login
- Common registration system for donors and requesters.
- Role-based login and dashboard redirection.
- Secure password hashing.
- Session-based authentication.
### 2. Donor Management
- Donor profile management.
- Blood group and city information.
- Manage donor availability.
- Record last blood donation date.
- Donor notification consent.
### 3. Search Donors
- Search donors by blood group.
- Filter donors by city.
- Display available matching donors.
### 4. Blood Request Management
- Submit blood requests with patient and hospital details.
- Select blood group, city, units required, and urgency.
- Track request status.
- View and cancel personal blood requests.
### 5. Notification and Response System
- Send in-app notifications to matching donors.
- Donors can accept or decline blood requests.
- Track donor responses.
- Update request statuses.
### 6. Admin Dashboard
- View system statistics.
- Manage donor and requester accounts.
- Activate or deactivate user accounts.
- View and manage blood requests.
- Monitor request statuses.

## Technologies Used
| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive interface |
| JavaScript | Frontend interaction and Fetch API |
| PHP | Server-side processing |
| MySQL | Relational database management |
| XAMPP | Local development environment |
| phpMyAdmin | Database administration |
| Git and GitHub | Version control and project hosting |

## Database Structure
Database name: `blood_donor_db`
The project uses the following tables:
| Table | Description |
|---|---|
| `users` | Stores donor, requester, and admin accounts |
| `donors` | Stores donor-specific details |
| `blood_requests` | Stores blood request information |
| `notifications` | Stores donor notifications |
| `request_responses` | Stores donor acceptance and rejection responses |

### Database Relationships
- Each donor is associated with a user account.
- Each blood request belongs to a requester.
- Notifications connect matching donors with blood requests.
- Request responses record donor decisions.

## Project Setup and Installation
### Requirements
- Windows, Linux, or macOS
- XAMPP
- PHP
- MySQL
- Web browser

### Step 1: Clone the Repository
Open a terminal and run:
git clone https://github.com/Maryam-devloper/Blood-Management-System.git

### Step 2: Move the Project into XAMPP
Copy or move the downloaded project folder into:
C:\xampp\htdocs\

### Step 3: Start XAMPP
Open XAMPP Control Panel and start:
- Apache - MySQL

### Step 4: Create the Database
1. Open `http://localhost/phpmyadmin/`.
2. Create a database named `blood_donor_db`.
3. Import your database SQL backup if you have one.

### Step 5: Configure Database Connection
Open: php/db.php
Configure the database connection according to your local MySQL settings.

### Step 6: Run the Project
Open the following URL in your browser:
http://localhost/blood-donor-system/login.html
Register an account or log in using an existing account.

## User Roles
### Donor
- Register as a blood donor.
- Manage donor profile and availability.
- Receive blood request notifications.
- Accept or decline requests.
### Requester
- Register as a requester.
- Search for available donors.
- Submit blood requests.
- Track and cancel requests.
### Administrator
- Manage users.
- Monitor blood requests.
- View dashboard statistics.
- Activate or deactivate accounts.

## Project Architecture
The application follows a frontend-backend-database architecture:
Frontend   HTML + CSS + JavaScript
Backend    PHP
Database   MySQL
JavaScript communicates with PHP backend files using Fetch API. PHP processes requests and interacts with MySQL using PDO.

## Hosting
The project can run locally using XAMPP and can also be deployed to PHP/MySQL-compatible hosting services.
The local and online databases are separate and must be configured independently.
You can also run and use it using this Link:  https://blood.freedev.app/login.html

## Security Considerations
- Passwords are stored using password hashing.
- Session-based authentication is used.
- Role-based access protects dashboards and backend operations.
- Database queries use PDO prepared statements.
- Sensitive configuration files and real database records should not be published publicly.

## Future Improvements
- Email and SMS notifications.
- Advanced donor matching.
- Location-based donor search.
- Improved reporting and analytics.
- Blood donation history tracking.
- Additional security and verification features.

## Author
Developed as an academic Software Engineering project.
**Project:** Blood Donor Finder and Request Management System  
**Technologies:** HTML, CSS, JavaScript, PHP, MySQL


*This project is intended to support donor discovery and request coordination. Donor availability and blood compatibility should be verified before any donation.*
