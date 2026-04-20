<?php

include "SchoolA.php";
include "SchoolB.php";

// Full path likhna parhta hai
$teacher1 = new \SchoolA\Teacher();
$teacher1->name();   // Output: Ali from School A

echo "<br>";

$teacher2 = new \SchoolB\Teacher();
$teacher2->name();   // Output: Ali from School B
?>
