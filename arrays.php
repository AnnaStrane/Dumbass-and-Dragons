<?php

define("FIRST", "First Name");
define("LAST", "Last Name");
define("POINTS", "Points");

/*
$names = array("Marc", "Bill", "Mary", "Linda", "Michele", "George", "John");

echo "First name: " . $names[0] . "<br>";
echo "First name: " . $names[1] . "<br>";
echo "First name: " . $names[2] . "<br>";
echo "First name: " . $names[3] . "<br>";
echo "First name: " . $names[4] . "<br>";
echo "First name: " . $names[5] . "<br>";
echo "First name: " . $names[6] . "<br>";

$names[] = "William";

echo "First name: " . $names[7] . "<br>";

$account_info = array(FIRST => "Marc", LAST => "Goodman", POINTS => 100);

echo "First Name: " . $account_info[FIRST] . "<br>";
echo "Last Name: " . $account_info[LAST] . "<br>";
echo "Points: " . $account_info[POINTS] . "<br>";
*/
/*
$class_roster = array (
    array(FIRST => "Marc", LAST => "Goodman", POINTS => 100),
    array(FIRST => "Bill", LAST => "Jones", POINTS => 95),
    array(FIRST => "Elizabeth", LAST => "Brown", POINTS => 80),
    array(FIRST => "Lee", LAST => "Kim", POINTS => 75),
    array(FIRST => "Mary", LAST => "Jones", POINTS => 100),

);
*/
$class_roster = [
    [FIRST => "Marc", LAST => "Goodman", POINTS => 100],
    [FIRST => "Bill", LAST => "Jones", POINTS => 95],
    [FIRST => "Elizabeth", LAST => "Brown", POINTS => 80],
    [FIRST => "Lee", LAST => "Kim", POINTS => 75],
    [FIRST => "Mary", LAST => "Jones", POINTS => 100],

];


?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Class Roster</title>
    <style>
        td, th {
            border: 1px solid black;
            text-align: center;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th><?php echo FIRST; ?></th>
            <th><?php echo LAST; ?></th>
            <th><?php echo POINTS; ?></th>
        </tr>
        <tr>
            <td><?php echo $class_roster[0][FIRST]; ?></td>
            <td><?php echo $class_roster[0][LAST]; ?></td>
            <td><?php echo $class_roster[0][POINTS]; ?></td>
        </tr>
        <tr>
            <td><?php echo $class_roster[1][FIRST]; ?></td>
            <td><?php echo $class_roster[1][LAST]; ?></td>
            <td><?php echo $class_roster[1][POINTS]; ?></td>
        </tr>
        <tr>
            <td><?php echo $class_roster[2][FIRST]; ?></td>
            <td><?php echo $class_roster[2][LAST]; ?></td>
            <td><?php echo $class_roster[2][POINTS]; ?></td>
        </tr>
    </table>

    <?php print_r(array_column($class_roster, POINTS)); ?><br>
    <?php
        echo array_sum(array_column($class_roster, POINTS)) / count($class_roster);
        print_r(range(1, 10));
        echo array_product(range(1, 10));
        echo '<br>';
        $a1 = ["apple", "cherry", "banana", "grape", "cantaloupe"];
        $a2 = ["cherry", "grape", "strawberry"];
        print_r(array_values(array_diff($a1, $a2)));
        echo '<br>';
        print_r(array_intersect($a1, $a2));
        echo '<br>';
        echo "Is 1 in array_intersect(a1, a2)?" . array_key_exists(1, array_intersect($a1, $a2)) . '<br>';
        echo "Banana is item " . array_search("banana", $a1) . '<br';

    ?>

</body>
</html>