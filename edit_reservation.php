<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['reservation-id'])) {
        $reservation_id = $_POST['reservation-id'];

        // Fetch current reservation details
        $sql = "SELECT * FROM reservations WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $reservation = $result->fetch_assoc();
    }

    if (isset($_POST['update-reservation'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $location = $_POST['location'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $parking_availability = isset($_POST['parking_availability']) ? $_POST['parking_availability'] : '';
        $table_capacity = isset($_POST['table_capacity']) ? $_POST['table_capacity'] : '';
        $reservation_id = $_POST['reservation-id'];

        // Update reservation details
        $sql = "UPDATE reservations SET name = ?, email = ?, number = ?, location = ?, date = ?, time = ?, parking_availability = ?, table_capacity = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssissi", $name, $email, $number, $location, $date, $time, $parking_availability, $table_capacity, $reservation_id);

        if ($stmt->execute()) {
            echo "Reservation updated successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Reservation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="reservation-edit">
    <h2>Edit Reservation</h2>
    <form method="POST" action="edit_reservation.php">
        <input type="hidden" name="reservation-id" value="<?php echo htmlspecialchars($reservation['id']); ?>">
        
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($reservation['name']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($reservation['email']); ?>" required>

        <label for="number">Phone:</label>
        <input type="number" id="number" name="number" value="<?php echo htmlspecialchars($reservation['number']); ?>" required>

        <label for="location">Location:</label>
        <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($reservation['location']); ?>" required>

        <label for="date">Date:</label>
        <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($reservation['date']); ?>" required>

        <label for="time">Time:</label>
        <input type="time" id="time" name="time" value="<?php echo htmlspecialchars($reservation['time']); ?>" required>

        <label for="parking_availability">Parking Availability:</label>
<select id="parking_availability" name="parking_availability" required>
    <option value="Available" <?php if (isset($reservation['parking_availability']) && $reservation['parking_availability'] == 'Available') echo 'selected'; ?>>Available</option>
    <option value="Not Available" <?php if (isset($reservation['parking_availability']) && $reservation['parking_availability'] == 'Not Available') echo 'selected'; ?>>Not Available</option>
</select>

<label for="table_capacity">Table Capacity:</label>
<select id="table_capacity" name="table_capacity" required>
    <option value="Couple" <?php if (isset($reservation['table_capacity']) && $reservation['table_capacity'] == 'Couple') echo 'selected'; ?>>Couple</option>
    <option value="Family" <?php if (isset($reservation['table_capacity']) && $reservation['table_capacity'] == 'Family') echo 'selected'; ?>>Family</option>
    <option value="Private Area" <?php if (isset($reservation['table_capacity']) && $reservation['table_capacity'] == 'Private Area') echo 'selected'; ?>>Private Area</option>
    <option value="Pool Area" <?php if (isset($reservation['table_capacity']) && $reservation['table_capacity'] == 'Pool Area') echo 'selected'; ?>>Pool Area</option>
    <option value="Other" <?php if (isset($reservation['table_capacity']) && $reservation['table_capacity'] == 'Other') echo 'selected'; ?>>Other</option>
</select>


        <button type="submit" name="update-reservation">Update Reservation</button>
    </form>
</div>

</body>
</html>
