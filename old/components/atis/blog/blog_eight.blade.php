<section x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-gray-50 radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="mb-16 flex flex-wrap items-center">
        <div class="w-full lg:w-1/2">
          <span class="text-green-600 font-bold">Dolor sit amet consectutar</span>
          <h2 class="text-4xl lg:text-5xl font-bold font-heading">Featured Posts</h2>
        </div>
        <div class="hidden lg:block text-right w-1/2"><a class="inline-block py-2 px-6 rounded-l-xl rounded-t-xl bg-green-600 hover:bg-green-700 text-gray-50 font-bold leading-loose transition duration-200" href="#">View More Articles</a></div>
      </div>
      <div class="flex flex-wrap -mx-3">
        <div class="mb-8 lg:mb-0 w-full lg:w-1/4 px-3">
          <div class="py-4 px-6 bg-white shadow rounded">
            <h4 class="mb-4 text-gray-500 font-bold uppercase">Topics</h4>
            <ul>
              <li><a class="block py-2 px-3 mb-4 text-green-600 font-bold bg-gray-50 rounded" x-ref="tab1" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab1.textContent == tab, 'hover:text-green-600 hover:bg-gray-50': $refs.tab1.textContent != tab }" href="#" x-on:click.prevent="tab = $refs.tab1.textContent">All</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab2" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab2.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab2.textContent">Community</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab3" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab3.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab3.textContent">Design</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab4" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab4.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab4.textContent">Engineering</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab5" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab5.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab5.textContent">Marketplace</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab6" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab6.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab6.textContent">News</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab7" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab7.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab7.textContent">Culture</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab8" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab8.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab8.textContent">Product Updates</a></li>
              <li><a class="block py-2 px-3 mb-4 hover:text-green-600 hover:bg-gray-50 rounded" x-ref="tab9" :class="{'text-green-600 font-bold bg-gray-50': $refs.tab9.textContent == tab}" href="#" x-on:click.prevent="tab = $refs.tab9.textContent">Trust &amp; Security</a></li>
            </ul>
          </div>
        </div>
        <div class="w-full lg:w-3/4 px-3">
          <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab2.textContent == tab, 'hidden':  $refs.tab1.textContent != tab &amp;&amp; $refs.tab2.textContent != tab}" class="flex flex-wrap -mx-3 mb-8 lg:mb-6">
            <div class="mb-4 lg:mb-0 w-full lg:w-1/4 px-3">
              <img class="w-full h-full object-cover rounded" src="https://images.unsplash.com/photo-1552338804-c42590cb7b88?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1189&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-3/4 px-3">
              <a class="hover:underline" href="#">
                <h3 class="mb-1 text-2xl font-bold font-heading">Morbi scelerisque nulla et lectus dignissim eleifend nulla eu nulla a metus</h3>
              </a>
              <div class="mb-2 flex items-center text-sm">
                <a class="text-green-600 hover:underline hover:text-green-700" href="#">John Doe</a>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-gray-400">24 Jan, 2021</span>
              </div>
              <p class="text-gray-500">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum...</p>
            </div>
          </div>
          <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab3.textContent == tab, 'hidden':  $refs.tab1.textContent != tab &amp;&amp; $refs.tab3.textContent != tab}" class="flex flex-wrap -mx-3 mb-8 lg:mb-6">
            <div class="mb-4 lg:mb-0 w-full lg:w-1/4 px-3">
              <img class="w-full h-full object-cover rounded" src="https://images.unsplash.com/photo-1578509395623-a34c97f15379?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=968&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-3/4 px-3">
              <a class="hover:underline" href="#">
                <h3 class="mb-1 text-2xl font-bold font-heading">Morbi scelerisque nulla et lectus dignissim eleifend nulla eu nulla a metus</h3>
              </a>
              <div class="mb-2 flex items-center text-sm">
                <a class="text-green-600 hover:underline hover:text-green-700" href="#">John Doe</a>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-gray-400">24 Jan, 2021</span>
              </div>
              <p class="text-gray-500">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum...</p>
            </div>
          </div>
          <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab4.textContent == tab, 'hidden':  $refs.tab1.textContent != tab &amp;&amp; $refs.tab4.textContent != tab}" class="flex flex-wrap -mx-3 mb-8 lg:mb-6">
            <div class="mb-4 lg:mb-0 w-full lg:w-1/4 px-3">
              <img class="w-full h-full object-cover rounded" src="https://images.unsplash.com/photo-1551008475-4533d141425b?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=968&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-3/4 px-3">
              <a class="hover:underline" href="#">
                <h3 class="mb-1 text-2xl font-bold font-heading">Morbi scelerisque nulla et lectus dignissim eleifend nulla eu nulla a metus</h3>
              </a>
              <div class="mb-2 flex items-center text-sm">
                <a class="text-green-600 hover:underline hover:text-green-700" href="#">John Doe</a>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-gray-400">24 Jan, 2021</span>
              </div>
              <p class="text-gray-500">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum...</p>
            </div>
          </div>
          <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab5.textContent == tab, 'hidden':  $refs.tab1.textContent != tab &amp;&amp; $refs.tab5.textContent != tab}" class="flex flex-wrap -mx-3 mb-8 lg:mb-6">
            <div class="mb-4 lg:mb-0 w-full lg:w-1/4 px-3">
              <img class="w-full h-full object-cover rounded" src="https://images.unsplash.com/37/IHLjdHdzSvi0rgUMMlSK_TE3_0286.jpg?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1191&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-3/4 px-3">
              <a class="hover:underline" href="#">
                <h3 class="mb-1 text-2xl font-bold font-heading">Morbi scelerisque nulla et lectus dignissim eleifend nulla eu nulla a metus</h3>
              </a>
              <div class="mb-2 flex items-center text-sm">
                <a class="text-green-600 hover:underline hover:text-green-700" href="#">John Doe</a>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-gray-400">24 Jan, 2021</span>
              </div>
              <p class="text-gray-500">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum...</p>
            </div>
          </div>
          <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab6.textContent == tab, 'hidden':  $refs.tab1.textContent != tab &amp;&amp; $refs.tab6.textContent != tab}" class="flex flex-wrap -mx-3 mb-8 lg:mb-6">
            <div class="mb-4 lg:mb-0 w-full lg:w-1/4 px-3">
              <img class="w-full h-full object-cover rounded" src="https://images.unsplash.com/photo-1552338804-c42590cb7b88?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1189&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-3/4 px-3">
              <a class="hover:underline" href="#">
                <h3 class="mb-1 text-2xl font-bold font-heading">Morbi scelerisque nulla et lectus dignissim eleifend nulla eu nulla a metus</h3>
              </a>
              <div class="mb-2 flex items-center text-sm">
                <a class="text-green-600 hover:underline hover:text-green-700" href="#">John Doe</a>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-gray-400">24 Jan, 2021</span>
              </div>
              <p class="text-gray-500">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum...</p>
            </div>
          </div>
          <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab7.textContent == tab, 'hidden':  $refs.tab1.textContent != tab &amp;&amp; $refs.tab7.textContent != tab}" class="flex flex-wrap -mx-3">
            <div class="mb-4 lg:mb-0 w-full lg:w-1/4 px-3">
              <img class="w-full h-full object-cover rounded" src="https://images.unsplash.com/photo-1578509395623-a34c97f15379?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=968&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-3/4 px-3">
              <a class="hover:underline" href="#">
                <h3 class="mb-1 text-2xl font-bold font-heading">Morbi scelerisque nulla et lectus dignissim eleifend nulla eu nulla a metus</h3>
              </a>
              <div class="mb-2 flex items-center text-sm">
                <a class="text-green-600 hover:underline hover:text-green-700" href="#">John Doe</a>
                <span class="text-gray-400 mx-2">•</span>
                <span class="text-gray-400">24 Jan, 2021</span>
              </div>
              <p class="text-gray-500">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum...</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>