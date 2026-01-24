{{--
  Componente: Flex FAQ One
  Descrição: Grid de perguntas frequentes
  Tema: Flex
--}}

@props([
    'badge' => 'FAQ',
    'heading' => 'Frequently Asked Questions',
    'description' => 'Flex is the only saas business platform that lets you run your business on one platform, seamlessly across all digital channels.',
    'faqs' => [
        [
            'question' => 'How long does it take to ship my order?',
            'answer' => 'Orders are usually shipped within 1-2 business days after placing the order.',
        ],
    ],
])

<section class="py-24 bg-white">
  <div class="container px-4 mx-auto">
    {{-- Header --}}
    <div class="max-w-4xl mx-auto text-center">
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium rounded-full shadow-sm">
        {{ $badge }}
      </span>
      <h2 class="mb-4 text-4xl md:text-5xl leading-tight text-coolGray-900 font-bold tracking-tighter">
        {{ $heading }}
      </h2>
      <p class="mb-24 text-lg md:text-xl text-coolGray-500 font-medium">
        {{ $description }}
      </p>
    </div>

    {{-- FAQ Grid --}}
    <div class="flex flex-wrap -mx-4">
      @foreach($faqs as $faq)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
          <div class="group h-full">
            <div class="group relative h-full px-8 pt-16 pb-8 bg-coolGray-50 group-hover:bg-white rounded-md shadow-md hover:shadow-xl transition duration-200">
              <div class="absolute top-0 left-1/2 transform -translate-y-1/2 -translate-x-1/2 inline-flex h-16 w-16 items-center justify-center bg-white rounded-full transition duration-200">
                <div class="inline-flex items-center justify-center w-12 h-12 text-white bg-green-500 rounded-full">
                  <svg width="16" height="20" viewbox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 0C6.4087 0 4.88258 0.632141 3.75736 1.75736C2.63214 2.88258 2 4.4087 2 6C2 7.5913 2.63214 9.11742 3.75736 10.2426C4.88258 11.3679 6.4087 12 8 12C9.5913 12 11.1174 11.3679 12.2426 10.2426C13.3679 9.11742 14 7.5913 14 6C14 4.4087 13.3679 2.88258 12.2426 1.75736C11.1174 0.632141 9.5913 0 8 0ZM8 10C6.93913 10 5.92172 9.57857 5.17157 8.82843C4.42143 8.07828 4 7.06087 4 6C4 4.93913 4.42143 3.92172 5.17157 3.17157C5.92172 2.42143 6.93913 2 8 2C9.06087 2 10.0783 2.42143 10.8284 3.17157C11.5786 3.92172 12 4.93913 12 6C12 7.06087 11.5786 8.07828 10.8284 8.82843C10.0783 9.57857 9.06087 10 8 10ZM8 14C5.87827 14 3.84344 14.8429 2.34315 16.3431C0.842855 17.8434 0 19.8783 0 22H2C2 20.4087 2.63214 18.8826 3.75736 17.7574C4.88258 16.6321 6.4087 16 8 16C9.5913 16 11.1174 16.6321 12.2426 17.7574C13.3679 18.8826 14 20.4087 14 22H16C16 19.8783 15.1571 17.8434 13.6569 16.3431C12.1566 14.8429 10.1217 14 8 14Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
              <h3 class="mb-4 text-xl leading-7 text-coolGray-900 font-bold max-w-xs">
                {{ $faq['question'] }}
              </h3>
              <p class="text-coolGray-500 group-hover:text-coolGray-600 font-medium transition duration-200">
                {{ $faq['answer'] }}
              </p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
