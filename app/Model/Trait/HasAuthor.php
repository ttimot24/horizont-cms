<?php

namespace App\Model\Trait;

use App\Model\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasAuthor
{
    /*
    * In db it has to be author_id else it won't work because Laravel priority is attr -> function
    */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }
}
