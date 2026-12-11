<?php

class Caneta
{
    var $modelo;
    var $cor;
    var $ponta;
    var $carga;
    var $tampada;

    function rabiscar()
    {
        if ($this->tampada == true) {
            echo '<p>Erro ! Não posso rabiscar !</p>';
        } else {
            echo '<p>Estou rabiscando</p>';
        }
    }

    function tampar()
    {

        //lembrar o this é o objeto chamando o método, e este objeto consegue modificar o valor d eum atributo
        $this->tampada = true;
    }

    function destampar()
    {
        $this->tampada = false;
    }
}
