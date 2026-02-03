<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $agreement = $_POST['agreement'];

    if ($agreement === "yes") {
        echo "✅ Thank you! You have agreed to the contract terms.<br>";
        echo "<a href='request_form.php'>Proceed to Order Services</a>";
    } else {
        echo "❌ You must agree to the contract before continuing.";
    }
}
?>
