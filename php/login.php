<?php

session_start();

require_once __DIR__ . '/connections.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        die("Please fill in all fields.");
    }

    $sql = "SELECT * FROM Users WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['Nom'];
            $_SESSION['prenom'] = $user['Prenom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['formation_id'] = $user['formation_id'];
            $historySql = "INSERT INTO Connexion (user_id, historique)
                           VALUES (?, CURRENT_TIMESTAMP)";

            $historyStmt = $conn->prepare($historySql);
            $historyStmt->bind_param("i", $user['id']);
            $historyStmt->execute();
            
            
            header("Location: ../index.php#profile");
            exit();

        } else {
            echo "check your email or password";
        }

    } else {
        echo "check your password or email";
    }

    $stmt->close();
    $conn->close();
}