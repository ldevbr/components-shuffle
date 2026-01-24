<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Páginas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gray-50">
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Páginas Publicadas</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($pages as $page)
                <a href="{{ route('pages.show', $page->slug) }}" class="block bg-white rounded-lg shadow-md hover:shadow-xl transition duration-200 overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $page->title }}</h2>
                        
                        @if($page->description)
                            <p class="text-gray-600 mb-4">{{ Str::limit($page->description, 120) }}</p>
                        @endif
                        
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $page->published_at->format('d/m/Y') }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Nenhuma página publicada ainda.</p>
                </div>
            @endforelse
        </div>
        
        @if($pages->hasPages())
            <div class="mt-8">
                {{ $pages->links() }}
            </div>
        @endif
    </div>
</body>
</html>
