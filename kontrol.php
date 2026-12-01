<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gizliAnahtar = "6LevojsuAAAAAGk4slpmYqJjWSyzTOJFw_5_NROy";
    $yanit = $_POST['g-recaptcha-response'] ?? '';

    if (empty($yanit)) {
        die("Lütfen robot olmadığınızı doğrulayın.");
    }

    $dogrulama = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . $gizliAnahtar . "&response=" . $yanit);
    $sonuc = json_decode($dogrulama, true);

    if ($sonuc["success"] === true) {
        echo "Doğrulama başarılı! Form gönderildi.";
    } else {
        echo "Doğrulama başarısız oldu.";
    }
}
?>