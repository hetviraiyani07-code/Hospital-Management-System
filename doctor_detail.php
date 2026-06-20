<?php
$name = $_GET['name'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">🏥 Hospital</a>
</div>
</nav>

<div class="container mt-5 text-center">

<?php
if($name == "amit"){
    echo "
    <img src='doctor1.jpeg' class='rounded-circle mb-3' style='height:200px;'>
    <h2>Dr. Amit Sharma</h2>
    <p>Cardiologist (Heart Specialist)</p>
    <p>Experience: 10 Years</p>
    <p>Available: Mon-Sat</p>
    ";
}
elseif($name == "priya"){
    echo "
    <img src='doctor2.jpeg' class='rounded-circle mb-3' style='height:200px;'>
    <h2>Dr. Priya Patel</h2>
    <p>Dentist (Dental Specialist)</p>
    <p>Experience: 8 Years</p>
    <p>Available: Mon-Fri</p>
    ";
}
elseif($name == "raj"){
    echo "
    <img src='doctor3.jpeg' class='rounded-circle mb-3' style='height:200px;'>
    <h2>Dr. Raj Mehta</h2>
    <p>Neurologist (Brain Specialist)</p>
    <p>Experience: 12 Years</p>
    <p>Available: Tue-Sat</p>
    ";
}
elseif($name == "neha"){
    echo "
    <img src='doctor4.jpeg' class='rounded-circle mb-3' style='height:200px;'>
    <h2>Dr. Neha Shah</h2>
    <p>Pediatrician (Child Specialist)</p>
    <p>Experience: 9 Years</p>
    <p>Available: Mon-Sat</p>
    ";
}
else{
    echo "<h3>No doctor selected</h3>";
}
?>

</div>

</body>
</html>