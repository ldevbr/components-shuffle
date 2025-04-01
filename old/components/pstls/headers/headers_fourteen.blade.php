<section class="relative overflow-hidden bg-black" x-data="{ mobileNavOpen: false, slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="absolute top-0 left-0 hidden xl:block h-full bg-yellow-100 max-w-md xl:max-w-lg w-full" style="background-image: url('pstls-assets/images/headers/shadows-color.png'); background-repeat: no-repeat; background-size: cover;" ></div>
  <div class="relative flex">
    <div class="mx-auto w-full xl:w-11/12 pb-24">
      <nav class="py-10"   data-config-="data-config-">
        <div class="container px-4 mx-auto">
          <div class="flex items-center justify-between relative"><a class="inline-block" href="#"  ><img src="pstls-assets/logos/pstls-logo.svg" alt="" width="116"></a>
            <button x-on:click="mobileNavOpen = !mobileNavOpen" class="lg:hidden text-white">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.5 7C3.22386 7 3 6.77614 3 6.5C3 6.22386 3.22386 6 3.5 6H20.5C20.7761 6 21 6.22386 21 6.5C21 6.77614 20.7761 7 20.5 7H3.5ZM3.5 12C3.22386 12 3 11.7761 3 11.5C3 11.2239 3.22386 11 3.5 11H20.5C20.7761 11 21 11.2239 21 11.5C21 11.7761 20.7761 12 20.5 12H3.5ZM3 16.5C3 16.7761 3.22386 17 3.5 17H20.5C20.7761 17 21 16.7761 21 16.5C21 16.2239 20.7761 16 20.5 16H3.5C3.22386 16 3 16.2239 3 16.5Z" fill="currentColor"></path>
              </svg>
            </button>
            <div class="hidden lg:block absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
              <ul class="inline-flex">
                <li class="mr-8"><a class="inline-block font-bold text-white" aria-current="page" href="#" >Home</a></li>
                <li class="mr-8"><a class="inline-block font-bold text-white  hover:text-gray-200" href="#" >Products</a></li>
                <li class="mr-8"><a class="inline-block font-bold text-white  hover:text-gray-200" href="#" >Resources</a></li>
                <li><a class="inline-block font-bold text-white  hover:text-gray-200" href="#" >Pricing</a></li>
              </ul>
            </div>
            <div class="hidden lg:block ml-auto"><a class="inline-block mr-8 font-bold text-white  hover:text-gray-200" href="#" >Log In</a><a class="inline-block px-8 py-3 text-black font-bold bg-gray-100 hover:bg-gray-200" href="#" >Sign Up</a></div>
          </div>
        </div>
      </nav>
      <div class="relative container px-4 mx-auto">
        <div class="flex flex-wrap lg:justify-between">
          <div class="relative hidden lg:flex items-center top-0 left-0 -ml-24 pr-32 w-full lg:w-auto">
            <div class="absolute flex" style="transform: rotate(-90deg);"><a class="mr-14 text-xs font-bold text-black hover:text-gray-900" href="#" >Facebook</a><a class="mr-14 text-xs font-bold text-black hover:text-gray-900" href="#" >Twitter</a><a class="text-xs font-bold text-black hover:text-gray-900" href="#" >Instagram</a></div>
          </div>
          <div class="w-full lg:w-5/12 md:flex lg:hidden items-center mb-8">
            <ul class="max-w-lg mx-auto text-center flex justify-center md:justify-between">
              <li class="mr-6"><a class="text-xs text-black font-bold text-white  hover:text-gray-200" href="#" >Twitter</a></li>
              <li class="mr-6"><a class="text-xs text-black font-bold text-white  hover:text-gray-200" href="#" >Facebook</a></li>
              <li><a class="text-xs text-black font-bold text-white  hover:text-gray-200" href="#" >Instagram</a></li>
            </ul>
          </div>
          <div class="w-full lg:w-5/12 mb-6">
            <div class="flex flex-col items-center">
              
              <div class="mb-9"><img src="pstls-assets/images/headers/header-1-woman.jpg" alt="" ></div>
              <ul class="flex justify-center items-center">
                <li class="mr-3"><button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block w-2 h-2 bg-indigo-200 rounded-full" :class="{ 'bg-indigo-200': activeSlide == 0, 'bg-gray-100': activeSlide != 0 }"></button></li>
                <li class="mr-3"><button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block w-2 h-2 bg-gray-100 rounded-full" :class="{ 'bg-indigo-200': activeSlide == 1, 'bg-gray-100': activeSlide != 1 }"></button></li>
                <li class="mr-3"><button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block w-2 h-2 bg-gray-100 rounded-full" :class="{ 'bg-indigo-200': activeSlide == 2, 'bg-gray-100': activeSlide != 2 }"></button></li>
                <li><button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="inline-block w-2 h-2 bg-gray-100 rounded-full" :class="{ 'bg-indigo-200': activeSlide == 3, 'bg-gray-100': activeSlide != 3 }"></button></li>
              </ul>
            </div>
          </div>
          <div class="w-full lg:w-5/12 flex items-center">
            <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                    <div class="max-w-lg mx-auto">
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-white"><span >Created for</span> <span class="text-indigo-200" >ambitious</span> <span >businesses.</span></h1>
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-white" >Pstls. Kit uses attractive colors and modern typography to make you look good, no matter what business you’re in.</p>
                      <div class="ml-auto"><a class="inline-block w-full md:w-auto text-center px-8 py-3 font-bold bg-white hover:bg-gray-200 transition duration-200" href="#" >Details</a></div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                    <div class="max-w-lg mx-auto">
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-white"><span >Revolutionize</span> <span class="text-indigo-200" >Your Presence</span> <span >with AuraPlus.</span></h1>
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-white" >AuraPlus combines contemporary design elements with captivating visuals, ensuring your brand leaves a lasting impression, regardless of your industry.</p>
                      <div class="ml-auto"><a class="inline-block w-full md:w-auto text-center px-8 py-3 font-bold bg-white hover:bg-gray-200 transition duration-200" href="#" >Details</a></div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                    <div class="max-w-lg mx-auto">
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-white"><span >Elevate Your</span> <span class="text-indigo-200" >Brand Aesthetic</span> <span >with ChromaPro.</span></h1>
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-white" >ChromaPro's sleek design and vibrant color palette elevate your brand's image, ensuring you stand out in any industry.</p>
                      <div class="ml-auto"><a class="inline-block w-full md:w-auto text-center px-8 py-3 font-bold bg-white hover:bg-gray-200 transition duration-200" href="#" >Details</a></div>
                    </div>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                    <div class="max-w-lg mx-auto">
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-white"><span >Empower</span> <span class="text-indigo-200" >Your Business</span> <span >with PrismTech.</span></h1>
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-white" >PrismTech's dynamic design and bold typography empower your brand to command attention and project professionalism across all sectors.</p>
                      <div class="ml-auto"><a class="inline-block w-full md:w-auto text-center px-8 py-3 font-bold bg-white hover:bg-gray-200 transition duration-200" href="#" >Details</a></div>
                    </div>
                </div>
            </div>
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