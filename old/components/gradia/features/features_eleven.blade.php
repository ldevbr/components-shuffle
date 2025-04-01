<section class="relative py-24 overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full lg:w-7/12 p-8 lg:p-16">
        <div class="bg-gradient-violet2 rounded-2xl"><img class="relative top-3 w-full transform hover:scale-105 transition ease-in-out duration-500" src="gradia-assets/images/features/team.png" alt=""></div>
      </div>
      <div class="w-full lg:w-5/12 p-8 lg:p-16">
        <div class="lg:max-w-md">
          <h2 class="mb-10 font-heading font-bold text-4xl sm:text-5xl text-gray-900" >Control every project from a place without hassle.</h2>
          <a x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" class="block pb-6" href="#">
            <div class="mb-6 bg-gradient-cyan h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              <h3 class="font-heading font-bold text-lg text-gray-900" >Video Analytics</h3>
              <div>
                <div :class="{ 'hidden': accordion }">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>    
                </div>   
                <div :class="{ 'hidden': !accordion }" class="hidden">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>           
              </div>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="visibility-item overflow-hidden h-0 duration-500">
              <p class="mt-5 text-base text-gray-600" >Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit.</p>
            </div>
          </a>
          <a x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" class="block pb-6" href="#">
            <div class="mb-6 bg-gradient-cyan h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              <h3 class="font-heading font-bold text-lg text-gray-900" >Transaction History</h3>
              <div>
                <div :class="{ 'hidden': accordion }">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg> 
                </div>
                <div :class="{ 'hidden': !accordion }" class="hidden">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg> 
                </div>   
              </div>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="visibility-item overflow-hidden h-0 duration-500">
              <p class="mt-5 text-base text-gray-600" >Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit.</p>
            </div>
          </a>
          <a x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" class="block pb-6" href="#">
            <div class="mb-6 bg-gradient-cyan h-px"></div>
            <div class="flex flex-wrap items-center justify-between">
              <h3 class="font-heading font-bold text-lg text-gray-900" >Secured Payment</h3>
              <div>
                <div :class="{ 'hidden': accordion }">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.25 6.75L9 12L3.75 6.75" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg> 
                </div>
                <div :class="{ 'hidden': !accordion }" class="hidden">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.75 11.25L9 6L14.25 11.25" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="visibility-item overflow-hidden h-0 duration-500">
              <p class="mt-5 text-base text-gray-600" >Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit.</p>
            </div>
            <div class="mt-6 bg-gradient-cyan h-px"></div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>