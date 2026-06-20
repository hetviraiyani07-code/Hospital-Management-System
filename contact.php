<?php
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact(name,email,message)
            VALUES('$name','$email','$message')";

    $result = mysqli_query($conn,$sql);

    if($result){
        echo "<script>alert('✅ Message Sent Successfully!');</script>";
    } else {
        echo "<script>alert('❌ Error! Try Again');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>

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

<!-- BACKGROUND -->
<div style="
background-image: url('contactbg.jpeg');
background-size: cover;
min-height: 100vh;
padding: 50px;
">

<div style="
background: rgba(0,0,0,0.7);
padding: 30px;
border-radius: 10px;
color: white;
max-width: 800px;
margin: auto;
">

<h2 class="text-center mb-4">Contact Us</h2>

<div class="row">

<!-- DETAILS -->
<div class="col-md-6">
<h5>📍 Address</h5>
<p>Rajkot, Gujarat</p>

<h5>📞 Phone</h5>
<p>+91 9876543210</p>

<h5>📧 Email</h5>
<p>hospital@gmail.com</p>
</div>

<!-- FORM -->
<div class="col-md-6">
<form method="post">

<input type="text" name="name" class="form-control mb-3" placeholder="Enter Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>

<textarea name="message" class="form-control mb-3" placeholder="Enter Message" required></textarea>

<button type="submit" name="submit" class="btn btn-success w-100">
Send Message
</button>

</form>
</div>

</div>

</div>
</div>

</body>
</html>