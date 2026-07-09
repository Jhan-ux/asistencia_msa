<?php

namespace App\Traits;

use App\Repositories\BaseRepository;

trait HasRepository
{
    public static function repository(): BaseRepository
    {
        $repositoryClass = str_replace('Models', 'Repositories', static::class) . 'Repository';

        if (class_exists($repositoryClass)) {
            return app($repositoryClass);
        }

        return app(BaseRepository::class)->setModel(new static);
    }
}