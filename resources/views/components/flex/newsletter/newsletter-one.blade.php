{{--
  Componente: Flex Newsletter One
  Descrição: Formulário de newsletter centralizado
  Tema: Flex
--}}

@props([
    'bgPattern' => 'flex-ui-assets/elements/pattern-white.svg',
    'heading' => 'Sign up for our newsletter',
    'description' => 'Stay in the loop with everything you need to know.',
    'placeholder' => 'Enter your email',
    'buttonText' => 'Subscribe',
    'buttonUrl' => '#',
    'privacyText' => 'We care about your data in our',
    'privacyLinkText' => 'privacy policy',
    'privacyLinkUrl' => '#',
])

<section class="relative py-24 bg-white" style="background-image: url('{{ $bgPattern }}'); background-position: center;">
  <img class="absolute top-6 left-6 w-24 md:w-auto" src="flex-ui-assets/elements/dots3-violet.svg" alt="">
  <img class="absolute bottom-6 right-6 w-24 md:w-auto" src="flex-ui-assets/elements/dots3-blue.svg" alt="">
  <div class="container relative z-10 px-4 mx-auto">
    <div class="mx-auto max-w-xl text-center">
      <h3 class="mb-4 text-3xl md:text-4xl leading-tight text-coolGray-900 font-bold tracking-tighter">
        {{ $heading }}
      </h3>
      <p class="mb-8 text-lg md:text-xl text-coolGray-500 font-medium">
        {{ $description }}
      </p>
      <div class="mx-auto md:max-w-md text-left">
        <div class="flex flex-wrap mb-1">
          <div class="w-full md:flex-1 mb-3 md:mb-0 md:mr-6">
            <input 
              class="w-full py-3 px-4 text-coolGray-500 leading-tight placeholder-coolGray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 border border-coolGray-200 rounded-lg shadow-xsm" 
              type="email" 
              placeholder="{{ $placeholder }}"
            >
          </div>
          <div class="w-full md:w-auto">
            <a class="inline-block py-3 px-5 w-full leading-5 text-white bg-green-500 hover:bg-green-600 font-medium text-center focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 border border-transparent rounded-md shadow-sm" href="{{ $buttonUrl }}">
              {{ $buttonText }}
            </a>
          </div>
        </div>
        <span class="text-xs text-coolGray-500 font-medium">
          <span>{{ $privacyText }}</span>
          <a class="text-green-500 hover:text-green-600" href="{{ $privacyLinkUrl }}">{{ $privacyLinkText }}</a>
        </span>
      </div>
    </div>
  </div>
</section>
