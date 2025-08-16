<?php
// فایل پیام‌ها
$file = "messages.txt";

echo "<!DOCTYPE html><html lang='fa'><head><meta charset='UTF-8'>
<title>لیست پیام‌ها</title>
<style>
body { font-family:tahoma; direction:rtl; background:#f4f4f9; color:#333; padding:20px; }
h1 { color:#4CAF50; }
.message-box {
    background:#fff;
    border:1px solid #ddd;
    border-radius:8px;
    padding:15px;
    margin:15px 0;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
    line-height:1.8;
    white-space:pre-line;
}
</style>
</head><body>";

echo "<h1>📩 پیام‌های دریافتی</h1>";

if(file_exists($file)){
    $messages = file_get_contents($file);
    $parts = explode("----------------------", $messages);

    foreach($parts as $msg){
        if(trim($msg) != ""){
            echo "<div class='message-box'>$msg</div>";
        }
    }
}else{
    echo "<p>هنوز پیامی ثبت نشده است.</p>";
}

echo "</body></html>";
?>
