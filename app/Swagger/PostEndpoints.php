<?php

namespace App\Swagger;

/**
 * @OA\Get(
 *   path="/api/posts",
 *   tags={"Posts"},
 *   summary="Список постов",
 *   security={{"sanctum":{}}},
 *   @OA\Response(
 *     response=200,
 *     description="OK",
 *     @OA\JsonContent(
 *       type="object",
 *       @OA\Property(
 *         property="data",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/Post")
 *       )
 *     )
 *   )
 * )
 *
 * @OA\Post(
 *   path="/api/posts",
 *   tags={"Posts"},
 *   summary="Создать пост",
 *   security={{"sanctum":{}}},
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"title","body"},
 *       @OA\Property(property="title", type="string", example="Заголовок"),
 *       @OA\Property(property="body", type="string", example="Текст поста"),
 *       @OA\Property(property="status", type="boolean", example=true)
 *     )
 *   ),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Post")),
 *   @OA\Response(response=422, description="Ошибка валидации", @OA\JsonContent(ref="#/components/schemas/ValidationError"))
 * )
 *
 * @OA\Get(
 *   path="/api/posts/{id}",
 *   tags={"Posts"},
 *   summary="Показать пост",
 *   security={{"sanctum":{}}},
 *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Post")),
 *   @OA\Response(response=404, description="Не найден", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 *
 * @OA\Put(
 *   path="/api/posts/{id}",
 *   tags={"Posts"},
 *   summary="Обновить пост (только владелец)",
 *   security={{"sanctum":{}}},
 *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\RequestBody(
 *     @OA\JsonContent(
 *       @OA\Property(property="title", type="string", example="Новый заголовок"),
 *       @OA\Property(property="body", type="string", example="Новый текст"),
 *       @OA\Property(property="status", type="boolean", example=false)
 *     )
 *   ),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Post")),
 *   @OA\Response(response=403, description="Запрещено", @OA\JsonContent(ref="#/components/schemas/ApiError")),
 *   @OA\Response(response=404, description="Не найден", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 *
 * @OA\Delete(
 *   path="/api/posts/{id}",
 *   tags={"Posts"},
 *   summary="Удалить пост (только владелец)",
 *   security={{"sanctum":{}}},
 *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/MessageResponse")),
 *   @OA\Response(response=403, description="Запрещено", @OA\JsonContent(ref="#/components/schemas/ApiError")),
 *   @OA\Response(response=404, description="Не найден", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 *
 * @OA\Get(
 *   path="/api/active",
 *   tags={"Posts"},
 *   summary="Список активных постов (status=1)",
 *   security={{"sanctum":{}}},
 *   @OA\Response(
 *     response=200,
 *     description="OK",
 *     @OA\JsonContent(
 *       type="object",
 *       @OA\Property(
 *         property="data",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/Post")
 *       )
 *     )
 *   )
 * )
 */
class PostEndpoints {}