<?php
$score = $_GET['score'] ?? 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>نتيجة الاختبار</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@500;700&display=swap');

    body {
      font-family: 'Cairo', sans-serif;
      background: linear-gradient(to bottom right, #d2e7ff, #fef6c3);
      margin: 0;
      overflow-x: hidden;
    }

    header {
      background-color: #4b9ce2;
      color: white;
      text-align: center;
      padding: 1.5rem 1rem;
      border-bottom: 6px solid #fcd34d;
      border-radius: 0 0 25px 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    header h1 {
      font-size: 2rem;
      margin: 0;
    }

    nav {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 1rem;
    }

    nav a {
      background: #fff;
      color: #4b9ce2;
      text-decoration: none;
      padding: 0.6rem 1rem;
      border-radius: 30px;
      font-weight: 600;
      transition: 0.3s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    nav a:hover {
      background: #4b9ce2;
      color: white;
    }

    .result-box {
      max-width: 600px;
      margin: 3rem auto;
      background: #fff;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      text-align: center;
    }

    .result-box h2 {
      color: #4b9ce2;
      font-size: 2rem;
    }

    .message {
      font-size: 1.3rem;
      margin-top: 1rem;
      font-weight: bold;
      color: #333;
    }

    .back-btn {
      display: inline-block;
      margin-top: 2rem;
      background-color: #4b9ce2;
      color: #fff;
      border: none;
      border-radius: 30px;
      padding: 0.8rem 1.6rem;
      font-size: 1rem;
      cursor: pointer;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }

    .back-btn:hover {
      background-color: #3b82f6;
    }

    footer {
      background: #4b9ce2;
      color: white;
      text-align: center;
      padding: 1.5rem 0;
      border-top: 6px solid #fcd34d;
      border-radius: 25px 25px 0 0;
      margin-top: 3rem;
    }
  </style>

</head>
<body>

<header>
  <h1>🎉 نتيجتك في الاختبار</h1>

  <nav>
    <a href="index.html">الرئيسية</a>
    <a href="learn.html">تعلم</a>
    <a href="quiz.php">اختبار</a>
    <a href="media.html">المعرض</a>
    <a href="parents.html">نصائح</a>
    <a href="profile.html">الملف</a>
    <a href="about.html">عن المشروع</a>
  </nav>
</header>

<section class="result-box">

  <?php
    if ($score == 5) {
        $msg = "ممتاز جدًا يا بطل! 🌟 أنت خبير معرفة!";
    } elseif ($score == 4) {
        $msg = "نتيجة رائعة! 👏 استمر بهذا المستوى!";
    } elseif ($score == 3) {
        $msg = "جيد جدًا! 👍 اقتربت من المثالية!";
    } elseif ($score == 2) {
        $msg = "لا بأس 🙂 حاول مرة أخرى!";
    } else {
        $msg = "لا تحزن 😊 حاول من جديد وستتحسن!";
    }
  ?>

  <h2>درجتك: <?php echo $score; ?> / 5</h2>
  <p class="message"><?php echo $msg; ?></p>

  <a href="quiz.php" class="back-btn">🔄 إعادة المحاولة</a>
  <a href="index.html" class="back-btn">⬅ العودة للرئيسية</a>

</section>

<footer>
  <p>© 2025 الأمن الذكي للأطفال | تصميم خالد 💙</p>
</footer>

</body>
</html>
