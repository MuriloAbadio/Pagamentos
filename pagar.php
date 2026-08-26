<?php
class MetodoPagamento {
    public bool $processar;
    public float $valor;
    public function __construct(float $valor) {
        $this->valor = $valor;
    }

}
class CartaoCredito extends MetodoPagamento{
    public function __construct(float $valor) {
        parent::__construct($valor);
    }
    public function Pagamento():float{
        return $this->valor + ($this->valor * (2/100));
    }
}
class Pix extends MetodoPagamento{
    public function __construct(float $valor) {
        parent::__construct($valor);
    }
    public function Pagar():float{
        return $this->valor - ($this->valor* 0.05);
    }
}
$Paguecredito = new CartaoCredito(2000);
$pix= new Pix(2000);
echo $Paguecredito->Pagamento(); 
echo "\n";
echo $pix->Pagar();
echo "<br>";

  
?>
