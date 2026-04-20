<?php
// Joshua Ciffer Assignment 12
$q = strtolower($_GET['q']);
$breeds = array("labrador", "poodle", "bulldog", "beagle", "rottweiler", "germanshepherd");
$matches = "";
foreach ($breeds as $breed) {
    if (strpos($breed, $q) !== false) {
        if ($matches == "") {
            $matches = $breed;
        } else {
            $matches .= ", " . $breed;
        }
    }
}
if ($matches == "") {
    echo "Dog breed not found";
} else {
    echo $matches;
}
?>