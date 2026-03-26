<?php
$a=10;
$b=2;
echo "Adição:".($a + $b);//$a+$b=12//$10+$2=12//
echo "<br>Subtração:".($a - $b);//$a-$b=8//$10-$2=8//
echo "<br>Multiplicação:".($a * $b);//$a*$b=20//$10*$2=20//
echo "<br>Divisão:".($a / $b);//$a/$b=5//$10/$2=5//
echo "<br>Módulo:".($a % $b);//$a%$b=0//$10%$2=0//
echo "<br>Exponenciação:".($a ** $b);//$a**$b=100//$10²=100//

echo "<hp>";

echo "<br>";

$a+=$b;//10+2=12//
$b-=5;//2-5=-3//
echo "a = ".$a;//12//
echo "<br>b = ".$b;//-3//
$c=11;
$d=6;
$c%=$d;//11/6=5//sobra 5//$11-6=5//
$d+=$a;//$d+$a=18//$6+$12=$18//
echo "<br>c = ".$c;//$c=5//
echo "<br>d = ".$d;//$d=18//

echo "<hp>";

$x = 100;
echo "x = ".++$x;
echo "<br>x final = ".$x;

echo "<hp>";

$z=100;
echo "z = ". $z++;
echo "<br>z final = ".$z;

?>