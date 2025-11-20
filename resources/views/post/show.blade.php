@extends('layouts.blog')

@section('title', $post->title . ' - NexusBlog')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-4xl">
        <article class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-8">
                <h1 class="text-3xl font-bold text-[#2D3142] mb-4">{{ $post->title }}</h1>
               
                <div class="flex items-center text-gray-600 mb-8">
                    <div class="flex items-center mr-6">
                        <div class="w-10 h-10 rounded-full bg-[#028090] flex items-center justify-center text-white font-bold mr-3">
                            {{ Str::upper(Str::substr($post->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $post->user->name }}</p>
                            <p class="text-sm">{{ $post->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
               
                <div class="prose max-w-none text-gray-700 mb-8">
                    <p class="text-lg whitespace-pre-line">{{ $post->content }}</p>
                </div>

                <!-- Commentaires -->
                <div class="border-t border-gray-200 pt-8">
                    <h3 class="text-xl font-bold text-[#2D3142] mb-6">Commentaires ({{ $post->comments->count() }})</h3>
                   
                    @foreach($post->comments as $comment)
                    <div class="bg-gray-50 rounded-xl p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-[#2D3142] flex items-center justify-center text-white text-sm font-bold mr-3">
                                    {{ Str::upper(Str::substr($comment->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $comment->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $comment->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-700">{{ $comment->content }}</p>
                    </div>
                    @endforeach

                    @auth
                    <form class="mt-8">
                        <h4 class="text-lg font-medium text-[#2D3142] mb-4">Ajouter un commentaire</h4>
                        <div class="mb-4">
                            <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#028090]" placeholder="Votre commentaire..."></textarea>
                        </div>
                        <button type="submit" class="bg-[#028090] text-white px-6 py-3 rounded-lg hover:bg-[#2D3142] transition-colors">
                            Publier le commentaire
                        </button>
                    </form>
                    @else
                    <p class="text-gray-600 text-center py-4">
                        <a href="{{ route('login') }}" class="text-[#028090] hover:underline">Connectez-vous</a> pour commenter
                    </p>
                    @endauth
                </div>
            </div>
        </article>
       
        <div class="text-center mt-8">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center text-[#028090] font-medium hover:text-[#2D3142]">
                <i class="fas fa-arrow-left mr-2"></i> Retour aux articles
            </a>
        </div>
    </div>
</section>
@endsection