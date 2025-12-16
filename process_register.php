<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $f_name = $_POST["f_name"];
    $l_name = $_POST["l_name"];
    $fa_name = $_POST["fa_name"];
    $n_code = $_POST["n_code"];
    $username = $_POST["username"];
    $password = $_POST["pas"];
    $confirm_pas = $_POST["confirm_pas"];
    
    // اعتبارسنجی
    if ($password !== $confirm_pas) {
        header("Location: register.php?error=password_mismatch");
        exit;
    }
    
    if (strlen($n_code) !== 10) {
        header("Location: register.php?error=invalid_national");
        exit;
    }
    
    // ذخیره در دیتابیس (شبیه‌سازی)
    $user_data = [
        'f_name' => $f_name,
        'l_name' => $l_name,
        'fa_name' => $fa_name,
        'n_code' => $n_code,
        'username' => $username,
        'password' => $password // در واقعیت هش شود
    ];
    
    // ذخیره در فایل (موقت)
    file_put_contents('users.txt', json_encode($user_data).PHP_EOL, FILE_APPEND);
    
    // لاگین خودکار
    setcookie("username", $username, time() + 86400, "/");
    $_SESSION["username"] = $username;
    
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: register.php");
    exit;
}
?>