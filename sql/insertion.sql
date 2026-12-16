-- Insertion des donnees de test

-- Utilisateurs de test (mot de passe de démonstration : Test1234!)
INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash, role) VALUES
('alina', 'alina@mealplan.fr', '$2y$12$W5WRc4qT7qnlq951WSb1r.9WZkH54vEG1xFahOPRVj7/YgUafjnJC', 'utilisateur'),
('mathis', 'mathis@mealplan.fr', '$2y$12$mfAJ460HUxmDdCMTSW2v1erOeNTNlMF4wxXD48ik2P9DIztW05TRG', 'utilisateur');

-- les recettes de test plus bas utilisent les ids des categories et ingredients de cette base
-- Catégories
INSERT INTO categorie (nom) VALUES
('Rapide'),               -- 1
('Plat complet'),         -- 2
('Vegetarien'),           -- 3
('Mediterraneen'),        -- 4
('Mijote et Reconfortant'), -- 5
('Salde et frais'),       -- 6
('Economique'),           -- 7
('Dessert et Gouter'),    -- 8
('Sportif');              -- 9


-- Ingrédients (IDs 1 a 38)
INSERT INTO ingredient (nom) VALUES
('Pates penne'),             -- 1
('Riz basmati'),             -- 2
('Semoule de couscous'),     -- 3
('Lentilles corail'),        -- 4
('Pois chiches cuits'),      -- 5
('Filet de poulet'),         -- 6
('Saumon frais'),            -- 7
('Lardons fumes'),           -- 8
('Oeufs'),                   -- 9
('Tomates concassees'),      -- 10
('Tomates cerises'),         -- 11
('Oignon jaune'),            -- 12
('Ail'),                     -- 13
('Carottes'),                -- 14
('Courgettes'),              -- 15
('Poivron rouge'),           -- 16
('Epinards frais'),          -- 17
('Champignons de Paris'),    -- 18
('Concombre'),               -- 19
('Avocat'),                  -- 20
('Pommes de terre'),         -- 21
('Creme fraiche'),           -- 22
('Lait'),                    -- 23
('Beurre'),                  -- 24
('Fromage rape'),            -- 25
('Parmesan rape'),           -- 26
('Feta'),                    -- 27
('Mozzarella'),              -- 28
('Lait de coco'),            -- 29
('Huile d''olive'),          -- 30
('Farine de ble'),           -- 31
('Sucre en poudre'),         -- 32
('Chocolat noir'),           -- 33
('Banane'),                  -- 34
('Citron'),                  -- 35
('Basilic frais'),           -- 36
('Cumin moulu'),             -- 37
('Curry en poudre');         -- 38

-- Recettes validées pour la R2
INSERT INTO recette (titre, temps_preparation, portions_reference, etapes_preparation, statut, id_categorie, image) VALUES
(
    'Poulet curry et lait de coco au riz basmati',
    30,
    4,
    '1. Emincer l''oignon jaune et hacher l''ail. Couper les filets de poulet en des reguliers.' || E'\n' ||
    '2. Faire revenir l''oignon et l''ail dans l''huile d''olive pendant 3 minutes, puis ajouter le poulet et le faire dorer.' || E'\n' ||
    '3. Saupoudrer de curry en poudre, melanger 1 minute et verser le lait de coco. Laisser mijoter 15 minutes a feu doux.' || E'\n' ||
    '4. Cuire le riz basmati dans une casserole d''eau bouillante salee pendant 10 minutes, egoutter et servir avec le poulet.',
    'validee',
    2,
    'images/recettes/R1.png'

),
(
    'Pates penne cremeuses aux champignons et poulet',
    25,
    4,
    '1. Porter un grand volume d''eau salee a ebullition et cuire les pates penne al dente.' || E'\n' ||
    '2. Emincer l''oignon jaune, l''ail et les champignons de Paris. Couper le poulet en aiguillettes.' || E'\n' ||
    '3. Faire dorer le poulet et les champignons dans le beurre et l''huile d''olive pendant 8 minutes.' || E'\n' ||
    '4. Incorporer la creme fraiche et le parmesan rape, laisser epaissir 3 minutes puis melanger avec les pates egouttees.',
    'validee',
    1,
    'images/recettes/R2.png'
),
(
    'Dahl de lentilles corail, tomates et lait de coco',
    30,
    4,
    '1. Rincer les lentilles corail a l''eau froide. Emincer l''oignon jaune, l''ail et couper les carottes en petits des.' || E'\n' ||
    '2. Faire revenir l''oignon, l''ail et les carottes dans l''huile d''olive avec le cumin moulu et le curry en poudre.' || E'\n' ||
    '3. Ajouter les lentilles corail, les tomates concassees et le lait de coco.' || E'\n' ||
    '4. Couvrir et laisser mijoter 20 minutes en remuant regulierement jusqu''a obtenir une texture onctueuse.',
    'validee',
    3,
    'images/recettes/R3.png'
),
(
    'Shakshuka mediterraneenne aux oeufs et feta',
    25,
    3,
    '1. Emincer l''oignon jaune, l''ail et couper le poivron rouge en lanieres.' || E'\n' ||
    '2. Faire revenir les legumes dans l''huile d''olive avec le cumin moulu pendant 8 minutes.' || E'\n' ||
        '3. Verser les tomates concassees et laisser reduire 10 minutes a feu moyen.' || E'\n' ||
    '4. Creuser des puits dans la sauce, casser les oeufs dedans, parsemer de feta emiettee et de basilic frais puis couvrir 5 minutes.',
    'validee',
    4,
    'images/recettes/R4.png'
),
(
    'Gratin de pommes de terre, courgettes et lardons',
    45,
    4,
    '1. Prechauffer le four a 190 degres. Eplucher et couper les pommes de terre et les courgettes en fines rondelles.' || E'\n' ||
    '2. Faire revenir l''oignon emince et les lardons fumes a la poele sans matiere grasse pendant 5 minutes.' || E'\n' ||
    '3. Disposer les legumes et les lardons dans un plat a gratin, verser la creme fraiche et le lait melanges.' || E'\n' ||
    '4. Recouvrir genereusement de fromage rape et enfourner 30 minutes jusqu''a ce que le dessus soit bien dore.',
    'validee',
    5,
    'images/recettes/R5.png'
),
(
    'Taboule mediterraneen aux pois chiches, feta et citron',
    20,
    4,
    '1. Verser la semoule de couscous dans un saladier avec l''huile d''olive et le jus du citron, puis couvrir d''eau chaude pendant 10 minutes.' || E'\n' ||
    '2. Couper le concombre en petits des, couper les tomates cerises en deux et emincer l''oignon jaune tres finement.' || E'\n' ||
    '3. Egrener la semoule a la fourchette et ajouter les legumes, les pois chiches cuits rinces et la feta en cubes.' || E'\n' ||
    '4. Ciseler le basilic frais, melanger l''ensemble et placer au frais 15 minutes avant de servir.',
    'validee',
    6,
    'images/recettes/R6.png'
),
(
    'Pave de saumon roti, poelee de courgettes et riz basmati',
    25,
    2,
    '1. Cuire le riz basmati dans de l''eau bouillante salee pendant 10 minutes.' || E'\n' ||
    '2. Couper les courgettes en demi-rondelles et les faire sauter a la poele avec l''huile d''olive et l''ail hache pendant 8 minutes.' || E'\n' ||
    '3. Saisir les paves de saumon frais cote peau 4 minutes puis cote chair 3 minutes, arroser de jus de citron.' || E'\n' ||
    '4. Servir le saumon avec le riz basmati, les courgettes et un filet de creme fraiche citronnee.',
    'validee',
    2,
    'images/recettes/R7.png'
),
(
    'Poelee rustique pommes de terre, oeufs et epinards',
    25,
    3,
    '1. Couper les pommes de terre en petits cubes et les faire rissoler 15 minutes dans l''huile d''olive et le beurre.' || E'\n' ||
    '2. Ajouter l''oignon emince, l''ail hache et les epinards frais laves, laisser tomber 3 minutes.' || E'\n' ||
    '3. Casser les oeufs directement sur la poelee, parsemer de fromage rape et couvrir 4 minutes jusqu''a cuisson des blancs.' || E'\n' ||
    '4. Servir bien chaud directement dans la poele.',
    'validee',
    7,
    'images/recettes/R8.png'
),
(
    'Bowl frais avocat, saumon, concombre et riz vinaigre',
    20,
    2,
    '1. Cuire le riz basmati et le laisser tiedir avec un trait de jus de citron.' || E'\n' ||
    '2. Couper le saumon frais, l''avocat et le concombre en des, puis couper les tomates cerises en deux.' || E'\n' ||
    '3. Repartir le riz dans deux bols et disposer harmonieusement le saumon, l''avocat, le concombre et les tomates cerises.' || E'\n' ||
    '4. Arroser d''huile d''olive et de jus de citron avant de deguster.',
    'validee',
    6,
    'images/recettes/R9.png'
),
(
    'Fondant moelleux au chocolat noir et banane',
    30,
    6,
    '1. Prechauffer le four a 180 degres. Faire fondre le chocolat noir avec le beurre a feu tres doux.' || E'\n' ||
    '2. Fouetter les oeufs avec le sucre en poudre jusqu''a ce que le melange blanchisse, puis incorporer la farine de ble et le lait.' || E'\n' ||
    '3. Ajouter le chocolat fondu et les bananes ecrasees a la fourchette.' || E'\n' ||
    '4. Verser dans un moule beurre et cuire 18 minutes pour garder un coeur fondant.',
    'validee',
    8,
    'images/recettes/R10.png'
),
(
    'Bowl sportif poulet, avocat, epinards et riz basmati',
    25,
    3,
    '1. Cuire le riz basmati dans l''eau bouillante salee pendant 10 minutes, puis egoutter.' || E'\n' ||
    '2. Couper les filets de poulet en des, emincer l''oignon jaune et hacher l''ail.' || E'\n' ||
    '3. Faire dorer le poulet, l''oignon et l''ail dans l''huile d''olive pendant 7 minutes, puis ajouter les epinards frais et un filet de lait de coco pour garder le tout moelleux.' || E'\n' ||
    '4. Trancher l''avocat, arroser d''un peu de jus de citron et dresser le tout sur le riz.',
    'validee',
    9,
    'images/recettes/R11.png'
);


-- Composition des recettes
INSERT INTO composer (id_recette, id_ingredient, quantite, unite) VALUES
-- Recette 1 : Poulet curry et lait de coco au riz basmati (4 portions)
(1, 6,  500, 'g'),
(1, 2,  300, 'g'),
(1, 29, 400, 'ml'),
(1, 12, 1,   'unite'),
(1, 13, 2,   'gousse'),
(1, 38, 2,   'c. a soupe'),
(1, 30, 2,   'c. a soupe'),

-- Recette 2 : Pates penne cremeuses aux champignons et poulet (4 portions)
(2, 1,  400, 'g'),
(2, 6,  350, 'g'),
(2, 18, 250, 'g'),
(2, 22, 200, 'ml'),
(2, 26, 60,  'g'),
(2, 12, 1,   'unite'),
(2, 24, 20,  'g'),

-- Recette 3 : Dahl de lentilles corail, tomates et lait de coco (4 portions)
(3, 4,  280, 'g'),
(3, 10, 400, 'g'),
(3, 29, 250, 'ml'),
(3, 14, 2,   'unite'),
(3, 12, 1,   'unite'),
(3, 13, 2,   'gousse'),
(3, 37, 1,   'c. a soupe'),
(3, 38, 1,   'c. a soupe'),

-- Recette 4 : Shakshuka mediterraneenne aux oeufs et feta (3 portions)
(4, 10, 500, 'g'),
(4, 9,  6,   'unite'),
(4, 16, 1,   'unite'),
(4, 27, 120, 'g'),
(4, 12, 1,   'unite'),
(4, 13, 2,   'gousse'),
(4, 30, 2,   'c. a soupe'),
(4, 36, 10,  'g'),

-- Recette 5 : Gratin de pommes de terre, courgettes et lardons (4 portions)
(5, 21, 700, 'g'),
(5, 15, 2,   'unite'),
(5, 8,  200, 'g'),
(5, 22, 200, 'ml'),
(5, 23, 100, 'ml'),
(5, 25, 120, 'g'),
(5, 12, 1,   'unite'),

-- Recette 6 : Taboule mediterraneen aux pois chiches, feta et citron (4 portions)
(6, 3,  250, 'g'),
(6, 5,  240, 'g'),
(6, 19, 1,   'unite'),
(6, 11, 200, 'g'),
(6, 27, 150, 'g'),
(6, 35, 1,   'unite'),
(6, 30, 3,   'c. a soupe'),
(6, 36, 15,  'g'),

-- Recette 7 : Pave de saumon roti, poelee de courgettes et riz basmati (2 portions)
(7, 7,  300, 'g'),
(7, 2,  160, 'g'),
(7, 15, 2,   'unite'),
(7, 22, 50,  'ml'),
(7, 35, 1,   'unite'),
(7, 13, 1,   'gousse'),
(7, 30, 1,   'c. a soupe'),

-- Recette 8 : Poelee rustique pommes de terre, oeufs et epinards (3 portions)
(8, 21, 500, 'g'),
(8, 9,  4,   'unite'),
(8, 17, 200, 'g'),
(8, 25, 80,  'g'),
(8, 12, 1,   'unite'),
(8, 24, 20,  'g'),
(8, 30, 1,   'c. a soupe'),

-- Recette 9 : Bowl frais avocat, saumon, concombre et riz vinaigre (2 portions)
(9, 7,  240, 'g'),
(9, 2,  160, 'g'),
(9, 20, 1,   'unite'),
(9, 19, 1,   'unite'),
(9, 11, 150, 'g'),
(9, 35, 1,   'unite'),
(9, 30, 2,   'c. a soupe'),

-- Recette 10 : Fondant moelleux au chocolat noir et banane (6 portions)
(10, 33, 200, 'g'),
(10, 24, 100, 'g'),
(10, 9,  3,   'unite'),
(10, 32, 100, 'g'),
(10, 31, 80,  'g'),
(10, 23, 50,  'ml'),
(10, 34, 2,   'unite'),

-- Recette 11 : Bowl sportif poulet, avocat, epinards et riz basmati (3 portions)
(11, 6,  420, 'g'),
(11, 2,  240, 'g'),
(11, 20, 1,   'unite'),
(11, 17, 150, 'g'),
(11, 29, 100, 'ml'),
(11, 12, 1,   'unite'),
(11, 13, 1,   'gousse'),
(11, 30, 1,   'c. a soupe'),
(11, 35, 1,   'unite');