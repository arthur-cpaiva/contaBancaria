<?php

include 'ContaBancaria.php';

class ContaPoupanca extends ContaBancaria
{
    
    private $taxaDeJuros;
    public function __construct($taxaDeJuros = 0.0005)
    {
        parent::__construct(); //parent executa o metodo construtor da classe pai
        $this->taxaDeJuros = $taxaDeJuros;
    }

    public function aplicarJuros()
    {
        $juros = round($this->getSaldo() * $this->taxaDeJuros, 2); //round arredonda o valor
        $this->depositar($juros);
        echo "Juros de $juros reais aplicados. <br>";
    }
}
?>

