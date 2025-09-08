<?php
require_once('MENU.php');
?>
<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <h1 class="liste">LISTE DES PROFESSEURS</h1>
    <!-- <div class="input">
    <a class="navbar-brand" href="accueil.php"><button class="value">Accueil</button></a>

   <a class="navbar-brand" href="GestionProfesseurs.php"><button class="value">GestionProfesseurs</button></a>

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
}-->
  <style>
    body{
  background: url(photo.jpg);
  background-repeat: no-repeat;
  background-size: cover;
}
.liste{
  margin-top:100px;
  text-align: center;
  border: 10px;
  background-color: rgba(0, 0, 0, 0.5);
  width: 500px;
  text-align: center;
  margin-left: 410px;
  border-radius: 10px;
  color: white;
}

  </style>


</head>
<body>
  <a class="ajout " href="professeur.php" role="button"><button class="button1">Ajouter un Professeur <i class="fa fa-plus-square" aria-hidden="true"></i></button></a>
  
<div class="row">
    <div class="col-md-4">
    <table border="" class="table">
  <thead>
    <tr>
      <th scope="col">#ID</th>
      <th scope="col">NOM</th>
      <th scope="col">PRENOM</th>
      <th scope="col">TEL</th>
      <th scope="col">EMAIL</th>
      <th scope="col">USERNAME</th>
      <th scope="col" colspan="2" style="text-align: center" class="actions">ACTIONS</th>
    </tr>
  </thead>
  <tbody>
  <?php
   include('bd.php');
    $c=openconnexion();
    $tab1=listesprof($c);
   
  //  foreach($tab1 as $professeur){
  //       echo " 
  //       <tr>
  //       <th scope='row'>".$professeur['id']."</th>
  //       <td>".$professeur['nom']."</td>
  //       <td>".$professeur['prenom']."</td>
  //       <td>".$professeur['tel']."</td>
  //       <td>".$professeur['email']."</td>
  //       <td>".$professeur['username']."</td>
  //       <td><button>MODIFER</button></td>
  //       <td><button>SUPPRIMER</button></td>
  //     </tr>";
  //  }

?>

   <?php foreach($tab1 as $professeur){ ?> 
        <tr>
        <th scope='row'><?=$professeur['id']?></th>
        <td><?=$professeur['nom']?></td>
        <td><?=$professeur['prenom']?></td>
        <td><?=$professeur['tel']?></td>
        <td><?=$professeur['email']?></td>
        <td><?=$professeur['username']?></td>
        <td><a href="modifProf.php?idProf=<?=$professeur['id']?>"><i class="fa-solid fa-pen-to-square"></i></a></td>
        <td><a href="deleteProf.php?idProf=<?=$professeur['id']?>"><i class="fa-solid fa-trash-can" style="color: #FF5733;"></i></a></td>
      </tr>
  <?php } ?>
   
  </tbody>
</table class="table table-success table-striped-columns">

 <!--pour les boutons d'ajout -->
 <style> 
 .modif{
  background-color: #2f81f7;
 }
 .supp{
  background-color: rgb(red, green, blue);
 }
      .ajout{
        color: blue;
      }
      .button1{
        border: 2px;
        background-color: #2f81f7;
        border-radius: 10px;
        margin-left: 80%;
        padding: 10px;
        color: white;
      }
   </style>
<!-- style pour le tableau -->
<style>
    .table{
        border-radius:8px;
        margin-top: 100px;
    }

    .actions{
      margin-left: -50px;
    }
    .row{
      text-align: center;
      margin-left: 250px;
      margin-top: -100px;
      
    }
</style>

</body>
</html>









