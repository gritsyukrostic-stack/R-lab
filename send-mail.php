<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Твоя пошта, куди прийдуть замовлення
    $to = "your-email@example.com"; 
    $subject = "Нова заявка з сайту R-Lab";

    // Отримання та очищення даних
    $name = strip_tags(trim($_POST["name"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $service = strip_tags(trim($_POST["service"]));
    $message = strip_tags(trim($_POST["message"]));

    // Формування тексту листа
    $email_content = "Ім'я/Клініка: $name\n";
    $email_content .= "Телефон: $phone\n";
    $email_content .= "Послуга: $service\n\n";
    $email_content .= "Повідомлення:\n$message\n";

    // Заголовки листа
    $headers = "From: Dental Lab <no-reply@zlab.com.ua>\r\n";
    $headers .= "Reply-To: $phone\r\n";

    // Відправка
    if (mail($to, $subject, $email_content, $headers)) {
        echo "<h1>Дякуємо! Ваше повідомлення надіслано.</h1>";
        echo "<p><a href='index.php'>Повернутися назад</a></p>";
    } else {
        echo "Помилка при відправці. Спробуйте пізніше.";
    }
} else {
    header("Location: index.php");
    exit;
}
?>