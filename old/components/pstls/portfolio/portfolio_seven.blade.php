<section class="py-24 bg-black relative" x-data="{ category: '', showContent: false }" x-init="category = $refs.category1.textContent"><img class="absolute top-0 left-0" src="pstls-assets/images/portfolio/shadow2.png" alt=""><img class="absolute top-1/2 left-0" src="pstls-assets/images/portfolio/shadow2.png" alt=""><img class="absolute bottom-0 right-0" src="pstls-assets/images/portfolio/shadow2.png" alt="">
  <div class="container px-4 mx-auto relative z-10"><span class="text-indigo-200 font-bold uppercase" >Our works</span>
    <h1 class="text-5xl md:text-6xl font-heading mb-16 mt-2 text-white" >Discover our recent projects</h1>
    <ul class="md:flex items-center mb-24 xl:mb-32">
      <li class="flex items-center mb-6 md:mb-0 md:mr-6 xl:mr-10">
        <a x-ref="category1" x-on:click.prevent="category = $refs.category1.textContent" class="uppercase text-indigo-200 underline  hover:underline" :class="{ 'text-indigo-200 underline': category == $refs.category1.textContent, 'text-white': category != $refs.category1.textContent }" href="#" >All</a>
      </li>
      <li class="flex items-center mb-6 md:mb-0 md:mr-6 xl:mr-10">
        <a x-ref="category2" x-on:click.prevent="category = $refs.category2.textContent" class="text-white uppercase hover:underline" href="#" :class="{ 'text-indigo-200 underline': category == $refs.category2.textContent, 'text-white': category != $refs.category2.textContent }" >Art Direction</a>
      </li>
      <li class="flex items-center mb-6 md:mb-0 md:mr-6 xl:mr-10">
        <a x-ref="category3" x-on:click.prevent="category = $refs.category3.textContent" class="text-white uppercase hover:underline" href="#" :class="{ 'text-indigo-200 underline': category == $refs.category3.textContent, 'text-white': category != $refs.category3.textContent }" >Branding</a>
      </li>
      <li class="flex items-center mb-6 md:mb-0 md:mr-6 xl:mr-10">
        <a x-ref="category4" x-on:click.prevent="category = $refs.category4.textContent" class="text-white uppercase hover:underline" href="#" :class="{ 'text-indigo-200 underline': category == $refs.category4.textContent, 'text-white': category != $refs.category4.textContent }" >Video</a>
      </li>
      <li class="flex items-center mb-6 md:mb-0 md:mr-6 xl:mr-10">
        <a x-ref="category5" x-on:click.prevent="category = $refs.category5.textContent" class="text-white uppercase hover:underline" href="#" :class="{ 'text-indigo-200 underline': category == $refs.category5.textContent, 'text-white': category != $refs.category5.textContent }" >Event</a>
      </li>
      <li class="flex items-center">
        <a x-ref="category6" x-on:click.prevent="category = $refs.category6.textContent" class="text-white uppercase hover:underline" href="#" :class="{ 'text-indigo-200 underline': category == $refs.category6.textContent, 'text-white': category != $refs.category6.textContent }" >Development</a>
      </li>
    </ul>
    <div class="mb-20">
      <div class="max-w-md md:max-w-2xl lg:max-w-3xl xl:max-w-none mx-auto">
        <div class="flex flex-wrap -mx-4 mb-16">
          <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0"><img class="block w-full mb-6" src="pstls-assets/images/portfolio/portfolio-3-img.jpg" alt="" >
            <h5 class="text-lg font-heading mb-2 text-white" >Lorem Ipsum Random Name</h5>
            <p class="text-xs text-gray-300 uppercase"  >Art direction</p>
          </div>
          <div class="w-full lg:w-1/2 px-4"><img class="block w-full mb-6" src="pstls-assets/images/portfolio/portfolio-3-img-2.jpg" alt="" >
            <h5 class="text-lg font-heading mb-2 text-white" >Lorem Ipsum Random Name</h5>
            <p class="text-xs text-gray-300 uppercase"  >Art direction</p>
          </div>
        </div>
        <div class="w-full mb-16">
          <div><img class="block w-full mb-6" src="pstls-assets/images/portfolio/portfolio-3-img-3.jpg" alt="" >
            <h5 class="text-lg font-heading mb-2 text-white" >Lorem Ipsum Random Name</h5>
            <p class="text-xs text-gray-300 uppercase"  >Art direction</p>
          </div>
        </div>
        <div :class="{ 'hidden': !showContent }" class="hidden flex flex-wrap -mx-4">
          <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0"><img class="block w-full mb-6" src="pstls-assets/images/portfolio/portfolio-3-img-4.jpg" alt="" >
            <h5 class="text-lg font-heading mb-2 text-white" >Lorem Ipsum Random Name</h5>
            <p class="text-xs text-gray-300 uppercase"  >Art direction</p>
          </div>
          <div class="w-full lg:w-1/2 px-4"><img class="block w-full mb-6" src="pstls-assets/images/portfolio/portfolio-3-img-5.jpg" alt="" >
            <h5 class="text-lg font-heading mb-2 text-white" >Lorem Ipsum Random Name</h5>
            <p class="text-xs text-gray-300 uppercase"  >Art direction</p>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center"><a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block px-8 py-3 text-black font-bold bg-gray-100 hover:bg-gray-200" href="#" >Show More</a></div>
  </div>
  <div class="p-10 lg:p-20 2xl:p-40 absolute top-0 right-0 mt-80 bg-black"></div>
  <div class="p-10 lg:p-20 2xl:p-40 absolute bottom-0 right-0 mb-48 bg-black"></div>
  <div class="p-10 lg:p-20 2xl:p-40 absolute top-1/2 left-0 transform translate-y-1/2 bg-black"></div>
</section>