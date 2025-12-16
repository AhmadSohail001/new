<?php
session_start();
// اگر کاربر وارد نشده، به صفحه ورود هدایت شود
if(!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// خواندن اطلاعات کاربر از فایل
$user_data = [];
if (isset($_SESSION["user_data"])) {
    $user_data = $_SESSION["user_data"];
} else {
    $username = $_SESSION["username"];
    $users_file = 'users.txt';
    if (file_exists($users_file)) {
        $lines = file($users_file, FILE_IGNORE_NEW_LINES);
        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if ($data && isset($data['username']) && $data['username'] === $username) {
                $user_data = $data;
                $_SESSION["user_data"] = $data;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد کاربری</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="welcome-message">
            <h1>👋 خوش آمدید، <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
            <p>شما با موفقیت وارد سیستم شده‌اید</p>
        </div>
        
        <?php if(!empty($user_data)): ?>
        <div class="user-info">
            <h2>📋 اطلاعات حساب شما</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">نام:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_data['f_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">نام خانوادگی:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_data['l_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">نام پدر:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_data['fa_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">کد ملی:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_data['n_code']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">نام کاربری:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_data['username']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">تاریخ ثبت نام:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user_data['register_date'] ?? 'نامشخص'); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="session-info">
            <h3>📊 اطلاعات جلسه</h3>
            <ul>
                <li>زمان ورود: <?php echo $_SESSION["login_time"] ?? date('Y-m-d H:i:s'); ?></li>
                <li>آی‌پی شما: <?php echo $_SERVER['REMOTE_ADDR']; ?></li>
                <li>مرورگر: <?php echo $_SERVER['HTTP_USER_AGENT']; ?></li>
            </ul>
        </div>
        
        <div class="actions">
            <a href="logout.php" class="btn btn-danger">🚪 خروج از سیستم</a>
        </div>
    </div>
</body>
</html>