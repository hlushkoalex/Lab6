<?php
session_start();

if (!isset($_SESSION['board'])) {
    $_SESSION['board'] = array_fill(0, 9, "");
    $_SESSION['player'] = "X";
}

if (isset($_GET['reset'])) {
    session_destroy();
    exit();
}

if (isset($_POST['move'])) {
    $i = $_POST['move'];

    if ($_SESSION['board'][$i] == "") {
        $_SESSION['board'][$i] = $_SESSION['player'];

        $_SESSION['player'] = ($_SESSION['player'] == "X") ? "O" : "X";
    }
}

function checkWinner($b) {
    $wins = [
        [0,1,2],[3,4,5],[6,7,8],
        [0,3,6],[1,4,7],[2,5,8],
        [0,4,8],[2,4,6]
    ];

    foreach ($wins as $w) {
        if ($b[$w[0]] && $b[$w[0]] == $b[$w[1]] && $b[$w[1]] == $b[$w[2]]) {
            return $b[$w[0]];
        }
    }
    return null;
}

$winner = checkWinner($_SESSION['board']);

echo json_encode([
    "board" => $_SESSION['board'],
    "winner" => $winner
]);