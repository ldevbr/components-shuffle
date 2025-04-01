<section x-data="{ tab: 'biography' }" class="py-8">
  <div class="container px-4 mx-auto">
    <div class="p-6 mb-8 bg-gray-500 rounded-xl">
      <div class="relative">
        <img class="block w-full h-72 object-cover" src="trizzle-assets/images/banner-do-something.png" alt="">
        <div class="absolute bottom-0 left-0 w-full flex flex-wrap p-6 items-center justify-between">
          <div class="flex items-center w-full md:w-auto mb-5 md:mb-0">
            <img class="w-12 sm:w-16 h-12 sm:h-16 mr-2 md:mr-6 rounded-full" src="trizzle-assets/images/avatar-men-2.png" alt="">
            <div>
              <h5 class="text-xl text-blue-50 font-bold">John Doe</h5>
              <span class="text-gray-300">Front-End Developer</span>
            </div>
          </div>
          <a class="inline-block w-64 py-3 px-6 text-center text-sm leading-6 text-white font-bold bg-blue-500 hover:bg-blue-600 transition duration-200 rounded-xl" href="#">Contact</a>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-6 lg:mb-0">
        <div class="p-3 mb-6 bg-gray-500 rounded-xl">
          <ul>
            <li><a x-on:click.prevent="tab = 'biography'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Biography</a></li>
            <li><a x-on:click.prevent="tab = 'job-experience'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Job Experience</a></li>
            <li><a x-on:click.prevent="tab = 'skills'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Skills</a></li>
            <li><a x-on:click.prevent="tab = 'education'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Education</a></li>
            <li><a x-on:click.prevent="tab = 'portfolio'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Portfolio</a></li>
            <li><a x-on:click.prevent="tab = 'language'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Language</a></li>
          </ul>
        </div>
        <div class="p-3 bg-gray-500 rounded-xl">
          <ul>
            <li><a x-on:click.prevent="tab = 'contact'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Contact</a></li>
            <li><a x-on:click.prevent="tab = 'interest'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Interest</a></li>
            <li><a x-on:click.prevent="tab = 'recommendation'" class="block py-2 px-3 text-sm leading-6 text-gray-300 hover:text-white font-medium hover:bg-blue-500 rounded-lg transition duration-100" href="#">Recommendation</a></li>
          </ul>
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div x-show="tab == 'biography'" class="p-8 bg-gray-500 rounded-xl">
          <div class="pb-6 mb-8 border-b border-gray-400">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Biography</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
          <div class="pb-8 mb-8 border-b border-gray-400">
            <div class="flex flex-wrap items-center justify-between -mb-4">
              <h3 class="text-lg font-semibold text-gray-100 mb-4">Tech stack</h3>
              <div class="mb-4">
                <div class="inline-flex mr-4 items-center justify-center p-1 h-12 w-12 bg-gray-600 rounded-lg">
                  <img src="trizzle-assets/logos/html5-logo.svg" alt="">
                </div>
                <div class="inline-flex mr-4 items-center justify-center p-1 h-12 w-12 bg-gray-600 rounded-lg">
                  <img src="trizzle-assets/logos/css3-logo.svg" alt="">
                </div>
                <div class="inline-flex items-center justify-center p-1 h-12 w-12 bg-gray-600 rounded-lg">
                  <img src="trizzle-assets/logos/javascript-logo.svg" alt="">
                </div>
              </div>
            </div>
          </div>
          <div>
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Career Preference</h3>
            <div class="-mb-3">
              <span class="inline-block py-2 px-4 mb-3 mr-3 text-gray-300 leading-6 bg-gray-600 rounded-full">Wordpress Developer</span>
              <span class="inline-block py-2 px-4 mb-3 mr-3 text-gray-300 leading-6 bg-gray-600 rounded-full">CSS Developer</span>
              <span class="inline-block py-2 px-4 mb-3 text-gray-300 leading-6 bg-gray-600 rounded-full">IT Support Tracking</span>
            </div>
          </div>
        </div>
        <div x-show="tab == 'job-experience'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Job Experience</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'skills'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Skills</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'education'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Education</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'portfolio'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Portfolio</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'language'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Language</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'contact'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Contact</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'interest'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Interest</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
        <div x-show="tab == 'recommendation'" class="visibility-item p-8 bg-gray-500 rounded-xl">
          <div class="pb-6">
            <h3 class="text-lg font-semibold text-gray-100 mb-6">Recommendation</h3>
            <p class="leading-normal text-gray-300 font-medium mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla mauris nisl, lacinia ut mauris semper, posuere fermentum nisl. Vestibulum sem orci, aliquet cursus sollicitudin sed, mattis id dolor. Sed et dictum mauris. Integer vel viverra purus. Morbi pulvinar convallis quam sed feugiat.</p>
            <p class="leading-normal text-gray-300 font-medium">Ut sit amet arcu eget massa facilisis mollis. Nullam malesuada feugiat velit sit amet porta. Cras lacinia sem ut ipsum tincidunt pharetra. Donec fermentum auctor felis nec hendrerit. Vivamus condimentum commodo tellus. Proin egestas fermentum sem, in accumsan neque bibendum et.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>