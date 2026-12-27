<?php

namespace App\Model;

use App\Model\Trait\HasAuthor;
use App\Model\Trait\HasImage;
use App\Model\Trait\LoadableRelations;
use App\Model\Trait\PaginateSortAndFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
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
        'name', 'slug', 'url', 'visibility', 'parent_id', 'language', 'queue', 'page', 'active',
    ];

    public static $rules = [
        'name' => 'required',
        'visibility' => 'required',
    ];

    public $casts = [
        'parent_id' => 'int',
        'visibility' => 'int',
    ];

    public static $loadableRelations = ['author', 'page', 'parent', 'subpages'];

    protected $filterableFields = ['name', 'page'];

    protected $defaultImage = 'resources/images/icons/page.png';

    // TODO Use local scope
    public static function home(): ?Page
    {
        return self::find(Settings::get('home_page'));
    }

    public static function findBySlug(?string $slug): ?Page
    {

        $page = self::where('slug', $slug)->first();

        if (! empty($page)) {
            return $page;
        } else {

            foreach (self::where('slug', null)->orWhere('slug', '')->get() as $page) {
                if (str_slug($page->name) == $slug) {
                    return $page;
                }
            }

        }

        return null;
    }

    public function scopeWithTemplate(Builder $query, string $template): Builder
    {
        return $query->where('url', $template);
    }

    public function scopeMain(Builder $query): Builder
    {
        return $query->where('parent_id', null)->orderBy('queue')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('visibility', 1)->orderBy('queue')->orderBy('id');
    }

    public function scopeLanguage(Builder $query, string $lang): Builder
    {
        return $query->where('language', $lang)->orderBy('queue')->orderBy('id');
    }

    public function isActive(): bool
    {
        return $this->visibility == 1;
    }

    public function isParent(): bool
    {
        return $this->parent_id == null;
    }

    public function hasSubpages(): bool
    {
        return $this->subpages->count() > 0;
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function subpages(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    public function getSlug(): ?string
    {
        return empty($this->slug) ? str_slug($this->name) : $this->slug;
    }
}
