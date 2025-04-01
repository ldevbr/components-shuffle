<section class="relative py-20" x-data="{ category: '' }" x-init="category = $refs.cat1.textContent">
  <img class="hidden lg:block absolute top-0 left-0 mt-10" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="hidden lg:block absolute bottom-0 right-0 mb-10" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto mb-12 lg:mb-16 text-center">
      <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
      <h2 class="mt-8 mb-16 text-4xl font-semibold font-heading">Lorem ispum dolor sit amet consectutar</h2>
      <div class="flex">
        <div class="w-auto mx-auto py-1 px-4 bg-gray-100 rounded-md">
          <button x-ref="cat1" class="px-4 py-3 mb-2 lg:mb-0 mr-4 text-sm font-semibold text-gray-900 bg-white rounded-md shadow" :class="{'bg-white text-gray-900 shadow': $refs.cat1.textContent == category, 'text-gray-500 hover:text-gray-900': $refs.cat1.textContent != category }" x-on:click="category = $refs.cat1.textContent">Product Design</button>
          <button x-ref="cat2" class="px-4 py-3 mb-2 lg:mb-0 mr-4 text-sm font-semibold text-gray-500 hover:text-gray-900 rounded-md" :class="{'bg-white text-gray-900 shadow': $refs.cat2.textContent == category, 'text-gray-500': $refs.cat2.textContent != category }" x-on:click="category = $refs.cat2.textContent">Management</button>
          <button x-ref="cat3" class="px-4 py-3 mb-2 lg:mb-0 mr-4 text-sm font-semibold text-gray-500 hover:text-gray-900 rounded-md" :class="{'bg-white text-gray-900 shadow': $refs.cat3.textContent == category, 'text-gray-500': $refs.cat3.textContent != category }" x-on:click="category = $refs.cat3.textContent">Front-end</button>
          <button x-ref="cat4" class="px-4 py-3 text-sm font-semibold text-gray-500 hover:text-gray-900 rounded-md" :class="{'bg-white text-gray-900 shadow': $refs.cat4.textContent == category, 'text-gray-500': $refs.cat4.textContent != category }" x-on:click="category = $refs.cat4.textContent">Back-end</button>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap mb-12 lg:mb-16 -m-3">
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen p-3 -m-3">
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-3">
          <img class="w-full h-full object-cover rounded-lg object-top" src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-3">
          <img class="w-full h-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1525129498994-580709352e20?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1950&amp;q=80" alt="">
        </div>
        <div class="w-full h-64 lg:h-2/3 p-3">
          <img class="w-full h-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
      </div>
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen p-3 -m-3">
        <div class="w-full h-64 lg:h-2/3 p-3">
          <img class="w-full h-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1525130413817-d45c1d127c42?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1950&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-3">
          <img class="w-full h-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717305-996b815c338c?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-3">
          <img class="w-full h-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717297-fa95b6ee9643?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1950&amp;q=80" alt="">
        </div>
      </div>
    </div>
    <div class="text-center"><a class="px-8 py-4 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded transition duration-200" href="#">See all images</a></div>
  </div>
</section>