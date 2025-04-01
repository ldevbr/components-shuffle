<section x-data="{ activeSlide: 1 }">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-gray-50 radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="max-w-6xl mx-auto">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                <div class="inline-block w-full whitespace-normal">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-white rounded-lg shadow">
                      <div class="w-full lg:w-1/3">
                        <img class="mb-5 lg:mb-0 w-full rounded-lg object-cover" style="max-height: 350px;" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                      </div>
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          <p class="mb-8 text-2xl text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque et placerat metus. Morbi aliquet felis sit amet erat finibus, ac condimentum ligula ornare.</p>
                          <div class="flex items-center justify-between">
                            <div>
                              <h4 class="text-2xl font-bold font-heading">Alice Bradley</h4>
                              <p class="text-blueGrey-500">Backend Developer</p>
                            </div>
                            <a href="#">
                              <img class="h-6" src="atis-assets/social/facebook-name.png" alt="">
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-white rounded-lg shadow">
                      <div class="w-full lg:w-1/3">
                        <img class="mb-5 lg:mb-0 w-full rounded-lg object-cover" style="max-height: 350px;" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                      </div>
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          <p class="mb-8 text-2xl text-gray-500">Vivamus auctor, ante at vestibulum placerat, felis justo aliquam felis, eget tincidunt erat nulla a magna</p>
                          <div class="flex items-center justify-between">
                            <div>
                              <h4 class="text-2xl font-bold font-heading">John Doe</h4>
                              <p class="text-blueGrey-500">Data Analyst</p>
                            </div>
                            <a href="#">
                              <img class="h-6" src="atis-assets/social/facebook-name.png" alt="">
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-white rounded-lg shadow">
                      <div class="w-full lg:w-1/3">
                        <img class="mb-5 lg:mb-0 w-full rounded-lg object-cover" style="max-height: 350px;" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                      </div>
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          <p class="mb-8 text-2xl text-gray-500">Fusce ullamcorper, quam vel laoreet consequat, lorem risus eleifend libero, quis feugiat nisl justo a lorem.</p>
                          <div class="flex items-center justify-between">
                            <div>
                              <h4 class="text-2xl font-bold font-heading">Jane Smith</h4>
                              <p class="text-blueGrey-500">UX Designer</p>
                            </div>
                            <a href="#">
                              <img class="h-6" src="atis-assets/social/facebook-name.png" alt="">
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <div class="mb-8 p-6 flex flex-wrap items-center bg-white rounded-lg shadow">
                      <div class="w-full lg:w-1/3">
                        <img class="mb-5 lg:mb-0 w-full rounded-lg object-cover" style="max-height: 350px;" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                      </div>
                      <div class="w-full lg:w-2/3">
                        <div class="max-w-lg mx-auto">
                          <p class="mb-8 text-2xl text-gray-500">Phasellus vitae nisl non felis fermentum aliquet. Integer at tortor sed purus maximus vestibulum.</p>
                          <div class="flex items-center justify-between">
                            <div>
                              <h4 class="text-2xl font-bold font-heading">Alex Johnson</h4>
                              <p class="text-blueGrey-500">Software Engineer</p>
                            </div>
                            <a href="#">
                              <img class="h-6" src="atis-assets/social/facebook-name.png" alt="">
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-md mx-auto text-center">
            <button class="mr-1 rounded-full p-1 bg-purple-600" :class="{'bg-purple-600': activeSlide == 1, 'bg-gray-200': activeSlide != 1}" x-on:click="activeSlide = 1"></button>
            <button class="mr-1 rounded-full p-1 bg-gray-200" :class="{'bg-purple-600': activeSlide == 2, 'bg-gray-200': activeSlide != 2}" x-on:click="activeSlide = 2"></button>
            <button class="mr-1 rounded-full p-1 bg-gray-200" :class="{'bg-purple-600': activeSlide == 3, 'bg-gray-200': activeSlide != 3}" x-on:click="activeSlide = 3"></button>
            <button class="rounded-full p-1 bg-gray-200" :class="{'bg-purple-600': activeSlide == 4, 'bg-gray-200': activeSlide != 4}" x-on:click="activeSlide = 4"></button>
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>