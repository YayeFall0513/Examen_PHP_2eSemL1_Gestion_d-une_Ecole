<?php
    require_once('bd.php');
    $conn=openconnexion();
    if (isset($_POST['connecter'])) {

        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM professeur WHERE username = '$username' AND password = '$password'";
        $return = mysqli_query($conn,$sql);
        $num = mysqli_fetch_array($return);

        if($num > 0)
        {
            header('location:Accueil.php');
        }
        else {
            header('location:index.php');
        } 

    }

?>