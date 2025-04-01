<section x-data="{ nav: '' }" x-init="nav = $refs.nav1.textContent" class="py-12 md:py-24 bg-black">
  <div class="container mx-auto px-4">
    <div class="max-w-sm md:max-w-xl mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 mb-14 items-center">
        <div class="w-full lg:w-1/2 xl:w-3/5 mb-8 lg:mb-0 px-4">
          <h1 class="font-heading text-4xl text-white font-bold mb-0">Browse by collection</h1>
        </div>
        <div class="w-full lg:w-1/2 xl:w-auto ml-auto px-4">
          <div class="flex -mb-2 flex-wrap md:justify-end">
            <a x-ref="nav1" x-on:click.prevent="nav = $refs.nav1.textContent" class="inline-block text-gray-200 hover:text-gray-300 font-bold mb-2 mr-8" href="#">All</a>
            <a x-ref="nav2" x-on:click.prevent="nav = $refs.nav2.textContent" class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500 mb-2 mr-8" href="#">Decor</a>
            <a x-ref="nav3" x-on:click.prevent="nav = $refs.nav3.textContent" class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500 mb-2 mr-8" href="#">Dining</a>
            <a x-ref="nav4" x-on:click.prevent="nav = $refs.nav4.textContent" class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500 mb-2 mr-8" href="#">Bedroom</a>
            <a x-ref="nav5" x-on:click.prevent="nav = $refs.nav5.textContent" class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500 mb-2" href="#">Living Room</a>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap -mb-8 -mx-4 xl:-mx-8">
        <div x-show="$refs.nav1.textContent == nav || $refs.nav2.textContent == nav" class="w-full md:w-1/2 lg:w-1/4 px-4 xl:px-8 mb-8">
          <a class="group block" href="#">
            <img class="block mb-5 w-full object-cover" src="vendia-assets/images/category/furnitures-products-9-4.png" alt="">
            <span class="inline-block mb-2 font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Lights &amp; Bulbs</span>
            <span class="block text-sm text-gray-400 font-medium">39 Items</span>
          </a>
        </div>
        <div x-show="$refs.nav1.textContent == nav || $refs.nav3.textContent == nav" class="w-full md:w-1/2 lg:w-1/4 px-4 xl:px-8 mb-8">
          <a class="group block" href="#">
            <img class="block mb-5 w-full object-cover" src="vendia-assets/images/category/furnitures-products-9-3.png" alt="">
            <span class="inline-block mb-2 font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Chair &amp; Seatings</span>
            <span class="block text-sm text-gray-400 font-medium">17 Items</span>
          </a>
        </div>
        <div x-show="$refs.nav1.textContent == nav || $refs.nav4.textContent == nav" class="w-full md:w-1/2 lg:w-1/4 px-4 xl:px-8 mb-8">
          <a class="group block" href="#">
            <img class="block mb-5 w-full object-cover" src="vendia-assets/images/category/furnitures-products-9-2.png" alt="">
            <span class="inline-block mb-2 font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Sofa</span>
            <span class="block text-sm text-gray-400 font-medium">15 Items</span>
          </a>
        </div>
        <div x-show="$refs.nav1.textContent == nav || $refs.nav5.textContent == nav" class="w-full md:w-1/2 lg:w-1/4 px-4 xl:px-8 mb-8">
          <a class="group block" href="#">
            <img class="block mb-5 w-full object-cover" src="vendia-assets/images/category/furnitures-products-9-1.png" alt="">
            <span class="inline-block mb-2 font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Wall Texture</span>
            <span class="block text-sm text-gray-400 font-medium">08 Items</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>