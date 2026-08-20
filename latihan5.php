<?php

$nilai= 88;

 switch ($nilai) {
   case ($nilai >= 91):
   echo "nilai" . $nilai . "<br>";
   echo "grade : A" . "<br>";
   echo "predikat : lulus";
   break;

   case ($nilai >=79):
   echo "nilai" . $nilai . "<br>";
   echo "grade : B" . "<br>";
   echo "predikat : lulus";
   break;

   case ($nilai >=87):
   echo "nilai" . $nilai . "<br>";
   echo "grade : C" . "<br>";
   echo "predikat : lulus";
   break;

   default:
   echo "nilai" . $nilai ."<br>";
   echo "semangatt";
 }