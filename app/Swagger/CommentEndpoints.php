<?php

namespace App\Swagger;

/**
 * @OA\Post(
 *   path="/api/posts/{post}/comments",
 *   tags={"Comments"},
 *   summary="Добавить комментарий",
 *   security={{"sanctum":{}}},
 *   @OA\Parameter(name="post", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"body"},
 *       @OA\Property(property="body", type="string", example="Комментарий..."),
 *       @OA\Property(property="status", type="boolean", example=true)
 *     )
 *   ),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Comment")),
 *   @OA\Response(response=404, description="Не найден", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 *
 * @OA\Put(
 *   path="/api/posts/{post}/comments/{comment}",
 *   tags={"Comments"},
 *   summary="Обновить комментарий (только владелец)",
 *   security={{"sanctum":{}}},
 *   @OA\Parameter(name="post", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\Parameter(name="comment", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\RequestBody(
 *     @OA\JsonContent(
 *       @OA\Property(property="body", type="string", example="Обновлённый текст"),
 *       @OA\Property(property="status", type="boolean", example=false)
 *     )
 *   ),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/Comment")),
 *   @OA\Response(response=403, description="Запрещено", @OA\JsonContent(ref="#/components/schemas/ApiError")),
 *   @OA\Response(response=404, description="Не найден", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 *
 * @OA\Delete(
 *   path="/api/posts/{post}/comments/{comment}",
 *   tags={"Comments"},
 *   summary="Удалить комментарий (только владелец)",
 *   security={{"sanctum":{}}},
 *   @OA\Parameter(name="post", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\Parameter(name="comment", in="path", required=true, @OA\Schema(type="integer")),
 *   @OA\Response(response=200, description="OK", @OA\JsonContent(ref="#/components/schemas/MessageResponse")),
 *   @OA\Response(response=403, description="Запрещено", @OA\JsonContent(ref="#/components/schemas/ApiError")),
 *   @OA\Response(response=404, description="Не найден", @OA\JsonContent(ref="#/components/schemas/ApiError"))
 * )
 */
class CommentEndpoints {}