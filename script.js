let cells = document.querySelectorAll(".cell");

cells.forEach((cell) => {
  cell.addEventListener("click", () => {
    let index = cell.getAttribute("data-index");

    fetch("game.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: "move=" + index,
    })
      .then((res) => res.json())
      .then((data) => {
        updateBoard(data.board);

        if (data.winner) {
          alert("Переможець: " + data.winner);
        }
      });
  });
});

function updateBoard(board) {
  cells.forEach((cell, i) => {
    cell.textContent = board[i];
  });
}

function resetGame() {
  fetch("game.php?reset=1").then(() => location.reload());
}
