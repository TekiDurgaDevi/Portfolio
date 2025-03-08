<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receiving_email_address = "22wh1a04a8@bvrithyderabad.edu.in"; // Change this to your actual email
    $from_name = strip_tags($_POST["name"]);
    $from_email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $subject = strip_tags($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    $headers = "From: $from_name <$from_email>\r\n";
    $headers .= "Reply-To: $from_email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Sending the email
    if (mail($receiving_email_address, $subject, $message, $headers)) {
        echo "Message sent successfully!";
    } else {
        echo "Error: Unable to send message.";
    }
} else {
    echo "Error: Invalid request!";
}
?>
