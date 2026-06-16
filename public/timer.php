<?php

$datetime3 = new DateTime(date("H:i:s"));
$datetime4 = new DateTime(date("H:i:s",strtotime('+5 min')));
$interval2 = $datetime4->diff($datetime3); 
echo $interval2->format(' %h ч. %i мин. %s сек.');



?>