<aside>
    <p>Простий асайд з непрацюючими посиланнями</p>
    <?php
    $links = ['Головна', 'Про нас', 'Контакти'];
    foreach ($links as $link) {
        echo "<a href='#'>$link</a>";
    }
    ?>
    <a href="random.php">Давайте перейдем</a>
</aside>