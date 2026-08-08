<?php
ob_start(); // Start output buffering
require_once __DIR__ . '/connection.php';

// Validate and sanitize the ID from the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $is_ajax = isset($_POST['ajax']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid category ID.'
        ]);
        exit;
    }
    echo "<script>alert('Invalid category ID.'); window.location.href = 'categories.php';</script>";
    exit;
}
$id = intval($_GET['id']);

$is_ajax = isset($_POST['ajax']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['updateCategory'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
    }

    $category = isset($_POST['categoryName']) ? mysqli_real_escape_string($conn, trim($_POST['categoryName'])) : '';
    $status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    if (!empty($category)) {
        $check_query = "SELECT * FROM `categories` WHERE `c_name` = '$category' AND `id` != $id";
        $check_result = mysqli_query($conn, $check_query);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            if ($is_ajax) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Category already exists!'
                ]);
                exit;
            } else {
                echo "<script>alert('Category already exists!'); window.location.href='categories.php';</script>";
                exit;
            }
        } else {
            $sql = "UPDATE categories SET c_name = '$category', status = '$status' WHERE id = $id";
            $sql_run = mysqli_query($conn, $sql); // Direct query execution

            if ($sql_run) {
                if ($is_ajax) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Category updated successfully!'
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

// Fetch categories for GET request (fallback for traditional edit page if visited directly)
$sql = "select * from categories where id = $id";
$sql_run = mysqli_query($conn, $sql);

if (!$sql_run || mysqli_num_rows($sql_run) === 0) {
    echo "<script>alert('Category not found.'); window.location.href='categories.php';</script>";
    exit;
}
$row = mysqli_fetch_assoc($sql_run);
?>


<div class="app-wrapper">
    <main class="app-main"> <!--begin::App Content Header-->
        <div class="app-content-header"> <!--begin::Container-->
            <div class="container-fluid"> <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Edit Category</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Edit Category
                            </li>
                        </ol>
                    </div>
                </div> <!--end::Row-->
            </div> <!--end::Container-->
        </div>


        <div class="container">

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Edit Category</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form method="post">
                    <div class="card-body">
                        <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                        <div class="form-group">
                            <label for="category">Category Name :</label>
                            <input type="text" class="form-control" id="category" name="categoryName" value="<?php echo $row['c_name'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="status">Status :</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="active" <?php echo ($row['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($row['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <!-- <div class="form-group">
                                <label for="exampleInputPassword1">Password</label>
                                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
                            </div> -->
                        <!-- <div class="form-group">
                                <label for="exampleInputFile">File input</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="exampleInputFile">
                                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                    </div>
                                    <div class="input-group-append">
                                        <span class="input-group-text">Upload</span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                                <label class="form-check-label" for="exampleCheck1">Check me out</label>
                            </div> -->
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" name="updateCategory">Update</button>
                        </div>
                </form>
            </div>
            <!-- /.card -->
        </div>





    </main>
</div>

<?php
include 'includes/footer.php';
?>