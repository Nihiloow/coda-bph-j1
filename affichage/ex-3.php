<?php
    $users = [
        [
            "firstName" => "Bugs",
            "lastName" => "Bunny"
        ],
        [
            "firstName" => "Roger",
            "lastName" => "Rabbit"
        ]
    ];
?>

<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8" />
        <title>Exercice 3</title>
    </head>
    <body>
        <h1>
            Liste des utilisateurs
        </h1>
        <ul>
            <?php for ($i = 0; $i < count($users); $i++) { ?>
                <li>
                    <?php foreach ($users[$i] as $key => $value) { ?>
                        <?php echo "{$value}"; ?>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
    </body>
</html>