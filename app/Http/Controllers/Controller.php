<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "API de Gestión de Materias - Resultado B",
    description: "API REST para la gestión de materias mediante operaciones CRUD.\n\n
    Proyecto académico desarrollado con Laravel y documentado con Swagger.",
    contact: new OA\Contact(
        name: "Equipo de desarrollo"
    )
)]
#[OA\Server(
    url: "http://127.0.0.1:8000",
    description: "Servidor de desarrollo local"
)]
abstract class Controller
{
    //
}


