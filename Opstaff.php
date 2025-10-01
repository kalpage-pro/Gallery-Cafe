<?php
include 'config.php';

// Fetch reservations from the database
$sql = "SELECT * FROM reservations";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Manage Reservations</title>
</head>
<body>
<div class="breakfast">
<a href="The Gallery Cafe.html"> <button class = "logout"> logout </button>  </a>  
    <h1>Manage Reservations</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Location</th>
                <th>Date</th>
                <th>Time</th>
                <th>Parking Availability</th>
                <th>Table Capacity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . $row['id'] . '</td>';
                    echo '<td>' . $row['name'] . '</td>';
                    echo '<td>' . $row['email'] . '</td>';
                    echo '<td>' . $row['number'] . '</td>';
                    echo '<td>' . $row['location'] . '</td>';
                    echo '<td>' . $row['date'] . '</td>';
                    echo '<td>' . $row['time'] . '</td>';
                    echo '<td>' . $row['parking_availability'] . '</td>';
                    echo '<td>' . $row['table_capacity'] . '</td>';
                    echo '<td>
                        <a href="Opstaff.php?edit=' . $row['id'] . '">Edit</a> |
                        <a href="Opstaff.php?delete=' . $row['id'] . '">Delete</a>
                    </td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="10">No reservations found</td></tr>';
            }
            ?>
        </tbody>
    </table>

    <?php
    if (isset($_GET['edit'])) {
        $id = $_GET['edit'];
        $sql = "SELECT * FROM reservations WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $reservation = $stmt->get_result()->fetch_assoc();
        ?>
        <h2>Edit Reservation</h2>
        <form method="POST" action="Opstaff.php">
            <input type="hidden" name="id" value="<?php echo $reservation['id']; ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $reservation['name']; ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $reservation['email']; ?>" required>
            <label>Phone</label>
            <input type="tel" name="number" value="<?php echo $reservation['number']; ?>" required>
            <label>Location</label>
            <select name="location" required>
                <option value="Gampaha" <?php echo ($reservation['location'] == 'Gampaha') ? 'selected' : ''; ?>>Gampaha</option>
                <option value="Colombo" <?php echo ($reservation['location'] == 'Colombo') ? 'selected' : ''; ?>>Colombo</option>
                <option value="Kaluthara" <?php echo ($reservation['location'] == 'Kaluthara') ? 'selected' : ''; ?>>Kaluthara</option>
                <option value="Kandy" <?php echo ($reservation['location'] == 'Kandy') ? 'selected' : ''; ?>>Kandy</option>
                <option value="Galle" <?php echo ($reservation['location'] == 'Galle') ? 'selected' : ''; ?>>Galle</option>
            </select>
            <label>Date</label>
            <input type="date" name="date" value="<?php echo $reservation['date']; ?>" required>
            <label>Time</label>
            <input type="time" name="time" value="<?php echo $reservation['time']; ?>" required>
            <label>Parking Availability</label>
            <select name="parking" required>
                <option value="Available" <?php echo ($reservation['parking_availability'] == 'Available') ? 'selected' : ''; ?>>Available</option>
                <option value="Not Available" <?php echo ($reservation['parking_availability'] == 'Not Available') ? 'selected' : ''; ?>>Not Available</option>
            </select>
            <label>Table Capacity</label>
            <select name="capacity" required>
                <option value="Other" <?php echo ($reservation['table_capacity'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                <option value="Couple" <?php echo ($reservation['table_capacity'] == 'Couple') ? 'selected' : ''; ?>>Couple</option>
                <option value="Family" <?php echo ($reservation['table_capacity'] == 'Family') ? 'selected' : ''; ?>>Family</option>
                <option value="Private Area" <?php echo ($reservation['table_capacity'] == 'Private Area') ? 'selected' : ''; ?>>Private Area</option>
                <option value="Pool Area" <?php echo ($reservation['table_capacity'] == 'Pool Area') ? 'selected' : ''; ?>>Pool Area</option>
            </select>
            <button type="submit" name="update-reservation">Update Reservation</button>
        </form>

        <?php
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $sql = "DELETE FROM reservations WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "Reservation deleted successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
        header("Location: Opstaff.php"); // Redirect to avoid resubmission
        exit();
    }

    if (isset($_POST['update-reservation'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $location = $_POST['location'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $parking = $_POST['parking'];
        $capacity = $_POST['capacity'];

        $sql = "UPDATE reservations SET name = ?, email = ?, number = ?, location = ?, date = ?, time = ?, parking_availability = ?, table_capacity = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssissi", $name, $email, $number, $location, $date, $time, $parking, $capacity, $id);
        if ($stmt->execute()) {
            echo "Reservation updated successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    ?>
</div>
</body>
</html>
