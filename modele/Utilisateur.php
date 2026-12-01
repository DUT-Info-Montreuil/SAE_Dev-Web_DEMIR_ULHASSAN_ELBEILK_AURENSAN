<?php

class Utilisateur {
    private PDO $pdo;
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    public function inscrire(string $pseudo, string $email, string $motDePasse): bool {
        // on stocke le hash pck ca permet de verifier le mdp sans le stocker en clair
        $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);

        // les :noms sont des parametres, leurs valeurs sont envoyees separement dans execute
        $requete = $this->pdo->prepare(
            "INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash, role)
             VALUES (:pseudo, :email, :mot_de_passe, :role)"
        );

        return $requete->execute([
            "pseudo" => $pseudo,
            "email" => $email,
            "mot_de_passe" => $motDePasseHash,
            "role" => "utilisateur"
        ]);
    }
    // array|false veut dire qu'on renvoie la ligne du compte ou false s'il n'existe pas
    public function rechercherParEmail(string $email): array|false {

        $requete = $this->pdo->prepare(
            "SELECT * FROM utilisateur WHERE email = :email"
        );
        
        $requete->execute([
            "email" => $email
        ]);
        return $requete->fetch(PDO::FETCH_ASSOC);
    }
}