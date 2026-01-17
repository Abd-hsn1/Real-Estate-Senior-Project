<?php 
session_start();
include("config.php"); // ملف الاتصال بقاعدة البيانات

$error = "";
$msg = ""; // تم تعريفه لتجنب التحذير

// عند الضغط على زر تسجيل الدخول
if(isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass = trim($_POST['pass']);

    if(!empty($email) && !empty($pass)) {

        // تشفير كلمة المرور
        $pass = sha1($pass);

        // التحقق من جدول admin
        $sqlAdmin = "SELECT * FROM admin WHERE aemail=? AND apass=?";
        $stmtAdmin = mysqli_prepare($con, $sqlAdmin);
        mysqli_stmt_bind_param($stmtAdmin, "ss", $email, $pass);
        mysqli_stmt_execute($stmtAdmin);
        $resultAdmin = mysqli_stmt_get_result($stmtAdmin);
        $rowAdmin = mysqli_fetch_assoc($resultAdmin);

        if($rowAdmin) {
            $_SESSION['aid'] = $rowAdmin['aid'];
            $_SESSION['auser'] = $rowAdmin['auser'];
            $_SESSION['aemail'] = $rowAdmin['aemail'];
            header("Location: admin/dashboard.php");
            exit();
        }

        // التحقق من جدول user
        $sqlUser = "SELECT * FROM user WHERE uemail=? AND upass=?";
        $stmtUser = mysqli_prepare($con, $sqlUser);
        mysqli_stmt_bind_param($stmtUser, "ss", $email, $pass);
        mysqli_stmt_execute($stmtUser);
        $resultUser = mysqli_stmt_get_result($stmtUser);
        $rowUser = mysqli_fetch_assoc($resultUser);

        if($rowUser) {
            $_SESSION['uid'] = $rowUser['uid'];
            $_SESSION['uemail'] = $rowUser['uemail'];
            header("Location: index.php");
            exit();
        }

        // إذا لم يطابق أي حساب
        $error = "Email or Password does not match!";

    } else {
        $error = "Please fill all the fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Login - Real Estate PHP</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/login.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

* {
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}

/* Page background matches site header dark */
body {
    min-height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(120deg, #2e2e2e, #1f1f1f);
}

/* Center container */
.container {
    margin: 0 !important;
    padding: 0;
}

/* Login box */
.loginbox {
    width: 50%;
    max-width: 600px;
    min-width: 360px;
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.35);
    padding: 45px 40px;
    text-align: center;
    animation: zoomIn 0.8s ease;
}

/* Smooth entrance */
@keyframes zoomIn {
    from {
        transform: scale(0.92);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

/* Title */
.login-right-wrap h1 {
    font-weight: 600;
    color: #2e2e2e;
    margin-bottom: 8px;
}

/* Subtitle */
.account-subtitle {
    color: #666;
    margin-bottom: 25px;
}

/* Inputs */
.form-group {
    margin-bottom: 18px;
}

.form-control {
    height: 48px;
    border-radius: 10px;
    border: 1px solid #ddd;
    text-align: center;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #2faa3f;
    box-shadow: 0 0 0 0.15rem rgba(47, 170, 63, 0.25);
}

/* Login Button -> Website Green */
.btn-success {
    width: 100%;
    height: 48px;
    border-radius: 10px;
    font-weight: 600;
    background: #2faa3f;
    border: none;
    margin-top: 8px;
    transition: 0.3s;
}

.btn-success:hover {
    background: #259434;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.25);
}

/* Register link */
.text-center {
    margin-top: 20px;
}

.text-center a {
    color: #2faa3f;
    font-weight: 600;
    text-decoration: none;
}

.text-center a:hover {
    text-decoration: underline;
}

/* Alert animation */
.alert {
    animation: shake 0.4s ease;
}

@keyframes shake {
    0% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-5px); }
    100% { transform: translateX(0); }
}


</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">
        <div class="col-md-4">
    <div class="loginbox">
        <div class="login-right-wrap">
            <h1>Login</h1>
            <p class="account-subtitle">Access to your dashboard</p>
            
            <!-- عرض رسائل الخطأ -->
            <?php 
                if($error != "") echo "<p class='alert alert-warning'>$error</p>";
                if($msg != "") echo "<p class='alert alert-success'>$msg</p>";
            ?>

            <!-- Form -->
            <form method="post">
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Your Email*" required>
                </div>
                <div class="form-group">
                    <input type="password" name="pass" class="form-control" placeholder="Your Password" required>
                </div>
                <button class="btn btn-success" name="login" type="submit">Login</button>
            </form>

            <div class="text-center mt-3">
                Don't have an account? <a href="register.php">Register</a>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
