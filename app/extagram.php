<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Extagram</title>
    <link rel="stylesheet" href="https://static.extagram.itb/style.css">
</head>
<body>
    <form method="POST" enctype="multipart/form-data" action="upload.php">
        <input type="text" name="post" placeholder="Write something..." required>
        <input id="file" type="file" name="photo" onchange="document.getElementById('preview').src=window.URL.createObjectURL(event.target.files[0])">
        <label for="file">
            <img id="preview" src="https://static.extagram.itb/preview.svg">
        </label>
        <input type="submit" value="Publish">
    </form>

<?php
    $db = new mysqli("db.extagram.itb", "extagram_admin", "pass123", "extagram_db");
    foreach ($db->query("SELECT * FROM posts") as $fila) {
        echo "<div class='post'>";
        echo "<p>" . htmlspecialchars($fila['post']) . "</p>";
        if (!empty($fila['photourl'])) {
            echo "<img src='https://storage.extagram.itb/" . $fila['photourl'] . "'>";
        }
        echo "</div>";
    }
    ?>
</body>
</html>
