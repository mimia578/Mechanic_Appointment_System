<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "autocare_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $phone = $_POST['phoneNumber'];
  $license = $_POST['license'];
  $engine = $_POST['engineNumber'];
  $date = $_POST['date'];
  $mechanic = $_POST['mechanic'];
  $message = $_POST['message'];

  // Normalize phone
  $phone = preg_replace('/[^0-9]/', '', $phone);

  // 1. Check if car license number OR engine number already exists (must be unique globally)
  $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE car_license = ? OR engine_number = ?");
  $stmt->bind_param("ss", $license, $engine);
  $stmt->execute();
  $stmt->bind_result($uniqueExists);
  $stmt->fetch();
  $stmt->close();

  if ($uniqueExists > 0) {
    echo "<script>alert('This car license number or engine number is already used for another appointment.'); window.location.href='appointment.php';</script>";
    exit();
  }

  // 2. Check if client already booked 2 cars with this mechanic on the same date
  $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE phone = ? AND mechanic = ? AND date = ?");
  $stmt->bind_param("sss", $phone, $mechanic, $date);
  $stmt->execute();
  $stmt->bind_result($clientMechanicCount);
  $stmt->fetch();
  $stmt->close();

  if ($clientMechanicCount >= 2) {
    echo "<script>alert('You can only book 2 cars with $mechanic on $date.'); window.location.href='appointment.php';</script>";
    exit();
  }

  // 3. Check mechanic availability (max 4 cars per day)
  $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE mechanic = ? AND date = ?");
  $stmt->bind_param("ss", $mechanic, $date);
  $stmt->execute();
  $stmt->bind_result($mechanicTotal);
  $stmt->fetch();
  $stmt->close();

  if ($mechanicTotal >= 4) {
    echo "<script>alert('Sorry, $mechanic is fully booked on $date.'); window.location.href='appointment.php';</script>";
    exit();
  }

  // 4. Insert the appointment
  $stmt = $conn->prepare("INSERT INTO appointments (client_name, phone, car_license, engine_number, date, mechanic, status, notes, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?, NOW(), NOW())");
  $stmt->bind_param("sssssss", $name, $phone, $license, $engine, $date, $mechanic, $message);

  if ($stmt->execute()) {
    echo "<script>alert('Appointment booked successfully!'); window.location.href='appointment.php';</script>";
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book a Mechanic Appointment</title>
  <link rel="stylesheet" href="appointment.css">
  <link rel="stylesheet" href="navbar.css">
</head>
<body>
  <nav class="navbar">
    <div class="navcontainer">
      <a href="index.php" class="nav-logo">AutoCare</a>
      <div class="nav-links">
        <a href="appointment.php" class="nav-link">Book Appointment</a>
      </div>
    </div>
  </nav>

  <form id="appointmentForm" action="appointment.php" method="POST">
    <h2>Book Your Appointment</h2>

    <label for="name">Full Name:</label>
    <input type="text" name="name" required placeholder="e.g. John Doe">

    <label for="phoneNumber">Phone Number:</label>
    <input type="tel" name="phoneNumber" required placeholder="e.g. 017XXXXXXXX">

    <label for="license">Car License Number:</label>
    <input type="text" name="license" required placeholder="e.g. DHA-123456">

    <label for="engineNumber">Engine Number:</label>
    <input type="text" name="engineNumber" required placeholder="e.g. ENG98765">

    <label for="date">Preferred Date:</label>
    <input type="date" name="date" id="dateInput" required value="<?= htmlspecialchars(isset($_GET['date']) ? $_GET['date'] : '') ?>">

    <label for="mechanic">Select Mechanic:</label>
    <select name="mechanic" required>
      <option value="" disabled selected>-- Choose Mechanic --</option>
      <?php
        $mechanics = [
          "Rahim Uddin" => "Engine Specialist",
          "Karim Hossain" => "Transmission Expert",
          "Selim Reza" => "Electrical Systems",
          "Tanvir Hasan" => "Suspension & Brakes",
          "Nayeem Ahmed" => "AC & Cooling"
        ];

        // Use the selected date from the form or GET parameter, fallback to today
        $selectedDate = isset($_GET['date']) && $_GET['date'] ? $_GET['date'] : date('Y-m-d');

        foreach ($mechanics as $name => $specialty) {
          $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE mechanic = ? AND date = ?");
          $stmt->bind_param("ss", $name, $selectedDate);
          $stmt->execute();
          $stmt->bind_result($count);
          $stmt->fetch();
          $stmt->close();

          $slotsLeft = 4 - $count;
          $disabled = $slotsLeft <= 0 ? 'disabled' : '';
          echo "<option value='$name' $disabled>$name – $specialty ($slotsLeft slots left)</option>";
        }
      ?>
    </select>

    <label for="message">Additional Notes:</label>
    <textarea name="message" rows="4" placeholder="Any specific issues or notes..."></textarea>

    <button type="submit">Submit Appointment</button>
  </form>

  <script src="script.js"></script>
  <script>
document.getElementById('dateInput').addEventListener('change', function() {
  window.location.href = 'appointment.php?date=' + this.value;
});
</script>
</body>
</html>

<?php $conn->close(); ?>
