<?php

    require_once ("Models/DB.php");

    $db = new DB();

    $data = $db->baza->query("SELECT * FROM images");


?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        
        <?php foreach($data as $image): ?>

            <img src="uploads/<?=$image['image'] ?>">

        <?php endforeach; ?>
 
    </body>

</html>