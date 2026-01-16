<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("db.php");


if(isset($_GET['del_id'])) {
    $id = $_GET['del_id'];
    mysqli_query($con, "DELETE FROM students WHERE id=$id");
    header("location: index.php");
}

$msg = "";
if(isset($_POST['btn_save'])) {
    $n = $_POST['name'];
    $e = $_POST['email'];
    $c = $_POST['course'];

    $q = "INSERT INTO students (name, email, course) VALUES ('$n', '$e', '$c')";
    if(mysqli_query($con, $q)){
        $msg = "Student Added Successfully!";
    } else {
        $msg = "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DigitalEarn Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Navbar Gradient */
        .navbar-custom { background: linear-gradient(90deg, #0062cc, #00c6ff); }
        
        /* Cards with Shadow */
        .card-custom { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            background: white;
        }

        /* Gradient Button for Add */
        .btn-add { background: linear-gradient(90deg, #11998e, #38ef7d); border: none; color: white; font-weight: bold; }
        .btn-add:hover { color: #fff; opacity: 0.9; }

        /* Table Styling */
        .table thead { background-color: #343a40; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-custom mb-4 shadow">
        <div class="container justify-content-center"> 
            <a class="navbar-brand fw-bold fs-3" href="#">
                DIGITALEARN SOLUTION
            </a>
        </div>
    </nav>

    <div class="container">
        
        <?php if($msg != "") { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <div class="row">
            
            <div class="col-md-4">
                <div class="card card-custom p-4 mb-4">
                    <h4 class="text-secondary mb-4">Register Student</h4>
                    <form method="POST">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control" id="fName" placeholder="Name" required>
                            <label for="fName">Full Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control" id="fEmail" placeholder="Email" required>
                            <label for="fEmail">Email Address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="course" class="form-control" id="fCourse" placeholder="Course" required>
                            <label for="fCourse">Course Name</label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="btn_save" class="btn btn-add p-2">SAVE DATA</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-custom p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-secondary">Student Database</h4>
                        <span class="badge bg-primary">View & Update</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($con, "SELECT * FROM students");
                                
                                if(mysqli_num_rows($res) == 0) {
                                    echo "<tr><td colspan='5' class='text-center text-muted p-4'>No students found. Add one!</td></tr>";
                                } else {
                                    while($row = mysqli_fetch_array($res)) { 
                                ?>
                                <tr>
                                    <td><b><?php echo $row['id']; ?></b></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo $row['course']; ?></span></td>
                                    <td>
                                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm fw-bold">Edit</a>
                                        <a href="index.php?del_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this student?')">Delete</a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>