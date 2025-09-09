<?php

namespace App\Swagger;

/**
 * @OA\Post(
 *   path="/api/register",
 *   tags={"Auth"},
 *   summary="Регистрация",
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"name","email","password","password_confirmation"},
 *       @OA\Property(property="name", type="string", example="Dima"),
 *       @OA\Property(property="email", type="string", format="email", example="dima@example.com"),
 *       @OA\Property(property="password", type="string", example="secret123"),
 *       @OA\Property(property="password_confirmation", type="string", example="secret123")
 *     )
 *   ),
 *   @OA\Response(response=201, description="Успех", @OA\JsonContent(ref="#/components/schemas/TokenResponse")),
 *   @OA\Response(response=422, description="Ошибка валидации", @OA\JsonContent(ref="#/components/schemas/ValidationError"))
 * )
 *
 * @OA\Post(
 *   path="/api/login",
 *   tags={"Auth"},
 *   summary="Логин",
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"email","password"},
 *       @OA\Property(property="email", type="string", format="email", example="dima@example.com"),
 *       @OA\Property(property="password", type="string", example="secret123")
 *     )
 *   ),
 *   @OA\Response(response=200, description="Успех", @OA\JsonContent(ref="#/components/schemas/TokenResponse")),
 *   @OA\Response(response=422, description="Ошибка валидации", @OA\JsonContent(ref="#/components/schemas/ValidationError"))
 * )
 *
 * @OA\Get(
 *   path="/api/me",
 *   tags={"Auth"},
 *   summary="Текущий пользователь",
 *   security={{"sanctum":{}}},
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/User")),
 *   @OA\Response(response=401, description="Не авторизован", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 *
 * @OA\Post(
 *   path="/api/logout",
 *   tags={"Auth"},
 *   summary="Выход",
 *   security={{"sanctum":{}}},
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/MessageResponse")),
 *   @OA\Response(response=401, description="Не авторизован", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 */
class AuthEndpoints {}