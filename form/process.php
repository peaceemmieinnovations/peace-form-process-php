<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    // Process the form data (e.g., save to database, send email, etc.)
    // This is a simple example - replace with your actual processing logic

    echo "<h1>Form submitted successfully!</h1><br><br>";
    echo "Nameee: " . $name . "<br>";
    echo "Emailll: " . $email . "<br>";
    echo "Messageee: " . $message . "<br>";
} else {
    echo "Invalid request.";
}
?>