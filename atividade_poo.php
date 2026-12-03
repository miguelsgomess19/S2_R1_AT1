<?php

class Smartphone {
    private $marca;
    private $modelo;
    private $bateria;
    private $volume;
    private $ligado;
    private $conectadoWifi;

    public function __construct($marca, $modelo) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->bateria = 100;
        $this->volume = 50;
        $this->ligado = false;
        $this->conectadoWifi = false;
    }

    public function getMarca() {
        return $this->marca;
    }

    public function getModelo() {
        return $this->modelo;
    }

    public function getBateria() {
        return $this->bateria;
    }

    public function getVolume() {
        return $this->volume;
    }

    public function getLigado() {
        return $this->ligado;
    }

    public function getConectadoWifi() {
        return $this->conectadoWifi;
    }

    public function setVolume($novoVolume) {
        if ($novoVolume < 0) {
            echo "Erro: Volume nao pode ser negativo!\n";
            return false;
        } elseif ($novoVolume > 100) {
            echo "Erro: Volume nao pode passar de 100!\n";
            return false;
        } else {
            $this->volume = $novoVolume;
            echo "Volume alterado para {$this->volume}\n";
            return true;
        }
    }

    public function setBateria($novaBateria) {
        if ($novaBateria < 0) {
            echo "Erro: Bateria nao pode ser negativa!\n";
            return false;
        } elseif ($novaBateria > 100) {
            echo "Erro: Bateria nao pode passar de 100%!\n";
            return false;
        } else {
            $this->bateria = $novaBateria;
            echo "Bateria alterada para {$this->bateria}%\n";
            return true;
        }
    }

    public function ligar() {
        if ($this->bateria <= 0) {
            echo "Nao e possivel ligar: bateria zerada! Carregue primeiro.\n";
            return false;
        }
        if ($this->ligado) {
            echo "O smartphone ja esta ligado.\n";
            return true;
        }
        $this->ligado = true;
        echo "{$this->marca} {$this->modelo} ligado! Bateria: {$this->bateria}%\n";
        return true;
    }

    public function desligar() {
        if (!$this->ligado) {
            echo "O smartphone ja esta desligado.\n";
            return true;
        }
        $this->ligado = false;
        echo "Smartphone desligado.\n";
        return true;
    }

    public function carregar($quantidade) {
        if (!$this->ligado) {
            echo "Smartphone desligado. Carregando mesmo assim...\n";
        }
        $novaBateria = $this->bateria + $quantidade;
        if ($novaBateria > 100) {
            $novaBateria = 100;
        }
        $this->bateria = $novaBateria;
        echo "Carregando... Bateria agora: {$this->bateria}%\n";
        return true;
    }

    public function usarInternet() {
        if (!$this->ligado) {
            echo "Nao e possivel usar internet: smartphone desligado!\n";
            return false;
        }
        if (!$this->conectadoWifi) {
            echo "Nao conectado ao WiFi! Conecte primeiro.\n";
            return false;
        }
        if ($this->bateria <= 0) {
            echo "Bateria zerada! Carregue o smartphone.\n";
            return false;
        }

        $this->bateria -= 5;
        if ($this->bateria < 0) {
            $this->bateria = 0;
        }
        echo "Navegando na internet... Bateria: {$this->bateria}%\n";
        return true;
    }

    public function conectarWifi($senha) {
        if (!$this->ligado) {
            echo "Nao e possivel conectar: smartphone desligado!\n";
            return false;
        }
        if ($this->bateria <= 0) {
            echo "Bateria zerada!\n";
            return false;
        }

        if ($senha === "1234") {
            $this->conectadoWifi = true;
            echo "Conectado ao WiFi!\n";
            return true;
        } else {
            echo "Senha incorreta!\n";
            return false;
        }
    }

    public function desconectarWifi() {
        if ($this->conectadoWifi) {
            $this->conectadoWifi = false;
            echo "Desconectado do WiFi.\n";
        } else {
            echo "Ja estava desconectado do WiFi.\n";
        }
    }

    public function tocarMusica() {
        if (!$this->ligado) {
            echo "Nao e possivel tocar musica: smartphone desligado!\n";
            return false;
        }
        if ($this->bateria <= 0) {
            echo "Bateria zerada!\n";
            return false;
        }

        $this->bateria -= 3;
        if ($this->bateria < 0) {
            $this->bateria = 0;
        }
        echo "Tocando musica... Volume: {$this->volume} | Bateria: {$this->bateria}%\n";
        return true;
    }

    public function __toString() {
        $estado = $this->ligado ? "Ligado" : "Desligado";
        $wifi = $this->conectadoWifi ? "Conectado" : "Desconectado";
        return "=== {$this->marca} {$this->modelo} ===\nEstado: {$estado}\nBateria: {$this->bateria}%\nVolume: {$this->volume}\nWiFi: {$wifi}\n";
    }
}

$meuCelular = new Smartphone("Samsung", "Galaxy S23");

echo "=== Estado Inicial ===\n";
echo $meuCelular;

echo "=== Consultando atributos via Getters ===\n";
echo "Marca: " . $meuCelular->getMarca() . "\n";
echo "Modelo: " . $meuCelular->getModelo() . "\n";
echo "Bateria: " . $meuCelular->getBateria() . "%\n";
echo "Volume: " . $meuCelular->getVolume() . "\n";
echo "Ligado: " . ($meuCelular->getLigado() ? "true" : "false") . "\n";
echo "WiFi: " . ($meuCelular->getConectadoWifi() ? "true" : "false") . "\n";

echo "\n=== Testando Setters com Validacao ===\n";

echo "\nTeste: Alterar volume para 80 (valido)\n";
$meuCelular->setVolume(80);

echo "\nTeste: Tentar volume -10 (invalido)\n";
$meuCelular->setVolume(-10);

echo "\nTeste: Tentar volume 150 (invalido)\n";
$meuCelular->setVolume(150);

echo "\nTeste: Alterar bateria para 30% (valido)\n";
$meuCelular->setBateria(30);

echo "\n=== Testando Metodos Funcionais ===\n";

echo "\nTeste: Usar internet com celular desligado\n";
$meuCelular->usarInternet();

echo "\nTeste: Ligar celular\n";
$meuCelular->ligar();

echo "\nTeste: Conectar WiFi com senha errada\n";
$meuCelular->conectarWifi("senha_errada");

echo "\nTeste: Conectar WiFi com senha correta\n";
$meuCelular->conectarWifi("1234");

echo "\nTeste: Usar internet\n";
$meuCelular->usarInternet();

echo "\nTeste: Tocar musica\n";
$meuCelular->tocarMusica();

echo "\n=== Simulando bateria zerada ===\n";
$meuCelular->setBateria(0);
echo "\nTeste: Tentar tocar musica com bateria zerada\n";
$meuCelular->tocarMusica();

echo "\nTeste: Carregar bateria\n";
$meuCelular->carregar(50);

echo "\nTeste: Desligar celular\n";
$meuCelular->desligar();

echo "\n=== Estado Final ===\n";
echo $meuCelular;

echo "\nTESTE CONCLUIDO COM SUCESSO!\n";