<?php
// عرض الوقت الحالي على الخادم
$currentTime = date("h:i:s A");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق PHP العملي</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>مرحباً بك في التطبيق العملي</h1>
        
        <div class="time-section">
            <h2>الوقت الحالي على الخادم:</h2>
            <p><?php echo $currentTime; ?></p>
        </div>
        
        <div class="form-section">
            <h2>النموذج</h2>
            <form action="process.php" method="post">
                <div class="form-group">
                    <label for="name">اسم المستخدم:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="color">لونك المفضل:</label>
                    <select id="color" name="color" required>
                        <option value="">اختر لوناً</option>
                        <option value="red">أحمر</option>
                        <option value="blue">أزرق</option>
                        <option value="green">أخضر</option>
                        <option value="purple">بنفسجي</option>
                        <option value="orange">برتقالي</option>
                    </select>
                </div>
                
                <button type="submit">إرسال</button>
            </form>
        </div>
        
        <div class="links">
            <p>يمكنك أيضاً زيارة <a href="hello.php?name=زائر">صفحة الترحيب</a></p>
        </div>
    </div>
</body>
</html>