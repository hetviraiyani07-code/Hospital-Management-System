<?php
include 'db.php';

if(isset($_POST['name'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $disease = $_POST['disease'];

    mysqli_query($conn,"INSERT INTO patient(name,age,disease)
    VALUES('$name','$age','$disease')");

    // 🔥 POPUP MESSAGE
    echo "<script>
    alert('✅ Patient Added Successfully!');
    window.location.href='patient.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Patient</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
<div class="container">

<a href="dashboard.php" class="navbar-brand">🏥 Hospital</a>

<div>
    <a href="dashboard.php" class="btn btn-light">Home</a>
    <a href="about.php" class="btn btn-light">About</a>
    <a href="doctors.php" class="btn btn-light">Doctors</a>
    <a href="gallery.php" class="btn btn-light">Gallery</a>
    <a href="blog.php" class="btn btn-light">Blog</a>
    <a href="contact.php" class="btn btn-light">Contact</a>
</div>

</div>
</nav>

<!-- 🔥 BACKGROUND -->
<div style="
    background-image: url('patientbg.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
    padding: 50px;
">

<!-- 🔥 FORM BOX -->
<div style="
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 30px;
    border-radius: 10px;
    max-width: 500px;
    margin: auto;
">

<h2 class="text-center mb-4">Add Patient</h2>

<form method="post">

<input type="text" name="name" class="form-control mb-3" placeholder="Enter Name" required>

<input type="number" name="age" class="form-control mb-3" placeholder="Enter Age" required>

<input type="text" name="disease" class="form-control mb-3" placeholder="Enter Disease" required>

<button class="btn btn-primary w-100">Add Patient</button>

</form>

</div>

</div>

</body>
</html>