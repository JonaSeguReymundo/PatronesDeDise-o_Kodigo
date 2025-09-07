<?php

# Estrategia (Strategy)
interface IMensajeStrategy {
    public function mostrar($mensaje);
}

# Estrategias concretas
class ConsolaStrategy implements IMensajeStrategy {
    public function mostrar($mensaje) {
        echo "Consola: " . $mensaje . PHP_EOL;
    }
}

class JsonStrategy implements IMensajeStrategy {
    public function mostrar($mensaje) {
        echo json_encode(["mensaje" => $mensaje], JSON_PRETTY_PRINT) . PHP_EOL;
    }
}

class TxtStrategy implements IMensajeStrategy {
    public function mostrar($mensaje) {
        $file = "salida.txt";
        file_put_contents($file, $mensaje . PHP_EOL, FILE_APPEND);
        echo "Mensaje guardado en archivo TXT ($file)" . PHP_EOL;
    }
}

# Contexto que usa la estrategia
class MensajeContext {
    private IMensajeStrategy $strategy;

    public function __construct(IMensajeStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(IMensajeStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function mostrarMensaje($mensaje) {
        $this->strategy->mostrar($mensaje);
    }
}

# Uso
$mensaje = "Hola, este es un mensaje de prueba";

$contexto = new MensajeContext(new ConsolaStrategy());
$contexto->mostrarMensaje($mensaje);

$contexto->setStrategy(new JsonStrategy());
$contexto->mostrarMensaje($mensaje);

$contexto->setStrategy(new TxtStrategy());
$contexto->mostrarMensaje($mensaje);