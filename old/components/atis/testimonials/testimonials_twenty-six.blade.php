<section x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-purple-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-purple-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-purple-600 radius-for-skewed overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 pb-6 lg:pb-16">
      <div class="flex flex-wrap justify-center lg:justify-between items-center text-center lg:text-left">
        <div class="w-full lg:w-4/5 mb-4 lg:mb-0">
          <span class="text-purple-400 font-bold">Dolor sit amet consectutar</span>
          <h2 class="text-4xl lg:text-5xl font-bold text-white">Testimonials</h2>
        </div>
        <div class="w-full lg:w-1/5">
          <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="mr-4 bg-white p-5 rounded-full shadow-md text-purple-600 hover:text-purple-700 transition duration-200">
            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
          </button>
          <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="bg-white p-5 rounded-full shadow-md text-purple-600 hover:text-purple-700 transition duration-200">
            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div class="relative flex">
      <div class="hidden lg:block absolute top-0 left-0 lg:w-1/3 px-3 -ml-80 opacity-25">
        <div class="p-8 bg-white rounded shadow text-center">
          <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
            <p class="mb-8 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque et placerat metus. Morbi aliquet felis sit amet erat finibus, ac condimentum ligula ornare.</p>
            <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
            <h4 class="mb-1 text-2xl font-bold font-heading">Alice Bradley</h4>
            <p class="text-gray-500">Backend Developer</p>
          </div>
        </div>
      </div>
      <div class="overflow-hidden max-w-6xl px-2 mx-auto">
        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block whitespace-normal">
                <div class="flex flex-wrap">
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque et placerat metus. Morbi aliquet felis sit amet erat finibus, ac condimentum ligula ornare.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Alice Bradley</h4>
                        <p class="text-gray-500">Backend Developer</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque et placerat metus. Morbi aliquet felis sit amet erat finibus, ac condimentum ligula ornare.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1600486913747-55e5470d6f40?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Dennis Robertson</h4>
                        <p class="text-gray-500">Frontend Developer</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque et placerat metus. Morbi aliquet felis sit amet erat finibus, ac condimentum ligula ornare.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Daisy Carter</h4>
                        <p class="text-gray-500">Product Developer</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="inline-block whitespace-normal">
                <div class="flex flex-wrap">
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Hasellus sollicitudin massa ut quam aliquam, feugiat fringilla est aliquam. Phasellus tincidunt mi a pellentesque fermentum. Quisque vitae erat iaculis, porttitor elit sed, viverra nisl. Maecenas facilisis viverra sollicitudin.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Liam Thompson</h4>
                        <p class="text-gray-500">Data Analyst</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Hasellus sollicitudin massa ut quam aliquam, feugiat fringilla est aliquam. Phasellus tincidunt mi a pellentesque fermentum. Quisque vitae erat iaculis, porttitor elit sed, viverra nisl. Maecenas facilisis viverra sollicitudin.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1600486913747-55e5470d6f40?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Emily Chen</h4>
                        <p class="text-gray-500">UX Designer</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Hasellus sollicitudin massa ut quam aliquam, feugiat fringilla est aliquam. Phasellus tincidunt mi a pellentesque fermentum. Quisque vitae erat iaculis, porttitor elit sed, viverra nisl. Maecenas facilisis viverra sollicitudin.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Marcus Jackson</h4>
                        <p class="text-gray-500">DevOps Engineer</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="inline-block whitespace-normal">
                <div class="flex flex-wrap">
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Ut auctor libero sed dolor venenatis, non hendrerit enim volutpat. Proin ac enim eget dui luctus bibendum. Sed fringilla dui ac nulla consectetur, vitae eleifend tortor hendrerit.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Olivia Patel</h4>
                        <p class="text-gray-500">Software Engineer</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Ut auctor libero sed dolor venenatis, non hendrerit enim volutpat. Proin ac enim eget dui luctus bibendum. Sed fringilla dui ac nulla consectetur, vitae eleifend tortor hendrerit.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1600486913747-55e5470d6f40?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Ethan Ramirez</h4>
                        <p class="text-gray-500">Cybersecurity Specialist</p>
                      </div>
                    </div>
                  </div>
                  <div class="mb-4 w-full lg:w-1/3 px-3">
                    <div class="p-8 bg-white rounded shadow text-center">
                      <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
                        <p class="mb-8 text-gray-500 leading-loose">Ut auctor libero sed dolor venenatis, non hendrerit enim volutpat. Proin ac enim eget dui luctus bibendum. Sed fringilla dui ac nulla consectetur, vitae eleifend tortor hendrerit.</p>
                        <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h4 class="mb-1 text-2xl font-bold font-heading">Sophia Nguyen</h4>
                        <p class="text-gray-500">Frontend Developer</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
      </div>
      <div class="hidden lg:block absolute top-0 right-0 lg:w-1/3 px-3 -mr-80 opacity-25">
        <div class="p-8 bg-white rounded shadow text-center">
          <div class="bg-no-repeat bg-left-top" style="background-image: url('atis-assets/elements/quote-grey.svg');">
            <p class="mb-8 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque et placerat metus. Morbi aliquet felis sit amet erat finibus, ac condimentum ligula ornare.</p>
            <img class="mb-2 mx-auto w-12 h-12 rounded-full object-cover" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
            <h4 class="mb-1 text-2xl font-bold font-heading">Alice Bradley</h4>
            <p class="text-gray-500">Backend Developer</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-purple-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-purple-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>