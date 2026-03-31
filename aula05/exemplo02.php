<?php

    $json_str='
        {"empregados": 
            [
                {"nome":"Jon Jones", "idade":38, "sexo":"M"},
                {"nome":"Jasa Jones", "idade":36, "sexo":"F"},
                {"nome":"Jason Jone", "idade":26, "sexo":"M"}
            ]
    }';

    $jsonObj = json_decode($json_str);
    echo "<pre>";
    var_dump($jsonObj);
    echo "</pre>";
    
    echo "<hr>";
    $empregados = $jsonObj->empregados;
   

    foreach($empregados as $e){
        echo "nome: $e->nome -idade: $e->idade -sexo: $e->sexo<br>";
    }



?>