<section class="relative py-20" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <img class="hidden lg:block absolute top-0 left-0 mt-10" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="hidden lg:block absolute bottom-0 right-0 mb-10" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="container mx-auto px-4">
    <div class="max-w-lg mx-auto mb-6 lg:mb-12 text-center">
      <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
      <h2 class="mt-8 text-4xl font-semibold font-heading">Lorem ispum dolor sit amet consectutar</h2>
    </div>
    <div class="mb-12 lg:mb-16 lg:text-center max-w-max mx-auto lg:border-b">
      <button x-ref="tab1" class="px-4 lg:px-8 py-4 pb-4 text-sm font-semibold border-b-2 border-red-500" :class="{'border-b-2 border-red-500': $refs.tab1.textContent == tab, 'text-gray-500 hover:text-gray-900': $refs.tab1.textContent != tab }" x-on:click="tab = $refs.tab1.textContent">Product Design</button>
      <button x-ref="tab2" class="px-4 lg:px-8 py-4 pb-4 text-sm font-semibold text-gray-500 hover:text-gray-900" :class="{'border-b-2 border-red-500': $refs.tab2.textContent == tab, 'text-gray-500 hover:text-gray-900': $refs.tab2.textContent != tab }" x-on:click="tab = $refs.tab2.textContent">Management</button>
      <button x-ref="tab3" class="px-4 lg:px-8 py-4 pb-4 text-sm font-semibold text-gray-500 hover:text-gray-900" :class="{'border-b-2 border-red-500': $refs.tab3.textContent == tab, 'text-gray-500 hover:text-gray-900': $refs.tab3.textContent != tab }" x-on:click="tab = $refs.tab3.textContent">Front-end</button>
      <button x-ref="tab4" class="px-4 lg:px-8 py-4 pb-4 text-sm font-semibold text-gray-500 hover:text-gray-900" :class="{'border-b-2 border-red-500': $refs.tab4.textContent == tab, 'text-gray-500 hover:text-gray-900': $refs.tab4.textContent != tab }" x-on:click="tab = $refs.tab4.textContent">Back-end</button>
    </div>
    <div class="flex flex-wrap mb-6 lg:mb-14 -mx-3">
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen">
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
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen">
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