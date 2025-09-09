<?php

namespace App\Swagger;

/**
 * @OA\Schema(
 *   schema="User",
 *   type="object",
 *   @OA\Property(property="id", type="integer", example=1),
 *   @OA\Property(property="name", type="string", example="Dima"),
 *   @OA\Property(property="email", type="string", example="dima@example.com"),
 *   @OA\Property(property="created_at", type="string", example="2025-09-09 13:45:22")
 * )
 *
 * @OA\Schema(
 *   schema="Post",
 *   type="object",
 *   @OA\Property(property="id", type="integer", example=10),
 *   @OA\Property(property="title", type="string", example="Первый пост"),
 *   @OA\Property(property="body", type="string", example="Текст поста..."),
 *   @OA\Property(property="status", type="boolean", example=true),
 *   @OA\Property(property="user", ref="#/components/schemas/User"),
 *   @OA\Property(property="comments", type="array", @OA\Items(ref="#/components/schemas/Comment")),
 *   @OA\Property(property="created_at", type="string", example="2025-09-09 13:45:22"),
 *   @OA\Property(property="updated_at", type="string", example="2025-09-09 13:45:22")
 * )
 *
 * @OA\Schema(
 *   schema="Comment",
 *   type="object",
 *   @OA\Property(property="id", type="integer", example=5),
 *   @OA\Property(property="body", type="string", example="Отличный пост!"),
 *   @OA\Property(property="status", type="boolean", example=true),
 *   @OA\Property(property="user", ref="#/components/schemas/User"),
 *   @OA\Property(property="created_at", type="string", example="2025-09-09 13:45:22")
 * )
 *
 * @OA\Schema(
 *   schema="TokenResponse",
 *   type="object",
 *   @OA\Property(property="token", type="string", example="1|p7a2D9fU4d...")
 * )
 *
 * @OA\Schema(
 *   schema="MessageResponse",
 *   type="object",
 *   @OA\Property(property="message", type="string", example="Удалено.")
 * )
 *
 * @OA\Schema(
 *   schema="ValidationError",
 *   type="object",
 *   @OA\Property(property="message", type="string", example="Ошибка валидации."),
 *   @OA\Property(
 *     property="errors",
 *     type="object",
 *     example={"email":{"Поле «E-mail» обязательно для заполнения."}}
 *   )
 * )
 *
 * @OA\Schema(
 *   schema="ApiError",
 *   type="object",
 *   @OA\Property(property="message", type="string", example="Ресурс не найден.")
 * )
 */
class Schemas {}