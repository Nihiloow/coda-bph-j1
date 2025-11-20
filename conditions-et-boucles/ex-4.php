<?php

$users = [
    [
        "firstName" => "Hugues",
        "lastName" => "Froger"
    ],
    [
        "firstName" => "Mari",
        "lastName" => "Doucet"
    ]
];

for ($i = 0; $i < count($users); $i++) 
{
    foreach ($users[$i] as $key => $value)
    {
        echo "{$value} ";
    }

    echo" <br>";
}

?>