<?php

namespace App\Model;

use App\Model\Trait\HasAuthor;
use App\Model\Trait\IsActive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogpostComment extends Model
{
    use HasAuthor;
    use IsActive;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'blogpost_id', 'author_id', 'comment', 'active',
    ];

    public function blogpost(): BelongsTo
    {
        return $this->belongsTo(Blogpost::class, 'blogpost_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->author();
    }
}
