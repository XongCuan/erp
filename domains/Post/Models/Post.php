<?php

namespace Domains\Post\Models;

use Domains\Core\Enums\DefaultStatus;
use Domains\Localization\Supports\Eloquent\Translation;

class Post
{
    use Translation;

    protected $fillable = [
        'type',
        'is_feature',
        'thumbnail',
        'status',
        'viewed',
        'posted_at'
    ];

    protected function casts(): array
    {
        return [
            'status' => DefaultStatus::class
        ];
    }

    public $relationTranslate = PostTranslation::class;

    public $columnTranslate = 'post_id';

}