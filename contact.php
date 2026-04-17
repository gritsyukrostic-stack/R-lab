<?php include 'header.php'; ?>

<main class="section">
    <h1 class="section-title reveal">Контакти</h1>
    <div class="contact-container reveal">
        <p>Адреса: м. Івано-Франківськ, вул. [Твоя вулиця]</p>
        <p>Телефон: +38 067 000 00 00</p>
        <br>
        <form action="send-mail.php" method="POST" class="contact-form">
            <input type="text" name="name" placeholder="Ім'я або назва клініки" required>
            <input type="tel" name="phone" placeholder="Ваш телефон" required>
            <textarea name="message" placeholder="Яка робота вас цікавить?"></textarea>
            <button type="submit" class="btn">Надіслати замовлення</button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>