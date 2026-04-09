<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Хрестики-нулики</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Хрестики-нулики</h1>

<div id="board">
    <?php
    for ($i = 0; $i < 9; $i++) {
        echo "<div class='cell' data-index='$i'></div>";
    }
    ?>
</div>

<button onclick="resetGame()">Перезапустити</button>

<script src="script.js"></script>
</body>
</html>