{{--
  Componente: Flex Contact One
  Descrição: Formulário de contato
  Tema: Flex
--}}

@props([
    'heading' => 'Get in touch',
    'description' => 'We'd love to hear from you. Send us a message and we'll respond as soon as possible.',
    'namePlaceholder' => 'Your name',
    'emailPlaceholder' => 'Your email',
    'messagePlaceholder' => 'Your message',
    'buttonText' => 'Send Message',
    'buttonUrl' => '#',
])

<section class="py-20 bg-coolGray-50">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto">
      <div class="text-center mb-12">
        <h2 class="mb-4 text-4xl md:text-5xl leading-tight text-coolGray-900 font-bold tracking-tighter">
          {{ $heading }}
        </h2>
        <p class="text-lg md:text-xl text-coolGray-500 font-medium">
          {{ $description }}
        </p>
      </div>
      
      <form class="space-y-6">
        <div>
          <input 
            type="text" 
            class="w-full py-3 px-4 text-coolGray-900 leading-tight placeholder-coolGray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 border border-coolGray-200 rounded-lg" 
            placeholder="{{ $namePlaceholder }}"
          >
        </div>
        <div>
          <input 
            type="email" 
            class="w-full py-3 px-4 text-coolGray-900 leading-tight placeholder-coolGray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 border border-coolGray-200 rounded-lg" 
            placeholder="{{ $emailPlaceholder }}"
          >
        </div>
        <div>
          <textarea 
            rows="6" 
            class="w-full py-3 px-4 text-coolGray-900 leading-tight placeholder-coolGray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 border border-coolGray-200 rounded-lg resize-none" 
            placeholder="{{ $messagePlaceholder }}"
          ></textarea>
        </div>
        <div>
          <a 
            href="{{ $buttonUrl }}" 
            class="inline-block py-3 px-7 w-full text-center text-white bg-green-500 hover:bg-green-600 font-medium focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 rounded-lg transition duration-200"
          >
            {{ $buttonText }}
          </a>
        </div>
      </form>
    </div>
  </div>
</section>
