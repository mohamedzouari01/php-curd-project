<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <section>
        <form action="login.php" method="post" id="for1">
            <h1>Login</h1>
            <input type="email" name="email" id="email" placeholder="Entrer votre email" class="bi bi-person" required>
            <input type="password" name="password" id="p" placeholder="Entrer votre mot de passe" required>
            <input type="submit" name="login" value="Login">
        </form>
        <?php
        session_start();
        if(isset($_POST["login"])){
            if($_POST["email"]==="Supervisor@gmail.com" && $_POST["password"]==="mohamedsup12345"){
                $_SESSION["name"]="supervisor";
                header("location:formulaire.php");
            }else{
                echo"<p style='color:red'>tu n'a pas l'accès</p>";
            }
        }
        ?>
    </section>
</body>
</html>
