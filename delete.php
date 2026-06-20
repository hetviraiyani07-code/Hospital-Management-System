<?php
include 'db.php';

$id = $_GET['id'];

$query = "DELETE FROM patient WHERE id=$id";

if(mysqli_query($conn, $query)){
    header("Location: view_patient.php");
} else {
    echo "Error";
}
?>