<?php
include 'db.php';
$result = mysqli_query($conn,"SELECT * FROM patient");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Patients</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Table styling */
table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}
</style>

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
    background-image: url('patient2bg.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
    padding: 50px;
">

<!-- 🔥 OVERLAY BOX -->
<div style="
    background: rgba(0,0,0,0.7);
    padding: 30px;
    border-radius: 10px;
">

<h2 class="text-center text-white mb-4">Patient List</h2>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Disease</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['disease']; ?></td>
<td>
<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>