<?php
require_once __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

    if ($is_ajax) {
        header('Content-Type: application/json');
    }

    // Retrieve and sanitize form data
    $banner = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
    $subtitle = isset($_POST['subtitle']) ? mysqli_real_escape_string($conn, $_POST['subtitle']) : '';
    $title = isset($_POST['title']) ? mysqli_real_escape_string($conn, $_POST['title']) : '';
    $status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file = rand(111111111, 999999999); // Generate a random number for the filename
        $file_name = $file . '_' . basename($_FILES['image']['name']); // Append random number to the filename
        $file_path = 'uploads/' . $file_name;

        // Move the uploaded file to the "uploads" directory
        if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
            // Insert data into the database
            $sql = "INSERT INTO `carousel`(`carousel_name`, `title`, `subtitle`, `status`, `image`) VALUES ('$banner','$subtitle','$title','$status','$file_path')";

            if (mysqli_query($conn, $sql)) {
                if ($is_ajax) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Product added successfully!'
                    ]);
                } else {
                    echo "<script>
                            alert('Product added successfully!');
                            window.location.href = 'carousel.php';
                        </script>";
                }
            } else {
                if ($is_ajax) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Error: ' . mysqli_error($conn)
                    ]);
                } else {
                    echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
                }
            }
        } else {
            if ($is_ajax) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error uploading file.'
                ]);
            } else {
                echo "<script>alert('Error uploading file.');</script>";
            }
        }
    } else {
        if ($is_ajax) {
            echo json_encode([
                'status' => 'error',
                'message' => 'No file uploaded or there was an error during the upload.'
            ]);
        } else {
            echo "<script>alert('No file uploaded or there was an error during the upload.');</script>";
        }
    }
    exit;
}

include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
?>

<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
    Add your CSS and JS files here -->
<!-- </head>  -->

<body>
    <div class="app-wrapper">
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Create Banner</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create Banner</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Add Banner</h3>
                    </div>
                    <form id="carouselForm" method="post" enctype="multipart/form-data">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="banner">Banner Name:</label>
                                <input type="text" class="form-control" id="banner" name="name" placeholder="Enter banner name" required>
                            </div>

                            
                            <div class="form-group">
                                <label for="subtitle">Subtitle:</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle" placeholder="Enter subtitle" required>
                            </div>
                            <div class="form-group">
                                <label for="title">Title:</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter title" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="image">Product Image:</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
    $(document).ready(function() {
        $('#carouselForm').on('submit', function(e) {
            e.preventDefault(); // Prevent standard form submit

            var formData = new FormData(this);

            $.ajax({
                url: 'carouselCreate.php',          // Target URL / API route
                type: 'POST',                       // HTTP Method: POST
                data: formData,                     // Form data sent to server
                dataType: 'json',                   // Format of data expected back from server
                processData: false,                 // Required for FormData
                contentType: false,                 // Required for FormData
                
                beforeSend: function() {            // Code to run right before request is sent
                    console.log('Sending request...');
                    $('button[type="submit"]').prop('disabled', true).text('Submitting...');
                },
                success: function(response, status, xhr) {  // Runs on successful HTTP 200 response
                    console.log('Success:', response);
                    if (response.status === 'success') {
                        alert(response.message);
                        window.location.href = 'carousel.php';
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {       // Runs if server returns an error (4xx, 5xx)
                    console.error('Error:', xhr.responseText);
                    alert('An error occurred: ' + error);
                },
                complete: function(xhr, status) {          // Runs AFTER success or error finishes
                    console.log('Request completed.');
                    $('button[type="submit"]').prop('disabled', false).text('Submit');
                }
            });
        });
    });
    </script>

    <?php
    include 'includes/footer.php';
    ?>

</body>

</html>