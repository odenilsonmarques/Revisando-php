<?php

// declarando que essa funcão trabalha com tipagem forte, ou seja o php só vai rodar o código se o tipo de dados for realmente como declarado
declare(strict_types=1);

// declarando uma funcao tipada do tipo array
function mostrarNomes(array $nomes){
   foreach($nomes as $nome){
        echo "Nomes :{$nome}<br>";
   }
}

// passando um array, porque a declaracao foi do tipo array
mostrarNomes(['Odenilson', 'Carla', 'Enzo']);