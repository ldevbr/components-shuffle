<section x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-gray-900 radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="mb-8 md:mb-16 max-w-lg mx-auto text-center">
        <span class="text-green-600 font-bold">Dolor sit amet consectutar</span>
        <h2 class="mb-6 text-4xl lg:text-5xl font-bold font-heading text-white">Latest Projects</h2>
        <div class="inline-flex flex-wrap py-1 sm:px-1 sm:space-x-1 bg-gray-800 rounded text-sm">
          <button x-ref="tab1" class="w-full sm:w-auto mb-1 sm:mb-0 mx-1 sm:mx-0 py-2 px-4 bg-green-600 text-white shadow-md rounded font-bold focus:outline-none transition duration-200" :class="{'bg-green-600 text-white shadow-md rounded font-bold focus:outline-none': $refs.tab1.textContent == tab, 'text-gray-500 font-bold': $refs.tab1.textContent != tab}" x-on:click="tab = $refs.tab1.textContent">Category 1</button>
          <button x-ref="tab2" class="w-full sm:w-auto mb-1 sm:mb-0 mx-1 sm:mx-0 py-2 px-4 text-gray-500 font-bold transition duration-200" :class="{'bg-green-600 text-white shadow-md rounded font-bold focus:outline-none': $refs.tab2.textContent == tab, 'text-gray-500 font-bold': $refs.tab2.textContent != tab}" x-on:click="tab = $refs.tab2.textContent">Category 2</button>
          <button x-ref="tab3" class="w-full sm:w-auto mb-1 sm:mb-0 mx-1 sm:mx-0 py-2 px-4 text-gray-500 font-bold transition duration-200" :class="{'bg-green-600 text-white shadow-md rounded font-bold focus:outline-none': $refs.tab3.textContent == tab, 'text-gray-500 font-bold': $refs.tab3.textContent != tab}" x-on:click="tab = $refs.tab3.textContent">Category 3</button>
          <button x-ref="tab4" class="w-full sm:w-auto mb-1 sm:mb-0 mx-1 sm:mx-0 py-2 px-4 text-gray-500 font-bold transition duration-200" :class="{'bg-green-600 text-white shadow-md rounded font-bold focus:outline-none': $refs.tab4.textContent == tab, 'text-gray-500 font-bold': $refs.tab4.textContent != tab }" x-on:click="tab = $refs.tab4.textContent">Category 4</button>
        </div>
      </div>
      <div class="flex flex-wrap -mx-4 mb-12">
        <div class="flex flex-wrap w-full lg:w-1/2 mb-8 lg:mb-0">
          <div class="w-full lg:w-1/2 px-4 mb-8">
            <img class="h-64 w-full rounded-lg object-cover" src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          </div>
          <div class="w-full lg:w-1/2 px-4 mb-8">
            <img class="h-64 w-full rounded-lg object-cover" src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1055&amp;q=80" alt="">
          </div>
          <div class="w-full px-4">
            <img class="h-64 lg:h-128 w-full rounded-lg object-cover" src="https://images.unsplash.com/photo-1476610182048-b716b8518aae?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1127&amp;q=80" alt="">
          </div>
        </div>
        <div class="flex flex-wrap w-full lg:w-1/2">
          <div class="w-full px-4 mb-8">
            <div class="relative">
              <img class="h-128 w-full rounded-lg object-cover" src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
              <div class="absolute inset-0 bg-gray-900 opacity-80 rounded-lg"></div>
              <div class="absolute inset-0 p-6 flex justify-center">
                <div class="max-w-md my-auto">
                  <span class="text-green-600 font-bold">Dolor sit amet consectutar</span>
                  <h2 class="text-4xl lg:text-5xl text-white font-bold">Build &amp; Launch without problems</h2>
                  <div class="max-w-xs">
                    <p class="mb-6 text-gray-400">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque efficitur nisl sodales egestas lobortis.</p>
                    <a class="inline-block py-2 px-6 rounded-l-xl rounded-t-xl bg-green-600 hover:bg-green-700 text-gray-50 font-bold leading-loose" href="#">See More</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
            <img class="h-64 w-full rounded-lg object-cover" src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          </div>
          <div class="w-full lg:w-1/2 px-4">
            <img class="h-64 w-full rounded-lg object-cover" src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1055&amp;q=80" alt="">
          </div>
        </div>
      </div>
      <div class="text-center"><a class="inline-block py-2 px-6 rounded-l-xl rounded-t-xl bg-green-600 hover:bg-green-700 text-gray-50 font-bold leading-loose transition duration-200" href="#">View More Projects</a></div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>