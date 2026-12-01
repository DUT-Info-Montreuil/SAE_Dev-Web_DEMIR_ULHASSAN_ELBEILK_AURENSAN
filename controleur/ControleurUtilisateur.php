<?php

class ControleurUtilisateur {

    private Utilisateur $modele;

    public function __construct(Utilisateur $modele) {
        $this->modele = $modele;
    }

    private function verifierCsrf(): bool {
        // on compare le jeton du formulaire a celui gardé dans la session
        // ca sert a verifier que le formulaire vient bien du site
        $jeton = $_POST["csrf"] ?? "";
        return is_string($jeton) && hash_equals($_SESSION["csrf"], $jeton);
    }

    // en GET on affiche le formulaire, en POST on traite ce que la personne a envoye
    public function inscription(): void {
        $erreur = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // trim enleve les espaces au debut et a la fin, on garde le mot de passe tel quel
            $pseudo = trim($_POST["pseudo"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $motDePasse = $_POST["mot_de_passe"] ?? "";
            $confirmation = $_POST["confirmation"] ?? "";

            // si un controle echoue on remplit $erreur et la vue l'affichera
            if (!$this->verifierCsrf()) {
                $erreur = "Requête invalide.";
            }
            elseif (empty($pseudo) || empty($email) || empty($motDePasse)) {
                $erreur = "Veuillez remplir tous les champs.";
            }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = "Adresse email invalide.";
            }
            elseif (strlen($pseudo) > 50 || strlen($email) > 150) {
                $erreur = "Pseudo ou email trop long.";
            }
            elseif (strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
                $erreur = "Longueur du mot de passe invalide.";
            }
            elseif ($motDePasse !== $confirmation) {
                $erreur = "Les mots de passe sont différents.";
            }
            elseif ($this->modele->rechercherParEmail($email) !== false) {
                $erreur = "Cette adresse email est déjà utilisée.";
            }
            else {
                try {
                    // le modele ajoute le compte a la base, puis on renvoie vers la connexion
                    $this->modele->inscrire($pseudo, $email, $motDePasse);
                    header("Location: index.php?module=utilisateur&action=connexion");
                    exit;
                }
                catch (PDOException $exception) {
                    $erreur = "Impossible de créer le compte.";
                }
            }
        }

        require __DIR__ . "/../vue/inscription.php";
    }

    public function connexion(): void {
        $erreur = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $email = trim($_POST["email"] ?? "");
            $motDePasse = $_POST["mot_de_passe"] ?? "";

            if (!$this->verifierCsrf()) {
                $erreur = "Requête invalide.";
            }
            elseif (empty($email) || empty($motDePasse)) {
                $erreur = "Veuillez remplir tous les champs.";
            }
            else {
                // on cherche le compte avec son email, puis password_verify verifie le mot de passe avec le hash
                $utilisateur = $this->modele->rechercherParEmail($email);
                if ($utilisateur !== false &&
                    password_verify($motDePasse, $utilisateur["mot_de_passe_hash"])) {
                    // on change l'identifiant de session quand la personne se connecte
                    session_regenerate_id(true);
                    // le planning se sert de cet id, le pseudo sert a personnaliser l'accueil
                    $_SESSION["id_utilisateur"] = $utilisateur["id_utilisateur"];
                    $_SESSION["pseudo"] = $utilisateur["pseudo"];
                    $_SESSION["role"] = $utilisateur["role"];
                    header("Location: index.php");
                    exit;
                }
                else {
                    $erreur = "Email ou mot de passe incorrect.";
                }
            }
        }
        require __DIR__ . "/../vue/connexion.php";
    }

    public function deconnexion(): void {
        // la deconnexion passe par un formulaire POST avec le jeton CSRF
        if ($_SERVER["REQUEST_METHOD"] != "POST" || !$this->verifierCsrf()) {
            http_response_code(403);
            exit;
        }
        // on vide les infos du compte et on ferme la session
        $_SESSION = [];
        session_destroy();
        header("Location: index.php");
        exit;
    }
}