<x-app-layout>
    <x-slot name="header">
       <x-slot name="header">
       <div class="container mx-auto px-4 py-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center space-x-2 mb-4 md:mb-0">
                <div class="w-10 h-10 rounded-full bg-[#B8F3FF] flex items-center justify-center">
                    <span class="text-[#028090] font-bold text-xl">N</span>
                </div>
                <h1 class="text-2xl font-bold">Nexus<span class="text-[#B8F3FF]">Blog</span></h1>
            </div> 
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Section Hero simplifiée -->
            <div class="bg-gradient-to-r from-[#028090] to-[#2D3142] text-white rounded-lg shadow-lg mb-8">
                <div class="p-8 text-center">
                    <h2 class="text-3xl font-bold mb-4">Partagez vos idées</h2>
                    <p class="text-gray-200 mb-6">Une plateforme moderne pour publier et découvrir</p>
                    <a href="{{ route('posts.store') }}" class="bg-[#B8F3FF] text-[#028090] font-bold px-6 py-3 rounded-lg hover:bg-white transition-colors inline-block">
                        <i class="fas fa-pen mr-2"></i> Accéder au blog
                    </a>
                </div>
            </div>

            <!-- Section Articles -->
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
