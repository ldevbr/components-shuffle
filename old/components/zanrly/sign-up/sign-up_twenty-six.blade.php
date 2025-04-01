<section class="py-10 bg-gray-900 overflow-hidden" x-data="{ activeSlide: 1 }">
  <div class="container mx-auto px-4">
    <div class="relative p-10 bg-gray-800 overflow-hidden rounded-3xl">
      <div class="absolute top-1/2 left-1/2 min-w-max transform -translate-x-1/2 -translate-y-1/2">
        <div class="absolute bg-gradient-radial-dark-light w-full h-full"></div>
        <img src="zanrly-assets/images/pattern-dark-light.png" alt="">
      </div>
      <div class="relative flex flex-wrap -m-8">
        <div class="w-full md:w-1/2 p-8">
          <div class="py-12 md:py-32 md:max-w-md mx-auto">
            <div class="mb-10 text-center">
              <img class="mb-6 mx-auto" src="zanrly-assets/logos/logo-box-dark.svg" alt="">
              <h3 class="font-heading mb-3 text-3xl text-white font-black tracking-tight">Sign in to your account</h3>
              <p class="text-gray-400 font-bold">Start your demo version</p>
            </div>
            <form>
              <div class="flex flex-wrap -m-3">
                <div class="w-full p-3">
                  <label class="block mb-2 text-sm text-gray-400 font-bold" for="signInDarkPatternInput5-1">Email Address</label>
                  <input class="appearance-none px-6 py-3.5 w-full text-lg text-gray-500 font-bold bg-gray-900 placeholder-gray-500 outline-none border border-gray-700 focus:ring-4 focus:ring-blue-200 rounded-full" id="signInDarkPatternInput5-1" type="email" placeholder="Enter email address">
                </div>
                <div class="w-full p-3">
                  <label class="block mb-2 text-sm text-gray-400 font-bold" for="signInDarkPatternInput5-2">Password</label>
                  <input class="appearance-none px-6 py-3.5 w-full text-lg text-gray-500 font-bold bg-gray-900 placeholder-gray-500 outline-none border border-gray-700 focus:ring-4 focus:ring-blue-200 rounded-full" id="signInDarkPatternInput5-2" type="password" placeholder="*************">
                </div>
                <div class="w-full p-3">
                  <div class="flex flex-wrap items-center justify-between -m-3">
                    <div class="w-auto p-3">
                      <div class="flex items-center">
                        <input class="opacity-0 absolute h-6 w-6" id="signInDarkPatternCheckbox5-1" type="checkbox">
                        <div class="flex flex-shrink-0 justify-center items-center w-6 h-6 mr-4 text-transparent bg-gray-800 border border-gray-700 border-neutral-200 rounded-md">
                          <svg width="9" height="7" viewBox="0 0 9 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.603516 3.77075L2.68685 5.85409L7.89518 0.645752" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                        </div>
                        <label class="text-gray-400 font-bold" for="signInDarkPatternCheckbox5-1">Remember me</label>
                      </div>
                    </div>
                    <div class="w-auto p-3"><a class="text-blue-500 hover:text-blue-600 font-bold" href="#">Forgot password?</a></div>
                  </div>
                </div>
                <div class="w-full p-3">
                  <div class="flex flex-wrap md:justify-end -m-2">
                    <div class="w-full p-2"><a class="block px-8 py-3.5 text-lg text-center text-white font-bold bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-200 rounded-full" href="#">Sign In</a></div>
                  </div>
                </div>
                <div class="w-full p-3">
                  <p class="text-gray-400 text-center font-bold">
                    <span>Don’t have an account?</span>
                    <a class="text-blue-500 hover:text-blue-600 font-bold" href="#">Sign Up</a>
                  </p>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="w-full md:w-1/2 p-8">
          <div class="flex flex-col justify-end py-16 px-8 bg-blue-500 text-center h-full rounded-3xl">
            <div class="md:max-w-lg mx-auto">
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                        <div class="inline-block w-full whitespace-normal">
                            <img class="mb-6 mx-auto" src="zanrly-assets/images/sign-in/avatar.png" alt="">
                            <h3 class="font-heading mb-24 md:mb-48 text-2xl text-white font-bold">"Had some issues where my site crashed and broke, reached out to Zanrly to see if they could help me fix it.</h3>
                            <h3 class="font-heading mb-2 text-2xl text-white font-black tracking-tight">Monica</h3>
                            <p class="mb-6 text-sm text-blue-300 font-bold">@monicajohnson</p>
                        </div>
                        <div class="visibility-item inline-block w-full whitespace-normal">
                            <img class="mb-6 mx-auto" src="zanrly-assets/images/sign-in/avatar.png" alt="">
                            <h3 class="font-heading mb-24 md:mb-48 text-2xl text-white font-bold">"Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet iusto quisquam quasi!</h3>
                            <h3 class="font-heading mb-2 text-2xl text-white font-black tracking-tight">Kristin</h3>
                            <p class="mb-6 text-sm text-blue-300 font-bold">@kristinwatson</p>
                        </div>
                        <div class="visibility-item inline-block w-full whitespace-normal">
                            <img class="mb-6 mx-auto" src="zanrly-assets/images/sign-in/avatar.png" alt="">
                            <h3 class="font-heading mb-24 md:mb-48 text-2xl text-white font-bold">"Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nobis quos officiis voluptatibus.</h3>
                            <h3 class="font-heading mb-2 text-2xl text-white font-black tracking-tight">Darrell</h3>
                            <p class="mb-6 text-sm text-blue-300 font-bold">@darrellsteward</p>
                        </div>
                        <div class="visibility-item inline-block w-full whitespace-normal">
                            <img class="mb-6 mx-auto" src="zanrly-assets/images/sign-in/avatar.png" alt="">
                            <h3 class="font-heading mb-24 md:mb-48 text-2xl text-white font-bold">"Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero dignissimos delectus libero.</h3>
                            <h3 class="font-heading mb-2 text-2xl text-white font-black tracking-tight">Jenny</h3>
                            <p class="mb-6 text-sm text-blue-300 font-bold">@jennywilson</p>
                        </div>
                    </div>
                </div>
              <div class="flex flex-wrap justify-center -m-1">
                <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 1" class="inline-block w-3 h-3 rounded-full bg-white" :class="{'bg-white': activeSlide == 1, 'bg-blue-600': activeSlide !== 1}" href="#"></a></div>
                <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 2" class="inline-block w-3 h-3 rounded-full bg-blue-600" :class="{'bg-white': activeSlide == 2, 'bg-blue-600': activeSlide !== 2}" href="#"></a></div>
                <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 3" class="inline-block w-3 h-3 rounded-full bg-blue-600" :class="{'bg-white': activeSlide == 3, 'bg-blue-600': activeSlide !== 3}" href="#"></a></div>
                <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 4" class="inline-block w-3 h-3 rounded-full bg-blue-600" :class="{'bg-white': activeSlide == 4, 'bg-blue-600': activeSlide !== 4}" href="#"></a></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>