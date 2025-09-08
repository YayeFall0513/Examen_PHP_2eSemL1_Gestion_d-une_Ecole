<?php
require_once('MENU.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>
    <h1 class="entete">LISTE DES COURS</h1>
    <!-- <div class="input">
      <a class="navbar-brand" href="accueil.php"><button class="value">Accueil</button></a>
      
    <a class="navbar-brand" href="GestionProfesseurs.php"> <button class="value">GestionProfesseurs</button></a>
    
    <a class="navbar-brand" href="GestionCours.php"><button class="value" type="button">GestionCours</button></a>
    
    <a class="navbar-brand" href="index.php"><button class="value" type="button">Deconnexion</button></a>
  </div>
   
  
</head>
<body>
   
<style>
     .input {
  display: flex;
  flex-direction: column;
  width: 300px;
  background-color: #0D1117;
  justify-content: center;
  border-radius: 5px;
  height:100%;
}
.input {
  display: flex;
  flex-direction: row;
  width: fit-content;
  width: 100%;
  background-color: #0d1117;
  justify-content: center;
  border-radius: 5px;
  gap: 7.5px;
  margin-bottom:400px
}

.value {
  background-color: transparent;
  border: none;
  padding: 10px;
  color: white;
  display: flex;
  position: relative;
  gap: 5px;
  cursor: pointer;
  border-radius: 4px;
  transition: all 0.2s ease;
  width: 200px;
}

.value:not(:active):hover,
.value:focus {
  background-color: #21262c;
}

.value:focus,
.value:active {
  background-color: #1a1f24;
  outline: none;
  }

.value::before {
  content: "";
  position: absolute;
  top: 30px;
  right: 0px;
  width: 100%;
  height: 3px;
  background-color: #2f81f7;
  border-radius: 5px;
  opacity: 0;
  }

.value:focus::before,
.value:active::before {
  opacity: 1;
}

.value svg {
  width: 15px;
  } -->
  <style>
    body{
  background: url(photo.jpg);
  background-repeat: no-repeat;
  background-size: cover;
}
.entete{
  margin-top:80px;
  text-align: center;
  background-color: rgba(0, 0, 0, 0.5);
  color: white;
}
  </style>




</head>
<body>
  <a  class="ajout" href="cours.php" type="button"><button class="button">Ajouter un Cours <i class="fa fa-plus-square" aria-hidden="true"></i></button></a>
<div class="row">
  <div class="col-md-4">
        
    <table border="" class="table">
      <thead>
        <tr>
          <th scope="col">#ID</th>
          <th scope="col">NOM</th>
          <th scope="col">CODE</th>
          <th scope="col">PROFESSEUR</th>
          <th   colspan="2" style="text-align: center" class="action" scope="col">ACTIONS</th>
        </tr>
      </thead>
      <tbody>
<?php
   require_once('bd.php');
    $c=openconnexion();
    $tab1=listecours($c);

  //  foreach($tab1 as $cour){
  //       echo " 
  //       <tr>
  //           <th>".$cour["nom"]."</th>
  //           <td>".$cour["prof"]."</td>
  //           <td>".$cour["code"]."</td>

  //     </tr>";
      
  //  }


?>

   <?php foreach($tab1 as $cour){ ?> 
        <tr>
        <th scope='row'><?=$cour['idCours']?></th>
        <td><?=$cour['nomCours']?></td>
        <td><?=$cour['codeCours']?></td>
        <td>M(me)<?=$cour['nom']?></td>
        <td><a href="modifCour.php?idCour=<?=$cour['idCours']?>"><i class="fa-solid fa-pen-to-square"></i></a></td>
        <td><a href="deleteCour.php?idCour=<?=$cour['idCours']?>"><i class="fa-solid fa-trash-can" style="color: #FF5733;"></i></a></td>
      </tr>
  <?php } ?>

</tbody>
</table class="table table-striped">
   <style>
    .supp{
      background-color: rgb(red, green, blue);
    }
    .modif{
      background-color: #2f81f7;
    }
      .ajout{
        color: white;
      }
     
      .button{
        text-align: right;
        color: white;
        width: 100%;
        border: 2px;
        background-color: #2f81f7;
        border-radius: 10px;
       margin-left: 700%;
        padding: 10px;
       
      }
      .action{
        margin-right: 100px;
      }
      
   </style>
   <style>
    .row{ margin-bottom: 300px; 
      text-align: center;
      margin-left: 400px;
      border-radius: 5px;
    } 
    .table{ 
      background-color: white; 
      margin-top: 50px;
      border-radius: 5px;
    }
    
   </style>
</body>
</html>