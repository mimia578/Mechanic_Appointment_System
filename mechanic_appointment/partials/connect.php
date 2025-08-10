<?php


$conn = new mysqli('mechanic-appointment.free.nf', 'if0_39652679', 'ZxmQqZwniRSqQy', 'if0_39652679_autocare');
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}