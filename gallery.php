<!DOCTYPE html>
<html>
<head>
<title>Gallery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- 🔥 Lightbox CSS -->
<link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/css/lightbox.min.css" rel="stylesheet">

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
    background-image: url('gallerybg.jpeg');
    background-size: cover;
    background-position: center;
    min-height: 100vh;
    padding: 50px;
">

<div style="
    background: rgba(0,0,0,0.7);
    padding: 30px;
    border-radius: 10px;
">

<h2 class="text-center text-white mb-5">Hospital Gallery</h2>

<div class="row">

<!-- IMAGE 1 -->
<div class="col-md-4 mb-4">
<a href="h1.jpeg" data-lightbox="gallery">
<img src="h1.jpeg" class="img-fluid rounded shadow" style="height:250px; width:100%; object-fit:cover;">
</a>
</div>

<!-- IMAGE 2 -->
<div class="col-md-4 mb-4">
<a href="h2.jpeg" data-lightbox="gallery">
<img src="h2.jpeg" class="img-fluid rounded shadow" style="height:250px; width:100%; object-fit:cover;">
</a>
</div>

<!-- IMAGE 3 -->
<div class="col-md-4 mb-4">
<a href="h3.jpeg" data-lightbox="gallery">
<img src="h3.jpeg" class="img-fluid rounded shadow" style="height:250px; width:100%; object-fit:cover;">
</a>
</div>

<!-- IMAGE 4 -->
<div class="col-md-4 mb-4">
<a href="h4.jpeg" data-lightbox="gallery">
<img src="h4.jpeg" class="img-fluid rounded shadow" style="height:250px; width:100%; object-fit:cover;">
</a>
</div>

<!-- IMAGE 5 -->
<div class="col-md-4 mb-4">
<a href="h5.jpeg" data-lightbox="gallery">
<img src="h5.jpeg" class="img-fluid rounded shadow" style="height:250px; width:100%; object-fit:cover;">
</a>
</div>

<!-- IMAGE 6 -->
<div class="col-md-4 mb-4">
<a href="h6.jpeg" data-lightbox="gallery">
<img src="h6.jpeg" class="img-fluid rounded shadow" style="height:250px; width:100%; object-fit:cover;">
</a>
</div>

</div>

</div>
</div>

<!-- 🔥 Lightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.3/dist/js/lightbox.min.js"></script>

</body>
</html>