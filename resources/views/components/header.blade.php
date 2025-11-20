<header class="bg-gradient-to-r from-[#028090] to-[#2D3142] text-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center space-x-2 mb-4 md:mb-0">
                <div class="w-10 h-10 rounded-full bg-[#B8F3FF] flex items-center justify-center">
                    <span class="text-[#028090] font-bold text-xl">N</span>
                </div>
                <h1 class="text-2xl font-bold">Nexus<span class="text-[#B8F3FF]">Blog</span></h1>
            </div>
           
            <nav class="flex flex-wrap justify-center gap-4 md:gap-8">
                <!-- Accueil → Page des posts -->
                <a href="{{ route('posts.index') }}" class="font-medium hover:text-[#B8F3FF] transition-colors flex items-center">
                    <i class="fas fa-home mr-2"></i> Accueil
                </a>
                
                <!-- Écrire → Create -->
                <a href="{{ route('posts.create') }}" class="font-medium hover:text-[#B8F3FF] transition-colors flex items-center">
                    <i class="fas fa-pen mr-2"></i> Écrire
                </a>
                
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-medium hover:text-[#B8F3FF] transition-colors flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                        </button>
                    </form>
                @else
                    <!-- Connexion → Login Breeze -->
                    <a href="{{ route('login') }}" class="font-medium hover:text-[#B8F3FF] transition-colors flex items-center">
                        <i class="fas fa-user mr-2"></i> Connexion
                    </a>
                @endauth
            </nav>
        </div>
    </div>
</header>