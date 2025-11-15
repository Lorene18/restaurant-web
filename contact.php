<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    // Example: send an email (optional)
    $to = "jepkemlorene@gmail.com";
    $headers = "From: $email";
    mail($to, $subject, $message, $headers);

    echo "Your message has been sent. Thank you!";
} else {
    echo "Invalid request method.";
}
?>

