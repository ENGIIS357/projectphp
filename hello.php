<?php
// استلام معلمة الاسم من GET
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'زائر';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة الترحيب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>صفحة الترحيب</h1>
        
     <div class="greeting-section">
     <p>مرحباً <?php echo $name; ?>!</p>
     <p>هذه صفحة الترحيب البسيطة.</p>
            
     <form action="hello.php" method="get" class="name-form">
    <div class="form-group">
       <label for="name">أدخل اسمك:</label>
    <input type="text" id="name" name="name" value="<?php echo $name; ?>">
         </div>
   <button type="submit">تحديث الاسم</button>
 </form>
            
            <a href="index.php" class="back-link">العودة إلى الصفحة الرئيسية</a>
        </div>
    </div>
</body>
</html>