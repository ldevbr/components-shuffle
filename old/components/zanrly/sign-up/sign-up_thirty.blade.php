<section class="py-10 bg-gray-50 overflow-hidden" x-data="{ activeSlide: 1 }">
  <div class="container mx-auto px-4">
    <div class="p-10 bg-white rounded-3xl">
      <div class="flex flex-wrap -m-8">
        <div class="w-full md:w-1/2 p-8">
          <div class="py-12 md:py-32 md:max-w-md mx-auto">
            <div class="mb-10 text-center">
              <img class="mb-6 mx-auto" src="zanrly-assets/logos/logo-box.svg" alt="">
              <h3 class="font-heading mb-3 text-3xl text-black font-black tracking-tight">Join our community</h3>
              <p class="text-gray-500 font-bold">Start your journey with our product</p>
            </div>
            <form>
              <div class="flex flex-wrap -m-3">
                <div class="w-full p-3">
                  <label class="block mb-2 text-sm text-gray-500 font-bold" for="signUpLightReverseInput5-1">Name</label>
                  <input class="appearance-none px-6 py-3.5 w-full text-lg text-gray-500 font-bold bg-gray-100 placeholder-gray-500 outline-none border border-gray-200 focus:ring-4 focus:ring-blue-200 rounded-full" id="signUpLightReverseInput5-1" type="text" placeholder="Enter your name">
                </div>
                <div class="w-full p-3">
                  <label class="block mb-2 text-sm text-gray-500 font-bold" for="signUpLightReverseInput5-2">Email Address</label>
                  <input class="appearance-none px-6 py-3.5 w-full text-lg text-gray-500 font-bold bg-gray-100 placeholder-gray-500 outline-none border border-gray-200 focus:ring-4 focus:ring-blue-200 rounded-full" id="signUpLightReverseInput5-2" type="email" placeholder="Email address">
                </div>
                <div class="w-full p-3">
                  <label class="block mb-2 text-sm text-gray-500 font-bold" for="signUpLightReverseInput5-3">Password</label>
                  <input class="appearance-none px-6 py-3.5 w-full text-lg text-gray-500 font-bold bg-gray-100 placeholder-gray-500 outline-none border border-gray-200 focus:ring-4 focus:ring-blue-200 rounded-full" id="signUpLightReverseInput5-3" type="password" placeholder="Password">
                </div>
                <div class="w-full p-3">
                  <div class="flex flex-wrap md:justify-end -m-2">
                    <div class="w-full p-2"><a class="block px-8 py-3.5 text-lg text-center text-white font-bold bg-blue-500 hover:bg-blue-600 focus:ring-4 focus:ring-blue-200 rounded-full" href="#">Sign Up</a></div>
                  </div>
                </div>
                <div class="w-full p-3">
                  <p class="text-gray-500 text-center font-bold">
                    <span>Already have an account?</span>
                    <a class="text-blue-500 hover:text-blue-600 font-bold" href="#">Sign In</a>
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