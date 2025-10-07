<?php
    $id_article = $_GET['id'];
    $post = $db->prepare("SELECT * FROM  article WHERE id=?", ["$id_article"], 'App\Table\Article', true);
?>

<h1><?= $post->titre; ?></h1>

<p><?= $post->contenu ?></p>