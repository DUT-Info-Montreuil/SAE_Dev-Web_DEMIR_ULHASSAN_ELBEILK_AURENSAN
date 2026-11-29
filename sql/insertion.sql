-- Insertion des donnees de test

-- Utilisateurs de test
INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash, role) VALUES
('alina', 'alina@mealplan.fr', 'Test1234!', 'utilisateur'),
('mathis', 'mathis@mealplan.fr', 'Test1234!', 'utilisateur');
-- Mots de passe temporaires en clair (Test1234!) pour les tests R1 ;
-- le hashage (password_hash / password_verify) sera integre avec US01.

-- Catégories
INSERT INTO categorie (nom) VALUES
('Rapide'),
('Plat');

-- Ingrédients
INSERT INTO ingredient (nom) VALUES
('Pates'),
('Sauce tomate'),
('Fromage rape'),
('Oeufs'),
('Lait'),
('Riz');

-- Recettes validées pour la R1
INSERT INTO recette (titre, temps_preparation, portions_reference, etapes_preparation, statut, id_categorie) VALUES
('Pates sauce tomate', 15, 2, '1. Cuire les pates dans de l''eau bouillante. 2. Egoutter et ajouter la sauce tomate et le fromage rape.', 'validee', 1),
('Omelette simple',10, 2, '1. Battre les oeufs avec le lait. 2. Cuire a la poele 5 minutes.', 'validee', 1),
('Riz sauce tomate', 20, 4, '1. Cuire le riz. 2. Melanger avec la sauce tomate chaude.', 'validee', 2);

-- Composition des recettes
INSERT INTO composer (id_recette, id_ingredient, quantite, unite) VALUES
(1, 1, 200, 'g'),
(1, 2, 150, 'g'),
(1, 3, 50, 'g'),
(2, 4, 4, 'unite'),
(2, 5, 50, 'ml'),
(3, 6, 300, 'g'),
(3, 2, 200, 'g');

