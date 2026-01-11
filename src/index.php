<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Learning Examples</title>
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
        h2 { color: #666; border-bottom: 2px solid #4CAF50; padding-bottom: 5px; }
        .example { 
            background: #f9f9f9; 
            padding: 15px; 
            margin: 10px 0; 
            border-left: 4px solid #4CAF50;
            border-radius: 4px;
        }
        code { 
            background: #e8e8e8; 
            padding: 2px 6px; 
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .success { color: #4CAF50; font-weight: bold; }
        .error { color: #f44336; font-weight: bold; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        table td, table th {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #4CAF50;
            color: white;
        }
        .nav {
            margin: 20px 0;
        }
        .nav a {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .nav a:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🐘 Welcome to PHP Learning!</h1>
        
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="database-example.php">Database Example</a>
            <a href="system-info.php">System Info</a>
            <a href="http://localhost:8081" target="_blank">phpMyAdmin</a>
        </div>

        <?php
        // 1. Variables and Data Types
        echo "<h2>1. Variables and Data Types</h2>";
        echo "<div class='example'>";
        
        $string = "Hello, PHP!";
        $integer = 42;
        $float = 3.14159;
        $boolean = true;
        $array = ["apple", "banana", "orange"];
        
        echo "<p><strong>String:</strong> $string</p>";
        echo "<p><strong>Integer:</strong> $integer</p>";
        echo "<p><strong>Float:</strong> $float</p>";
        echo "<p><strong>Boolean:</strong> " . ($boolean ? 'true' : 'false') . "</p>";
        echo "<p><strong>Array:</strong> " . implode(", ", $array) . "</p>";
        echo "</div>";

        // 2. String Operations
        echo "<h2>2. String Operations</h2>";
        echo "<div class='example'>";
        
        $firstName = "John";
        $lastName = "Doe";
        $fullName = $firstName . " " . $lastName;
        
        echo "<p>Concatenation: $fullName</p>";
        echo "<p>Length: " . strlen($fullName) . " characters</p>";
        echo "<p>Uppercase: " . strtoupper($fullName) . "</p>";
        echo "<p>Lowercase: " . strtolower($fullName) . "</p>";
        echo "</div>";

        // 3. Arrays
        echo "<h2>3. Arrays</h2>";
        echo "<div class='example'>";
        
        $fruits = ["apple", "banana", "cherry", "date"];
        $associativeArray = [
            "name" => "Alice",
            "age" => 30,
            "city" => "New York"
        ];
        
        echo "<p><strong>Indexed Array:</strong></p>";
        echo "<ul>";
        foreach ($fruits as $fruit) {
            echo "<li>$fruit</li>";
        }
        echo "</ul>";
        
        echo "<p><strong>Associative Array:</strong></p>";
        echo "<table>";
        echo "<tr><th>Key</th><th>Value</th></tr>";
        foreach ($associativeArray as $key => $value) {
            echo "<tr><td>$key</td><td>$value</td></tr>";
        }
        echo "</table>";
        echo "</div>";

        // 4. Conditional Statements
        echo "<h2>4. Conditional Statements</h2>";
        echo "<div class='example'>";
        
        $age = 25;
        
        if ($age < 18) {
            echo "<p>You are a minor</p>";
        } elseif ($age >= 18 && $age < 65) {
            echo "<p>You are an adult (Age: $age)</p>";
        } else {
            echo "<p>You are a senior</p>";
        }
        
        $day = date("l");
        echo "<p>Today is <strong>$day</strong></p>";
        echo "</div>";

        // 5. Loops
        echo "<h2>5. Loops</h2>";
        echo "<div class='example'>";
        
        echo "<p><strong>For Loop (1 to 5):</strong> ";
        for ($i = 1; $i <= 5; $i++) {
            echo "$i ";
        }
        echo "</p>";
        
        echo "<p><strong>While Loop (countdown from 5):</strong> ";
        $count = 5;
        while ($count > 0) {
            echo "$count ";
            $count--;
        }
        echo "</p>";
        echo "</div>";

        // 6. Functions
        echo "<h2>6. Functions</h2>";
        echo "<div class='example'>";
        
        function greet($name) {
            return "Hello, $name!";
        }
        
        function add($a, $b) {
            return $a + $b;
        }
        
        function calculateArea($length, $width = 10) {
            return $length * $width;
        }
        
        echo "<p>" . greet("Developer") . "</p>";
        echo "<p>5 + 3 = " . add(5, 3) . "</p>";
        echo "<p>Area (20 x 10): " . calculateArea(20) . "</p>";
        echo "</div>";

        // 7. Date and Time
        echo "<h2>7. Date and Time</h2>";
        echo "<div class='example'>";
        
        echo "<p><strong>Current Date:</strong> " . date("Y-m-d") . "</p>";
        echo "<p><strong>Current Time:</strong> " . date("H:i:s") . "</p>";
        echo "<p><strong>Full DateTime:</strong> " . date("l, F j, Y - g:i A") . "</p>";
        echo "<p><strong>Timestamp:</strong> " . time() . "</p>";
        echo "</div>";

        // 8. Superglobals
        echo "<h2>8. Superglobals</h2>";
        echo "<div class='example'>";
        
        echo "<p><strong>Server Name:</strong> " . $_SERVER['SERVER_NAME'] . "</p>";
        echo "<p><strong>Request Method:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
        echo "<p><strong>User Agent:</strong> " . $_SERVER['HTTP_USER_AGENT'] . "</p>";
        echo "<p><strong>Current Script:</strong> " . $_SERVER['PHP_SELF'] . "</p>";
        echo "</div>";

        // 9. Form Example
        echo "<h2>9. Form Handling</h2>";
        echo "<div class='example'>";
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
            $username = htmlspecialchars($_POST['username']);
            echo "<p class='success'>Form submitted! Welcome, $username!</p>";
        }
        
        echo '<form method="POST" action="">
                <label for="username">Enter your name:</label><br>
                <input type="text" id="username" name="username" required 
                       style="padding: 8px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px;">
                <br>
                <button type="submit" style="padding: 8px 20px; background: #4CAF50; color: white; 
                        border: none; border-radius: 4px; cursor: pointer;">Submit</button>
              </form>';
        echo "</div>";

        // 10. PHP Info
        echo "<h2>10. PHP Environment</h2>";
        echo "<div class='example'>";
        echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
        echo "<p><strong>Server Software:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
        echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
        echo "</div>";
        ?>

        <div style="margin-top: 30px; padding: 15px; background: #e3f2fd; border-radius: 4px;">
            <h3>🚀 Next Steps</h3>
            <ul>
                <li>Visit <a href="database-example.php">database-example.php</a> to learn MySQL integration</li>
                <li>Check <a href="http://localhost:8081" target="_blank">phpMyAdmin</a> (port 8081) for database management</li>
                <li>Modify these examples and experiment!</li>
            </ul>
        </div>
    </div>
</body>
</html>
