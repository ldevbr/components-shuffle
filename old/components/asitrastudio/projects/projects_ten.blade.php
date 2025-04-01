<section class="py-12 md:py-24 bg-coolGray-50" x-data="{ tab: '', showContent: false }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <div class="mb-20">
      <div class="inline-flex w-full mx-auto items-start text-center mb-8">
        <h1 class="font-heading text-3xl xs:text-5xl sm:text-7xl md:text-8xl lg:text-10xl tracking-tighter pt-4">Selected projects</h1>
        <span class="block -mb-4 sm:mr-12 lg:mr-8 text-right text-xl sm:text-2xl text-coolGray-600">(21)</span>
      </div>
      <ul class="flex -mb-2 flex-wrap items-center">
        <li class="mb-2 mr-2 md:mr-6"><a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" :class="{'bg-black text-white': $refs.tab1.textContent == tab, 'hover:bg-black hover:text-white': $refs.tab1.textContent != tab}" class="inline-block py-2.5 px-5 text-lg text-white leading-none bg-black rounded-full transition duration-100 border-1.5 border-black" href="#">All</a></li>
        <li class="mb-2 mr-2 md:mr-6"><a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" :class="{'bg-black text-white': $refs.tab2.textContent == tab, 'hover:bg-black hover:text-white': $refs.tab2.textContent != tab}" class="inline-block py-2.5 px-5 text-lg hover:text-white leading-none hover:bg-black rounded-full transition duration-100 border-1.5 border-black" href="#">Villa</a></li>
        <li class="mb-2 mr-2 md:mr-6"><a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" :class="{'bg-black text-white': $refs.tab3.textContent == tab, 'hover:bg-black hover:text-white': $refs.tab3.textContent != tab}" class="inline-block py-2.5 px-5 text-lg hover:text-white leading-none hover:bg-black rounded-full transition duration-100 border-1.5 border-black" href="#">Residance</a></li>
        <li class="mb-2"><a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" :class="{'bg-black text-white': $refs.tab4.textContent == tab, 'hover:bg-black hover:text-white': $refs.tab4.textContent != tab}" class="inline-block py-2.5 px-5 text-lg hover:text-white leading-none hover:bg-black rounded-full transition duration-100 border-1.5 border-black" href="#">Apartaments</a></li>
      </ul>
    </div>
    <div class="flex flex-wrap -mx-3 -mb-6">
      <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab2.textContent == tab, 'hidden': $refs.tab1.textContent != tab &amp;&amp; $refs.tab2.textContent != tab}" class="w-full lg:w-7/12 px-3 mb-6">
        <a class="relative group block h-112 sm:h-166 rounded-4xl overflow-hidden" href="#">
          <div class="absolute top-0 left-0 h-full w-full group-hover:bg-black group-hover:bg-opacity-10 transition-all duration-200"></div>
          <img class="block w-full h-full object-cover" src="asitrastudio-assets/projects/image-six-1.png" alt="">
          <div class="absolute bottom-0 left-0 w-full py-10 px-5 xs:pl-10 xs:pe-20">
            <div class="relative">
              <div class="max-w-xs md:max-w-md">
                <div class="mb-3">
                  <span class="inline-block py-2 px-3 mr-3 text-sm bg-white rounded-full">Spain, Girona</span>
                  <span class="inline-block py-2 px-3 text-sm bg-white rounded-full">2023</span>
                </div>
                <h3 class="text-3xl xs:text-4xl lg:text-6xl xl:text-7xl text-white tracking-tight">Althhorpe Street Leamigton Spa</h3>
              </div>
              <span class="absolute bottom-0 right-0 xs:mr-10 inline-block group-hover:rotate-45 transform transition duration-100">
                <svg width="33" height="33" viewBox="0 0 33 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M30 3L3 30" stroke="white" stroke-width="4.3875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M30 27.758V3H5.24196" stroke="white" stroke-width="4.3875" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
            </div>
          </div>
        </a>
      </div>
      <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab2.textContent == tab, 'hidden': $refs.tab1.textContent != tab &amp;&amp; $refs.tab2.textContent != tab}" class="w-full lg:w-5/12 px-3 mb-6">
        <img class="block w-full h-80 mb-6 rounded-4xl overflow-hidden" src="asitrastudio-assets/projects/image-six-2.png" alt="">
        <img class="block w-full h-80 rounded-4xl overflow-hidden" src="asitrastudio-assets/projects/image-six-3.png" alt="">
      </div>
      <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab3.textContent == tab, 'hidden': $refs.tab1.textContent != tab &amp;&amp; $refs.tab3.textContent != tab}" class="w-full lg:w-1/2 px-3 mb-6">
        <img class="block w-full h-80 rounded-4xl object-cover" src="asitrastudio-assets/projects/image-six-4.png" alt="">
      </div>
      <div :class="{'block': $refs.tab1.textContent == tab || $refs.tab4.textContent == tab, 'hidden': $refs.tab1.textContent != tab &amp;&amp; $refs.tab4.textContent != tab}" class="w-full lg:w-1/2 px-3 mb-6">
        <img class="block w-full h-80 rounded-4xl object-cover" src="asitrastudio-assets/projects/image-six-5.png" alt="">
      </div>
    </div>
    <div class="mt-20 text-center">
      <a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" class="group inline-flex py-4 px-6 md:px-30 font-medium text-black hover:text-white items-center justify-center border-1.5 border-black rounded-full hover:bg-black transition duration-200" href="#">
        <span class="mr-2">View all (21)</span>
        <span class="group-hover:rotate-45 transform transition duration-100">
          <svg width="10" height="11" viewBox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
      </a>
    </div>
  </div>
</section>