<?php
$host = "localhost";
$dbname = "testdb";
$user = "root";
$pass = "";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];
    $message  = trim($_POST['message']);

    if ($name == "")       
        $errors[] = "Name required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
        $errors[] = "Invalid email";
    if (!preg_match("/^[0-9]{10}$/", $phone))        
        $errors[] = "Phone must be 10 digits";
    if (strlen($password) < 6)                       
        $errors[] = "Password must be 6+ characters";
    if ($message == "")    
        $errors[] = "Message required";

    if (empty($errors)) {

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password_hash, message)
                           VALUES ($name,$email ,$phone ,$password_hash ,$message)");

    $stmt->execute([$name, $email, $phone, $password_hash, $message]);

    $success = "Data saved!";
}

}
?>


<h2>Simple PHP Form</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $e) {
        echo "<p style='color:red;'>$e</p>";
    }
}
?>

<?php
if ($success) {
    echo "<p style='color:green;'>$success</p>";
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br><br>

    Email: <input type="email" name="email"><br><br>

    Phone: <input type="text" name="phone"><br><br>

    Password: <input type="password" name="password"><br><br>

    Message: <textarea name="message"></textarea><br><br>

    <button type="submit">Submit</button>
</form>

