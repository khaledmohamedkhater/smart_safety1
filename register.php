<?php
include 'connect.php';
$message = "";

if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if($username === "" || $password === ""){
        $message = "⚠️ من فضلك املأ جميع الحقول.";
    } else {

        // حفظ عادي بدون تشفير
        $stmt = mysqli_prepare($connection, "INSERT INTO users (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);

        if(mysqli_stmt_execute($stmt)){
            header("Location: login.php?created=1");
            exit;
        } else {
            $message = "❌ اسم المستخدم موجود بالفعل أو حدث خطأ.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>إنشاء حساب</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap');

    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(to bottom right, #d2e7ff, #fef6c3);
      margin: 0;
      padding: 40px 15px;
    }

    .register-box {
      max-width: 420px;
      margin: auto;
      background: #ffffff;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.12);
      text-align: center;
    }

    .register-box h2 {
      margin: 0;
      margin-bottom: 15px;
      color: #4b9ce2;
      font-size: 1.8rem;
    }

    .msg {
      padding: 12px;
      border-radius: 12px;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .msg.error { background: #ffe5e5; color: #d00; }
    .msg.success { background: #e2ffe2; color: #0a8f19; }

    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 12px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #4b9ce2;
      color: white;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      font-size: 1.1rem;
      font-weight: 700;
      transition: 0.3s;
    }

    button:hover {
      background: #3a82d6;
    }

    a {
      display: inline-block;
      margin-top: 12px;
      color: #4b9ce2;
      text-decoration: none;
      font-weight: 600;
    }

    .icon {
      font-size: 3rem;
      color: #4b9ce2;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>

  <div class="register-box">
    <div class="icon">📝</div>
    <h2>إنشاء حساب جديد</h2>

    <?php if($message): ?>
      <div class="msg <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="اسم المستخدم" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>
      <button name="submit" type="submit">تسجيل ✅</button>
    </form>

    <a href="login.php">لديك حساب؟ تسجيل الدخول</a>
  </div>

</body>
</html>
