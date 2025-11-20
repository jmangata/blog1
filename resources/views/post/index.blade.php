@extends('layouts.blog')

@section('title', 'NexusBlog - Partagez vos idées')

@section('content')
<!-- Section Hero -->
<section class="gradient-bg text-white py-16 md:py-24">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">Partagez vos idées avec le monde</h2>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto text-gray-200">
            Une plateforme moderne pour publier, découvrir et discuter.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('posts.create') }}" class="bg-[#B8F3FF] text-[#028090] font-bold px-6 py-3 rounded-lg hover:bg-white transition-colors shadow-lg">
                <i class="fas fa-pen mr-2"></i> Commencer à écrire
            </a>
            <a href="#articles" class="bg-white text-[#2D3142] font-bold px-6 py-3 rounded-lg hover:bg-gray-100 transition-colors shadow-lg">
                <i class="fas fa-book-open mr-2"></i> Découvrir
            </a>
        </div>
    </div>
</section>

<!-- Section Articles -->
<section id="articles" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-[#2D3142] mb-4">Articles récents</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Découvrez les dernières publications de notre communauté</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-gray-50 rounded-xl shadow-md border border-gray-200 card-hover">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-medium text-[#028090]">Article</span>
                        <span class="text-xs text-gray-500">{{ $post->created_at->format('d M Y') }}</span>
                    </div>
                
                    <p class="text-gray-600 mb-4">{{ Str::limit($post->content, 120) }}</p>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-[#028090] flex items-center justify-center text-white text-sm font-bold mr-2">
                                {{ Str::upper(Str::substr($post->user->name, 0, 2)) }}
                            </div>
                            <span class="text-sm text-gray-700">{{ $post->user->name }}</span>
                        </div>
                        <a href="{{ route('posts.show', $post) }}" class="text-[#028090] hover:text-[#2D3142] text-sm font-medium">
                            Lire <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        @if($posts->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-600 text-lg mb-4">Aucun article publié pour le moment.</p>
            <a href="{{ route('posts.create') }}" class="bg-[#028090] text-white px-6 py-3 rounded-lg hover:bg-[#2D3142] transition-colors">
                Soyez le premier à publier !
            </a>
        </div>
        @endif
    </div>
</section>
@endsection