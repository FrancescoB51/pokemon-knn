<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
    <?php
    $file=fopen("asset/pokemon.csv", "r");
    if(!$file) {
        die("Errore dell'apertura del file");
        //die  interrompe l'esecuzione dando un messaggio

    }
    // non mi serve un rampo else perchè in caso di errore viene interrotto a riga 4

    //se il file esiste e viene aperto correttamente:
    while(!feof($file)) { // feof($file) === false
        $row=fgets($file);
        $colonne = explode(",", $row); // divide la riga in base alla virgola (usa ";" se il csv ha punto e virgola)
        
        echo "<tr>";
        foreach($colonne as $dato) {
            echo "<td>" . $dato . "</td>";
        }
        echo "</tr>";
    }

?>
    </table>
</body>
</html>