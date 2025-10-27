
<?php
// for now i dident use any Env file
$dsn = "mysql:host=localhost;dbname=employee";
$dbuser = "root";
$dbpass = "";


try {
    $conn = new PDO($dsn, $dbuser, $dbpass);

    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo "✅ Database connected successfully!";
    

    
} catch (Throwable $th) {
    echo "Connection fail" . $th->getMessage();
}



