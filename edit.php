<?php
include("db.php");

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($con, "SELECT * FROM students WHERE id=$id");
    $row = mysqli_fetch_array($res);
}

if(isset($_POST['btn_update'])) {
    $id = $_POST['txt_id'];
    $n = $_POST['name'];
    $e = $_POST['email'];
    $c = $_POST['course'];

    $q = "UPDATE students SET name='$n', email='$e', course='$c' WHERE id=$id";
    
    if(mysqli_query($con, $q)) {
        header("location: index.php");
    } else {
        echo "Error updating record";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-4">
                    <h3 class="text-center text-primary mb-4">Edit Student Details</h3>
                    
                    <form method="POST">
                        <input type="hidden" name="txt_id" value="<?php echo $row['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Course</label>
                            <input type="text" name="course" value="<?php echo $row['course']; ?>" class="form-control" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="btn_update" class="btn btn-primary">Update Details</button>
                            <a href="index.php" class="btn btn-light text-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>