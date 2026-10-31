<?php
// index.php - Redirect to public folder
header('Location: public/index.php');
exit();

function greetUser($name) {
    return "Hello " . $name;
}

$message = greetUser("Kawuma");
echo $message;
?>
