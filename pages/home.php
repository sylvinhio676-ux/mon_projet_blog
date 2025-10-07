<ul>
    <?php

        use App\App;

        foreach(App\App::getDatabase()->query('SELECT * FROM article', 'App\Table\article') as $post){
            ?>
                <h2>
                    <a href="<?= $post->url ?>"><?= $post->titre ?></a>
                </h2>
                <p><?= $post->extrait ?></p>
            <?php
        }
    ?>
</ul>