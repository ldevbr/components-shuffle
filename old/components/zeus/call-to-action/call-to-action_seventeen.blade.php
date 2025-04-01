<section class="relative" x-data="{ activeTab: 1 }" x-init="activeTab = $refs.tab1.textContent">
  <div class="container px-4 mx-auto">
    <div class="relative container py-10 lg:py-20 mx-auto">
      <div class="relative p-6 lg:p-16 bg-blue-50 rounded-xl">
        <div class="hidden lg:block absolute bottom-0 right-0">
          <img class="w-full h-full ml-auto" src="zeus-assets/images/backgrounds/yellow-light.svg" alt="">
        </div>
        <div class="relative flex flex-wrap items-center -mx-4">
          <div class="relative w-full lg:w-1/2 px-4">
            <ul class="flex flex-wrap mb-6 lg:mb-10">
              <li class="w-1/2 md:w-auto"><a x-ref="tab1" class="inline-block px-8 py-4 text-sm font-semibold bg-white rounded shadow" :class="{'bg-white shadow': $refs.tab1.textContent == activeTab, 'text-gray-500': $refs.tab1.textContent != activeTab }" x-on:click.prevent="activeTab = $refs.tab1.textContent" href="#">Item #1</a></li>
              <li class="w-1/2 md:w-auto"><a x-ref="tab2" class="inline-block px-8 py-4 text-sm font-semibold text-gray-500 rounded" :class="{'bg-white shadow': $refs.tab2.textContent == activeTab, 'text-gray-500': $refs.tab2.textContent != activeTab }" x-on:click.prevent="activeTab = $refs.tab2.textContent" href="#">Item #2</a></li>
              <li class="w-1/2 md:w-auto"><a x-ref="tab3" class="inline-block px-8 py-4 text-sm font-semibold text-gray-500 rounded" :class="{'bg-white shadow': $refs.tab3.textContent == activeTab, 'text-gray-500': $refs.tab3.textContent != activeTab }" x-on:click.prevent="activeTab = $refs.tab3.textContent" href="#">Item #3</a></li>
              <li class="w-1/2 md:w-auto"><a x-ref="tab4" class="inline-block px-8 py-4 text-sm font-semibold text-gray-500 rounded" :class="{'bg-white shadow': $refs.tab4.textContent == activeTab, 'text-gray-500': $refs.tab4.textContent != activeTab }" x-on:click.prevent="activeTab = $refs.tab4.textContent" href="#">Item #4</a></li>
            </ul>
            <div class="max-w-md">
              <h2 class="mb-4 lg:mb-10 text-4xl font-semibold font-heading">Expand your brand with this excellent extension tool.</h2>
              <p class="mb-6 lg:mb-10 text-gray-500 leading-loose">A short message that will bring your customers into the world of your imagination. And will allow them to become more familiar with your brand.</p>
              <a class="inline-block px-12 py-4 mb-10 lg:mb-0 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded transition duration-200" href="#">Try Demo</a>
            </div>
          </div>
          <div class="relative w-full lg:w-1/2 px-4">
            <img class="rounded-xl" src="zeus-assets/images/group-posts.png" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>