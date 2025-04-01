<section class="py-16 overflow-hidden" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4 mb-10">
      <div class="w-full xl:w-2/3 px-4 mb-8 xl:mb-0">
        <span class="text-sm font-semibold uppercase">projects</span>
        <h2 class="max-w-3xl font-heading text-3xl sm:text-4xl">Finish what you started today before you forget to do it.</h2>
      </div>
      <div class="w-full xl:w-auto ml-auto px-4 xl:text-right"><a class="inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base text-gray-900 hover:text-green-500 border border-gray-900 hover:border-green-500 rounded-sm transition duration-150" href="#">Check all posts</a></div>
    </div>
    <div class="mb-10">
        <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="inline-block px-6 py-4 mr-2 font-heading bg-green-500 text-white rounded-full transition duration-300" :class="{ 'bg-green-500 text-white': tab == $refs.tab1.textContent, 'text-gray-900 border border-gray-200 hover:bg-green-500 hover:text-white hover:border-transparent': tab != $refs.tab1.textContent }" href="#">All</a>
        <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="inline-block px-6 py-4 mr-2 font-heading text-gray-900 border border-gray-200 hover:bg-green-500 hover:text-white hover:border-transparent rounded-full transition duration-300" :class="{ 'bg-green-500 text-white': tab == $refs.tab2.textContent, 'text-gray-900 border border-gray-200 hover:bg-green-500 hover:text-white hover:border-transparent': tab != $refs.tab2.textContent }" href="#">People</a>
        <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="inline-block px-6 py-4 mr-2 font-heading text-gray-900 border border-gray-200 hover:bg-green-500 hover:text-white hover:border-transparent rounded-full transition duration-300" :class="{ 'bg-green-500 text-white': tab == $refs.tab3.textContent, 'text-gray-900 border border-gray-200 hover:bg-green-500 hover:text-white hover:border-transparent': tab != $refs.tab3.textContent }" href="#">Tech</a>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full sm:w-1/2 px-4 mb-8">
            <div class="relative flex items-end h-72 p-6 rounded overflow-hidden">
              <img class="absolute top-0 left-0 w-full h-full object-cover" src="acros-assets/images/portfolio/diagram-md.jpg" alt="">
              <div class="relative">
                <div class="mb-2"><a class="inline-block font-heading text-white hover:text-gray-100 mr-4" href="#">#people</a><a class="inline-block font-heading text-white hover:text-gray-100" href="#">#family</a></div>
                <a class="font-heading text-lg text-white hover:underline" href="#">Brand24</a>
              </div>
            </div>
          </div>
          <div class="w-full sm:w-1/2 px-4 mb-8">
            <div class="relative flex items-end h-72 p-6 rounded overflow-hidden">
              <img class="absolute top-0 left-0 w-full h-full object-cover" src="acros-assets/images/portfolio/hand-md.jpg" alt="">
              <div class="relative">
                <div class="mb-2"><a class="inline-block font-heading text-white hover:text-gray-100 mr-4" href="#">#people</a><a class="inline-block font-heading text-white hover:text-gray-100" href="#">#family</a></div>
                <a class="font-heading text-lg text-white hover:underline" href="#">Brand24</a>
              </div>
            </div>
          </div>
          <div class="w-full px-4">
            <div class="relative flex items-end h-140 p-6 rounded overflow-hidden">
              <img class="absolute top-0 left-0 w-full h-full object-cover" src="acros-assets/images/portfolio/robot-md.jpg" alt="">
              <div class="relative">
                <div class="mb-2"><a class="inline-block font-heading text-white hover:text-gray-100 mr-4" href="#">#people</a><a class="inline-block font-heading text-white hover:text-gray-100" href="#">#family</a></div>
                <a class="font-heading text-3xl text-white hover:underline" href="#">Neonic</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full px-4 mb-8">
            <div class="relative flex items-end h-140 p-6 rounded overflow-hidden">
              <img class="absolute top-0 left-0 w-full h-full object-cover" src="acros-assets/images/portfolio/work-md.jpg" alt="">
              <div class="relative">
                <div class="mb-2"><a class="inline-block font-heading text-white hover:text-gray-100 mr-4" href="#">#people</a><a class="inline-block font-heading text-white hover:text-gray-100" href="#">#family</a></div>
                <a class="font-heading text-3xl text-white hover:underline" href="#">Sheridan</a>
              </div>
            </div>
          </div>
          <div class="w-full sm:w-1/2 px-4 mb-8 sm:mb-0">
            <div class="relative flex items-end h-72 p-6 rounded overflow-hidden">
              <img class="absolute top-0 left-0 w-full h-full object-cover" src="acros-assets/images/portfolio/vr-md.jpg" alt="">
              <div class="relative">
                <div class="mb-2"><a class="inline-block font-heading text-white hover:text-gray-100 mr-4" href="#">#people</a><a class="inline-block font-heading text-white hover:text-gray-100" href="#">#family</a></div>
                <a class="font-heading text-lg text-white hover:underline" href="#">Klakier</a>
              </div>
            </div>
          </div>
          <div class="w-full sm:w-1/2 px-4">
            <div class="relative flex items-end h-72 p-6 rounded overflow-hidden">
              <img class="absolute top-0 left-0 w-full h-full object-cover" src="acros-assets/images/portfolio/hand-md.jpg" alt="">
              <div class="relative">
                <div class="mb-2"><a class="inline-block font-heading text-white hover:text-gray-100 mr-4" href="#">#people</a><a class="inline-block font-heading text-white hover:text-gray-100" href="#">#family</a></div>
                <a class="font-heading text-lg text-white hover:underline" href="#">Brand24</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>