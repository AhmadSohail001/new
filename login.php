<?php
session_start();

// تابع جدید برای خواندن کاربران از فایل
function getRegisteredUsers() {
    $users = [];
    $users_file = 'users.txt';
    
    if (file_exists($users_file)) {
        $lines = file($users_file, FILE_IGNORE_NEW_LINES);
        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if ($data && isset($data['username'], $data['password'])) {
                $users[$data['username']] = $data['password'];
            }
        }
    }
    
    // کاربران پیش‌فرض (اختیاری)
    $default_users = [
        "ali" => "1234",
        "reza" => "abcd"
    ];
    
    return array_merge($users, $default_users);
}

// تابع بررسی کاربر از فایل ثبت‌نام
function checkUser($username, $password) {
    $users = getRegisteredUsers();
    return isset($users[$username]) && $users[$username] === $password;
}

// اگر کاربر قبلاً کوکی داشت، مستقیم برود داشبورد
if (isset($_COOKIE["username"])) {
    $_SESSION["username"] = $_COOKIE["username"];
    header("Location: dashboard.php");
    exit;
}

// اگر فرم ارسال شد
$error = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? '';
    $pass = $_POST["pas"] ?? '';
    
    if (checkUser($username, $pass)) {
        // ذخیره در کوکی (30 روز)
        setcookie("username", $username, time() + (30 * 24 * 60 * 60), "/");
        // ذخیره در سشن
        $_SESSION["username"] = $username;
        $_SESSION["login_time"] = date('Y-m-d H:i:s');
        
        header("Location: dashboard.php");
        exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به سیستم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h1>ورود به سیستم</h1>
        </div>
        
        <?php if($error): ?>
        <div class="alert alert-error">
            ❌ نام کاربری یا رمز عبور اشتباه است
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">نام کاربری</label>
                <input type="text" id="username" name="username" required 
                       placeholder="نام کاربری خود را وارد کنید">
            </div>
            
            <div class="form-group">
                <label for="pas">رمز عبور</label>
                <input type="password" id="pas" name="pas" required 
                       placeholder="رمز عبور خود را وارد کنید">
            </div>
            
            <button type="submit" class="btn btn-primary">ورود به سیستم</button>
        </form>
        
        <div class="card-footer">
            <p>حساب کاربری ندارید؟ <a href="register.php">ثبت نام کنید</a></p>
            <p style="font-size: 12px; color: #666; margin-top: 10px;">
                کاربران پیش‌فرض: ali/1234 | reza/abcd
            </p>
        </div>
    </div>
</body>
</html>