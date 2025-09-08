<?php
    //Recuperation des informations de la base de donnes
    function openconnexion(){
    $servername = "localhost";
    $username = "root";
    $password = ""; 
    $db = "inscription";

    // Create connection
    $conn = mysqli_connect($servername, $username, $password,$db);

    //verifier si la connexion a reussi
    if(!$conn){
        die("Erreur de connexion" . mysqli_connect_error());
    }
    return $conn;
}
$conn=openconnexion();
//liste pour mettre tous les profs dans un tableau autoIncrement
function listesprof($conn){
    $sql = "SELECT * FROM professeur";
        $result = mysqli_query($conn,$sql);
        $tab1 = [];
       if(mysqli_num_rows($result)>0){
    
        while($row = mysqli_fetch_assoc($result)){
                $tab1[] = $row;
        }
       }else{
                echo "0 resultats";
       }
       return $tab1;
    }
//liste pour mettre tous les courS dans un tableau autoIncrement
    function listecours($conn){
        $sql = "SELECT * FROM cours,professeur
        WHERE cours.prof = professeur.id";
        $result = mysqli_query($conn,$sql);
        $tab1 = [];
       if(mysqli_num_rows($result)>0){
    
        while($row = mysqli_fetch_assoc($result)){
                $tab1[] = $row;
        }
       }else{
                echo "0 resultats";
       }
       return $tab1;
    }
    //Modifier Professeur
    // sql to update a record
function modifProf($id,$nom,$prenom, $email,$tel,$username,$password) {
    $conn=openconnexion();
    $sql = "UPDATE professeur 
            SET nom='$nom',prenom = '$prenom',email = '$email',tel = '$tel',username = '$username',password = '$password'
            WHERE id='$id'";
            if (mysqli_query($conn,$sql)) {
               header('location:GestionProfesseurs.php');
            }
            
}
    
///recuperer l'id du prof
function getProfById($id) {
    $conn=openconnexion();
    $sql = "SELECT * FROM professeur WHERE id='$id'";
    $infos = mysqli_query($conn,$sql)->fetch_assoc();
    return $infos;  
}


function modifCour($id,$nom,$code,$prof){
    $conn=openconnexion();
    $sql="UPDATE cours SET nomCours ='$nom',codeCours = '$code',prof = '$prof' WHERE idCours='$id'";
    if(mysqli_query($conn,$sql)){
        header('location:GestionCours.php');
    }
}

//recuperer l'id du cour
function getCourById($id) {
    $conn=openconnexion();
    $sql = "SELECT * FROM cours,professeur WHERE idCours='$id' 
    AND cours.prof = professeur.id";
    $result = mysqli_query($conn,$sql)->fetch_assoc();
    return $result;  
}



?>