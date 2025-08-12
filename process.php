<?php
// التأكد من أن الطريقة المستخدمة هي POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من النموذج
    $name = htmlspecialchars($_POST["name"]);
    $color = htmlspecialchars($_POST["color"]);
    
    // تخزين البيانات في الجلسة
    session_start();
    $_SESSION['name'] = $name;
    $_SESSION['color'] = $color;
    
    // إعادة التوجيه إلى صفحة النتيجة مع منع إعادة إرسال النموذج
    header("Location: result.php", true, 303);
    exit;
} else {
    // إذا حاول المستخدم الوصول مباشرة إلى process.php
    header("Location: index.php");
    exit;
}
?>