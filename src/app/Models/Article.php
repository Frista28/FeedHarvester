<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string|null $excerpt
 * @property string $content
 * @property int|null $image_id
 * @property string|null $image_url
 * @property int $author_id
 * @property Carbon|null $published_at
 * @property ArticleStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property int|null $unique_views
 * @property-read User $author
 * @property-read File|null $image
 * @method static \Database\Factories\ArticleFactory factory($count = null, $state = [])
 * @method static Builder|Article published()
 * @method static Builder|Article withPopularViews(int $days = 7)
 */
class Article extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'excerpt',
        'content',
        'image_id',
        'author_id',
        'published_at',
        'status',
    ];

    protected $casts = [
        'status' => ArticleStatus::class,
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }

    public function views()
    {
        return $this->hasMany(ArticleView::class);
    }

    public function publish(): bool
    {
        return $this->update([
            'status' => ArticleStatus::PUBLISHED,
            'published_at' => $this->published_at ?? now(),
        ]);
    }

    public function scopePublished(Builder $query): void
    {
        $query
            ->where('status', ArticleStatus::PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeWithPopularViews(Builder $query, int $days = 7): void
    {
        $query->addSelect([
            'unique_views' => ArticleView::selectRaw(
                'COUNT(DISTINCT CONCAT(COALESCE(ip, ""), COALESCE(user_agent, "")))',
            )
                ->whereColumn('article_id', 'articles.id')
                ->where('viewed_at', '>=', now()->subDays($days)),
        ]);
    }
}
