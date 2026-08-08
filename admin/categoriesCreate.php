<?php
ob_start(); // Start output buffering
require_once __DIR__ . '/connection.php';

// Detect if it is an AJAX request
$is_ajax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_POST['ajax']);

if ($is_ajax) {
    header('Content-Type: application/json');
} else {
    include 'includes/header.php';
    include 'includes/navbar.php';
    include 'includes/sidebar.php';
}

if (isset($_POST['createCategory'])) {
    $category = mysqli_real_escape_string($conn, trim($_POST['categoryName'])); // Sanitize input
    $status = mysqli_real_escape_string($conn, $_POST['status']); // Sanitize input

    if (!empty($category)) {
        $sql = "INSERT INTO `categories`(`c_name`, `status`) VALUES ('$category', '$status')";
        $sql_run = mysqli_query($conn, $sql); // Direct query execution

        if ($sql_run) {
            if ($is_ajax) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Category created successfully!'
                ]);
                exit;
            } else {
                header('Location: categories.php');
                exit(); // Stop script execution
            }
        } else {
            if ($is_ajax) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error: ' . mysqli_error($conn)
                ]);
                exit;
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='categories.php';</script>";
                exit;
            }
        }
    } else {
        if ($is_ajax) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Category name cannot be empty.'
            ]);
            exit;
        } else {
            echo "<script>alert('Category name cannot be empty.'); window.location.href='categories.php';</script>";
            exit;
        }
    }
}
