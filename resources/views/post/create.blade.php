@extends('layouts.blog')

@section('title', 'Créer un article - NexusBlog')

@section('content')
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-[#2D3142] mb-4">Publier un nouvel article</h2>
            <p class="text-gray-600">Partagez vos connaissances et expériences avec la communauté</p>
        </div>
       
        <form action="{{ route('posts.store') }}" method="POST" class="bg-gray-50 rounded-2xl shadow-md p-8">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-medium">Titre de l'article</label>
                <input type="text" name="title" value="{{ old('title') }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#028090]" 
                       placeholder="Donnez un titre accrocheur à votre article" required>
                @error('title')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
           
            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-medium">Contenu</label>
                <textarea name="content" rows="12" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#028090]" 
                          placeholder="Rédigez votre article ici..." required>{{ old('content') }}</textarea>
                @error('content')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>
           
            <div class="flex flex-col sm:flex-row justify-between gap-4">
                <a href="{{ route('posts.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors text-center">
                    Annuler
                </a>
                <button type="submit" class="bg-[#028090] text-white px-6 py-3 rounded-lg hover:bg-[#2D3142] transition-colors">
                    <i class="fas fa-paper-plane mr-2"></i> Publier l'article
                </button>
            </div>
        </form>
    </div>
</section>
@endsection