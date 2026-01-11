<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP MySQL Database Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        h2 { color: #666; border-bottom: 2px solid #2196F3; padding-bottom: 5px; }
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 4px; 
            margin: 10px 0;
            border-left: 4px solid #28a745;
        }
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 15px; 
            border-radius: 4px; 
            margin: 10px 0;
            border-left: 4px solid #dc3545;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table td, table th {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #2196F3;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #f5f5f5;
        }
        form {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #2196F3;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        button:hover {
            background-color: #0b7dda;
        }
        .delete-btn {
            background-color: #f44336;
            padding: 6px 12px;
            font-size: 14px;
        }
        .delete-btn:hover {
            background-color: #da190b;
        }
        .nav {
            margin: 20px 0;
        }
        .nav a {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            background: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .nav a:hover {
            background: #0b7dda;
        }
        code {
            background: #e8e8e8;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗄️ PHP MySQL Database Example</h1>
        
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="database-example.php">Database Example</a>
            <a href="system-info.php">System Info</a>
            <a href="http://localhost:8081" target="_blank">phpMyAdmin</a>
        </div>

        <?php
        // Database connection details
        $host = 'mysql';  // Docker service name
        $dbname = 'testdb';
        $username = 'phpuser';
        $password = 'phppassword';

        try {
            // Create PDO connection
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo "<div class='success'>✅ Successfully connected to MySQL database!</div>";

            // Create table if not exists
            $createTableSQL = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                age INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            $pdo->exec($createTableSQL);

            // Handle form submission (INSERT)
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
                $name = htmlspecialchars($_POST['name']);
                $email = htmlspecialchars($_POST['email']);
                $age = (int)$_POST['age'];

                try {
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, age) VALUES (?, ?, ?)");
                    $stmt->execute([$name, $email, $age]);
                    echo "<div class='success'>✅ User added successfully! (ID: " . $pdo->lastInsertId() . ")</div>";
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        echo "<div class='error'>❌ Error: Email already exists!</div>";
                    } else {
                        echo "<div class='error'>❌ Error adding user: " . $e->getMessage() . "</div>";
                    }
                }
            }

            // Handle deletion
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);
                echo "<div class='success'>✅ User deleted successfully!</div>";
            }

            // Handle initialization with sample data
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'init') {
                $pdo->exec("TRUNCATE TABLE users");
                
                $sampleUsers = [
                    ['John Doe', 'john@example.com', 28],
                    ['Jane Smith', 'jane@example.com', 32],
                    ['Bob Johnson', 'bob@example.com', 45],
                    ['Alice Williams', 'alice@example.com', 24]
                ];

                $stmt = $pdo->prepare("INSERT INTO users (name, email, age) VALUES (?, ?, ?)");
                foreach ($sampleUsers as $user) {
                    try {
                        $stmt->execute($user);
                    } catch (PDOException $e) {
                        // Ignore duplicate errors when initializing
                    }
                }
                echo "<div class='success'>✅ Database initialized with sample data!</div>";
            }

        } catch (PDOException $e) {
            echo "<div class='error'>❌ Connection failed: " . $e->getMessage() . "</div>";
            echo "<div class='error'><strong>Note:</strong> Make sure Docker containers are running. 
                  Run <code>docker-compose up -d</code> to start them.</div>";
            exit;
        }
        ?>

        <!-- Add User Form -->
        <h2>Add New User</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" min="1" max="120" required>
            
            <button type="submit">Add User</button>
        </form>

        <!-- Initialize Database Button -->
        <form method="POST" action="" style="display: inline;">
            <input type="hidden" name="action" value="init">
            <button type="submit" style="background-color: #ff9800;">Initialize with Sample Data</button>
        </form>

        <!-- Display Users -->
        <h2>Users in Database</h2>
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($users) > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Age</th><th>Created At</th><th>Action</th></tr>";
                
                foreach ($users as $user) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['age']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['created_at']) . "</td>";
                    echo "<td>
                            <form method='POST' action='' style='display: inline; padding: 0; margin: 0; background: none;'>
                                <input type='hidden' name='action' value='delete'>
                                <input type='hidden' name='id' value='" . $user['id'] . "'>
                                <button type='submit' class='delete-btn' 
                                        onclick='return confirm(\"Are you sure you want to delete this user?\")'>
                                    Delete
                                </button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                
                echo "</table>";
                echo "<p><strong>Total users:</strong> " . count($users) . "</p>";
            } else {
                echo "<p style='padding: 20px; background: #fff3cd; border-radius: 4px;'>
                      ℹ️ No users in database yet. Add some users or click 'Initialize with Sample Data'.</p>";
            }

            // Database statistics
            echo "<h2>Database Examples</h2>";
            echo "<div style='background: #f9f9f9; padding: 20px; border-radius: 4px; margin: 20px 0;'>";
            
            // Count users
            $countStmt = $pdo->query("SELECT COUNT(*) as total FROM users");
            $count = $countStmt->fetch(PDO::FETCH_ASSOC);
            echo "<p><strong>Total users (COUNT):</strong> " . $count['total'] . "</p>";
            
            // Average age
            if ($count['total'] > 0) {
                $avgStmt = $pdo->query("SELECT AVG(age) as avg_age FROM users");
                $avg = $avgStmt->fetch(PDO::FETCH_ASSOC);
                echo "<p><strong>Average age (AVG):</strong> " . round($avg['avg_age'], 1) . " years</p>";
                
                // Min and Max age
                $minMaxStmt = $pdo->query("SELECT MIN(age) as min_age, MAX(age) as max_age FROM users");
                $minMax = $minMaxStmt->fetch(PDO::FETCH_ASSOC);
                echo "<p><strong>Age range (MIN/MAX):</strong> " . $minMax['min_age'] . " - " . $minMax['max_age'] . " years</p>";
            }
            
            echo "</div>";

        } catch (PDOException $e) {
            echo "<div class='error'>❌ Error fetching users: " . $e->getMessage() . "</div>";
        }
        ?>

        <!-- Learning Resources -->
        <div style="margin-top: 30px; padding: 20px; background: #e3f2fd; border-radius: 4px;">
            <h3>📚 What You've Learned</h3>
            <ul>
                <li><strong>Database Connection:</strong> Using PDO to connect to MySQL</li>
                <li><strong>CREATE TABLE:</strong> Creating tables with SQL</li>
                <li><strong>INSERT:</strong> Adding new records to database</li>
                <li><strong>SELECT:</strong> Retrieving data with queries</li>
                <li><strong>DELETE:</strong> Removing records from database</li>
                <li><strong>Prepared Statements:</strong> Secure queries preventing SQL injection</li>
                <li><strong>Error Handling:</strong> Try-catch blocks for database errors</li>
                <li><strong>SQL Functions:</strong> COUNT(), AVG(), MIN(), MAX()</li>
            </ul>
            
            <h3>🔗 Database Credentials</h3>
            <ul>
                <li><strong>Host:</strong> mysql (or localhost:3306 from your machine)</li>
                <li><strong>Database:</strong> testdb</li>
                <li><strong>Username:</strong> phpuser</li>
                <li><strong>Password:</strong> phppassword</li>
                <li><strong>Root Password:</strong> rootpassword</li>
            </ul>
        </div>
    </div>
</body>
</html>
