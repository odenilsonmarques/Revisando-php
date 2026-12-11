<?php

class Aluno
{
    public $nome;
    public $nota1;
    public $nota2;

    public function calcularMedia()
    {
        return ($this->nota1 + $this->nota2) / 2;
    }
    public function VerificarAprovacao()
    {
        $media = $this->calcularMedia();

        if ($media >= 7) {
            echo "{$this->nome} foi APROVADO com média {$media}.<br>";
        } else {
            echo "{$this->nome} foi REPROVADO com média {$media}.<br>";
        }
    }
}
