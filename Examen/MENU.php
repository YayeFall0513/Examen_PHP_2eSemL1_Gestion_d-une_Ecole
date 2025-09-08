<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <div class="menu">
  <a class="navbar-brand">
      <button class="value"><i class="fa-solid fa-school-flag"></i> MySchool</button>
    </a>
    <a class="navbar-brand" href="accueil.php">
      <button class="value"><i class="fa-solid fa-house" style="color: white;"></i>Accueil</button>
    </a>

    <a class="navbar-brand" href="GestionProfesseurs.php"> <button class="value">
    <i class="fa fa-briefcase" aria-hidden="true"></i>
      GestionProfesseurs</button></a>

    <a class="navbar-brand" href="GestionCours.php"><button class="value" type="button">
    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
      GestionCours</button></a>

    <a class="navbar-brand" href="index.php"><button class="value" type="button">
    <i class="fa fa-sign-out" aria-hidden="true"></i>
      Deconnexion</button></a>
  </div>


  <style>
    .menu {
      display: flex;
      flex-direction: column;
      width: 300px;
      /* background-color: bl; */
      justify-content: center;
      border-radius: 5px;
      height: 100%;
    }

    .menu {
      display: flex;
      flex-direction: row;
      width: fit-content;
      width: 100%;
      background-color: #83CEF3;
      justify-content: center;
      border-radius: 5px;
      gap: 7.5px;

    }

    .value {
      background-color: transparent;
      border: none;
      padding: 10px;
      color: white;
      position: relative;
      gap: 5px;
      cursor: pointer;
      border-radius: 4px;
      transition: all 0.2s ease;
      width: 200px;
      text-decoration: none;
    }

    .value:not(:active):hover,
    .value:focus {
      background-color: #83CEF3;
      text-decoration: none;
    }

    .value:focus,
    .value:active {
      background-color: #83CEF3;
      outline: none;
      text-decoration: none;
    }

    .value::before {
      content: "";
      position: absolute;
      top: 30px;
      right: 0px;
      width: 100%;
      height: 3px;
      background-color: #83CEF3;
      border-radius: 5px;
      opacity: 0;
      text-decoration: none;
    }

    .value:focus::before,
    .value:active::before {
      opacity: 1;
      text-decoration: none;
    }

    .value svg {
      width: 15px;
    }
  </style>
</body>

</html>