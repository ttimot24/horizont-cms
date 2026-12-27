<?php

namespace App\Model\Trait;

trait LoadableRelations
{
    /**
     * Keep only the relations that a request may load.
     *
     * Eloquent calls the given name as a method on the model, so names from a request must never be passed on unchecked.
     */
    public static function loadable(mixed $names): array
    {
        return array_values(array_intersect(static::$loadableRelations, array_filter((array) $names, 'is_string')));
    }
}
