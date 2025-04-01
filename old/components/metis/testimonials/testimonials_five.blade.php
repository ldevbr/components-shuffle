<section class="py-20 xl:bg-contain bg-top bg-no-repeat" style="background-image: url('metis-assets/backgrounds/intersect.svg');" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="max-w-7xl px-4 mx-auto">
    <div class="max-w-lg mx-auto mb-12 text-center">
      <img class="mx-auto" src="metis-assets/icons/quote.svg" alt="">
      <h2 class="my-2 text-3xl md:text-4xl font-bold font-heading">Lorem ipsum dolor sit amet consectutar domor</h2>
      <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
    </div>
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-10">
            <div x-ref="slide1" class="flex-shrink-0 w-full md:w-1/3 p-10">
              <div class="p-8 mb-6 bg-white shadow rounded md:opacity-25 hover:opacity-100 transition duration-200">
                <img src="metis-assets/icons/quote.svg" alt="">
                <p class="my-4 leading-loose text-blueGray-400">In et sagittis risus, sed molestie sapien. Suspendisse potenti. Sed pharetra, leo quis dignissim tristique, arcu arcu varius libero, ut vestibulum sapien odio facilisis nunc.</p>
                <div class="flex items-center">
                  <img class="h-16 w-16 rounded-full object-cover" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
                  <div class="pl-4">
                    <p class="text-xl">Julie Brown</p>
                    <p class="text-blue-600">Head of Development</p>
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full md:w-1/3 p-10">
              <div class="p-8 mb-6 bg-white shadow rounded hover:opacity-100 transition duration-200" :class="{ 'opacity-25': activeSlide === 1 }">
                <img src="metis-assets/icons/quote.svg" alt="">
                <p class="my-4 leading-loose text-blueGray-400">In et sagittis risus, sed molestie sapien. Suspendisse potenti. Sed pharetra, leo quis dignissim tristique, arcu arcu varius libero, ut vestibulum sapien odio facilisis nunc.</p>
                <div class="flex items-center">
                  <img class="h-16 w-16 rounded-full object-cover" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
                  <div class="pl-4">
                    <p class="text-xl">Julie Brown</p>
                    <p class="text-blue-600">Head of Development</p>
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full md:w-1/3 p-10">
              <div class="p-8 mb-6 bg-white shadow rounded opacity-25 hover:opacity-100 transition duration-200" :class="{ 'opacity-25': activeSlide !== 1 }">
                <img src="metis-assets/icons/quote.svg" alt="">
                <p class="my-4 leading-loose text-blueGray-400">In et sagittis risus, sed molestie sapien. Suspendisse potenti. Sed pharetra, leo quis dignissim tristique, arcu arcu varius libero, ut vestibulum sapien odio facilisis nunc.</p>
                <div class="flex items-center">
                  <img class="h-16 w-16 rounded-full object-cover" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
                  <div class="pl-4">
                    <p class="text-xl">Julie Brown</p>
                    <p class="text-blue-600">Head of Development</p>
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide4" class="flex-shrink-0 w-full md:w-1/3 p-10">
              <div class="p-8 mb-6 bg-white shadow rounded opacity-25 hover:opacity-100 transition duration-200" :class="{ 'opacity-25': activeSlide !== 2 }">
                <img src="metis-assets/icons/quote.svg" alt="">
                <p class="my-4 leading-loose text-blueGray-400">In et sagittis risus, sed molestie sapien. Suspendisse potenti. Sed pharetra, leo quis dignissim tristique, arcu arcu varius libero, ut vestibulum sapien odio facilisis nunc.</p>
                <div class="flex items-center">
                  <img class="h-16 w-16 rounded-full object-cover" src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
                  <div class="pl-4">
                    <p class="text-xl">Julie Brown</p>
                    <p class="text-blue-600">Head of Development</p>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center space-x-2">
      <button class="h-2 w-2 bg-blue-500 rounded-full" :class="{ 'bg-blueGray-300': activeSlide!=0, 'bg-blue-500': activeSlide==0 }" x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0"></button>
      <button class="h-2 w-2 bg-blueGray-300 rounded-full" :class="{ 'bg-blueGray-300': activeSlide!=1, 'bg-blue-500': activeSlide==1 }" x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1"></button>
      <button class="h-2 w-2 bg-blueGray-300 rounded-full" :class="{ 'bg-blueGray-300': activeSlide!=2, 'bg-blue-500': activeSlide==2 }" x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2"></button>
      <button class="md:hidden h-2 w-2 bg-blueGray-300 rounded-full" :class="{ 'bg-blueGray-300': activeSlide!=3, 'bg-blue-500': activeSlide==3 }" x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3"></button>
    </div>
  </div>
</section>