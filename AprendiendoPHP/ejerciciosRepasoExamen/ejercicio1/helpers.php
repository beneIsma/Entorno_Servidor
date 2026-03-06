<?php

function ValueOptions(): void
{
    for ($i = 0; $i <= 100; $i++) {
        if ($i == 0)
            echo "<option selected>Seleccione una opción</option>";
        else
            echo "<option value='$i'>$i</option>";
    }
}

function validateForm($param, $type): string{
    if ($type == "nombre" && $param == "") {
        return "El nombre es obligatorio";
    }
    else if ($type == "grado" && ($param < 1 || $param > 100)) {
        return "El valor del grado no es válido";
    }

    return "";
}