<section class="overflow-hidden" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="bg-purple-900">
    <div class="container px-4 mx-auto">
      <h1 class="text-white text-4xl lg:text-5xl font-bold font-heading text-center mb-6 pt-16">Latest articles and releases</h1>
      <p class="text-purple-200 text-center mb-20">Discover the latest news, tips and user stories insights from Solstice.</p>
      <div class="flex justify-center flex-wrap gap-2 mb-16">
        <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" :class="{ 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab == $refs.tab1.textContent, 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab != $refs.tab1.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-5 rounded-full bg-white border border-gray-200 text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">All Articles</a>
        <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" :class="{ 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab == $refs.tab2.textContent, 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab != $refs.tab2.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-4 rounded-full bg-purple-900 border border-purple-700 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white text-sm font-semibold transition duration-200" href="#">Getting Started</a>
        <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" :class="{ 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab == $refs.tab3.textContent, 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab != $refs.tab3.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-4 rounded-full bg-purple-900 border border-purple-700 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white text-sm font-semibold transition duration-200" href="#">Learning Resources</a>
        <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" :class="{ 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab == $refs.tab4.textContent, 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab != $refs.tab4.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-4 rounded-full bg-purple-900 border border-purple-700 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white text-sm font-semibold transition duration-200" href="#">Stories</a>
      </div>
      <div class="flex flex-wrap mb-8 pb-8 border-b border-purple-700 -mx-4">
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="hover:bg-white border border-transparent hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3 group">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#FFF2D6"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#FFF2D6"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture1.png" alt="">
              </div>
              <div class="py-6">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                  <p class="text-purple-200 text-sm group-hover:text-gray-600">8 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B46995"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-white text-xs font-medium text-gray-700 border border-gray-100">Tips</div>
                </div>
                <h2 class="text-white group-hover: text-xl font-bold font-heading mb-3 max-w-xs">Make Your Phone Your Best Study Tool</h2>
                <p class="text-purple-200 text-sm group-hover:text-gray-600">How do we make our phone best study tool? Read on to find out more.</p>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="hover:bg-white border border-transparent hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3 group">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#881C5B"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#881C5B"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture2.png" alt="">
              </div>
              <div class="py-6">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                  <p class="text-purple-200 text-sm group-hover:text-gray-600">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B46995"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-white text-xs font-medium text-gray-700 border border-gray-100">Wellbeing</div>
                </div>
                <h2 class="text-white group-hover: text-xl font-bold font-heading mb-3 max-w-xs">How to Maintain Good Wellbeing While Studying</h2>
                <p class="text-purple-200 text-sm group-hover:text-gray-600">Here are some tips on how to maintain good wellbeing while studying.</p>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="hover:bg-white border border-transparent hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3 group">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#FF7100"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#FF7100"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture3.png" alt="">
              </div>
              <div class="py-6">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                  <p class="text-purple-200 text-sm group-hover:text-gray-600">8 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B46995"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-white text-xs font-medium text-gray-700 border border-gray-100">Productivity</div>
                </div>
                <h2 class="text-white group-hover: text-xl font-bold font-heading mb-3 max-w-xs">Atomic Habits: Tiny Changes, Remarkable Results</h2>
                <p class="text-purple-200 text-sm group-hover:text-gray-600">Are you looking for remarkable results in your productivity? Then reading James Clear’s Atomi...</p>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="hover:bg-white border border-transparent hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3 group">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10 text-white text-opacity-20">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10 text-white text-opacity-20">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="153" height="155" viewBox="0 0 153 155" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-purple-700 w-full h-full rounded-2xl">
                  <div class="flex items-center justify-center gap-4 h-full">
                    <img src="solstice-assets/images/logos/solstice-logo-light.svg" alt="">
                    <span class="font-medium text-white text-opacity-50">+</span>
                    <img src="solstice-assets/images/logos/zoom-logo.png" alt="">
                  </div>
                </div>
              </div>
              <div class="py-6">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                  <p class="text-purple-200 text-sm group-hover:text-gray-600">20 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B46995"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-white text-xs font-medium text-gray-700 border border-gray-100">Integration</div>
                </div>
                <h2 class="text-white group-hover: text-xl font-bold font-heading mb-3 max-w-xs">Zoom Integration</h2>
                <p class="text-purple-200 text-sm group-hover:text-gray-600">We’ve shipped a new Zoom integration that allows you to easily host video meeting to learn or work together in Zoom</p>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="hover:bg-white border border-transparent hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3 group">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10 text-white text-opacity-20">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10 text-white text-opacity-20">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="153" height="155" viewBox="0 0 153 155" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black w-full h-full rounded-2xl">
                  <div class="flex items-center justify-center gap-4 h-full">
                    <img src="solstice-assets/images/logos/solstice-logo-light.svg" alt="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                      <g clip-path="url(#clip0_185_6392)">
                        <path d="M12 4L4 12" stroke="#5A5A5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M4 4L12 12" stroke="#5A5A5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </g>
                      <defs><clipPath id="clip0_185_6392"><rect width="16" height="16" fill="white"></rect></clipPath></defs>
                    </svg>
                    <img src="solstice-assets/images/logos/udemy-logo.png" alt="">
                  </div>
                </div>
              </div>
              <div class="py-6">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                  <p class="text-purple-200 text-sm group-hover:text-gray-600">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B46995"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-white text-xs font-medium text-gray-700 border border-gray-100">Partnership</div>
                </div>
                <h2 class="text-white group-hover: text-xl font-bold font-heading mb-3 max-w-xs">Udemy Partnership</h2>
                <p class="text-purple-200 text-sm group-hover:text-gray-600">We partnership with Udemy for those who loves to take course with friends.</p>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="hover:bg-white border border-transparent hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3 group">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#FFF2D6"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#FFF2D6"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture4.png" alt="">
              </div>
              <div class="py-6">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                  <p class="text-purple-200 text-sm group-hover:text-gray-600">20 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B46995"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-white text-xs font-medium text-gray-700 border border-gray-100">Productivity</div>
                </div>
                <h2 class="text-white group-hover: text-xl font-bold font-heading mb-3 max-w-xs">The Power of Collaborative Learning</h2>
                <p class="text-purple-200 text-sm group-hover:text-gray-600">Read on to find out the power of learning together.</p>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="hidden sm:flex items-center justify-center flex-wrap gap-2 pb-32">
        <a class="p-2 rounded-full bg-white border border-gray-200 shadow text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="#282828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
        <a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">1</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm bg-white " href="#">2</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">3</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">...</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">10</a>
        <a class="p-2 rounded-full bg-white border border-gray-200 shadow text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="#282828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
      </div>
    </div>
    <div class="sm:hidden pb-32">
      <div class="flex items-center justify-center flex-wrap gap-1 mb-8"><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">1</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm bg-white " href="#">2</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">3</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">...</a><a class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-purple-200 hover:bg-white hover: transition duration-200" href="#">10</a></div>
      <div class="flex flex-wrap items-center justify-center gap-4">
        <a class="p-2 rounded-full bg-white border border-gray-200 shadow text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="#282828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
        <a class="p-2 rounded-full bg-white border border-gray-200 shadow text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="#282828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
      </div>
    </div>
  </div>
</section>