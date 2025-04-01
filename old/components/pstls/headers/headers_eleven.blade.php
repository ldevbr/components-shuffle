<section class="relative overflow-hidden" x-data="{ mobileNavOpen: false }"><img class="absolute top-0 right-0 w-4/12 xl:w-1/2 h-full hidden md:block object-cover" src="pstls-assets/images/headers/header-6-building.jpg" alt="" >
  <nav class="relative py-10"   data-config-="data-config-">
    <div class="container px-4 mx-auto">
      <div class="flex items-center"><a class="inline-block mr-14" href="#"  ><img src="pstls-assets/logos/pstls-logo-md.svg" alt="" width="116"></a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="inline-block lg:hidden ml-auto p-1 bg-gray-100 rounded">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.5 7C3.22386 7 3 6.77614 3 6.5C3 6.22386 3.22386 6 3.5 6H20.5C20.7761 6 21 6.22386 21 6.5C21 6.77614 20.7761 7 20.5 7H3.5ZM3.5 12C3.22386 12 3 11.7761 3 11.5C3 11.2239 3.22386 11 3.5 11H20.5C20.7761 11 21 11.2239 21 11.5C21 11.7761 20.7761 12 20.5 12H3.5ZM3 16.5C3 16.7761 3.22386 17 3.5 17H20.5C20.7761 17 21 16.7761 21 16.5C21 16.2239 20.7761 16 20.5 16H3.5C3.22386 16 3 16.2239 3 16.5Z" fill="currentColor"></path>
          </svg>
        </button>
        <div class="hidden lg:block">
          <ul class="flex">
            <li class="mr-8"><a class="inline-block font-bold hover:text-gray-900" aria-current="page" href="#" >Home</a></li>
            <li class="mr-8"><a class="inline-block font-bold hover:text-gray-900" href="#" >Products</a></li>
            <li><a class="inline-block font-bold hover:text-gray-900" href="#" >Pricing</a></li>
          </ul>
        </div>
        <div class="hidden lg:block ml-auto"><a class="inline-block mr-8 text-white font-bold hover:text-gray-900" href="#" >Log In</a><a class="inline-block px-8 py-3 text-white font-bold bg-black hover:bg-gray-900" href="#" >Sign Up</a></div>
      </div>
    </div>
  </nav>
  <div class="bg-black">
    
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4">
          <div class="bg-black py-20 xl:py-24">
            <div class="max-w-md">
              <h1 class="text-5xl lg:text-6xl text-white font-heading mb-6"><span >Created for </span> <span class="text-indigo-200" >ambitious</span> <span >businesses.</span></h1>
              <p class="text-white leading-8 mb-6" >Pstls. Kit uses attractive colors and modern typography to make you look good, no matter what business you’re in.</p><a class="inline-block w-full md:w-auto text-center px-8 py-3 text-black font-bold bg-gray-100 hover:bg-gray-200" href="#" >Details</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-3/4 max-w-xs z-50"   data-config-="data-config-">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black bg-opacity-75"></div>
    <nav class="relative flex flex-col h-full p-8 bg-white">
      <div class="flex items-center justify-between mb-12">
        <a class="items-center" href="#"  ><img src="pstls-assets/logos/pstls-logo-md.svg" alt="" width="102"></a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="inline-block focus:outline-none" type="button" aria-label="Close"><img src="pstls-assets/images/navigations/x2.svg" alt=""></button>
      </div>
      <div>
        <ul>
          <li class="py-3"><a class="inline-block font-bold hover:text-gray-900" href="#" >Home</a></li>
          <li class="py-3"><a class="inline-block font-bold hover:text-gray-900" href="#" >Products</a></li>
          <li class="py-3"><a class="inline-block font-bold hover:text-gray-900" href="#" >Resources</a></li>
          <li class="py-3"><a class="inline-block font-bold hover:text-gray-900" href="#" >Pricing</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div><a class="block py-3 text-center font-bold" href="#" >Log In</a><a class="block px-8 py-3 text-center text-white font-bold bg-black hover:bg-gray-900" href="#" >Sign Up</a></div>
      </div>
    </nav>
  </div>
</section>