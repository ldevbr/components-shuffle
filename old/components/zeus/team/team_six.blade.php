<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }" class="relative py-20">
  <img class="hidden lg:block absolute top-0 left-0 mt-20" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="hidden lg:block absolute top-0 right-0 mt-52" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-20 text-center">
      <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
      <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
      <p class="text-xl text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
    </div>
    <div class="flex items-center justify-around">
      <div class="hidden md:block px-4">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-14 h-14 rounded-full border hover:bg-gray-50">
          <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.30024 6.25131L18.2502 6.25131" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30029 1.25031L1.36329 6.25131L9.30029 11.2523L9.30029 1.25031Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
      <div class="overflow-x-hidden pt-10">
          <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="mb-8 flex transition-transform duration-500 ease-in-out -m-5">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                <div class="relative">
                  <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 border rounded-lg text-center">
                    <div class="absolute inset-0 -mt-10">
                      <img class="w-20 h-20 mx-auto rounded-full mb-6 object-cover" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    </div>
                    <h3 class="mb-2 text-2xl font-semibold font-heading">Robert Bailey</h3>
                    <p class="mb-6 text-gray-500">CEO &amp; Founder</p>
                    <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                <div class="relative">
                  <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 border rounded-lg text-center">
                    <div class="absolute inset-0 -mt-10">
                      <img class="w-20 h-20 mx-auto rounded-full mb-6 object-cover" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    </div>
                    <h3 class="mb-2 text-2xl font-semibold font-heading">Sarah Chang</h3>
                    <p class="mb-6 text-gray-500">Managing Director, Founder</p>
                    <p class="text-gray-500">Proin eget tortor risus. Cras ultricies ligula sed magna dictum porta. Nulla porttitor accumsan tincidunt.</p>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                <div class="relative">
                  <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 border rounded-lg text-center">
                    <div class="absolute inset-0 -mt-10">
                      <img class="w-20 h-20 mx-auto rounded-full mb-6 object-cover" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    </div>
                    <h3 class="mb-2 text-2xl font-semibold font-heading">Daniel Williams</h3>
                    <p class="mb-6 text-gray-500">Chief Innovation Officer, Co-Founder</p>
                    <p class="text-gray-500">Sed porttitor lectus nibh. Nulla quis lorem ut libero malesuada feugiat. Donec sollicitudin molestie malesuada.</p>
                  </div>
                </div>
            </div>
            <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                <div class="relative">
                  <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 border rounded-lg text-center">
                    <div class="absolute inset-0 -mt-10">
                      <img class="w-20 h-20 mx-auto rounded-full mb-6 object-cover" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    </div>
                    <h3 class="mb-2 text-2xl font-semibold font-heading">Kevin Patel</h3>
                    <p class="mb-6 text-gray-500">Chief Technology Evangelist, Co-Founder</p>
                    <p class="text-gray-500">Nulla quis lorem ut libero malesuada feugiat. Donec sollicitudin molestie malesuada. Curabitur aliquet quam id dui posuere blandit.</p>
                  </div>
                </div>
            </div>
            <div x-ref="slide5" class="flex-shrink-0 w-full p-5">
                <div class="relative">
                  <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 border rounded-lg text-center">
                    <div class="absolute inset-0 -mt-10">
                      <img class="w-20 h-20 mx-auto rounded-full mb-6 object-cover" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    </div>
                    <h3 class="mb-2 text-2xl font-semibold font-heading">Jessica Roberts</h3>
                    <p class="mb-6 text-gray-500">Chief Strategy Officer, Founder</p>
                    <p class="text-gray-500">Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Sed porttitor lectus nibh.</p>
                  </div>
                </div>
            </div>
          </div>
      </div>
      <div class="hidden md:block px-4">
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-14 h-14 rounded-full border hover:bg-gray-100">
          <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.69976 6.74869L0.749756 6.74869" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69971 11.7497L17.6367 6.74869L9.69971 1.74769V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="hidden md:block w-full text-center">
      <button class="w-2 h-2 mr-6 bg-blue-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 0, 'bg-gray-200': activeSlide != 0  }" x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0"></button>
      <button class="w-2 h-2 mr-6 bg-gray-200 rounded-full" :class="{ 'bg-blue-500': activeSlide == 1, 'bg-gray-200': activeSlide != 1  }" x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1"></button>
      <button class="w-2 h-2 mr-6 bg-gray-200 rounded-full" :class="{ 'bg-blue-500': activeSlide == 2, 'bg-gray-200': activeSlide != 2  }" x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2"></button>
      <button class="w-2 h-2 mr-6 bg-gray-200 rounded-full" :class="{ 'bg-blue-500': activeSlide == 3, 'bg-gray-200': activeSlide != 3  }" x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3"></button>
      <button class="w-2 h-2 bg-gray-200 rounded-full" :class="{ 'bg-blue-500': activeSlide == 4, 'bg-gray-200': activeSlide != 4  }" x-on:click="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4"></button>
    </div>
    <div class="md:hidden w-full text-center">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-12 h-12 rounded-full border hover:bg-gray-50">
        <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.30024 6.25131L18.2502 6.25131" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30029 1.25031L1.36329 6.25131L9.30029 11.2523L9.30029 1.25031Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-12 h-12 p-2 rounded-full border hover:bg-gray-50">
        <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.69976 6.74869L0.749756 6.74869" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69971 11.7497L17.6367 6.74869L9.69971 1.74769V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
    </div>
  </div>
</section>