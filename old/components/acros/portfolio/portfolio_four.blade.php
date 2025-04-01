<section class="py-16" x-data="{ tab: '', showContent: false }" x-init="tab = $refs.tab1.textContent">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4 mb-16">
      <div class="w-full xl:w-2/3 px-4 mb-8 xl:mb-0">
        <span class="text-sm font-semibold uppercase">projects</span>
        <h2 class="max-w-2xl font-heading text-3xl sm:text-4xl">Finish what you started today before you forget to do it.</h2>
      </div>
      <div class="w-full xl:w-auto ml-auto px-4 xl:text-right"><a x-on:click.prevent="showContent = true" class="inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base text-gray-900 hover:text-green-500 border border-gray-900 hover:border-green-500 rounded-sm transition duration-150" href="#">Check all posts</a></div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4">
        <ul>
          <li class="flex items-center mb-4">
            <div class="w-2 py-px bg-green-500 mr-4" :class="{ 'block': tab == $refs.tab1.textContent , 'hidden': tab != $refs.tab1.textContent }"></div>
            <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="font-heading text-lg font-medium" :class="{ 'text-green-500': tab == $refs.tab1.textContent }" href="#">Sheridan</a>
          </li>
          <li class="flex items-center mb-4">
            <div class="w-2 py-px bg-green-500 mr-4 hidden" :class="{ 'block': tab == $refs.tab2.textContent, 'hidden': tab != $refs.tab2.textContent }"></div>
            <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="font-heading text-lg font-medium" :class="{ 'text-green-500': tab == $refs.tab2.textContent }" href="#">Neonic</a>
        </li>
          <li class="flex items-center mb-4">
            <div class="w-2 py-px bg-green-500 mr-4 hidden" :class="{ 'block': tab == $refs.tab3.textContent, 'hidden': tab != $refs.tab3.textContent }"></div>
            <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="font-heading text-lg font-medium" :class="{ 'text-green-500': tab == $refs.tab3.textContent }" href="#">Torf</a>
        </li>
          <li class="flex items-center mb-4">
            <div class="w-2 py-px bg-green-500 mr-4 hidden" :class="{ 'block': tab == $refs.tab4.textContent, 'hidden': tab != $refs.tab4.textContent }"></div>
            <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" class="font-heading text-lg font-medium" :class="{ 'text-green-500': tab == $refs.tab4.textContent }" href="#">Klakier</a>
        </li>
        </ul>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="relative h-88 px-6 sm:pl-10 py-16 mb-8">
          <img class="absolute top-0 left-0 w-full h-full object-cover rounded" src="acros-assets/images/portfolio/diagram-2-wide.jpg" alt="">
          <div class="relative max-w-xs">
            <div class="mb-2"><a class="inline-block font-heading hover:text-gray-800 mr-4" href="#">#people</a><a class="inline-block font-heading hover:text-gray-800" href="#">#family</a></div>
            <h3 class="font-heading text-3xl mb-4">Sheridan</h3>
            <p class="leading-7 mb-6">The best way to archive better skills is by challenging yourself with exciting projects.</p>
            <a class="group inline-flex items-center font-heading font-medium" href="#">
              <span class="mr-4">Check project</span>
              <div class="flex items-center justify-center w-10 h-10 rounded-full bg-green-500 group-hover:bg-green-600">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.5 6H9.5M9.5 6L6.5 3M9.5 6L6.5 9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </a>
          </div>
        </div>
        <div class="relative h-88 px-6 sm:pl-10 py-16 mb-8">
          <img class="absolute top-0 left-0 w-full h-full object-cover rounded" src="acros-assets/images/portfolio/robot-wide.jpg" alt="">
          <div class="relative max-w-xs">
            <div class="mb-2"><a class="inline-block font-heading hover:text-gray-800 mr-4" href="#">#people</a><a class="inline-block font-heading hover:text-gray-800" href="#">#family</a></div>
            <h3 class="font-heading text-3xl mb-4">Neonic</h3>
            <p class="leading-7 mb-6">The best way to archive better skills is by challenging yourself with exciting projects.</p>
            <a class="group inline-flex items-center font-heading font-medium" href="#">
              <span class="mr-4">Check project</span>
              <div class="flex items-center justify-center w-10 h-10 rounded-full bg-green-500 group-hover:bg-green-600">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.5 6H9.5M9.5 6L6.5 3M9.5 6L6.5 9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </a>
          </div>
        </div>
        <div class="relative h-88 px-6 sm:pl-10 py-16 mb-8">
          <img class="absolute top-0 left-0 w-full h-full object-cover rounded" src="acros-assets/images/portfolio/diagram-2-wide.jpg" alt="">
          <div class="relative max-w-xs">
            <div class="mb-2"><a class="inline-block font-heading hover:text-gray-800 mr-4" href="#">#people</a><a class="inline-block font-heading hover:text-gray-800" href="#">#family</a></div>
            <h3 class="font-heading text-3xl mb-4">Sheridan</h3>
            <p class="leading-7 mb-6">The best way to archive better skills is by challenging yourself with exciting projects.</p>
            <a class="group inline-flex items-center font-heading font-medium" href="#">
              <span class="mr-4">Check project</span>
              <div class="flex items-center justify-center w-10 h-10 rounded-full bg-green-500 group-hover:bg-green-600">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.5 6H9.5M9.5 6L6.5 3M9.5 6L6.5 9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </a>
          </div>
        </div>
        <div :class="{ 'hidden': !showContent }" class="hidden relative h-88 px-6 sm:pl-10 py-16">
          <img class="absolute top-0 left-0 w-full h-full object-cover rounded" src="acros-assets/images/portfolio/diagram-2-wide.jpg" alt="">
          <div class="relative max-w-xs">
            <div class="mb-2"><a class="inline-block font-heading hover:text-gray-800 mr-4" href="#">#people</a><a class="inline-block font-heading hover:text-gray-800" href="#">#family</a></div>
            <h3 class="font-heading text-3xl mb-4">Sheridan</h3>
            <p class="leading-7 mb-6">The best way to archive better skills is by challenging yourself with exciting projects.</p>
            <a class="group inline-flex items-center font-heading font-medium" href="#">
              <span class="mr-4">Check project</span>
              <div class="flex items-center justify-center w-10 h-10 rounded-full bg-green-500 group-hover:bg-green-600">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.5 6H9.5M9.5 6L6.5 3M9.5 6L6.5 9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>