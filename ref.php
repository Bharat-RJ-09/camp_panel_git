<?php

$ref=$_GET['ref'];
$cp=$_GET['cp'];

$path="refrs/camp/$cp/$ref/totconv.txt";
$file=file_get_contents($path);
$tot=$file+1;

file_put_contents('refrs/camp/'.$cp.'/'.$ref.'/totconv.txt',$tot);

?>