<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

// IF
$a = 9; 
if ($a%2 > 0) 
{ echo "Liczba nieparzysta"; }
if ($a%2 == 0)
{ echo "Liczba parzysta"; }
echo "<br>";

// IF Else
$a = 12;
if ($a%2 > 0)
{ echo "Liczba nieparzysta"; }
else { echo "Liczba parzysta"; }
echo "<br>";

//ElseIF
$a = 34;
if ($a%8 == 0) echo "Liczba podzielna przez osiem";
elseif ($a%4 == 0) echo "Liczba podzielna przez 4, ale nie przez 8";
elseif ($a%2 == 0) echo "Liczba podzielna przez 2, ale nie przez 4";
else echo "Liczba nieparzysta";
echo "<br>";

//Switch
$a = 0;
switch ($a) {
case 1: echo "Wartość zmiennej a to 1"; break;
case 2: echo "Wartość zmiennej a to 2"; break;
case 3: echo "Wartość zmiennej a to 3"; break;
case 72: echo "Wartość zmiennej a to 72"; break;
default: echo "Żadna z powyższych"; break; }
echo "<br>";

//Pętla
$zmienna = 1;
while($zmienna < 10)
{ echo $zmienna." "; $zmienna++; }
echo "<br>";
$zmienna = 1; $inna = 20;
while($zmienna < 10 && $inna > 10) 
{ echo $zmienna." "; echo $inna." ";
$zmienna += 1; $inna -= 2; }
echo "<br>";

//Pętla do while
$zmienna = 20;
do { echo $zmienna." "; $zmienna++; } 
while($zmienna < 30);
echo "<br>";

//Pętla for
for($i=0; $i < 10; $i++)
{ echo "For "; }
echo "<br>";

//Operator ?
$a = 5; $odpowiedz = ($a>5) ? 'Większa od 5' : 'Mniejsza, bądź równa 5';
echo $odpowiedz;
echo "<br>";

//Zadania
$ilosc = 2;
$kontynuacja = ($ilosc == 0) ? 0 : 1;
if($kontynuacja == 1)
{if($ilosc > 0) 
    while($ilosc > 0) { 
        for($i=0;$i<21;$i++) echo $i." "; $ilosc--; echo "<br/>"; }
    else 
        while($ilosc < 0) { 
    for($i=20;$i>=0;$i--) echo $i; $ilosc++; echo "<br/>"; }}
else echo "Brak ciągów liczb";
echo "<br>";

//Zadanie 1
for($i=1;$i<=10;$i++) { for($j=1;$j<=10;$j++) { echo $i*$j." "; } echo "<br>"; }
echo "<br>";

//Zadanie 2
$taki =0;
echo "<table>";
for($i=1;$i<=10;$i++) { 
echo "<tr>"  ;  
for($j=1;$j<=10;$j++) { 
    $taki = $i * $j; 
    if($taki %2 == 0 ) {echo "<td style='color:blue'>".$taki."</td>";} else {echo "<td style='color:green'>".$taki."</td>"; } }echo "</tr>"; }
echo "</table>";
echo "<br/>";

//Zadanie 3
$a = 2;
switch ($a) {
case 1: for($j=1;$j<=10;$j++) { echo pow($j,$a)." "; } break;
case 2: for($j=1;$j<=10;$j++) { echo pow($j,$a)." "; } break;
case 3: for($j=1;$j<=10;$j++) { echo pow($j,$a)." "; } break;
}
echo "<br>";




?>
</body>
</html>