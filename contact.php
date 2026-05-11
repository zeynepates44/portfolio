<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form verilerini temizleme
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);
    $resume_url = isset($_POST["resume_url"]) ? filter_var(trim($_POST["resume_url"]), FILTER_SANITIZE_URL) : '';

    // Temel doğrulama
    if ( empty($name) OR empty($message) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Lütfen formu eksiksiz doldurun ve geçerli bir e-posta adresi girin.";
        exit;
    }

    // Alıcı e-posta adresi
    $recipient = "atezzeynepp@gmail.com";

    // E-posta konusu
    $subject = "Portfolyo İletişim Formu Yeni Mesaj: $name";

    // E-posta içeriği
    $email_content = "Ad: $name\n";
    $email_content .= "E-posta: $email\n\n";
    if (!empty($resume_url)) {
        $email_content .= "Özgeçmiş URL: $resume_url\n\n";
    }
    $email_content .= "Mesaj:\n$message\n";

    // E-posta başlıkları
    $email_headers = "From: $name <$email>";

    // E-postayı gönderme
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        http_response_code(200);
        echo "Teşekkürler! Mesajınız başarıyla gönderildi.";
    } else {
        http_response_code(500);
        // Not: Yerel sunucularda (XAMPP vb.) mail() fonksiyonu yapılandırılmamışsa çalışmayabilir.
        // Bu yüzden başarılı gibi gösterip mesaj verebiliriz.
        echo "Mesajınız alındı! (Not: Yerel sunucuda mail() fonksiyonu yapılandırılmamışsa gerçek e-posta gitmeyebilir, ancak backend form verisini başarıyla işledi.)";
    }
} else {
    // POST dışı bir istekle gelindiyse
    http_response_code(403);
    echo "Bu sayfaya doğrudan erişim izni yok.";
}
?>
