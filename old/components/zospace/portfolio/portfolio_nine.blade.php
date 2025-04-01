<section class="py-20 2xl:py-40" x-data="{ tab: '', showContent: false }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="max-w-xl mx-auto mb-12 lg:mb-16 text-center">
        <span class="text-lg text-blue-500 font-bold">Our Works</span>
        <h2 class="mt-8 mb-16 text-5xl font-bold font-heading">Lorem ispum dolor sit amet consectutar</h2>
      </div>
      <div class="lg:flex justify-center mb-16 mx-auto pb-6 border-b border-gray-50">
        <button x-ref="tab1" class="w-full md:w-auto px-8 py-4 text-lg rounded-lg font-bold shadow" :class="{ 'font-bold shadow': tab == $refs.tab1.textContent }" x-on:click="tab = $refs.tab1.textContent">Abstraction 3D</button>
        <button x-ref="tab2" class="w-full md:w-auto px-8 py-4 text-lg rounded-lg" :class="{ 'font-bold shadow': tab == $refs.tab2.textContent }" x-on:click="tab = $refs.tab2.textContent">Commercial</button>
        <button x-ref="tab3" class="w-full md:w-auto px-8 py-4 text-lg rounded-lg" :class="{ 'font-bold shadow': tab == $refs.tab3.textContent }" x-on:click="tab = $refs.tab3.textContent">Photography &amp; Film</button>
        <button x-ref="tab4" class="w-full md:w-auto px-8 py-4 text-lg rounded-lg" :class="{ 'font-bold shadow': tab == $refs.tab4.textContent }" x-on:click="tab = $refs.tab4.textContent">All projects</button>
      </div>
      <div class="flex flex-wrap mb-12 lg:mb-16 -m-6">
        <div class="w-full md:w-1/2 p-6">
          <div class="flex flex-wrap -m-6">
            <div class="w-full lg:w-1/2 p-6">
              <img class="w-full h-64 object-cover object-top" src="https://images.unsplash.com/photo-1618005198920-f0cb6201c115?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-1/2 p-6">
              <img class="w-full h-64 object-cover" src="https://images.unsplash.com/photo-1618172193622-ae2d025f4032?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
            </div>
            <div class="w-full p-6">
              <img class="w-full h-112 object-cover" src="https://images.unsplash.com/photo-1617791160505-6f00504e3519?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2 p-6">
          <div class="flex flex-wrap -m-6">
            <div class="w-full p-6">
              <img class="w-full h-112 object-cover" src="https://images.unsplash.com/photo-1618005198919-d3d4b5a92ead?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=967&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-1/2 p-6">
              <img class="w-full h-64 object-cover" src="https://images.unsplash.com/photo-1618172193763-c511deb635ca?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-1/2 p-6">
              <img class="w-full h-64 object-cover" src="https://images.unsplash.com/photo-1617791160505-6f00504e3519?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
            </div>
            <div :class="{ 'hidden': !showContent }" class="hidden w-full lg:w-1/2 p-6">
              <img class="w-full h-64 object-cover" src="https://images.unsplash.com/photo-1618172193763-c511deb635ca?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
            </div>
            <div :class="{ 'hidden': !showContent }" class="hidden w-full lg:w-1/2 p-6">
              <img class="w-full h-64 object-cover" src="https://images.unsplash.com/photo-1617791160505-6f00504e3519?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
            </div>
          </div>
        </div>
      </div>
      <div class="mt-20 text-center">
        <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block py-4 px-12 text-white font-bold bg-blue-500 hover:bg-blue-600 rounded-full" href="#">See all</a>
      </div>
    </div>
  </div>
</section>