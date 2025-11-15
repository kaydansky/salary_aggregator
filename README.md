# Salary Aggregator

A PHP web application for aggregating and managing salary data from multiple sources (Glassdoor, Indeed, Paysa, Payscale) across different companies and job titles.

## Features

- Import salary data via CSV upload
- Hierarchical data organization (Company → Job → Job Title → Website Sources)
- View aggregated salary information by company and position
- Track salary data from multiple websites with timestamps
- Error logging and session-based messaging

## Requirements

- PHP 7.0+
- MySQL 5.6+
- Apache/Nginx with mod_rewrite enabled
- Laragon or similar local development environment

## Installation

1. Clone or copy the project to your web server directory:
   ```
   c:\laragon\www\salary_aggregator
   ```

2. Create a MySQL database named `salary`:
   ```sql
   CREATE DATABASE salary;
   ```

3. Import the database schema:
   ```
   mysql -u root -p salary < application/database/create_tables.sql
   ```

4. Configure database credentials in `config/database/database.php`:
   ```php
   'hostname' => 'localhost',
   'database' => 'salary',
   'username' => 'root',
   'password' => ''
   ```

5. Ensure write permissions for the `errors/` directory

6. Access the application at `http://localhost/salary_aggregator`

## Project Structure

```
salary_aggregator/
├── application/
│   ├── controllers/     # Request routing and business logic
│   ├── database/        # SQL schema and queries
│   ├── models/          # Data models and database interactions
│   └── views/           # HTML templates, CSS, JS, images
├── config/              # Application and database configuration
├── errors/              # Error logs and CSV error tracking
├── .htaccess            # URL rewriting rules
└── index.php            # Application entry point
```

## Usage

### Home Page
View the hierarchical tree of companies, jobs, and salary data from various sources.

### Upload CSV
Navigate to `/source` to upload a CSV file containing salary data. The CSV should include:
- Company name
- Job title
- Website source
- Salary amount
- URL
- Date

## Configuration

Edit `config/config.php` to customize:
- Directory paths
- Timezone (default: America/Los_Angeles)
- Email settings
- Error logging paths

## Database Schema

- `company` - Company information
- `job` - Job categories
- `job_title` - Specific job titles
- `website` - Salary data from various sources
- `company_job` - Company-Job relationships

## Author

Alex Kaydansky <kaydansky@gmail.com>

## License

Proprietary - All rights reserved