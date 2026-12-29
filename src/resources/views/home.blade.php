@extends('layouts.app')
@section('content')
<section>
    @forelse ($articles as $article)
        <article class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-10">
            <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $article->title }}</h2>
            <p class="mt-3 text-sm text-slate-600 border-b border-slate-100 pb-6">Auteur : {{ $article->author_name }}</p>
            <a href="{{ route('articles.show', $article->id) }}" class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-700">
                Lire l'article
            </a>
        </article>
    @empty
        <p>Aucun article disponible pour le moment.</p>
    @endforelse
    <div class="mt-8">
        {{ $articles->links() }}
    </div>
</section>
@endsection