<section class="py-24 bg-black overflow-hidden" x-data="{ showContent: false }">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mb-16 mx-auto text-center">
      <span class="text-lg text-blue-500 font-medium">Lorem ipsum</span>
      <h2 class="mt-6 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
    </div>
    <div class="mb-20">
      <a class="group flex items-center py-20 md:py-0 md:h-60 mb-2 bg-no-repeat bg-cover" href="#" style="background-image: url('boldui-assets/images/men1.png');">
        <div class="relative px-6 md:pl-24 max-w-3xl">
          <img class="absolute top-1/2 left-0 transform -translate-y-1/2" src="boldui-assets/elements/ellipse-double.svg" alt="">
          <h3 class="text-2xl text-white uppercase font-heading group-hover:underline">Take quick action that increases your brand's regular profit.</h3>
        </div>
      </a>
      <a class="group flex items-center py-20 md:py-0 md:h-60 mb-2 bg-no-repeat bg-cover" href="#" style="background-image: url('boldui-assets/images/banner-article1.png');">
        <div class="relative px-6 md:pl-24 max-w-3xl">
          <img class="absolute top-1/2 left-0 transform -translate-y-1/2" src="boldui-assets/elements/ellipse-double.svg" alt="">
          <h3 class="text-2xl text-white uppercase font-heading group-hover:underline">In suscipit tellus convallis scelerisque</h3>
        </div>
      </a>
      <a class="group flex items-center py-20 md:py-0 md:h-60 mb-2" href="#" style="background-image: url('boldui-assets/images/photo-women2.png');">
        <div class="relative px-6 md:pl-24 max-w-3xl">
          <img class="absolute top-1/2 left-0 transform -translate-y-1/2" src="boldui-assets/elements/ellipse-double.svg" alt="">
          <h3 class="text-2xl text-white uppercase font-heading group-hover:underline">Donec nec cursus nulla, quis aliquet ipsum</h3>
        </div>
      </a>
      <a class="hidden group flex items-center py-20 md:py-0 md:h-60 mb-2 bg-no-repeat bg-cover" :class="{ 'hidden': !showContent }" href="#" style="background-image: url('boldui-assets/images/men1.png');">
        <div class="relative px-6 md:pl-24 max-w-3xl">
          <img class="absolute top-1/2 left-0 transform -translate-y-1/2" src="boldui-assets/elements/ellipse-double.svg" alt="">
          <h3 class="text-2xl text-white uppercase font-heading group-hover:underline">Take quick action that increases your brand's regular profit.</h3>
        </div>
      </a>
      <a class="hidden group flex items-center py-20 md:py-0 md:h-60 mb-2 bg-no-repeat bg-cover" :class="{ 'hidden': !showContent }" href="#" style="background-image: url('boldui-assets/images/banner-article1.png');">
        <div class="relative px-6 md:pl-24 max-w-3xl">
          <img class="absolute top-1/2 left-0 transform -translate-y-1/2" src="boldui-assets/elements/ellipse-double.svg" alt="">
          <h3 class="text-2xl text-white uppercase font-heading group-hover:underline">In suscipit tellus convallis scelerisque</h3>
        </div>
      </a>
      <a class="hidden group flex items-center py-20 md:py-0 md:h-60" :class="{ 'hidden': !showContent }" href="#" style="background-image: url('boldui-assets/images/photo-women2.png');">
        <div class="relative px-6 md:pl-24 max-w-3xl">
          <img class="absolute top-1/2 left-0 transform -translate-y-1/2" src="boldui-assets/elements/ellipse-double.svg" alt="">
          <h3 class="text-2xl text-white uppercase font-heading group-hover:underline">Donec nec cursus nulla, quis aliquet ipsum</h3>
        </div>
      </a>
    </div>
    <div class="text-center">
      <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-flex w-full md:w-auto items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 duration-200" href="#">
        <svg class="mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path>
        </svg>
        <span class="text-sm font-heading">Show more</span>
      </a>
    </div>
  </div>
</section>