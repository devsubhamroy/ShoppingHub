<?php
ob_start(); // Start output buffering

include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
require_once __DIR__ . '/connection.php';

echo $id = $_GET['id'];
$sql = "delete from admin where admin_id = $id";
$sql_run = mysqli_query($conn, $sql); // Direct query execution

if ($sql_run) {
  echo "<script>
                        alert('Data deleted successfully!');
                        window.location.href = 'staffs.php';
                      </script>";
  exit;
}
