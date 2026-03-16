<?php

$zip = new ZipArchive(); 

$timestamp = time();
$zipName = "paczka_" . $timestamp .".zip";

if( $zip->open($zipName, ZipArchive::CREATE) === TRUE){

foreach($_FILES['obrazy']['tmp_name'] as $key => $tmpName){

$originalName = $_FILES['obrazy']['name'][$key];
$extension = strtolower( pathinfo($originalName, PATHINFO_EXTENSION));

$allowed = ['jpg', 'jpeg', 'png'];

if( in_array($extension, $allowed)){
        $zip->addFile($tmpName, $originalName);
}

}
$zip->close();

echo "Zip został utworzonby <br><br>";
echo "<a href='$zipName'>Pobierz plik ZIP</a>";

} else {
        echo "Nie udało sie utworzyć archiwum.";
    }

?>