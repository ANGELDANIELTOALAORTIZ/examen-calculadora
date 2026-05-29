<?php

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (
    !isset($data["num1"]) ||
    !isset($data["num2"]) ||
    !isset($data["operacion"])
) {
    echo json_encode([
        "ok" => false,
        "error" => "Datos incompletos"
    ]);
    exit;
}

$num1 = $data["num1"];
$num2 = $data["num2"];
$operacion = $data["operacion"];

if (!is_numeric($num1) || !is_numeric($num2)) {
    echo json_encode([
        "ok" => false,
        "error" => "Valores no numéricos"
    ]);
    exit;
}

switch ($operacion) {

    case "suma":
        $resultado = $num1 + $num2;
        break;

    case "resta":
        $resultado = $num1 - $num2;
        break;

    case "multiplicacion":
        $resultado = $num1 * $num2;
        break;

    case "division":

        if ($num2 == 0) {
            echo json_encode([
                "ok" => false,
                "error" => "No es posible dividir entre cero"
            ]);
            exit;
        }

        $resultado = $num1 / $num2;
        break;

    default:
        echo json_encode([
            "ok" => false,
            "error" => "Operación inválida"
        ]);
        exit;
}

echo json_encode([
    "ok" => true,
    "resultado" => $resultado
]);
?>