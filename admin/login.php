<?php
session_start();
include "../includes/db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM admins WHERE email='$email' AND password='$pass'");
    if ($q->num_rows == 1) {
        $_SESSION['admin'] = $email;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Jellybox Tech Incubator</title>
<style>
    /* ===== BODY ===== */
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #bae6fd, #0ea5e9);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* ===== APP CARD ===== */
    .login-card {
        background: #ffffff;
        width: 100%;
        max-width: 400px;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        text-align: center;
    }

    .login-card h2 {
        margin-bottom: 20px;
        font-size: 24px;
        color: #0f172a;
    }

    /* ===== FORM ===== */
    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    input[type="email"],
    input[type="password"] {
        padding: 12px 15px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        font-size: 14px;
        outline: none;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
        border-color: #2563eb;
        box-shadow: 0 0 5px rgba(37, 99, 235, 0.5);
    }

    button {
        padding: 12px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #bae6fd, #0ea5e9);
        color: #0f172a;
        font-weight: 600;
        cursor: pointer;
        font-size: 16px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    button:hover {
        background: linear-gradient(135deg, #0ea5e9, #bae6fd);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .error {
        color: #dc2626;
        font-weight: 600;
        margin-bottom: 10px;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 30px 20px;
        }

        h2 {
            font-size: 20px;
        }

        input[type="email"],
        input[type="password"],
        button {
            font-size: 14px;
            padding: 10px;
        }
    }
</style>
</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>
    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
