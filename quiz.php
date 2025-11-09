<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$questions = [
    [
        "question" => "ما هو أكبر كوكب في المجموعة الشمسية؟",
        "options" => ["الأرض", "المشتري", "نبتون", "الزهرة"],
        "answer" => "المشتري"
    ],
    [
        "question" => "كم عدد قارات العالم؟",
        "options" => ["5", "6", "7", "4"],
        "answer" => "7"
    ],
    [
        "question" => "ما هي عاصمة دولة الإمارات؟",
        "options" => ["دبي", "أبوظبي", "الشارقة", "العين"],
        "answer" => "أبوظبي"
    ],
    [
        "question" => "ما هو الحيوان الذي يُلقب بملك الغابة؟",
        "options" => ["النمر", "الأسد", "الفهد", "الدب"],
        "answer" => "الأسد"
    ],
    [
        "question" => "كم تساوي 9 × 3؟",
        "options" => ["27", "21", "18", "30"],
        "answer" => "27"
    ]
];

if(isset($_POST['submit'])){
    $score = 0;
    foreach($questions as $i=>$q){
        if(isset($_POST["q$i"]) && $_POST["q$i"] == $q["answer"]){
            $score++;
        }
    }
    header("Location: result.php?score=".$score);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>اختبار المعرفة</title>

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
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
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

    .quiz-container {
      max-width: 700px;
      margin: 3rem auto;
      background: #fff;
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      text-align: center;
    }

    .quiz-container h2 {
      color: #4b9ce2;
      margin-bottom: 1rem;
    }

    .question p {
      font-size: 1.2rem;
      color: #333;
      font-weight: 600;
      text-align: right;
    }

    .option {
      margin: 0.5rem 0;
      padding: 0.8rem;
      background: #fcd34d;
      border-radius: 15px;
      transition: 0.3s;
      cursor: pointer;
      text-align: right;
    }

    .option:hover {
      background: #ffe58f;
    }

    button {
      padding: 0.8rem 1.4rem;
      background: #4b9ce2;
      color: white;
      border: none;
      border-radius: 30px;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 1rem;
      font-weight: 600;
      transition: 0.3s;
    }

    button:hover {
      background: #3b82f6;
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
  <h1>🧩 اختبار المعرفة</h1>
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

<section class="quiz-container">
  <h2>اختبار المعرفة العامة 🎯</h2>

  <form method="POST">

    <?php foreach($questions as $i=>$q): ?>
      <div class="question">
        <p><?php echo ($i+1)."- ".$q["question"]; ?></p>

        <?php foreach($q["options"] as $op): ?>
          <label class="option">
            <input type="radio" name="q<?php echo $i; ?>" value="<?php echo $op; ?>">
            <?php echo $op; ?>
          </label>
        <?php endforeach; ?>

      </div>
      <hr>
    <?php endforeach; ?>

    <button type="submit" name="submit">✅ ارسال الاجابات</button>
  </form>

</section>

<footer>
  <p>© 2025 الأمن الذكي للأطفال | تصميم خالد 💙</p>
</footer>

</body>
</html>
