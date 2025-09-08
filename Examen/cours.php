<?php
require_once('bd.php');
require_once('MENU.php');
$c = openconnexion();
$tab1 = listesprof($c);

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Document</title>
  <link rel="stylesheet" href="bootstrap.min.css">
  <!-- <div class="input">
    <button class="value"><a href="accueil.php">Accueil</a></button>

    <button class="value"><a href="GestionProfesseurs.php">GestionProfesseurs</a></button>

    <button class="value" type="button"><a href="GestionCours.php">GestionCours</a></button>

    <button class="value" type="button"><a href="index.php">Deconnexion</a></button>
  </div>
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
}
body{
  background: url(img1.jpg);
  background-repeat: no-repeat;
  background-size: cover;
}
.entete{
  margin-top:100px;
  text-align:center;
}
</style> -->

  <div class="container">
    <div class="heading">AJOUT COURS</div>
    <form class="form" action="traitementcour.php" method="post">
      <input placeholder="Nom" id="nom" name="nom" type="text" class="input" required="" />
      <input placeholder="Code" id="code" name="code" type="text" class="input" required="" />
      <label for="">Professeur</label>
      <select name="prof" id="" class="form-select">
        <?php
        foreach ($tab1 as $p) {


        ?>
          <option value="<?= $p['id'] ?>"> M(me) <?= $p['nom'] ?></option>
        <?php } ?>
      </select>

      <input value="AJOUTER" type="submit" class="login-button" />
    </form>
    <style>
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
</head>


<body>
  <!-- <form action="traitementcour.php" method="post">
        <label for="nom">NOM:</label><br>
        <input type="text" name="nom" class="form-control"><br>
        <label for="code">CODE</label><br>
        <input type="text" name="code" class="form-control"><br>
        <label for="prof">PROFESSEUR</label><br> -->

  <!-- <button type="submit" name="ajouter">Ajouter</button><br> -->
  </form>


</body>

</html>