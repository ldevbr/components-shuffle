<section class="py-12 md:pt-20 md:pb-12" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mx-auto mb-8 text-center">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-10">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-10">
                    <span class="inline-block text-xs py-1 px-3 text-blue-700 font-semibold bg-blue-100 rounded-xl">Lorem Ipsum</span>
                    <h2 class="my-3 text-3xl md:text-4xl text-blueGray-900 font-bold font-heading">Lorem ipsum dolor sit amet consectutar domor</h2>
                    <p class="text-blueGray-400">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-10">
                    <span class="inline-block text-xs py-1 px-3 text-blue-700 font-semibold bg-blue-100 rounded-xl">Lorem Ipsum</span>
                    <h2 class="my-3 text-3xl md:text-4xl text-blueGray-900 font-bold font-heading">Vivamus auctor lacus non ligula rutrum</h2>
                    <p class="text-blueGray-400">Vivamus auctor lacus non ligula rutrum, sed consectetur libero tempor. Nullam vel tristique enim.</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-10">
                    <span class="inline-block text-xs py-1 px-3 text-blue-700 font-semibold bg-blue-100 rounded-xl">Lorem Ipsum</span>
                    <h2 class="my-3 text-3xl md:text-4xl text-blueGray-900 font-bold font-heading">Integer posuere mauris eget enim consequat</h2>
                    <p class="text-blueGray-400">Integer posuere mauris eget enim consequat, sed cursus lorem volutpat. Duis sit amet turpis auctor, blandit magna nec.</p>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-10">
                    <span class="inline-block text-xs py-1 px-3 text-blue-700 font-semibold bg-blue-100 rounded-xl">Lorem Ipsum</span>
                    <h2 class="my-3 text-3xl md:text-4xl text-blueGray-900 font-bold font-heading">Fusce dapibus sem ac leo consequat</h2>
                    <p class="text-blueGray-400">Fusce dapibus sem ac leo consequat, sed dignissim justo congue. Sed ornare quam non ipsum rhoncus.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mb-12">
      <button class="inline-block rounded-full bg-blue-600 h-2 w-2 mr-2" :class="{ 'bg-blueGray-200': activeSlide != 0, 'bg-blue-600': activeSlide == 0 }" x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0"></button>
      <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2 mr-2" :class="{ 'bg-blueGray-200': activeSlide != 1, 'bg-blue-600': activeSlide == 1 }" x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1"></button>
      <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2 mr-2" :class="{ 'bg-blueGray-200': activeSlide != 2, 'bg-blue-600': activeSlide == 2 }" x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2"></button>
      <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2" :class="{ 'bg-blueGray-200': activeSlide != 3, 'bg-blue-600': activeSlide == 3 }" x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3"></button>
    </div>
    <div class="relative max-w-6xl mx-auto">
      <img src="metis-assets/elements/macbook.png" alt="">
      <div class="absolute" style="top: 5.8%; left: 14.6%; width: 72.8%; height: 76.7%;">
        <img class="object-cover w-full h-full" src="metis-assets/placeholders/metis-dashboard-square.png" alt="">
      </div>
    </div>
  </div>
</section>