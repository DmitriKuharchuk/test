<?php

namespace App\Swagger;

/**
 * @OA\Info(
 *     title="Тест API",
 *     version="1.0.0",
 *     description="Документация к REST API (Sanctum Bearer)"
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="App URL (из .env)"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token",
 *     description="Вставьте Bearer-токен Sanctum: 'Bearer {token}'"
 * )
 */
class OpenApi {}
