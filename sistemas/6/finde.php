<?php
$dia = date('D');
switch($dia){
    case "Mon":
        echo "Hoy es Lunes";
        break;  
    case "Tue":
        echo "Hoy es Martes";
        break;
    case "Wed":
        echo "Hoy es Miercoles";
        break;
    case "Thu":
        echo "Hoy es Jueves";
        break;
    case "Fri":
        echo "Hoy es Viernes";
        break;
    case "Sat":
        echo "Hoy es Sabado";
        break;
    case "Sun":
        echo "Hoy es Domingo";
        break;
}
echo "<br>";
switch($dia){
    case "Fri":
        echo "Es finde";
        break;
    case "Sat":
        echo "Es finde";
        break;
    case "Sun":
        echo "Es finde";
        break;
}
echo "<br>";
echo "<br>";
echo "Otro ejemplo con if";
echo "<br>";
if($dia=="Sun"||$dia=="Sat"){
    echo "Fin de Semana";
}else{
    echo "Dia de Semana";
}
?>