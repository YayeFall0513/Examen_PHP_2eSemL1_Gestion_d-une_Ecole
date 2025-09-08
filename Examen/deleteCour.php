<?php
include('bd.php');
   $id=$_GET['idCour'];
    $conn=openconnexion();
    $sql="DELETE FROM cours WHERE idCours='$id'";
    if(mysqli_query($conn,$sql)){
        header('location:GestionCours.php');
    }
    





?>