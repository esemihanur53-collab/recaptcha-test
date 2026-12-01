<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>reCAPTCHA Test</title>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <form action="kontrol.php" method="POST">
    <input type="text" name="ad" placeholder="Adınız" required><br><br>

    <!-- Site Anahtarın burada -->
    <div class="g-recaptcha" data-sitekey="6LevojsuAAAAAEFZAB_z8PDjDAAhUqV6qEN3JqK8"></div><br>

    <button type="submit">Gönder</button>
  </form>
</body>
</html>