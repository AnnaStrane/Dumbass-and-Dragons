<?php
// This program is a simple dice rolling game. There are 20 possible outcomes.
// Code uses an array of arrays to randomly show one outcome in a table.

// Array of rolls, actions, and outcomes
$rolls = [
    [1, "Dumbass turns and runs away", "He falls after one step. The Dragons eat him."],
    [2, "Dumbass turns and runs away", "He makes it 10 steps then trips on his own feet. The Dragons eat him."],
    [3, "Dumbass faints", "The Dragons eat him."],
    [4, "Dumbass faints", "The Dragons batter him around then get bored. He bleeds out slowly."],
    [5, "Dumbass screams", "The Dragons eat him."],
    [6, "Dumbass screams", "A passerby rushes over to help! The Dragons eat them both."],
    [7, "Dumbass runs towards the Dragons", " He trips. The Dragons eat him."],
    [8, "Dumbass runs towards the Dragons", "He punches the first Dragon! The Dragons eat him."],
    [9, "Dumbass runs towards the Dragons", "The Dragons breath fire and burn him to death."],
    [10, "Dumbass runs towards the Dragons", "He gives the first Dragon a hug. They become best friends."],
    [11, "Dumbass picks up a stone", "He drops the stone. The Dragons eat him."],
    [12, "Dumbass picks up a stone", "He tries to throw the stone but hits himself in the face with it. The Dragons eat him."],
    [13, "Dumbass picks up a stone", "He throws it at the first Dragon! It misses. The Dragons eat him."],
    [14, "Dumbass picks up a stone", "It hits the first Dragon! But does no damage. The Dragons eat him."],
    [15, "Dumbass draws his knife and attacks!", "The Dragons eat him before he can move."],
    [16, "Dumbass draws his sword and attacks!", "He trips and his sword falls into the ground. The Dragons eat him."],
    [17, "Dumbass draws his sword and attacks!", "He stabs one Dragon! But it does very little damage. The Dragon eats him."],
    [18, "Dumbass draws his sword and attacks!", "He stabs himself. The Dragons eat him."],
    [19, "Dumbass draws his sword and attacks!", "He slays the first Dragon! The second Dragon eats him."],
    [20, "Dumbass draws his sword and attacks!", "He succeeds and slays both Dragons!"],
];
// Original code for getting a roll
// $roll = $rolls[array_rand($rolls)];

// Adding form functionality for the Roll Again button to work
// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll = $rolls[array_rand($rolls)];
} else {
    // Initial roll
    $roll = $rolls[array_rand($rolls)];
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dumbass and Dragons Game</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Sixtyfour+Convergence&display=swap" rel="stylesheet">

</head>
<body>
<h1>Dumbass and Dragons</h1>
<h3>Welcome! This is a simple role playing game.</h3>
<p>Dumbass is a simple adventurer, who is rather clumsy.<br>
He is out on an evening stroll in the forest and comes across a
    clearing with two Dragons in it!</p>
<p>What will Dumbass do??!</p>

<img src="images/adventurer.png" alt="adventurer" height="90">
<img src="images/dragon1.png" alt="dragon" height="200">
<img src="images/dragon1.png" alt="dragon" height="260">

<h2>Roll the dice and see the outcome!</h2>

<form method="post">
    <table>
        <tr>
            <th>Roll</th>
            <th>Action</th>
            <th>Outcome</th>
        </tr>
        <tr>
            <td><?php echo $roll[0]; ?></td>
            <td><?php echo $roll[1]; ?></td>
            <td><?php echo $roll[2]; ?></td>
        </tr>
    </table>
    <button type="submit">Roll Again</button>
</form>

</body>
</html>
