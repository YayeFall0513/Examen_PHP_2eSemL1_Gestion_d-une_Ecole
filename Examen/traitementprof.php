<?php
include('bd.php');

        $nom = $_POST["nom"]; 
        $prenom = $_POST["prenom"]; 
        $email = $_POST["email"];
        $tel = $_POST["tel"];
        $username = $_POST["username"];
        $password = $_POST["password"];
       

        $sql = "INSERT INTO professeur (nom, prenom,email,tel,username,password) VALUES ('$nom', '$prenom', '$email' , '$tel', '$username', '$password')";

if (mysqli_query($conn, $sql)) {
 echo "Professeur ajouté avec success";
 header('location:GestionProfesseurs.php');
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
   <h1><a href="GestionProfesseurs.php">VOIR LA LISTES DES PROFESSEURS</a></h1>
</body>
</html>