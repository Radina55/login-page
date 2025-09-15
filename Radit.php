<?php
$a = $_POST['a'];
$b = $_POST['c'];

echo "Username: $a <br>";
echo "Password: $b <br>";

if ($a == "admin" && $b == "123") {
    header("Location: admin.html");
    exit();
} else if ($a == "user" && $b == "456") {
    header("Location: user.html");
    exit();
} else {
    echo "Salah login";
}
?>
