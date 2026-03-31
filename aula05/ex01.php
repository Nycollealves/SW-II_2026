<?php
    $produto = [
    ["nome" => "celular","preco" => 2000,"qtd" => 20],
    ["nome" => "capinha","preco" => 20,"qtd" => 40],
    ["nome" => "pelicula","preco" => 10,"qtd" => 100]
];

    $json_str = json_encode($produto);

    
    file_put_contents("dados.json",$json_str);
    $json = json_encode($produto,JSON_PRETTY_PRINT);

?>