# PHP Learning Environment with Docker

A complete Docker-based development environment for learning PHP with Apache, MySQL, and phpMyAdmin.

## 🚀 Quick Start

### Prerequisites
- Docker
- Docker Compose

### Setup Instructions

1. **Start the Docker containers:**
   ```bash
   docker-compose up -d
   ```

2. **Access the applications:**
   - **PHP Application**: http://localhost:8080
   - **phpMyAdmin**: http://localhost:8081
   - **Main Examples**: http://localhost:8080/index.php
   - **Database Examples**: http://localhost:8080/database-example.php
   - **System Info**: http://localhost:8080/system-info.php

3. **Stop the containers:**
   ```bash
   docker-compose down
   ```

4. **Stop and remove volumes (clean database):**
   ```bash
   docker-compose down -v
   ```

## 📂 Project Structure

```
simple-php-tests/
├── docker-compose.yml       # Docker services configuration
├── Dockerfile              # PHP/Apache container setup
├── src/                    # PHP source files
│   ├── index.php           # Main PHP learning examples
│   ├── database-example.php # MySQL/database examples
│   └── system-info.php     # PHP system information
└── README.md              # This file
```

## 🐳 Docker Services

### 1. PHP-Apache (Port 8080)
- **Image**: PHP 8.2 with Apache
- **Extensions**: mysqli, pdo, pdo_mysql
- **Volume**: Current directory mounted to `/var/www/html`

### 2. MySQL (Port 3306)
- **Image**: MySQL 8.0
- **Database**: testdb
- **User**: phpuser
- **Password**: phppassword
- **Root Password**: rootpassword
- **Volume**: Persistent data storage

### 3. phpMyAdmin (Port 8081)
- **Image**: phpMyAdmin
- **Access**: http://localhost:8081
- **Login**: Use phpuser/phppassword or root/rootpassword

## 📚 Learning Resources

### index.php - PHP Basics
Learn fundamental PHP concepts:
- Variables and data types
- String operations
- Arrays (indexed and associative)
- Conditional statements
- Loops (for, while)
- Functions
- Date and time
- Form handling
- Superglobals

### database-example.php - MySQL Integration
Learn database operations:
- Database connection with PDO
- Creating tables
- INSERT operations
- SELECT queries
- DELETE operations
- Prepared statements (SQL injection prevention)
- Error handling
- SQL aggregate functions (COUNT, AVG, MIN, MAX)

## 🔧 Common Commands

### View running containers:
```bash
docker-compose ps
```

### View logs:
```bash
docker-compose logs -f
```

### Restart services:
```bash
docker-compose restart
```

### Execute commands in PHP container:
```bash
docker-compose exec php-apache bash
```

### Access MySQL CLI:
```bash
docker-compose exec mysql mysql -u phpuser -p testdb
# Password: phppassword
```

## 🛠️ Customization

### Change PHP version
Edit `Dockerfile`:
```dockerfile
FROM php:8.3-apache  # Change to desired version
```

### Change MySQL version
Edit `docker-compose.yml`:
```yaml
mysql:
  image: mysql:8.3  # Change to desired version
```

### Change ports
Edit `docker-compose.yml`:
```yaml
php-apache:
  ports:
    - "8888:80"  # Change 8080 to your preferred port
```

## 📖 Learning Path

1. **Start with index.php** - Learn PHP basics
2. **Explore database-example.php** - Understand database operations
3. **Check system-info.php** - See PHP configuration
4. **Use phpMyAdmin** - Visual database management
5. **Experiment!** - Modify code and create your own files

## 🔐 Security Notes

⚠️ **This setup is for learning purposes only!**

- Default passwords are simple and exposed
- Not configured for production use
- No HTTPS/SSL
- No advanced security measures

For production, ensure:
- Strong passwords
- Environment variables for credentials
- HTTPS/SSL certificates
- Proper firewall rules
- Regular updates

## 🆘 Troubleshooting

### Port already in use
Change the port in `docker-compose.yml` if 8080, 8081, or 3306 are already in use.

### Cannot connect to MySQL
Wait a few seconds after starting containers for MySQL to initialize.

### Changes not reflecting
Restart the containers:
```bash
docker-compose restart
```

### Clean start
Remove all containers and volumes:
```bash
docker-compose down -v
docker-compose up -d
```

## 📝 Next Steps

- Add more PHP files to practice
- Create your own database tables
- Build a simple CRUD application
- Explore PHP frameworks (Laravel, Symfony)
- Learn about APIs and JSON
- Study PHP security best practices

## 🤝 Contributing

Feel free to modify and experiment with this setup for your learning journey!

---

Happy Learning! 🎉
