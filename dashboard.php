<!DOCTYPE html>
<html>
<head>
    <title>Hospital Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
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

<!-- HERO -->
<div style="
background-image: url('bg.jpeg');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
height: 100vh;
display:flex;
align-items:center;
justify-content:center;
">

<div style="background: rgba(0,0,0,0.6); padding:25px; border-radius:10px; text-align:center;">
    <h1 class="text-white">Welcome to Our Hospital</h1>
    <p class="text-white">We provide best healthcare services with expert doctors</p>

    <a href="appointment.php" class="btn btn-success m-2">Book Appointment</a>
    <a href="patient.php" class="btn btn-primary m-2">Add Patient</a>
    <a href="view_patient.php" class="btn btn-warning m-2">View Patients</a>
</div>

</div>

<!-- SERVICES -->
<div class="container mt-5 text-center">
<h2>Our Services</h2>

<div class="row mt-4">

<div class="col-md-4">
<h4>👨‍⚕️ Expert Doctors</h4>
<p>Highly qualified and experienced doctors available</p>
</div>

<div class="col-md-4">
<h4>🗓️ Easy Appointment</h4>
<p>Book your appointment online quickly and easily</p>
</div>

<div class="col-md-4">
<h4>🏥 Modern Equipment</h4>
<p>Advanced medical technology for better treatment</p>
</div>

</div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-5">
<p>© 2026 Hospital Management System | All Rights Reserved</p>
</footer>

</body>
</html>