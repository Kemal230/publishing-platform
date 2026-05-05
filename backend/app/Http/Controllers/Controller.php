<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Publishing Platform API",
 *     version="1.0.0",
 *     description="RESTful API for managing Books, Authors, and Publishers",
 *     @OA\Contact(email="admin@publishingplatform.com")
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 * @OA\Server(url=L5_SWAGGER_CONST_HOST, description="API Server")
 */
class Controller
{
    //
}
