<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/tracteur.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
)');



$pdo->exec('DROP TABLE IF EXISTS tracteur');
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero INTEGER
)');



$st = $pdo->prepare('INSERT INTO chauffeur (id_tracteur , nom , prenom ) VALUES (?,?,?)');
foreach ([
    ['12', 'Andry', 'andryNekena'],
    ['12', 'Andry', 'andryNekena'],
    ['12', 'Andry', 'andryNekena'],
] as $row) { $st->execute($row); }
echo "Base créée : database/chauffeur.sqlite\n";

$st = $pdo->prepare('INSERT INTO tracteur(numero) VALUES (?)');
foreach ([
    ['0344'],
    ['0344'],
    ['0344'],
] as $row) { $st->execute($row); }
echo "Base créée : database/tracteur.sqlite\n";



$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('CREATE TABLE intervention (
    id_chauffeur INTEGER,
    id_tracteur INTEGER,
    parcelle TEXT NOT NULL,
    hectare INTEGER,
    date_debut DATE,
    date_fin DATE,
    recette INTEGER,
    gasoille INTEGER
)');
$st = $pdo->prepare('INSERT INTO intervention (id_chauffeur, id_tracteur, parcelle , hectare , date_debut , date_fin , recette , gasoille) VALUES (?,?,?,?,?,?,?,?)');
foreach ([
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],
    ['1', '12', 'Andoram' , 60 , ],

] as $row) { $st->execute($row); }

echo "Base créée : database/intevention.sqlite\n";