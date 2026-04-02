<?php


$ohms = isset($_GET['ohms'])?(float) $_GET['ohms']:0.0;

echo '$ohms is type ' . gettype($ohms) . " with value " . $ohms . '<br>';
