<section class="bg-gray-800 py-20 2xl:py-40 overflow-hidden" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto mb-12 lg:mb-28 text-center">
      <span class="text-lg text-blue-400 font-semibold">Our Works</span>
      <h2 class="mt-8 text-5xl text-white font-bold font-heading">More than 20 years in the game</h2>
    </div>
    <div class="flex flex-wrap -mx-5">
      <div class="w-full lg:w-1/3 px-5 pt-10 lg:pt-20 pb-10">
        <ul>
          <li x-ref="tab1" class="pb-5 border-b border-gray-500"><a class="inline-block py-6 px-12 bg-gray-600 font-bold text-white rounded-lg text-lg" :class="{ 'bg-gray-600 font-bold text-white': tab == $refs.tab1.textContent, 'text-gray-300': tab != $refs.tab1.textContent }" x-on:click.prevent="tab = $refs.tab1.textContent" href="#">Abstraction 3D</a></li>
          <li x-ref="tab2" class="py-6 border-b border-gray-500"><a class="inline-block py-6 px-12 text-gray-300 rounded-lg text-lg" href="#" :class="{ 'bg-gray-600 font-bold text-white': tab == $refs.tab2.textContent, 'text-gray-300': tab != $refs.tab2.textContent }" x-on:click.prevent="tab = $refs.tab2.textContent">Commercial</a></li>
          <li x-ref="tab3" class="py-6 border-b border-gray-500"><a class="inline-block py-6 px-12 text-gray-300 rounded-lg text-lg" href="#" :class="{ 'bg-gray-600 font-bold text-white': tab == $refs.tab3.textContent, 'text-gray-300': tab != $refs.tab3.textContent }" x-on:click.prevent="tab = $refs.tab3.textContent">Photography &amp; Film</a></li>
          <li x-ref="tab4" class="pt-5"><a class="inline-block py-6 px-12 text-gray-300 rounded-lg text-lg" :class="{ 'bg-gray-600 font-bold text-white': tab == $refs.tab4.textContent, 'text-gray-300': tab != $refs.tab4.textContent }" x-on:click.prevent="tab = $refs.tab4.textContent" href="#">All projects</a></li>
        </ul>
      </div>
      <div class="w-full lg:w-2/3 px-5">
        <div class="flex flex-wrap -px-4">
          <div class="w-full md:w-1/3 p-4">
            <img class="h-96 w-full object-cover" src="https://images.unsplash.com/photo-1618005198919-d3d4b5a92ead?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=967&amp;q=80" alt="">
          </div>
          <div class="w-full md:w-2/3 p-4">
            <img class="h-96 object-cover w-full" src="https://images.unsplash.com/photo-1618172193622-ae2d025f4032?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
          </div>
          <div class="w-full md:w-2/3 p-4">
            <img class="h-96 object-cover w-full" src="https://images.unsplash.com/photo-1617791160505-6f00504e3519?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
          </div>
          <div class="w-full md:w-1/3 p-4">
            <img class="h-96 w-full object-cover" src="https://images.unsplash.com/photo-1617791160588-241658c0f566?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=959&amp;q=80" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>