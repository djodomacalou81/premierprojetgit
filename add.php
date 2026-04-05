<?php
$file = "data.txt";

if (isset($_POST['title']) && isset($_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $data = $title . "|" . $content . PHP_EOL;
        file_put_contents($file, $data, FILE_APPEND);
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un article</title>
</head>
<body>

<h1>Ajouter un article</h1>

<form method="POST">
    <input type="text" name="title" placeholder="Titre" required><br><br>
    <textarea name="content" placeholder="Contenu" required></textarea><br><br>
    <button type="submit">Publier</button>
</form>

<a href="index.php">⬅ Retour</a>

</body>
</html>