<?php

    require_once "Models/DB.php";
    require_once "Models/images.php";

    if(!isset($_FILES['profileImage'])){
        die("Niste proslijedili profilnu sliku!");
    }

    $db = new DB();

    $image = new Images();

    $imageSize = $_FILES['profileImage']['size'];
    if(!$image->isValidSize($imageSize)){
        die("Slika je prevelika!");
    }

    $imageType = pathinfo($_FILES['profileImage']['name'], PATHINFO_EXTENSION);
    if(!$image->isValidExtension($imageType)){
        die("Nije validna ekstenzija.");
    }

    list($width, $height) = getimagesize($_FILES['profileImage']['tmp_name']);
    if($image->isValidProportions($width, $height)){
        die("Slika je presiroka ili previsoka!");
    }

    $randomName = $image->generateRandomName('jpg');
    
    if(!is_dir("./uploads")){
        mkdir('./uploads', 0755, true);
    }

    $image->upload($_FILES['profileImage']['tmp_name'], $randomName, "uploads");
?>