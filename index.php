<?php
echo "wello world <br>";
if($_SERVER["REQUEST_METHOD"]=="POST"){
     $nome = $_POST["nome"]?? "";
        $idade = $_POST["idade"]?? "";
     echo "meu nome e $nome e minha idade e $idade";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post">
       
         <input type="text" name="nome">
          <input type="text" name="idade">
        <button>
            enviar
        </button>
    </form>
</body>

</html>