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
      
    </style>
</head>
<body>
    

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Match the same field names from registration
    $signin_email = $_POST['signin_email'] ?? '';
    $signin_password = $_POST['signin_password'] ?? '';

    if (!empty($signin_email) && !empty($signin_password)) {

        // Fetch user by email
        $check = $conn->prepare("SELECT * FROM sign_in WHERE signin_email = ?");
        $check->bind_param("s", $signin_email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            echo "<pre>";
            echo "Entered password: " . htmlspecialchars($signin_password) . "\n";
            echo "Database hash: " . htmlspecialchars($row['signin_password']) . "\n";
            echo "</pre>";


            // Verify password hash
            if (password_verify($signin_password, $row['signin_password'])) {
                $_SESSION['user'] = $row['signin_username'];
                header('Location: welcome.php');
                exit;
            } else {
                echo '<div class="alert alert-danger">Invalid Password.</div>';
            }

        } else {
            echo '<div class="alert alert-danger">No account can be found for that email.</div>';
        }

    } else {
        echo '<div class="alert alert-danger">Please fill in all fields.</div>';
    }
}
?>


    <main class="container">
        <div class="form-box active" id="login-form">
            <form action="" method="POST">
                <h1>LogIn</h1><br>
                <label for="email">Email</label><br>
                <input type="email" name="signin_email" id="email"><br>
                <label for="password">Password</label><br>
                <input type="password" name="signin_password" id="password"><br>
                <p>Don't have an account? <a href="signup.php">Register</a></p>
                <button type="submit">LogIn</button>
            </form>
        </div>
        
    </main>
</body>
</html>


