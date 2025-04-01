<section class="py-20" x-data="{ tab: 1 }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <ul>
          <li class="mb-2"><a x-on:click.prevent="tab = 1" class="text-3xl font-bold font-heading" :class="{ 'text-gray-200 hover:text-gray-300': tab!=1 }" href="#">Lorem ipsum</a></li>
          <li class="mb-2"><a x-on:click.prevent="tab = 2" class="text-3xl font-bold text-gray-200 hover:text-gray-300" :class="{ 'text-gray-200 hover:text-gray-300': tab!=2 }" href="#">Dolor Sit</a></li>
          <li class="mb-2"><a x-on:click.prevent="tab = 3" class="text-3xl font-bold text-gray-200 hover:text-gray-300" :class="{ 'text-gray-200 hover:text-gray-300': tab!=3 }" href="#">Amet consectutar</a></li>
          <li><a x-on:click.prevent="tab = 4" class="text-3xl font-bold text-gray-200 hover:text-gray-300" :class="{ 'text-gray-200 hover:text-gray-300': tab!=4 }" href="#">Domor at elis</a></li>
        </ul>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="flex flex-wrap -m-4">
          <div class="w-full md:w-1/3 p-4">
            <img class="h-96 w-full object-cover rounded-lg" src="mockup-assets/images/gray-500-vertical.png" alt="">
          </div>
          <div class="w-full md:w-2/3 p-4">
            <img class="h-96 object-cover w-full rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
          </div>
          <div class="w-full md:w-2/3 p-4">
            <img class="h-96 object-cover w-full rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
          </div>
          <div class="w-full md:w-1/3 p-4">
            <img class="h-96 w-full object-cover rounded-lg" src="mockup-assets/images/gray-500-vertical.png" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>