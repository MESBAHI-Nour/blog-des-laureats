<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ArticleService
{
    public function listPublishedArticles(int $perPage = 9): LengthAwarePaginator
    {
        return Article::query()
            ->published()
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getPublishedArticleOrFail(int $id): Article
    {
        $article = Article::query()
            ->published()
            ->find($id);

        if ($article === null) {
            throw (new ModelNotFoundException())->setModel(Article::class, [$id]);
        }

        return $article;
    }

    public function calculateReadingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));

        return max(1, (int) ceil($wordCount / 200));
    }
}