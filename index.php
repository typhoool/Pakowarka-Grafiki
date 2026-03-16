<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>???</title>
</head>
<body>
    
    <h2>Wybierz do spakowania</h2>

    <form method="POST" action="upload.php" enctype="multipart/form-data">

        <input type="file" name="obrazy[]" multiple accept=".jpg,.jpeg,.png"><br><br>   
        <button type="submit">Spakuj do ZIP</button>

</form>

</body>
</html>