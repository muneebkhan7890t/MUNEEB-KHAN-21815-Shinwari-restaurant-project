<?php
$name = $_POST['Name'];
$phone = $_POST['Phone'];
$dish = $_POST['Dish'];
$quantity = $_POST['Quantity'];
$location = $_POST['Location'];

$to = "muneebkhan7890t@gmail.com";
$subject = "New Order - Shinwari Jongara";

$message = "
Name: $name
Phone: $phone
Dish: $dish
Quantity: $quantity
Location: $location
";

$headers = "From: orders@shinwarijongara.com";

mail($to, $subject, $message, $headers);

echo "Order Submitted Successfully!";
?>
