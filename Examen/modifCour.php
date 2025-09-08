<?php
require_once('MENU.php');
require_once("bd.php");
$tab1=listesprof($conn);
$c=openconnexion();
$id=$_GET['idCour'];
$cour = getCourById($id);

if (isset($_POST['modifier'])) {
    $nom = $_POST["nom"]; 
    $code = $_POST["code"]; 
    $prof = $_POST["prof"];
    var_dump($prof);
    modifCour($id,$nom,$code,$prof);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>

<body>
<!-- <form action="" method="post" class="form">
        <label for="nom">NOM:</label><br>
        <input type="text" name="nom" value="<?=$cour['nomCours']?>" class="form-control"><br>
        <label for="code">Code</label><br>
        <input type="text" name="code" value="<?=$cour['codeCours']?>" class="form-control"><br>
        <label for="prof">Professeur</label><br>
        <select name="prof" id="" class="form-select">
            <?php
            foreach($tab1 as $p){            
            ?>
            <option value="<?=$p['id']?>">M(me) <?=$p['nom']?></option>
            <?php } ?>
        </select> 
        <button type="submit" name="modifier" class="modif" class="ecriture">Modifier</button>
        <button class="annule"><a href="GestionCours.php"  name="annuler" class="annuler">Annuler</a></button><br>
</form> -->
    <!-- <styl>
        .annuler{
            text-decoration: none;
            color: black;
        }
         .form{
            background-color: pink;
            border-radius: 6px;
            border: 10px;
            width: 600px;
           align-items: center;
           height: 400px;
           margin-left: 25%;
           margin-top: 5%;
        } 
        .annule{
            background-color: palevioletred;
            border-radius: 5px;
            margin-bottom: 120px;
        }
        .modif{
            background-color: palevioletred;
            border-radius: 5px;
            margin-bottom: 100px;
        }
        .ecriture{
            color: white;
        }
    </style> -->
    <div class="container">
    <div class="heading">Modifier Cours</div>
    <form class="form" action="" method="post">
      <input placeholder="Nom" id="nom" name="nom" type="text" class="input" value="<?=$cour['nomCours']?>" required="" />
      <input placeholder="Code" id="code" name="code" type="text" class="input" value="<?=$cour['codeCours']?>" required="" />
      <input placeholder="Professeur" id="code" name="" type="text" class="input" value="M(Mme) <?=$cour['nom']?>" required="" />
      <label for="">Professeur</label>
      <select name="prof" id="" class="form-select">
        <?php
        foreach ($tab1 as $p) {
        ?>
          <option value="<?=$p['id']?>"> M(me) <?= $p['nom'] ?></option>
        <?php } ?>
      </select>
      <button type="submit" name="modifier" class="login-button" class="ecriture">Modifier</button>
      <button class="annule"><a href="GestionCours.php"  name="annuler" class="annuler">Annuler</a></button><br>
      <style>
        .annuler{
            text-decoration: none;

        }
        .ajout {
        margin-left: 540px;
      }

      .container {
        max-width: 350px;
        background: #f8f9fd;
        text-align: center;
        background: linear-gradient(0deg,
            rgb(255, 255, 255) 0%,
            rgb(244, 247, 251) 100%);
        border-radius: 40px;
        padding: 25px 35px;
        border: 5px solid rgb(255, 255, 255);
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 30px 30px -20px;
        margin: 20px;
        margin-left: 450px;

      }

      .heading {
        text-align: center;
        font-weight: 900;
        font-size: 30px;
        color: rgb(16, 137, 211);
      }

      .form {
        margin-top: 20px;
      }

      .form .input {
        width: 100%;
        background: white;
        border: none;
        padding: 15px 20px;
        border-radius: 20px;
        margin-top: 15px;
        box-shadow: #cff0ff 0px 10px 10px -5px;
        border-inline: 2px solid transparent;
        margin-left: -25px;
      }

      .form .input::-moz-placeholder {
        color: rgb(170, 170, 170);
      }

      .form .input::placeholder {
        color: rgb(170, 170, 170);
      }

      .form .input:focus {
        outline: none;
        border-inline: 2px solid #12b1d1;
      }


      .form .login-button {
        display: block;
        width: 100%;
        font-weight: bold;
        background: linear-gradient(45deg,
            rgb(16, 137, 211) 0%,
            rgb(18, 177, 209) 100%);
        color: white;
        padding-block: 15px;
        margin: 20px auto;
        border-radius: 20px;
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 20px 10px -15px;
        border: none;
        transition: all 0.2s ease-in-out;
      }

      .form .login-button:hover {
        transform: scale(1.03);
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 23px 10px -20px;
      }

      .form .login-button:active {
        transform: scale(0.95);
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 15px 10px -10px;
      }

      .social-account-container {
        margin-top: 25px;
      }

      .social-account-container .title {
        display: block;
        text-align: center;
        font-size: 10px;
        color: rgb(170, 170, 170);
      }

      .social-account-container .social-accounts {
        width: 100%;
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 5px;
      }

      .social-account-container .social-accounts .social-button {
        background: linear-gradient(45deg, rgb(0, 0, 0) 0%, rgb(112, 112, 112) 100%);
        border: 5px solid white;
        padding: 5px;
        border-radius: 50%;
        width: 40px;
        aspect-ratio: 1;
        display: grid;
        place-content: center;
        box-shadow: rgba(133, 189, 215, 0.8784313725) 0px 12px 10px -8px;
        transition: all 0.2s ease-in-out;
      }

      .social-account-container .social-accounts .social-button .svg {
        fill: white;
        margin: auto;
      }

      .social-account-container .social-accounts .social-button:hover {
        transform: scale(1.2);
      }

      .social-account-container .social-accounts .social-button:active {
        transform: scale(0.9);
      }

      .agreement {
        display: block;
        text-align: center;
        margin-top: 15px;
      }

      .agreement a {
        text-decoration: none;
        color: #0099ff;
        font-size: 9px;
      }
      </style>
      


  
</body>
</html>