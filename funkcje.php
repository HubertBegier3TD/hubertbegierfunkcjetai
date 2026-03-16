<?php 
//bezargumentowa
function cos() 
{
   echo "cze";  
 
}
//zwracajaca
function cos2() 
{
   return "cze";  
 
}
$cos = cos2();
echo $cos;
//przyjmujaca i zwracajaca
$licz = 50;
function cos3($licz) 
{
   return $licz*$licz;  
 
}
$task = cos3($licz);
//rekurencyjna
function silnia($liczba)
{
   if($liczba < 2) 
      return 1;
   else
      return $liczba*silnia($liczba-1);  
}
echo silnia(5);


?>



