<?php
$file = "data.txt";

// Lire les articles
$articles = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mon Blog PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>📝 Mon Blog</h1>

<a href="add.php">➕ Ajouter un article</a>

<?php foreach ($articles as $article): 

    // Séparer uniquement en 2 parties (important)
    $parts = explode("|", $article, 2);

    // Vérifier que la ligne est valide
    if (count($parts) < 2) continue;

    $title = trim($parts[0]);
    $content = trim($parts[1]);

?>
    <div class="post">
        <h2><?= htmlspecialchars($title) ?></h2>
        <p><?= nl2br(htmlspecialchars($content)) ?></p>
    </div>
<?php endforeach; 
echo "Venez sur ma paqe";
echo "Mes articles";
?>

</body>
</html>