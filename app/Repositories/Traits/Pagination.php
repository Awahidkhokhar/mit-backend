<?php

namespace App\Repositories\Traits;

trait Pagination
{
    public function pagination($model)
    {
        return [
            'currentPage' => $model->currentPage(),
            'perPage' => $model->perPage(),
            'total' => $model->total(),
            'lastPage' => $model->lastPage(),
            'nextPageUrl' => $model->nextPageUrl(),
            'prevPageUrl' => $model->previousPageUrl(),
        ];
    }

    public function paginate($model, int $perPage = 10)
    {
        return $model->paginate($perPage);
    }
}
