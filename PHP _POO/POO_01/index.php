<?php

require_once 'Caneta.php';

// Criando um objeto a partir da classe Caneta
$c1 = new Caneta;
$c1->cor = "azul";
$c1->ponta = 0.5;
$c1->tampada = false; 

//Chamando os métodos
$c1->tampar();

// $c1->destampar();

$c1->rabiscar();

// echo'<pre>';
// print_r($c1);
// echo'</pre>';