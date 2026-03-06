<?php
class Profesor extends Persona {
    private string $salario;
    //Constructor
    public function __construct(String $id, string $nombre, int $edad, string $ciudad, float $salario) {
        parent::__construct($id, $nombre, $edad, $ciudad); //Inicializamos el constructor del padre
        $this->salario = $salario;
    }

    public function getSalario(): string
    {
        return $this->salario;
    }

    public function setSalario(string $salario): void
    {
        $this->salario = $salario;
    }

}
?>
