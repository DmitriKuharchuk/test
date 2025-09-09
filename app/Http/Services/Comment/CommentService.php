<?php

namespace App\Http\Services\Comment;

use App\Models\Comment;

class CommentService
{
    public function __construct(protected Comment $model){}

    private function find($id) : object
    {
        $item = $this->model->query()->find($id);

        if (!$item)
        {
            throw new \Exception('Записи с таким ID не существует');
        }

        return $item;
    }

    public function create($attributes)
    {
        $item = $this->model->query()->create($attributes);
        return $item;
    }
    public function update($attributes, $id)
    {

        $item = $this->find($id);
        return $item->update($attributes);
    }
    public function getAll()
    {
        $items =  $this->model->query()
            ->with(['user','post'])
            ->get();

        return $items;
    }
    public function getById($id)
    {
        return $this->model->query()
            ->with(['user','post'])
            ->where('id','=', $id)
            ->first();
    }

    public function delete($id)
    {
        $item = $this->find($id);

        return $item->delete();
    }

}
