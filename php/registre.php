<?php

session_start();
require_once __DIR__ . '/connections.php';    
if($_SERVER['REQUEST_METHOD'] == "POST"){
    
    if(
        isset($_POST['nom'])&&
        isset($_POST['prenom'])&&
        isset($_POST['email'])&&
        isset($_POST['password'])&&
        isset($_POST['confirm_password'])&&
        isset($_POST['formation_id'])
        ){
        
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirmation = $_POST['confirm_password'];
        $formation = $_POST['formation_id'];
        if(
    empty($nom)||
    empty($prenom)||
    empty($email)||
    empty($password)||
    empty($confirmation)||
    empty($formation)
){
    echo "Tous les champs sont obligatoires";
}else{
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

                if ($password !== $confirmation) {
                    echo "Les mots de passe ne correspondent pas";

                } else {
                    
                    $email_safe = mysqli_real_escape_string($conn, $email);
                    $sql = "SELECT * FROM Users WHERE email = '$email_safe'";
                    $result = mysqli_query($conn, $sql);
                
                    if(mysqli_num_rows($result) > 0)
                        echo "cet email existe deja";
                        else{
                
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                
                    $sql = "INSERT INTO Users (Nom, Prenom, email, password, formation_id) 
                    VALUES ('$nom', '$prenom', '$email', '$password_hash', $formation)";
                    
                    $result = mysqli_query($conn, $sql);
                    if($result){
                         header("Location: ../index.php#login");
                         exit;
                    }
                    else{
                        echo "Erreur : ". mysqli_error($conn);
                    }
                    }
                }

            } else {
                echo "Adresse email invalide";
            }
        }

    } else {
        echo "Certains champs sont manquants";
    }

}
?>
