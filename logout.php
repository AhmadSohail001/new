<?php
session_start();

// پاک کردن همه متغیرهای سشن
$_SESSION = array();

// اگر کوکی سشن وجود دارد، پاک کن
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// پاک کردن کوکی کاربر
setcookie("username", "", time() - 3600, "/");

// نابودی سشن
session_destroy();

// هدایت به صفحه ورود
header("Location: login.php");
exit;
?>