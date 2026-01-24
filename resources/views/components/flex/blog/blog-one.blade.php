{{--
  Componente: Flex Blog One
  Descrição: Grid de posts de blog
  Tema: Flex
--}}

@props([
    'badge' => 'Blog',
    'heading' => 'Latest from our blog',
    'description' => 'Read the latest stories from our team.',
    'posts' => [
        [
            'image' => 'flex-ui-assets/images/blog/blog1.jpg',
            'category' => 'Technology',
            'title' => 'How to build a successful startup',
            'excerpt' => 'Learn the key strategies for building a thriving startup business.',
            'author' => 'John Doe',
            'date' => 'Jan 20, 2026',
            'url' => '#',
        ],
    ],
])

<section class="py-20 bg-white">
  <div class="container px-4 mx-auto">
    {{-- Header --}}
    <div class="max-w-4xl mx-auto mb-12 text-center">
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-full shadow-sm">
        {{ $badge }}
      </span>
      <h2 class="mb-4 text-4xl md:text-5xl leading-tight text-coolGray-900 font-bold tracking-tighter">
        {{ $heading }}
      </h2>
      <p class="text-lg md:text-xl text-coolGray-500 font-medium">
        {{ $description }}
      </p>
    </div>

    {{-- Posts Grid --}}
    <div class="flex flex-wrap -mx-4">
      @foreach($posts as $post)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
          <a href="{{ $post['url'] }}" class="block group">
            <div class="overflow-hidden rounded-lg mb-4">
              <img class="w-full h-64 object-cover transform group-hover:scale-105 transition duration-300" src="{{ $post['image'] }}" alt="{{ $post['title'] }}">
            </div>
            <span class="inline-block py-1 px-3 mb-3 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-full">
              {{ $post['category'] }}
            </span>
            <h3 class="mb-2 text-xl md:text-2xl leading-tight text-coolGray-900 font-bold group-hover:text-green-500 transition duration-200">
              {{ $post['title'] }}
            </h3>
            <p class="mb-4 text-coolGray-500 font-medium">
              {{ $post['excerpt'] }}
            </p>
            <div class="flex items-center text-sm text-coolGray-400">
              <span>{{ $post['author'] }}</span>
              <span class="mx-2">•</span>
              <span>{{ $post['date'] }}</span>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>
