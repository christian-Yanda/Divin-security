<?php

    include_once 'configuration_server/config.php';
// --- FUNCTION PHP ---


// login 
function login ($email, $pwd) {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') { // verification si le formulaire a ete soumis avec la methode 'POST'
        
        $email = htmlspecialchars(trim($_POST['e-mail'])) ; // recuperation email
        $pwd = htmlspecialchars(trim($_POST['pwd'])); // recuperation mot de passe

        // preparer et executer la requette de recuperation d'info utilisateur
        $sql_requette = "SELECT id_agent, mot_de_passe FROM agent WHERE e_mail = :e_mail";
        $sql_verify = $pdo->prepare($sql_requette);             
        $sql_verify->execute([':e_mail' => $email]);
        
        // recuperation des mt des donnees 
        $utilisateur = $sql_verify->fetch();

        // verifier si l'utilisateur existe
        if ($utilisateur){    

            $isCorretPassword = password_verify($pwd,$utilisateur['mot_de_passe']);// verification mot de passe
            
            // verification du mot de passe 
            if ($isCorretPassword) {
                // Authentification réussie
                $_SESSION['utilisateur_id'] = $utilisateur['id_client'];// stock ID utilisateur dans la session
                $_SESSION['email'] = $email;// stock l'utilisateur dans la session
                $_SESSION['logged_in'] = true; //  indique que l'utilisateur est connecte
                header('Location: home.php'); // Redirection vers le tableau de bord
                exit;
            } else{
                $message1 = "⚠️adresse mail ou mot de passe incorrect! ";  // Message si mot de passe incorrect 
            }
        } else{
            $message = "⚠️ Email inconnu! "; // Message si email non reconnu
        }     
        }   
    }
?>


