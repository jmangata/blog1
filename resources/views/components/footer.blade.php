<footer class="bg-[#2D3142] text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#B8F3FF] flex items-center justify-center">
                        <span class="text-[#028090] font-bold text-xl">N</span>
                    </div>
                    <h2 class="text-2xl font-bold">Nexus<span class="text-[#B8F3FF]">Blog</span></h2>
                </div>
                <p class="text-gray-300 mb-4 max-w-md">
                    Une plateforme moderne pour partager vos idées, découvrir de nouveaux contenus et connecter avec une communauté de passionnés.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">
                        <i class="fab fa-github text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">
                        <i class="fab fa-linkedin text-xl"></i>
                    </a>
                </div>
            </div>
           
            <div>
                <h3 class="text-lg font-bold mb-4">Navigation</h3>
                <ul class="space-y-2">
                    <!-- Accueil → Dashboard -->
                    <li><a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">Accueil</a></li>
                    <!-- Écrire → Create -->
                    <li><a href="{{ route('posts.create') }}" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">Écrire</a></li>
                </ul>
            </div>
           
            <div>
                <h3 class="text-lg font-bold mb-4">Catégories</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">Développement Web</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">Design UI/UX</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-[#B8F3FF] transition-colors">Productivité</a></li>
                </ul>
            </div>
        </div>
       
        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
            <p>© {{ date('Y') }} NexusBlog. Tous droits réservés.</p>
        </div>
    </div>
</footer>