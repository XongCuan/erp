<?php

namespace Domains\Post\Models;

use Domains\Core\Supports\Eloquent\Sluggable;

class PostTranslation
{
    use Sluggable;
    
    protected $fillable = [
        'post_id',
        'locale',
        'title',
        'slug',
        'excerpt',
        'content',
        'title_seo',
        'desc_seo',
    ];

    protected $columnSlug = 'title';

    public function scopeLanguage($q, $locale)
    {
        $q->where('locale', $locale);
    }
}