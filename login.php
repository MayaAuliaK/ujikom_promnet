<?php
session_start();

if(isset($_POST["login"])){

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Validasi panjang password
    if(strlen($password) < 6){
        $error = "Password minimal 6 karakter!";
    } else {
        if($username === "admin" && $password === "admin123"){
            $_SESSION["login"] = true;
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Buku</title>
</head>
<body>
    <h2>Login</h2>

    <?php if(isset($error)){ echo "<p style='color:red;'>$error</p>"; } ?>

    <form action="" method="post">
        Username : <input type="text" name="username" required><br><br>
        Password : <input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>

</body>
</html>
