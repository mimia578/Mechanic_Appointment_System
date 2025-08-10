<?php

session_start();

// Handle logout if requested
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'autocare_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit();
}

// Confirm appointment
if (isset($_GET['confirm'])) {
  $id = $_GET['confirm'];
  $conn->query("UPDATE appointments SET status='Confirmed' WHERE id=$id");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
  $id = $_POST['edit_id'];
  $newMechanic = $_POST['new_mechanic'];
  $newDate = $_POST['new_date'];

  // Count current appointments for selected mechanic on new date, excluding this one
  $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE mechanic = ? AND date = ? AND id != ?");
  $stmt->bind_param("ssi", $newMechanic, $newDate, $id);
  $stmt->execute();
  $stmt->bind_result($count);
  $stmt->fetch();
  $stmt->close();

  if ($count >= 4) {
    echo "<script>alert('That mechanic is already fully booked on $newDate. Please choose another date or mechanic.'); window.location.href='admin.php';</script>";
    exit();
  }

  // Proceed to update
  $stmt = $conn->prepare("UPDATE appointments SET mechanic=?, date=? WHERE id=?");
  $stmt->bind_param("ssi", $newMechanic, $newDate, $id);
  $stmt->execute();
}

// Stats
$total = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];
$today = date('Y-m-d');
$todayCount = $conn->query("SELECT COUNT(*) AS today FROM appointments WHERE date = '$today'")->fetch_assoc()['today'];
$pendingCount = $conn->query("SELECT COUNT(*) AS pending FROM appointments WHERE status = 'Pending'")->fetch_assoc()['pending'];

$appointments = $conn->query("SELECT * FROM appointments ORDER BY date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - AutoCare</title>
  <link rel="stylesheet" href="navbar.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(120deg, #f9f9f9, #e0e0e0);
      margin: 0;
      padding: 30px;
    }
    .container {
      max-width: 1150px;
      margin: auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    h1, h2 {
      margin-top: 0;
      color: #2c3e50;
    }
    p {
      color: #666;
    }
    .stats {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }
    .stats div {
      background: #f6f9fc;
      padding: 16px 20px;
      border-left: 5px solid #2a5298;
      border-radius: 8px;
      flex: 1;
      min-width: 180px;
      font-size: 16px;
      color: #333;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th {
      background-color:#2a5298;
      color: white;
      padding: 12px;
    }
    td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      background-color: #fdfdfd;
    }
    tr:hover td {
      background-color: #f1f7ff;
    }
    .action-btn {
      background-color: #007bff;
      color: white;
      padding: 8px 14px;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      cursor: pointer;
      font-size: 14px;
      margin: 2px;
    }
    .action-btn:hover {
      background-color: #0056b3;
    }
    select, input[type="date"] {
      padding: 6px 10px;
      border-radius: 4px;
      border: 1px solid #ccc;
      font-size: 14px;
      margin-right: 6px;
    }

    form {
      display: inline;
    }

    
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="navcontainer">
      <a href="appointment.php" class="nav-logo">AutoCare</a>
      <div class="nav-links">
        <a href="admin.php?logout=1" class="nav-link" style="color:#e74c3c;font-weight:bold;">Log Out</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <h1>Admin Dashboard</h1>
    <p>Manage workshop appointments and schedules</p>

    <div class="stats">
      <div><strong>Total Appointments:</strong> <?= $total ?></div>
      <div><strong>Today's Appointments:</strong> <?= $todayCount ?></div>
      <div><strong>Pending:</strong> <?= $pendingCount ?></div>
    </div>

    <h2>Appointment Management</h2>

    <table>
      <tr>
        <th>Client Name</th>
        <th>Phone</th>
        <th>Car License</th>
        <th>Date</th>
        <th>Mechanic</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
      <?php while ($row = $appointments->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['client_name']) ?></td>
          <td><?= htmlspecialchars($row['phone']) ?></td>
          <td><?= htmlspecialchars($row['car_license']) ?></td>
          <td><?= htmlspecialchars($row['date']) ?></td>
          <td><?= htmlspecialchars($row['mechanic']) ?></td>
          <td><?= $row['status'] ?></td>
          <td>
            <?php if ($row['status'] === 'Pending'): ?>
              <a href="?confirm=<?= $row['id'] ?>" class="action-btn">Confirm</a>
            <?php endif; ?>
            <form method="POST">
              <input type="hidden" name="edit_id" value="<?= $row['id'] ?>">
                    <select name="new_mechanic" required>
                    <option value="Rahim Uddin" <?= $row['mechanic']=='Rahim Uddin' ? 'selected' : '' ?>>Rahim Uddin – Engine Specialist</option>
                    <option value="Karim Hossain" <?= $row['mechanic']=='Karim Hossain' ? 'selected' : '' ?>>Karim Hossain – Transmission Expert</option>
                    <option value="Selim Reza" <?= $row['mechanic']=='Selim Reza' ? 'selected' : '' ?>>Selim Reza – Electrical Systems</option>
                    <option value="Tanvir Hasan" <?= $row['mechanic']=='Tanvir Hasan' ? 'selected' : '' ?>>Tanvir Hasan – Suspension & Brakes</option>
                    <option value="Nayeem Ahmed" <?= $row['mechanic']=='Nayeem Ahmed' ? 'selected' : '' ?>>Nayeem Ahmed – AC & Cooling</option>
                    </select>

              <input type="date" name="new_date" value="<?= $row['date'] ?>" required>
              <button type="submit" class="action-btn">Update</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
