<?php
include 'db.php';

if(isset($_POST['name'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $disease = $_POST['disease'];
    $date = $_POST['date'];

    mysqli_query($conn,"INSERT INTO appointment(name,age,disease,date)
    VALUES('$name','$age','$disease','$date')");

    echo "<script>
    alert('✅ Appointment Booked Successfully!');
    window.location.href='appointment.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- 🔥 FLATPICKR CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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

<!-- BACKGROUND -->
<div style="
    background-image: url('appointmentbg.jpeg');
    background-size: cover;
    background-position: center;
    min-height: 100vh;
    padding: 50px;
">

<div style="
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 30px;
    border-radius: 10px;
    max-width: 500px;
    margin: auto;
">

<h2 class="text-center mb-4">Book Appointment</h2>

<form method="post">

<input type="text" name="name" class="form-control mb-3" placeholder="Enter Name" required>

<input type="number" name="age" class="form-control mb-3" placeholder="Enter Age" required>

<input type="text" name="disease" class="form-control mb-3" placeholder="Enter Problem" required>

<!-- ✅ DATE WITH CALENDAR -->
<input type="text" id="date" name="date" class="form-control mb-3" placeholder="DD-MM-YYYY" required>

<button class="btn btn-success w-100">Book Appointment</button>

</form>

</div>

</div>

<!-- 🔥 FLATPICKR JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
flatpickr("#date", {
    dateFormat: "d-m-Y"
});
</script>

</body>
</html>