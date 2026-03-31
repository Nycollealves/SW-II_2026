<?php

    //dados funcionario
    $json_str = '{"nome":"Jon Jones","idade":38,"sexo": "M"}';

    //parsing na string,gerando objeto php
    $obj = json_decode($json_str);

    //echo $obj;
    echo "<pre>";
    var_dump($obj);
    echo "<pre>";


    echo "<hr>";

    //imprime o concteudo do objeto
    echo "nome: $obj->nome<br>";
    echo "idade: $obj->idade<br>";
    echo "sexo: $obj->sexo<br>";


?>