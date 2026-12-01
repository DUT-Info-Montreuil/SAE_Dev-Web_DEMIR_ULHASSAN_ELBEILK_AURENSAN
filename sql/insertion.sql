-- Insertion des donnees de test

-- Utilisateurs de test (mot de passe de démonstration : Test1234!)
INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash, role) VALUES
('alina', 'alina@mealplan.fr', '$2y$12$W5WRc4qT7qnlq951WSb1r.9WZkH54vEG1xFahOPRVj7/YgUafjnJC', 'utilisateur'),
('mathis', 'mathis@mealplan.fr', '$2y$12$mfAJ460HUxmDdCMTSW2v1erOeNTNlMF4wxXD48ik2P9DIztW05TRG', 'utilisateur');

-- les recettes de test plus bas utilisent les ids des categories et ingredients de cette base neuve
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

-- ex : la recette 1 contient 200 g de l'ingredient 1
-- Composition des recettes
INSERT INTO composer (id_recette, id_ingredient, quantite, unite) VALUES
(1, 1, 200, 'g'),
(1, 2, 150, 'g'),
(1, 3, 50, 'g'),
(2, 4, 4, 'unite'),
(2, 5, 50, 'ml'),
(3, 6, 300, 'g'),
(3, 2, 200, 'g');

