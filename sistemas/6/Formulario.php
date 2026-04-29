<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <Form method="post">
        <input type="number" name="total"></input>
<button type="submit">submit</button>
</Form>
</body>
</html>

<?php
if(($_POST["total"])<30){
 echo "<strong>Compra más o te cobraremoslos abusivos 30 euros de gastos de envio</strong>";
}
if(($_POST["total"])>=30 AND ($_POST["total"])<90){
    echo "<strong>¡¡¡Con solo 33,50$ más podrás tener gastos de envío gratis!!!</strong>";
}
if(($_POST["total"])>=90){
    echo "<strong>Sí sí sí! Gastos de envío incluidos ¡Vuelve pronto!</strong>";
}
?>