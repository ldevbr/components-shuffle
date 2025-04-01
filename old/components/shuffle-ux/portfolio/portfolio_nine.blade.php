<section class="py-20" x-data="{ tab: 1 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mb-8 mx-auto text-center">
      <span class="text-sm uppercase text-gray-200">Lorem Ipsum</span>
      <h2 class="mt-2 text-4xl lg:text-5xl font-bold font-heading">Lorem ispum dolor sit amet consectutar</h2>
    </div>
    <div class="mb-8 lg:mb-16 text-center">
      <button x-on:click="tab = 1" class="text-lg mr-6 border-b-4 border-gray-500 pb-3" :class="{ 'border-gray-500': tab == 1, 'text-gray-500 border-transparent': tab != 1 }">Active tab</button>
      <button x-on:click="tab = 2" class="text-lg mr-6 border-b-4 border-transparent pb-3" :class="{ 'border-gray-500': tab == 2, 'text-gray-500 border-transparent': tab != 2 }">Normal tab</button>
      <button x-on:click="tab = 3" class="text-lg mr-6 border-b-4 border-transparent pb-3" :class="{ 'border-gray-500': tab == 3, 'text-gray-500 border-transparent': tab != 3 }">Normal tab</button>
      <button x-on:click="tab = 4" class="text-lg mr-6 border-b-4 border-transparent pb-3" :class="{ 'border-gray-500': tab == 4, 'text-gray-500 border-transparent': tab != 4 }">Normal tab</button>
    </div>
    <div class="flex flex-wrap -mx-2">
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen">
        <div class="w-1/2 h-64 lg:h-1/3 p-2">
          <img class="w-full h-full object-cover rounded-lg" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
        <div class="w-1/2 h-64 lg:h-1/3 p-2">
          <img class="w-full h-full object-cover rounded-lg" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
        <div class="w-full h-96 md:h-64 lg:h-2/3 p-2">
          <img class="w-full h-full object-cover rounded-lg" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
      </div>
      <div class="flex flex-wrap w-full md:w-1/2 lg:h-screen">
        <div class="w-full h-96 md:h-64 lg:h-2/3 p-2">
          <img class="w-full h-full object-cover rounded-lg" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
        <div class="w-1/2 h-64 lg:h-1/3 p-2">
          <img class="w-full h-full object-cover rounded-lg" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
        <div class="w-1/2 h-64 lg:h-1/3 p-2">
          <img class="w-full h-full object-cover rounded-lg" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section>