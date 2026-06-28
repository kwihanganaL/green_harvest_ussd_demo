<?php
header("Content-type: text/plain");

$sessionId   = $_POST["sessionId"];
$serviceCode = $_POST["serviceCode"];
$phoneNumber = $_POST["phoneNumber"];
$text        = $_POST["text"];

$pdo = new PDO('mysql:host=localhost;dbname=green_harvest', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$parts = explode("*", $text);
$level = count($parts);

$response = "";

// Check if user already registered
$stmt = $pdo->prepare("SELECT * FROM registrations WHERE phone = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$phoneNumber]);
$registered = $stmt->fetch();

if (!$registered && $text == "") {
    $response = "CON Welcome to Green Harvest Cooperative.\n";
    $response .= "Please enter your full name:";
} else if (!$registered && $level == 1) {
    $response = "CON Enter your ID number:";
} else if (!$registered && $level == 2) {
    $response = "CON Enter your district:";
} else if (!$registered && $level == 3) {
    $response = "CON Enter your sector:";
} else if (!$registered && $level == 4) {
    $fullname = trim($parts[0]);
    $id_number = trim($parts[1]);
    $district = trim($parts[2]);
    $sector = trim($parts[3]);

    $stmt = $pdo->prepare("INSERT INTO registrations (fullname, phone, id_number, district, sector) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$fullname, $phoneNumber, $id_number, $district, $sector]);

    $response = "CON Registration complete.\nAre you a maize farmer?\n1. Yes\n2. No";
} else if ($registered && $text == "") {
    $response  = "CON Welcome back!\nAre you a maize farmer?\n";
    $response .= "1. Yes\n2. No";
} else if ($level == 1 && $parts[0] == "2") {
    $response = "END Sorry, this service is for maize farmers only.";
} else if ($level == 1 && $parts[0] == "1") {
    $response  = "CON Book your seat:\n";
    $stmt = $pdo->query("SELECT id, title FROM workshops");
    $workshops = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($workshops as $index => $ws) {
        $response .= ($index + 1) . ". " . $ws['title'] . "\n";
    }
    $response .= "0. Exit";
} else if ($level == 2 && is_numeric($parts[1])) {
    $selectedIndex = (int)$parts[1];
    if ($selectedIndex === 0) {
        $response = "END You have exited the registration.";
    } else {
        $stmt = $pdo->query("SELECT * FROM workshops");
        $workshops = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($selectedIndex > 0 && $selectedIndex <= count($workshops)) {
            $workshop = $workshops[$selectedIndex - 1];
            $response = "CON Workshop: {$workshop['title']}\n";
            $response .= "Venue: {$workshop['venue']}\n";
            $response .= "Date: {$workshop['date_time']}\n";
            $response .= "Seats booked: {$workshop['seats_booked']}/100\n";
            $response .= "Proceed to register?\n1. Yes\n2. No";
        } else {
            $response = "END Invalid workshop selected.";
        }
    }
} else if ($level == 3 && $parts[2] == "1") {
    $response = "CON Confirm your registration for the workshop.\n1. Confirm\n2. Cancel";
} else if ($level == 3 && $parts[2] == "2") {
    $response = "END Workshop booking cancelled.";
} else if ($level == 4 && $parts[3] == "1") {
    $selectedIndex = (int)$parts[1];
    $stmt = $pdo->query("SELECT * FROM workshops");
    $workshops = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($selectedIndex > 0 && $selectedIndex <= count($workshops)) {
        $workshop = $workshops[$selectedIndex - 1];
        if ($workshop['seats_booked'] < 100) {
            $stmt = $pdo->prepare("UPDATE registrations SET workshop_id = ? WHERE phone = ?");
            $stmt->execute([$workshop['id'], $phoneNumber]);

            $stmt = $pdo->prepare("UPDATE workshops SET seats_booked = seats_booked + 1 WHERE id = ?");
            $stmt->execute([$workshop['id']]);

            $response = "END Workshop booking successful. See you there!";
        } else {
            $response = "END Sorry, this workshop is full.";
        }
    } else {
        $response = "END Invalid workshop.";
    }
} else {
    $response = "END Invalid input. Try again.";
}

echo $response;
?>
