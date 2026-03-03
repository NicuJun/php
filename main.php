<main>
    <h1>Не простий мейн</h1>
    <?php
    $items = ['Перший', 'Другий', 'Третій'];
    foreach ($items as $i => $item) {
        echo "<p>" . ($i + 1) . ". $item пункт</p>";
    }
    ?>

</main>