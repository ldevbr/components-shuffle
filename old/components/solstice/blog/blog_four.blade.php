<section class="overflow-hidden" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="bg-orange-50">
    <div class="container px-4 mx-auto">
      <h1 class="text-4xl lg:text-6xl font-bold font-heading mb-6 pt-16">Blog</h1>
      <p class="text-gray-600 text-xl mb-20">Latest articles and releases</p>
      <a class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 py-4 rounded-3xl flex flex-wrap mb-20" href="#">
        <div class="w-full lg:w-1/2 px-4">
          <div class="relative" style="height: 364px;">
            <div class="absolute top-0 left-0 z-10">
              <svg class="rounded-tl-3xl" xmlns="http://www.w3.org/2000/svg" width="155" height="154" viewBox="0 0 155 154" fill="none">
                <path d="M-34 79.9324V153.361C-34 153.714 -33.7141 154 -33.3615 154H17.62C17.9724 154 18.2585 153.714 18.2585 153.361V94.299C18.2585 55.5087 56.5087 17.2585 95.299 17.2585H154.361C154.714 17.2585 155 16.9724 155 16.62V-34.3615C155 -34.7139 154.714 -35 154.361 -35H80.9324C17.4572 -35 -34 16.4572 -34 79.9324Z" fill="#FF7100"></path>
              </svg>
            </div>
            <div class="absolute bottom-0 right-0 z-10">
              <svg class="rounded-br-3xl" xmlns="http://www.w3.org/2000/svg" width="154" height="158" viewBox="0 0 154 158" fill="none">
                <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#FF7100"></path>
              </svg>
            </div>
            <img class="absolute inset-0 w-full h-full object-cover rounded-3xl" src="solstice-assets/images/blog/picture-large.png" alt="">
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex flex-col justify-center items-start h-full py-8">
            <h2 class="text-2xl lg:text-3xl font-bold font-heading mb-4 max-w-sm">How to Learn Anything Faster and Master It</h2>
            <p class="text-gray-600 mb-10">Read on to find out what the technique is, what it’s used for, and how you can apply it to your studies here are some tips on ...</p>
            <div class="flex flex-wrap items-center gap-3">
              <p class="text-gray-600 text-sm">17 Jul 2023</p>
              <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
              <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Productivity</div>
            </div>
          </div>
        </div>
      </a>
      <h2 class="text-4xl font-bold font-heading mb-10">Latest articles</h2>
      <div class="flex flex-wrap gap-2 mb-10">
        <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" :class="{ 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab == $refs.tab1.textContent, 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab != $refs.tab1.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-4 rounded-full bg-purple-900 border border-purple-700 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white text-sm font-semibold transition duration-200" href="#">All Articles</a>
        <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" :class="{ 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab == $refs.tab2.textContent, 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab != $refs.tab2.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-5 rounded-full bg-white border border-gray-200 text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">Getting Started</a>
        <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" :class="{ 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab == $refs.tab3.textContent, 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab != $refs.tab3.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-5 rounded-full bg-white border border-gray-200 text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">Learning Resources</a>
        <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" :class="{ 'border border-purple-700 bg-purple-900 hover:bg-purple-800 focus:ring focus:ring-purple-800 text-white': tab == $refs.tab4.textContent, 'border border-gray-200 bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200': tab != $refs.tab4.textContent }" class="h-10 inline-flex items-center justify-center w-full sm:w-auto text-center py-3 px-5 rounded-full bg-white border border-gray-200 text-sm font-semibold hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">Stories</a>
      </div>
      <div class="flex flex-wrap pb-32 -mx-4">
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#FFC96D"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#FFC96D"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture1.png" alt="">
              </div>
              <div class="pt-6 pb-3 px-4">
                <h2 class="font-bold font-heading mb-3">Make Your Phone Your Best Study Tool</h2>
                <p class="text-gray-600 text-sm mb-12">How do we make our phone best study tool? Read on to find out more.</p>
                <div class="flex flex-wrap items-center gap-3">
                  <p class="text-gray-600 text-sm">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Tips</div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#530031"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#530031"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture2.png" alt="">
              </div>
              <div class="pt-6 pb-3 px-4">
                <h2 class="font-bold font-heading mb-3">How to Maintain Good Wellbeing While Studying</h2>
                <p class="text-gray-600 text-sm mb-6">Here are some tips on how to maintain good wellbeing while studying.</p>
                <div class="flex flex-wrap items-center gap-3">
                  <p class="text-gray-600 text-sm">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Wellbeing</div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3">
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
              <div class="pt-6 pb-3 px-4">
                <h2 class="font-bold font-heading mb-3">Atomic Habits: Tiny Changes, Remarkable Results</h2>
                <p class="text-gray-600 text-sm mb-6">Here are some tips on how to maintain good wellbeing while studying.</p>
                <div class="flex flex-wrap items-center gap-3">
                  <p class="text-gray-600 text-sm">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Productivity</div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3">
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
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-purple-900 w-full h-full rounded-2xl">
                  <div class="flex items-center justify-center gap-4 h-full">
                    <img src="solstice-assets/images/logos/solstice-logo-light.svg" alt="">
                    <span class="font-medium text-white text-opacity-50">+</span>
                    <img src="solstice-assets/images/logos/zoom-logo.png" alt="">
                  </div>
                </div>
              </div>
              <div class="pt-6 pb-3 px-4">
                <h2 class="font-bold font-heading mb-3">Zoom Integration</h2>
                <p class="text-gray-600 text-sm mb-6">New Zoom integration for hosting video meetings to learn and work together effortlessly.</p>
                <div class="flex flex-wrap items-center gap-3">
                  <p class="text-gray-600 text-sm">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Integration</div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3">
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
              <div class="pt-6 pb-3 px-4">
                <h2 class="font-bold font-heading mb-3">Udemy Partnership</h2>
                <p class="text-gray-600 text-sm mb-12">We partnership with Udemy for those who loves to take course with friends.</p>
                <div class="flex flex-wrap items-center gap-3">
                  <p class="text-gray-600 text-sm">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Partnership</div>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <a href="#">
            <div class="bg-white border border-orange-100 hover:border-orange-500 transition duration-200 rounded-2xl h-full p-3">
              <div class="relative" style="height: 240px;">
                <div class="absolute top-0 left-0 z-10">
                  <svg class="rounded-tl-2xl" xmlns="http://www.w3.org/2000/svg" width="159" height="156" viewBox="0 0 159 156" fill="none">
                    <path d="M-30 81.9324V155.361C-30 155.714 -29.7141 156 -29.3615 156H21.62C21.9724 156 22.2585 155.714 22.2585 155.361V96.299C22.2585 57.5087 60.5087 19.2585 99.299 19.2585H158.361C158.714 19.2585 159 18.9724 159 18.62V-32.3615C159 -32.7139 158.714 -33 158.361 -33H84.9324C21.4572 -33 -30 18.4572 -30 81.9324Z" fill="#FFC96D"></path>
                  </svg>
                </div>
                <div class="absolute bottom-0 right-0 z-10">
                  <svg class="rounded-br-2xl" xmlns="http://www.w3.org/2000/svg" width="150" height="158" viewBox="0 0 150 158" fill="none">
                    <path d="M189 74.0676V0.638514C189 0.286054 188.714 0 188.361 0H137.38C137.028 0 136.742 0.286054 136.742 0.638514V59.701C136.742 98.4913 98.4914 136.742 59.701 136.742H0.638514C0.286054 136.742 0 137.028 0 137.38V188.361C0 188.714 0.286054 189 0.638514 189H74.0676C137.543 189 189 137.543 189 74.0676Z" fill="#FFC96D"></path>
                  </svg>
                </div>
                <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="solstice-assets/images/blog/picture4.png" alt="">
              </div>
              <div class="pt-6 pb-3 px-4">
                <h2 class="font-bold font-heading mb-3">The Power of Collaborative Learning</h2>
                <p class="text-gray-600 text-sm mb-12">Read on to find out the power of learning together.</p>
                <div class="flex flex-wrap items-center gap-3">
                  <p class="text-gray-600 text-sm">17 Jul 2023</p>
                  <svg xmlns="http://www.w3.org/2000/svg" width="4" height="4" viewBox="0 0 4 4" fill="none"><circle cx="2" cy="2" r="2" fill="#B8B8B8"></circle></svg>
                  <div class="py-1 px-2 rounded-md bg-orange-50 border border-orange-100 text-xs font-medium text-orange-500 inline-block">Productivity</div>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>