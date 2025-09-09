<?php

namespace App\Http\Services\Post;

use App\Models\Post;

class PostService
{
    public function __construct(protected Post $model){}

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
            ->with(['user','comments','comments.user'])
            ->get();

        return $items;
    }

    public function getActivePost()
    {
        $items =  $this->model->query()
            ->with(['user','comments','comments.user'])
            ->where('status','=',$this->model::ACTIVE)
            ->get();

        return $items;
    }

    public function getById($id)
    {
        return $this->model->query()
            ->with(['user','comments','comments.user'])
            ->where('id','=', $id)
            ->first();
    }

    public function delete($id)
    {
        $item = $this->find($id);

        return $item->delete();
    }

}
