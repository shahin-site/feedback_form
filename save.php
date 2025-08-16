<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // فرمت ذخیره‌سازی
    $entry = "نام: $name\nایمیل: $email\nپیام: $message\n----------------------\n";

    // ذخیره در فایل
    file_put_contents("messages.txt", $entry, FILE_APPEND | LOCK_EX);

    echo "<p style='font-family:tahoma; text-align:center; color:green;'>✅ پیام شما با موفقیت ثبت شد. متشکریم!</p>";
    echo "<p style='text-align:center;'><a href='index.html'>بازگشت به فرم</a></p>";
} else {
    header("Location: index.html");
    exit();
}
?>
