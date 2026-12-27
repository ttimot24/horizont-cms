<?php

namespace App\Model;

use App\Model\Trait\HasAuthor;
use App\Model\Trait\HasImage;
use App\Model\Trait\LoadableRelations;
use App\Model\Trait\PaginateSortAndFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlogpostCategory extends Model
{
    use HasAuthor;
    use HasImage;
    use LoadableRelations;
    use PaginateSortAndFilter;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
    ];

    protected $imageDir = 'storage/images/blogpost_category';

    public $timestamps = false;

    protected $filterableFields = ['name'];

    public static $loadableRelations = ['blogposts'];

    /*public function blogposts(){
         return $this->hasMany(\App\Model\Blogpost::class,'category_id','id');
    }*/

    public function blogposts(): BelongsToMany
    {
        return $this->belongsToMany(Blogpost::class, 'blogpost_categories_pivot');
    }
}
