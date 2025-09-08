<?php
include('bd.php');
$conn=openconnexion();
$nom=$_POST['nom'];
$prof=$_POST['prof'];
$code=$_POST['code'];

$sql= "INSERT INTO cours (nomCours,prof,codeCours) VALUES ('$nom','$prof','$code')";
if (mysqli_query($conn, $sql)) {
    echo "Cours ajouté avec success";
    header('location:GestionCours.php');
   } else {
    echo "Erreur: " . $sql . "<br>" . mysqli_error($conn);
   }
   mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <h1><a href="GestionCours.php">VOIR LA LISTES DES COURS</a></h1>
</body>
</html>