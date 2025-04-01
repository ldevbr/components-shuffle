<section class="relative bg-blue-800 py-24" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <div class="mb-12 lg:mb-16 text-center">
      <div class="max-w-xl mx-auto">
        <span class="text-base uppercase text-blue-200 font-semibold tracking-widest">Lorem ipsum</span>
        <h2 class="mt-3 mb-8 text-4xl font-bold text-white font-heading">Lorem ispum dolor sit amet consectutar</h2>
      </div>
      <div class="flex flex-wrap justify-center">
        <button x-ref="tab1" x-on:click="tab = $refs.tab1.textContent" class="w-full sm:w-auto px-8 py-2 mb-2 lg:mb-0 mx-px leading-8 font-semibold text-blue-800 bg-white" :class="{ 'font-semibold text-blue-800 bg-white': tab == $refs.tab1.textContent, 'text-base text-white bg-blue-900 hover:bg-blue-700': tab != $refs.tab1.textContent }">Normal Tab 1</button>
        <button x-ref="tab2" x-on:click="tab = $refs.tab2.textContent" class="w-full sm:w-auto px-8 py-2 mb-2 lg:mb-0 mx-px leading-8 text-base text-white bg-blue-900 hover:bg-blue-700" :class="{ 'font-semibold text-blue-800 bg-white': tab == $refs.tab2.textContent, 'text-base text-white bg-blue-900 hover:bg-blue-700': tab != $refs.tab2.textContent }">Normal Tab 2</button>
        <button x-ref="tab3" x-on:click="tab = $refs.tab3.textContent" class="w-full sm:w-auto px-8 py-2 mb-2 lg:mb-0 mx-px leading-8 text-base text-white bg-blue-900 hover:bg-blue-700" :class="{ 'font-semibold text-blue-800 bg-white': tab == $refs.tab3.textContent, 'text-base text-white bg-blue-900 hover:bg-blue-700': tab != $refs.tab3.textContent }">Normal Tab 3</button>
        <button x-ref="tab4" x-on:click="tab = $refs.tab4.textContent" class="w-full sm:w-auto px-8 py-2 mb-2 lg:mb-0 mx-px leading-8 text-base text-white bg-blue-900 hover:bg-blue-700" :class="{ 'font-semibold text-blue-800 bg-white': tab == $refs.tab4.textContent, 'text-base text-white bg-blue-900 hover:bg-blue-700': tab != $refs.tab4.textContent }">Normal Tab 4</button>
      </div>
    </div>
    <div class="flex flex-wrap -m-px">
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen p-px -m-px">
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-px">
          <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1536851101967-55988a52f455?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-px">
          <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1562785072-c65ab858fcbc?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=967&amp;q=80" alt="">
        </div>
        <div class="w-full h-64 lg:h-2/3 p-px">
          <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1615072870329-51396f9838a2?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1051&amp;q=80" alt="">
        </div>
      </div>
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen p-px -m-px">
        <div class="w-full h-64 lg:h-2/3 p-px">
          <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1552844657-1d8b11fad02e?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1003&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-px">
          <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1593776805861-74972b600999?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
        <div class="w-full lg:w-1/2 h-64 lg:h-1/3 p-px">
          <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1561835491-ed2567d96913?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
      </div>
    </div>
    <div class="text-center mt-20"><a class="px-8 py-5 text-sm text-blue-800 font-bold uppercase bg-yellow-500 hover:bg-yellow-400 transition duration-200" href="#">Action</a></div>
  </div>
</section>