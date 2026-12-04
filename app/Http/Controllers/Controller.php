<?php

namespace App\Http\Controllers;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "My Application API",
    description: "Altalima API",
    contact: new OA\Contact(
        name: "Proyecto Altalima",
        email: "support@example.com",
        url: "https://example.com/support"
    ),
    license: new OA\License(
        name: "Apache 2.0",
        url: "https://www.apache.org/licenses/LICENSE-2.0.html"
    )
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "token",
    in: "header",
    name: "Authorization"
)]
#[OA\Server(
    url: "http://localhost:8000",
    description: "Local development server"
)]
#[OA\Server(
    url: "https://altalima.alwaysdata.net",
    description: "Production server"
)]

abstract class Controller
{
    //
}
