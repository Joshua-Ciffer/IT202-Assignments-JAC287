<?php
/* Joshua Ciffer Assignment 8 */
$values = $_POST['values'];

function printValues($arr){
    foreach($arr as $v){
        echo $v . "<br>";
    }
}

function printKeys($arr){
    echo "Array ( ";
    foreach($arr as $k => $v){
        echo "[$k] => $v ";
    }
    echo ")<br><br>";
}

echo "Original array <br>";
printValues($values);
echo "Original array showing keys<br>";
printKeys($values);

unset($values[0]);
unset($values[2]);
echo "Array after 2 elements deleted<br>";
printValues($values);
echo "Array after 2 elements deleted with keys<br>";
printKeys($values);

$values = array_values($values);
echo "Array after gaps removed<br>";
printValues($values);
echo "Array after gaps removed with keys<br>";
printKeys($values);

$asc = $values;
sort($asc);
echo "Array sorted in ascending order<br>";
printValues($asc);
echo "Ascending order with keys<br>";
printKeys($asc);

$desc = $values;
rsort($desc);
echo "Array sorted in descending order<br>";
printValues($desc);
echo "Descending order with keys<br>";
printKeys($desc);

$asortArray = $values;
asort($asortArray);
echo "Array sorted ascending according to value (keeping keys)<br>";
printValues($asortArray);
echo "Ascending by value with keys<br>";
printKeys($asortArray);

$ksortArray = $values;
ksort($ksortArray);
echo "Array sorted according to keys<br>";
printValues($ksortArray);
echo "Sorted by keys with keys<br>";
printKeys($ksortArray);
?>