# College Shiksha

A PHP-based web application designed to provide a simple platform for student login, registration, and college-related information through a College Predictor interface.

## Project Overview

**College Shiksha** is a web application developed using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap.

The application includes:
- User Registration (Sign Up)
- User Authentication (Login)
- Session Management
- Logout Functionality
- MySQL Database Integration
- College Predictor Interface
- Responsive navigation using Bootstrap

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Web page structure |
| CSS3 | Styling and layout |
| JavaScript | Frontend interactions |
| Bootstrap 4 | Responsive UI |
| Apache | Web server |
| Docker | Application containerization |
| Docker Compose | Multi-container management |

## Project Structure

```text
College-Shiksha/
│
├── login.php
├── home.php
├── logout.php
├── practice.php
│
├── Login.css
├── Home.css
├── Login.js
│
├── jagran_logo1.jpg
├── usertable.sql
│
├── Dockerfile
├── docker-compose.yml
│
└── README.md
```

*Note: Adjust the structure according to the actual files in your repository.*

## Application Requirements

To run this project without Docker, you need:

- PHP 8.2 or compatible version
- Apache Web Server
- MySQL 8.0
- PHP MySQLi extension
- Web browser

## Docker Requirements

To containerize and run this application, you need:

1. Docker Desktop or Docker Engine
2. Docker Compose
3. Git (optional, for cloning the repository)

### Docker Architecture

The application uses two separate containers:

```text
             USER
               |
               v
        Web Browser
               |
               v
       localhost:8080
               |
               v
      +------------------+
      |   WEB CONTAINER  |
      |                  |
      |  Apache + PHP    |
      |  College Shiksha |
      +------------------+
               |
               | MySQL Connection
               |
               v
      +------------------+
      |   DB CONTAINER   |
      |                  |
      |     MySQL 8.0    |
      |                  |
      +------------------+
               |
               v
          mysql_data
         (DB Volume)
```

## Docker Setup Instructions

### Step 1: Clone the Repository

```bash
git clone <YOUR_REPOSITORY_URL>
```

Navigate into the project directory:

```bash
cd College-Shiksha
```

### Step 2: Create a Dockerfile

Create a file named `Dockerfile` in the project root directory.

The Dockerfile should:

- Use an official PHP with Apache base image.
- Set `/var/www/html` as the working directory.
- Copy application files into the container.
- Install the PHP MySQLi extension.
- Expose port 80.

### Step 3: Create Docker Compose Configuration

Create `docker-compose.yml`.

The configuration should define two services:

**Web Service**
- Build the application using the Dockerfile.
- Map host port 8080 to container port 80.
- Connect to the database service.

**Database Service**
- Use the official MySQL 8.0 image.
- Configure database credentials and database name.
- Import `usertable.sql` during initial database setup.
- Use a named volume for persistent database storage.

### Step 4: Configure Database Connection

The PHP application must connect to MySQL using the Docker Compose service name as the database hostname.

Example:

```php
$link = mysqli_connect(
    "db",
    "root",
    "YOUR_DATABASE_PASSWORD",
    "test_db"
);
```

**Important:** Inside Docker, use `db` instead of `localhost` because the database runs in a separate container.

### Step 5: Build and Start Containers

```bash
docker compose up -d --build
```

### Step 6: Access the Application

Open your browser:

```text
http://localhost:8080
```

If your application does not have a root `index.php`, access:

```text
http://localhost:8080/login.php
```

### Step 7: Verify Running Containers

```bash
docker compose ps
```

View application logs:

```bash
docker compose logs web
```

View database logs:

```bash
docker compose logs db
```

### Step 8: Stop the Application

```bash
docker compose down
```

The named MySQL volume is retained when using this command.

## Useful Docker Commands

| Command | Description |
|---|---|
| `docker compose up -d` | Start containers |
| `docker compose up -d --build` | Rebuild and start containers |
| `docker compose down` | Stop and remove containers |
| `docker compose ps` | Display running services |
| `docker compose restart web` | Restart web service |
| `docker compose logs -f` | Follow container logs |
| `docker compose exec web bash` | Open web container shell |
| `docker compose exec db bash` | Open database container shell |

## Database Information

**Database:** `test_db`

**Table:** `usertable`

| Column | Description |
|---|---|
| Id | Unique user ID |
| Username | Registered username |
| Password | User password |

The SQL initialization file is named `usertable.sql`.

## Important Notes for Developers

- Keep the Dockerfile and Docker Compose file in the project root.
- Do not hardcode production database credentials.
- Use environment variables for database configuration.
- Ensure the PHP MySQLi extension is installed.
- The database service hostname inside Docker is `db`.
- The MySQL initialization script runs when the database volume is first initialized.
- Do not delete the database volume unless you intend to remove its stored data.

## Future Improvements

- Implement complete college prediction functionality.
- Add input validation and error handling.
- Improve user authentication security using password hashing.
- Add student profiles.
- Introduce college information and admission details.
- Improve application deployment and scalability.

## Author

**College Shiksha Project**

Developed as a PHP and MySQL web application with Docker containerization.

---

*Contributions and suggestions for improving this project are welcome.*
