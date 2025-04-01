<section class="py-8 bg-blueGray-100" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -mx-4 mb-14 lg:mb-8">
      <div class="w-full md:w-auto px-4 mb-8 md:mb-0 flex-grow">
        <h2 class="text-7xl md:text-8xl font-heading font-bold leading-relaxed">Product analysis</h2>
      </div>
      <div class="w-full md:w-auto px-4">
        <div class="flex items-center"><a class="inline-block py-4 px-8 mr-4 text-lg leading-6 text-white font-medium tracking-tighter font-heading text-center bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 rounded-xl" href="#">All</a><a class="inline-block py-4 px-8 text-lg leading-6 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Settings</a></div>
      </div>
    </div>
    <div class="xl:w-4/5 border-t border-darkBlueGray-100">
      <ul class="relative flex flex-wrap items-center hidden">
        <div class="absolute top-0 left-0 w-32 py-px bg-blue-500"></div>
        <li class="relative w-1/2 sm:w-auto sm:mr-16 md:mr-28"><a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" :class="{'text-blue-500': $refs.tab1.textContent == tab, 'text-darkBlueGray-400 hover:text-darkBlueGray-500': $refs.tab1.textContent != tab}" class="inline-block font-heading font-medium text-blue-500 leading-10" href="#">General</a></li>
        <li class="w-1/2 sm:w-auto sm:mr-16 md:mr-28"><a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" :class="{'text-blue-500': $refs.tab2.textContent == tab, 'text-darkBlueGray-400': $refs.tab2.textContent != tab}" class="inline-block font-heading font-medium text-darkBlueGray-400 hover:text-darkBlueGray-500 leading-10" href="#">Others</a></li>
        <li class="w-1/2 sm:w-auto sm:mr-16 md:mr-28"><a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" :class="{'text-blue-500': $refs.tab3.textContent == tab, 'text-darkBlueGray-400': $refs.tab3.textContent != tab}" class="inline-block font-heading font-medium text-darkBlueGray-400 hover:text-darkBlueGray-500 leading-10" href="#">Returns</a></li>
        <li><a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" :class="{'text-blue-500': $refs.tab4.textContent == tab, 'text-darkBlueGray-400': $refs.tab4.textContent != tab}" class="inline-block font-heading font-medium text-darkBlueGray-400 hover:text-darkBlueGray-500" href="#">Archive</a></li>
      </ul>
      <ul class="relative flex flex-wrap items-center">
        <li :class="{'border-blue-500': $refs.tab1.textContent == tab, 'border-transparent': $refs.tab1.textContent != tab}" class="relative w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-blue-500"><a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" :class="{'text-blue-500': $refs.tab1.textContent == tab, 'text-darkBlueGray-400 hover:text-darkBlueGray-500': $refs.tab1.textContent != tab}" class="inline-block font-heading font-medium text-blue-500 leading-10" href="#">General</a></li>
        <li :class="{'border-blue-500': $refs.tab2.textContent == tab, 'border-transparent': $refs.tab2.textContent != tab}" class="w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-transaprent"><a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" :class="{'text-blue-500': $refs.tab2.textContent == tab, 'text-darkBlueGray-400': $refs.tab2.textContent != tab}" class="inline-block font-heading font-medium text-darkBlueGray-400 hover:text-darkBlueGray-500 leading-10" href="#">Others</a></li>
        <li :class="{'border-blue-500': $refs.tab3.textContent == tab, 'border-transparent': $refs.tab3.textContent != tab}" class="w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-transaprent"><a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" :class="{'text-blue-500': $refs.tab3.textContent == tab, 'text-darkBlueGray-400': $refs.tab3.textContent != tab}" class="inline-block font-heading font-medium text-darkBlueGray-400 hover:text-darkBlueGray-500 leading-10" href="#">Returns</a></li>
        <li :class="{'border-blue-500': $refs.tab4.textContent == tab, 'border-transparent': $refs.tab4.textContent != tab}" class="w-1/2 sm:w-auto sm:pr-16 md:pr-28 border-t-2 border-transaprent"><a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" :class="{'text-blue-500': $refs.tab4.textContent == tab, 'text-darkBlueGray-400': $refs.tab4.textContent != tab}" class="inline-block font-heading font-medium text-darkBlueGray-400 hover:text-darkBlueGray-500 leading-10" href="#">Archive</a></li>
      </ul>
    </div>
  </div>
</section>