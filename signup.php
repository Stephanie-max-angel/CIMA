<?php
session_start();
include('connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            display: flex;
            justify-content: space-evenly;
            align-items: center;
            height: 100vh;
            
        }
        Input{
            width: 350px;
            height: 35px;
            font-size: 15px;
            background: transparent;
            border-radius: 15px;
            outline: none;
            padding: 0 20px;
        }
        span{
            color: #ec3a3aff;
            word-spacing: 2px;

        }
        button{
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
             transition: 1s;
             border-radius: 5px;
             width: 150px;
             height: 30px;
        }
        button:hover{
            background-color: #0056b3;
        }
         a{
            color: rgb(43, 92, 226);
            text-decoration: none;
        }
        a:hover{
            text-decoration: underline;
            text-underline-offset: 3px;
            color: #0056b3;
            
        }
        .alert alert-success{
            display: 
        }
        
    </style>
</head>
<body>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ✅ Get form inputs safely
    $signin_username = $_POST["signin_username"] ?? '';
    $signin_email = $_POST["signin_email"] ?? '';
    $signin_password = $_POST["signin_password"] ?? '';

    // ✅ Only proceed if all fields are filled
    if (!empty($signin_username) && !empty($signin_email) && !empty($signin_password)) {
        // Hash password
        $hashed_password = password_hash($signin_password, PASSWORD_DEFAULT);

        // ✅ Check if email already exists
        $check = $conn->prepare("SELECT * FROM sign_in WHERE signin_email = ?");
        $check->bind_param("s", $signin_email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            echo '<div class="alert alert-warning">Email already registered.</div>';
        } else {
            // ✅ Insert new record
            $stmt = $conn->prepare("INSERT INTO sign_in (signin_username, signin_email, signin_password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $signin_username, $signin_email, $hashed_password);

            if ($stmt->execute()) {
                echo '<div class="alert alert-success">Registered successfully, <a href="login.php">Log In</a></div>';
            } else {
                echo '<div class="alert alert-danger">Something went wrong!</div>';
            }
        }
    } else {
        echo '<div class="alert alert-danger">Please fill in all fields.</div>';
    }
}
?>


    <div class="form-box" id="registration-form">
            <form action="#" method="post" onsubmit="return validation()">
                <h1>SignUp</h1><br>
                <label for="username">Username</label><br>
                <input type="text" name="signin_username" id="user"><br><span id="comment1"></span><br>
                <label for="email">Email</label><br>
                <input type="email" name="signin_email" id="email">  <br><br><span id="comment2"></span><br>
                <label for="password">Password</label><br>
                <input type="password" name="signin_password" id="password"><br><br><span id="comment3"></span><br>
                <p>Already have an account? <a href="login.php">LogIn</a></p><br>
                <button type="submit">SignIn</button>
            
            </form>
        </div>
         <script src="signup.js"></script>
</body>
</html>