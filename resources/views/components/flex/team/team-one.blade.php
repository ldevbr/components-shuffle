{{--
  Componente: Flex Team One
  Descrição: Grid de membros da equipe
  Tema: Flex
--}}

@props([
    'badge' => 'Team',
    'heading' => 'Meet our team',
    'description' => 'We're a dynamic group of individuals who are passionate about what we do.',
    'members' => [
        [
            'photo' => 'flex-ui-assets/images/team/avatar1.png',
            'name' => 'John Doe',
            'role' => 'CEO & Founder',
            'twitter' => '#',
            'linkedin' => '#',
        ],
    ],
])

<section class="py-20 bg-white">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto mb-12 text-center">
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-full shadow-sm">{{ $badge }}</span>
      <h2 class="mb-4 text-4xl md:text-5xl leading-tight text-coolGray-900 font-bold tracking-tighter">{{ $heading }}</h2>
      <p class="text-lg md:text-xl text-coolGray-500 font-medium">{{ $description }}</p>
    </div>

    <div class="flex flex-wrap -mx-4">
      @foreach($members as $member)
        <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
          <div class="text-center">
            <img class="w-32 h-32 mx-auto mb-4 rounded-full object-cover" src="{{ $member['photo'] }}" alt="{{ $member['name'] }}">
            <h3 class="mb-1 text-xl font-bold text-coolGray-900">{{ $member['name'] }}</h3>
            <p class="mb-4 text-coolGray-500 font-medium">{{ $member['role'] }}</p>
            <div class="flex justify-center space-x-3">
              @if(isset($member['twitter']))
                <a href="{{ $member['twitter'] }}" class="text-coolGray-400 hover:text-green-500 transition duration-200">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                </a>
              @endif
              @if(isset($member['linkedin']))
                <a href="{{ $member['linkedin'] }}" class="text-coolGray-400 hover:text-green-500 transition duration-200">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg>
                </a>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
