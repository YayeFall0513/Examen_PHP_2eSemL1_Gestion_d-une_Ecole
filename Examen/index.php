   <!DOCTYPE html>
   <html lang="en">

   <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <h1 class="authen">AUTHENTIFICATION</h1>
   </head>

   <body>

     <!-- <form action="traitementindex.php" method="post">
        <label for="username">Username</label>
        <input type="text" name="username"><br>
        <label for="password">Password</label>
        <input type="password" name="password"><br>
        <button type="submit">Se connecter</button>
    </form> -->
    <h1>Gestion d'école</h1>
     <div class="wrapper">
       <form action="traitementindex.php" method="post">
         <p class="form-login">Login</p>
         <div class="input-1">
           <label for="username"></label>
           <input required=""  placeholder="Username" type="text" name="username" />
         </div>
         <div class="input-2">
           <label for="password"></label>
           <input required="" placeholder="Password" type="password" name="password" />
         </div>
         <div class="remember-forgot">
           <label><input type="checkbox" />Remember Me</label>
           <a href="#">Forgot Password</a>
         </div>
         <button class="btn" name="connecter" type="submit">Se connecter</button>
         <div class="register-link">
           <p><a href="#">S'inscrire</a></p>
       </form>
     </div> 

     <style>
       .wrapper {
         width: 420px;
         background: rgb(2, 0, 36);
         background: linear-gradient(90deg,
             rgba(2, 0, 36, 1) 9%,
             rgba(9, 9, 121, 1) 68%,
             rgba(0, 91, 255, 1) 97%);
         backdrop-filter: blur(9px);
         color: #fff;
         border-radius: 12px;
         padding: 30px 40px;
         margin-left: 450px;
       }

       .form-login {
         font-size: 36px;
         text-align: center;
       }

       .wrapper .input-box {
         position: relative;
         width: 100%;
         height: 50px;
         text-align: center;
         margin: 30px 0;
       }

       .input-1 input {
         width: 100%;
         height: 100%;
         background: transparent;
         border: none;
         outline: none;
         border: 2px solid rgba(255, 255, 255, 0.2);
         border-radius: 40px;
         font-size: 16px;
         color: white;
         padding: 20px 45px 20px 20px;
         margin-bottom: 20px;
         margin-left: -32px;
       }

       .input-2 input {
         width: 100%;
         height: 100%;
         background: transparent;
         border: none;
         outline: none;
         border: 2px solid rgba(255, 255, 255, 0.2);
         border-radius: 40px;
         font-size: 16px;
         color: white;
         padding: 20px 45px 20px 20px;
         margin-bottom: 20px;
         margin-left: -32px;
       }

       .input-box input::placeholder {
         color: rgba(255, 255, 255, 0.2);
         margin-right: 50px;
       }


       .wrapper .remember-forgot {
         display: flex;
         justify-content: space-between;
         font-size: 14.5px;
         margin: -15px 0 15px;
       }

       .remember-forgot label input {
         accent-color: #fff;
         margin-right: 3px;
       }

       .remember-forgot a {
         color: #fff;
         text-decoration: none;
       }

       .remember-forgot a:hover {
         text-decoration: underline;
       }

       .wrapper .btn {
         width: 150px;
         height: 45px;
         background: #fff;
         border: none;
         outline: none;
         border-radius: 40px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
         cursor: pointer;
         font-size: 16px;
         color: #333;
         font-weight: 600;
         margin-left: 90px;
         margin-top: 10px;
         text-align: center;
       }

       .wrapper .register-link {
         font-size: 20px;
         text-align: center;
         margin: 20px 0 15px;
       }

       .register-link p a {
         color: #fff;
         text-decoration: none;
         font-weight: 600;
       }

       .register-link p a:hover {
         text-decoration: underline;
       }

       body {
         background: url(homeschooling.jpg);
         background-repeat: no-repeat;
         background-size: cover;
       }

       .authen {
         color: white;
         text-align: center;
       }
     </style>
     </div>

   </body>

   </html>