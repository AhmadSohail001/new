<?php
session_start();
// اگر کاربر قبلاً وارد شده، به داشبورد برود
if(isset($_SESSION["username"])) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // دریافت داده‌ها
    $f_name = trim($_POST["f_name"] ?? '');
    $l_name = trim($_POST["l_name"] ?? '');
    $fa_name = trim($_POST["fa_name"] ?? '');
    $n_code = trim($_POST["n_code"] ?? '');
    $username = trim($_POST["username"] ?? '');
    $password = $_POST["pas"] ?? '';
    $confirm_password = $_POST["confirm_pas"] ?? '';
    
    // اعتبارسنجی
    if (empty($f_name)) $errors[] = "نام الزامی است";
    if (empty($l_name)) $errors[] = "نام خانوادگی الزامی است";
    if (empty($fa_name)) $errors[] = "نام پدر الزامی است";
    if (empty($n_code) || strlen($n_code) !== 10 || !is_numeric($n_code)) {
        $errors[] = "کد ملی باید ۱۰ رقم باشد";
    }
    if (empty($username)) $errors[] = "نام کاربری الزامی است";
    if (empty($password)) $errors[] = "رمز عبور الزامی است";
    if ($password !== $confirm_password) {
        $errors[] = "رمز عبور و تکرار آن مطابقت ندارند";
    }
    
    // اگر خطایی نبود
    if (empty($errors)) {
        // ذخیره کاربر در فایل (در واقعیت دیتابیس)
        $user_data = [
            'f_name' => $f_name,
            'l_name' => $l_name,
            'fa_name' => $fa_name,
            'n_code' => $n_code,
            'username' => $username,
            'password' => $password, // در واقعیت باید هش شود
            'register_date' => date('Y-m-d H:i:s')
        ];
        
        $users_file = 'users.txt';
        file_put_contents($users_file, json_encode($user_data) . PHP_EOL, FILE_APPEND);
        
        // ورود خودکار
        setcookie("username", $username, time() + (30 * 24 * 60 * 60), "/");
        $_SESSION["username"] = $username;
        $_SESSION["user_data"] = $user_data;
        
        $success = true;
        
        // منتظر بمان و برو داشبورد
        echo "<script>
            setTimeout(function() {
                window.location.href = 'dashboard.php';
            }, 2000);
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت نام کاربر جدید</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h1>ثبت نام کاربر جدید</h1>
            <p>لطفاً اطلاعات خود را وارد کنید</p>
        </div>
        
        <?php if(!empty($errors)): ?>
        <div class="alert alert-error">
            <h3>خطاهای زیر رخ داده:</h3>
            <ul>
                <?php foreach($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <?php if($success): ?>
        <div class="alert alert-success">
            ✅ ثبت نام با موفقیت انجام شد! در حال انتقال به داشبورد...
        </div>
        <?php else: ?>
        
        <form method="POST" action="">
            <div class="row">
                <div class="form-group">
                    <label for="f_name">نام</label>
                    <input type="text" id="f_name" name="f_name" 
                           value="<?php echo htmlspecialchars($_POST['f_name'] ?? ''); ?>" 
                           required placeholder="مثال: علی">
                </div>
                
                <div class="form-group">
                    <label for="l_name">نام خانوادگی</label>
                    <input type="text" id="l_name" name="l_name" 
                           value="<?php echo htmlspecialchars($_POST['l_name'] ?? ''); ?>" 
                           required placeholder="مثال: محمدی">
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label for="fa_name">نام پدر</label>
                    <input type="text" id="fa_name" name="fa_name" 
                           value="<?php echo htmlspecialchars($_POST['fa_name'] ?? ''); ?>" 
                           required placeholder="نام پدر">
                </div>
                
                <div class="form-group">
                    <label for="n_code">کد ملی</label>
                    <input type="number" id="n_code" name="n_code" 
                           value="<?php echo htmlspecialchars($_POST['n_code'] ?? ''); ?>" 
                           required maxlength="10" placeholder="۱۰ رقم">
                </div>
            </div>
            
            <div class="form-group">
                <label for="username">نام کاربری</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                       required placeholder="نام کاربری مورد نظر">
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label for="pas">رمز عبور</label>
                    <input type="password" id="pas" name="pas" required 
                           placeholder="حداقل ۶ کاراکتر">
                </div>
                
                <div class="form-group">
                    <label for="confirm_pas">تکرار رمز عبور</label>
                    <input type="password" id="confirm_pas" name="confirm_pas" required 
                           placeholder="تکرار رمز عبور">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">ثبت نام</button>
            <button type="reset" class="btn btn-secondary">پاک کردن فرم</button>
        </form>
        
        <?php endif; ?>
        
        <div class="card-footer">
            <p>از قبل حساب دارید؟ <a href="login.php">وارد شوید</a></p>
        </div>
    </div>
</body>
</html>