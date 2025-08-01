<?php 
$host = "localhost";
$user = "root";
$pwd = "";
$db = "webtechnology";

// Connect to database
$connect = new mysqli($host, $user, $pwd, $db);
if ($connect->connect_error) {
    die("Connection error: " . $connect->connect_error);
}

// Collect form data
$name = $_POST["name"];
$phone = $_POST["phone"];
$gender = $_POST["gender"];
$country = $_POST["country"];

$hobby = "";
if (isset($_POST["hobbies"]) && is_array($_POST["hobbies"])) {
    $hobby = implode(", ", $_POST["hobbies"]);
} elseif (isset($_POST["hobbies"])) {
    $hobby = $_POST["hobbies"];
}


// Insert data
$sql = "INSERT INTO phone_book(name, phone, gender, hobbby, country)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $connect->prepare($sql);
$stmt->bind_param("sssss", $name, $phone, $gender, $hobby, $country);

if ($stmt->execute()) {
    echo "Inserted successfully.";
} else {
    echo "Failed to insert: " . $stmt->error;
}

$stmt->close();
$connect->close();
?>
