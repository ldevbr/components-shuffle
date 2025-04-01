<section x-data="{ activeSlide: 1 }" class="relative pt-24 lg:py-44">
  <div class="hidden lg:block absolute top-0 right-0 h-full w-1/2">
    <img class="absolute top-0 left-0 h-full w-full object-cover" src="trizzle-assets/images/background-blue-gradient.png" alt="">
    <div class="relative p-20">
      <a class="inline-block mb-56" href="#">
        <img src="trizzle-assets/logos/trizzle-white-logo.svg" alt="">
      </a>
      <div class="max-w-xl">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="mb-8 whitespace-nowrap transition-transform duration-500 ease-in-out">
                <div class="inline-block w-full whitespace-normal">
                    <p class="text-3xl font-semibold text-white leading-10 mb-8">Trizzle is easy to use and has a lot of great features that make it a valuable tool for any developer.</p>
                    <div class="flex items-center mb-12">
                      <img class="w-14 h-14 mr-4 rounded-full border border-blue-500" src="trizzle-assets/images/avatar-men-2.png" alt="">
                      <div>
                        <h4 class="text-lg leading-6 font-semibold text-white">John Doe</h4>
                        <span class="text-xs font-semibold text-gray-100">Front-End Developer</span>
                      </div>
                    </div>
                </div>
                <div class="visibility-item inline-block w-full whitespace-normal">
                    <p class="text-3xl font-semibold text-white leading-10 mb-8">A user-friendly toolkit packed with powerful features for developers.</p>
                    <div class="flex items-center mb-12">
                      <img class="w-14 h-14 mr-4 rounded-full border border-blue-500" src="trizzle-assets/images/avatar-men.png" alt="">
                      <div>
                        <h4 class="text-lg leading-6 font-semibold text-white">John Smith</h4>
                        <span class="text-xs font-semibold text-gray-100">UI/UX Engineer</span>
                      </div>
                    </div>
                </div>
                <div class="visibility-item inline-block w-full whitespace-normal">
                    <p class="text-3xl font-semibold text-white leading-10 mb-8">Streamlined interface with robust functionalities, perfect for developers.</p>
                    <div class="flex items-center mb-12">
                      <img class="w-14 h-14 mr-4 rounded-full border border-blue-500" src="trizzle-assets/images/avatar-men-2.png" alt="">
                      <div>
                        <h4 class="text-lg leading-6 font-semibold text-white">Jane Doe</h4>
                        <span class="text-xs font-semibold text-gray-100">Full-Stack Developer</span>
                      </div>
                    </div>
                </div>
                <div class="visibility-item inline-block w-full whitespace-normal">
                    <p class="text-3xl font-semibold text-white leading-10 mb-8">Simplified yet feature-rich platform tailored for developers' needs.</p>
                    <div class="flex items-center mb-12">
                      <img class="w-14 h-14 mr-4 rounded-full border border-blue-500" src="trizzle-assets/images/avatar-men.png" alt="">
                      <div>
                        <h4 class="text-lg leading-6 font-semibold text-white">Alex Johnson</h4>
                        <span class="text-xs font-semibold text-gray-100">Web Developer</span>
                      </div>
                    </div>
                </div>
                <div class="visibility-item inline-block w-full whitespace-normal">
                    <p class="text-3xl font-semibold text-white leading-10 mb-8">Intuitive tools and abundant features, an indispensable asset for developers.</p>
                    <div class="flex items-center mb-12">
                      <img class="w-14 h-14 mr-4 rounded-full border border-blue-500" src="trizzle-assets/images/avatar-men-2.png" alt="">
                      <div>
                        <h4 class="text-lg leading-6 font-semibold text-white">Sarah Lee</h4>
                        <span class="text-xs font-semibold text-gray-100">Software Engineer</span>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <a x-on:click.prevent="activeSlide = 1" :class="{'bg-blue-50': activeSlide == 1, 'bg-blue-400': activeSlide !== 1 }" class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-50" href="#"></a>
            <a x-on:click.prevent="activeSlide = 2" :class="{'bg-blue-50': activeSlide == 2, 'bg-blue-400': activeSlide !== 2 }" class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-400" href="#"></a>
            <a x-on:click.prevent="activeSlide = 3" :class="{'bg-blue-50': activeSlide == 3, 'bg-blue-400': activeSlide !== 3 }" class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-400" href="#"></a>
            <a x-on:click.prevent="activeSlide = 4" :class="{'bg-blue-50': activeSlide == 4, 'bg-blue-400': activeSlide !== 4 }" class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-400" href="#"></a>
            <a x-on:click.prevent="activeSlide = 5" :class="{'bg-blue-50': activeSlide == 5, 'bg-blue-400': activeSlide !== 5 }" class="inline-block w-2 h-2 rounded-full bg-blue-400" href="#"></a>
        </div>
      </div>
    </div>
  </div>
  <div class="container px-4 mx-auto">
    <div class="lg:w-1/2">
      <div class="relative max-w-xs lg:max-w-md mx-auto text-center">
        <a class="inline-block mx-auto mb-10" href="#">
          <img class="block" src="trizzle-assets/logos/trizzle-logo-blue.svg" alt="">
        </a>
        <h2 class="text-2xl text-gray-100 font-semibold mb-2">Log in to your account</h2>
        <p class="text-gray-300 font-medium mb-10">Welcome back! Please enter your details.</p>
        <form action="">
          <div class="relative w-full h-14 py-4 px-3 mb-8 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
            <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-semibold text-gray-300 px-1 bg-gray-600">Email</span>
            <input class="block w-full outline-none bg-transparent text-sm text-gray-100 font-medium" id="signInInput4-1" type="email">
          </div>
          <div class="relative w-full h-14 py-4 px-3 mb-6 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
            <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-semibold text-gray-300 px-1 bg-gray-600">Password</span>
            <input class="block w-full outline-none bg-transparent text-sm text-gray-100 font-medium" id="signInInput4-2" type="password">
          </div>
          <div class="flex flex-wrap items-center justify-between mb-6">
            <div class="flex items-center mb-4 sm:mb-0">
              <input id="signInInput4-3" type="checkbox">
              <label class="ml-2 text-xs text-gray-300 font-semibold" for="">Remember for 30 days</label>
            </div>
            <div class="w-full sm:w-auto"><a class="inline-block text-xs font-semibold text-blue-500 hover:text-blue-600" href="#">Forgot password?</a></div>
          </div>
          <button class="block w-full py-4 mb-4 leading-6 text-white font-semibold bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200">Sign In</button>
          <a class="flex items-center justify-center w-full py-4 mb-6 leading-6 text-white font-semibold bg-gray-500 hover:bg-gray-700 rounded-lg transition duration-200" href="#">
            <div class="w-4 bg-white rounded-sm">
              <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.5 0H14L8 4.738L2 0H1.5C0.672 0 0 0.672 0 1.5V10.5C0 11.328 0.672 12 1.5 12H2V2.646L8 7.261L14 2.645V12H14.5C15.328 12 16 11.328 16 10.5V1.5C16 0.672 15.328 0 14.5 0Z" fill="#F44336"></path>
              </svg>
            </div>
            <span class="ml-3">Sign In with Gmail</span>
          </a>
          <p class="font-medium">
            <span class="text-gray-300">Don’t have an account?</span>
            <a class="inline-block text-blue-500 hover:underline" href="#">Sign up</a>
          </p>
        </form>
      </div>
    </div>
  </div>
  <div class="lg:hidden relative mt-16">
    <img class="absolute top-0 left-0 h-full w-full object-cover" src="trizzle-assets/images/background-blue-gradient.png" alt="">
    <div class="container px-4 mx-auto">
      <div class="relative max-w-xs mx-auto py-12">
        <a class="inline-block mb-24" href="#">
          <img src="trizzle-assets/logos/trizzle-white-logo.svg" alt="">
        </a>
        <div class="max-w-xl">
          <p class="text-xl font-semibold text-white leading-10 mb-8">Trizzle is easy to use and has a lot of great features that make it a valuable tool for any developer.</p>
          <div class="flex items-center mb-12">
            <img class="w-14 h-14 mr-4 rounded-full border border-blue-500" src="trizzle-assets/images/avatar-men-2.png" alt="">
            <div>
              <h4 class="text-lg leading-6 font-semibold text-white">John Doe</h4>
              <span class="text-xs font-semibold text-gray-100">Front-End Developer</span>
            </div>
          </div>
          <div><a class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-50" href="#"></a><a class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-400" href="#"></a><a class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-400" href="#"></a><a class="inline-block w-2 h-2 mr-2 rounded-full bg-blue-400" href="#"></a><a class="inline-block w-2 h-2 rounded-full bg-blue-400" href="#"></a></div>
        </div>
      </div>
    </div>
  </div>
</section>