<section class="bg-gray-800 py-20 2xl:py-40" x-data="{ showContent: false }">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto">
      <div class="max-w-xl mb-14 lg:mb-28">
        <span class="text-lg text-blue-400 font-semibold">Our Works</span>
        <h2 class="mt-8 text-5xl text-white font-bold font-heading">More than 20 years in the game</h2>
      </div>
      <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1617791160505-6f00504e3519?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618005198919-d3d4b5a92ead?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=967&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/3 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618172193763-c511deb635ca?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/3 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618172193622-ae2d025f4032?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/3 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618005198920-f0cb6201c115?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
        <div :class="{ 'hidden': !showContent }" class="hidden w-full lg:w-1/3 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618172193763-c511deb635ca?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
        </div>
        <div :class="{ 'hidden': !showContent }" class="hidden w-full lg:w-1/3 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618172193622-ae2d025f4032?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
        </div>
        <div :class="{ 'hidden': !showContent }" class="hidden w-full lg:w-1/3 p-4">
          <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1618005198920-f0cb6201c115?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
      </div>
      <div class="mt-20 text-center">
        <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block py-4 px-12 text-white font-bold bg-blue-500 hover:bg-blue-600 rounded-full" href="#">See all</a>
      </div>
    </div>
  </div>
</section>