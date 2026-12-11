<?php

require_once('Aluno.php');

//Primieor objeto
$aluno1 = new Aluno();
$aluno1->nome = "Odenilson";
$aluno1->nota1 = 9.0;
$aluno1->nota2 = 6.5;
$aluno1->VerificarAprovacao();

//Segundo objeto
$aluno2 = new Aluno();
$aluno2->nome = "Enzo";
$aluno2->nota1 = 10;
$aluno2->nota2 = 8.0;
$aluno2->VerificarAprovacao();




// echo'<pre>';
// var_dump($aluno);
// echo'</pre>';