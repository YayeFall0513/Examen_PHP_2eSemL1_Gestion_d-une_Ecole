<?php
    include('bd.php');
    $id=$_GET['idProf'];
    $conn=openconnexion();
    $sql="DELETE FROM professeur WHERE id ='$id'";
    if (mysqli_query($conn,$sql)) {
       header('location:GestionProfesseurs.php');
     }else{
        echo "Echec de la suppression";

     }



?>