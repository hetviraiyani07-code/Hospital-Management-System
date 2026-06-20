<!DOCTYPE html>
<html>
<head>
<title>Doctors</title>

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
    background-image: url('doctorbg.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
    padding: 50px;
">

<!-- 🔥 CONTENT BOX -->
<div style="
    background: rgba(0,0,0,0.7);
    padding: 30px;
    border-radius: 10px;
    color: white;
">

<h2 class="text-center mb-5">Our Doctors</h2>

<div class="row text-center">

<!-- 👨‍⚕️ Doctor 1 -->
<div class="col-md-3 mb-4">
<a href="doctor_detail.php?name=amit" style="text-decoration:none; color:white;">
    <img src="doctor1.jpeg" class="rounded-circle" style="height:150px; width:150px; object-fit:cover;">
    <h5 class="mt-3">Dr. Amit Sharma</h5>
    <p>Cardiologist</p>
</a>
</div>

<!-- 👩‍⚕️ Doctor 2 -->
<div class="col-md-3 mb-4">
<a href="doctor_detail.php?name=priya" style="text-decoration:none; color:white;">
    <img src="doctor2.jpeg" class="rounded-circle" style="height:150px; width:150px; object-fit:cover;">
    <h5 class="mt-3">Dr. Priya Patel</h5>
    <p>Dentist</p>
</a>
</div>

<!-- 👨‍⚕️ Doctor 3 -->
<div class="col-md-3 mb-4">
<a href="doctor_detail.php?name=raj" style="text-decoration:none; color:white;">
    <img src="doctor3.jpeg" class="rounded-circle" style="height:150px; width:150px; object-fit:cover;">
    <h5 class="mt-3">Dr. Raj Mehta</h5>
    <p>Neurologist</p>
</a>
</div>

<!-- 👩‍⚕️ Doctor 4 -->
<div class="col-md-3 mb-4">
<a href="doctor_detail.php?name=neha" style="text-decoration:none; color:white;">
    <img src="doctor4.jpeg" class="rounded-circle" style="height:150px; width:150px; object-fit:cover;">
    <h5 class="mt-3">Dr. Neha Shah</h5>
    <p>Pediatrician</p>
</a>
</div>

</div>

</div>
</div>

</body>
</html>