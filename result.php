<?php
// بدء الجلسة للوصول إلى البيانات المحفوظة
session_start();

// التحقق من وجود البيانات في الجلسة
if (!isset($_SESSION['name']) || !isset($_SESSION['color'])) {
    header("Location: index.php");
    exit;
}

$name = $_SESSION['name'];
$color = $_SESSION['color'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتيجة النموذج</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
      <h1>نتيجة النموذج</h1>
        
        <div class="result-section">
         <p style="color: <?php echo $color; ?>">
         مرحباً <?php echo $name; ?>! لونك المفضل هو <?php echo $color; ?>.
      </p>
            
    <p>شكراً لتعبئة النموذج.</p>
            
   <a href="index.php" class="back-link">العودة إلى الصفحة الرئيسية</a>
        </div>
    </div>
</body>
</html>