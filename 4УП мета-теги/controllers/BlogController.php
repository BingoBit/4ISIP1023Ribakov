<?php

class BlogController
{
    public static function index(): void
    {
        render('blog/index', [
            'title' => 'Блог',
            'description' => 'Статьи NetLancer: как выбрать фрилансера, как разместить заказ и как читать отклики на бирже.',
            'canonical' => article_list_url(true),
            'articles' => Article::all(),
        ]);
    }

    public static function show(): void
    {
        $article = Article::find(query('slug'));
        if (!$article) {
            not_found();
        }

        render('blog/show', [
            'title' => $article['seo_title'],
            'description' => $article['seo_description'],
            'canonical' => article_url($article['slug'], true),
            'ogTitle' => $article['seo_title'],
            'ogDescription' => $article['seo_description'],
            'ogType' => 'article',
            'ogUrl' => article_url($article['slug'], true),
            'article' => $article,
            'schema' => Article::schema($article),
        ]);
    }
}
