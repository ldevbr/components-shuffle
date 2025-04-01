<section class="relative overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="hidden xl:block absolute top-0 left-0 h-full w-full max-w-2xl xl:max-w-3xl 2xl:max-w-4xl">
    <img class="block h-full w-full object-cover" src="saturn-assets/images/sign-up/image-vr-woman.png" alt="">
    <div class="absolute bottom-0 w-full left-0 px-20 pb-18">
      <div class="max-w-2xl p-10 backdrop-blur-md backdrop-filter bg-black bg-opacity-30 rounded-5xl">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 h-full w-full p-5">
                    <h5 class="text-3xl text-white font-semibold mb-2">Selina Destin</h5>
                    <span class="block text-sm text-white font-semibold mb-6">Web Development Agency</span>
                    <p class="max-w-lg text-2xl text-white mb-15">"Untitled has become essential in starting every new project, we can't imagine working without it."</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 h-full w-full p-5">
                    <h5 class="text-3xl text-white font-semibold mb-2">Kristin Watson</h5>
                    <span class="block text-sm text-white font-semibold mb-6">Medical Assistant</span>
                    <p class="max-w-lg text-2xl text-white mb-15">"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna."</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 h-full w-full p-5">
                    <h5 class="text-3xl text-white font-semibold mb-2">Darrell Steward</h5>
                    <span class="block text-sm text-white font-semibold mb-6">Marketing Coordinator</span>
                    <p class="max-w-lg text-2xl text-white mb-15">"Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."</p>
                </div>
            </div>
        </div>
        <div>
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" :class="{'bg-orange-900': activeSlide === 0, 'bg-white hover:bg-orange-200': activeSlide !== 0 }" class="inline-block mr-2 h-1 w-5 rounded-full cursor-pointer"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" :class="{'bg-orange-900': activeSlide === 1, 'bg-white hover:bg-orange-200': activeSlide !== 1 }" class="inline-block mr-2 h-1 w-5 rounded-full cursor-pointer"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" :class="{'bg-orange-900': activeSlide === 2, 'bg-white hover:bg-orange-200': activeSlide !== 2 }" class="inline-block h-1 w-5 rounded-full cursor-pointer"></button>
        </div>
      </div>
    </div>
  </div>
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl py-20 xl:py-40 mx-auto">
      <div class="max-w-sm mx-auto xl:mr-10 2xl:mr-0">
        <h3 class="font-heading text-4xl text-gray-900 font-semibold mb-4">Sign up to your account</h3>
        <p class="text-lg text-gray-500 mb-6">Greetings on your return! We kindly request you to enter your details.</p>
        <div class="flex mb-6 items-center -mx-2">
          <a class="flex mr-6 items-center justify-center w-12 h-12 rounded-full border border-gray-200 hover:border-gray-400" href="#">
            <img src="saturn-assets/images/sign-up/icon-small-facebook.svg" alt="">
          </a>
          <a class="flex mr-6 items-center justify-center w-12 h-12 rounded-full border border-gray-200 hover:border-gray-400" href="#">
            <img src="saturn-assets/images/sign-up/icon-small-apple.svg" alt="">
          </a>
          <a class="flex items-center justify-center w-12 h-12 rounded-full border border-gray-200 hover:border-gray-400" href="#">
            <img src="saturn-assets/images/sign-up/icon-small-instagram.svg" alt="">
          </a>
        </div>
        <div class="flex mb-6 items-center">
          <div class="w-full h-px bg-gray-300"></div>
          <span class="mx-4 text-sm font-semibold text-gray-500">Or</span>
          <div class="w-full h-px bg-gray-300"></div>
        </div>
        <form action="">
          <div class="mb-6">
            <label class="block mb-1.5 text-sm text-gray-900 font-semibold" for="">Name</label>
            <input class="w-full py-3 px-4 text-sm text-gray-900 placeholder-gray-400 border border-gray-200 focus:border-purple-500 focus:outline-purple rounded-lg" type="text" placeholder="Stefano Bojarski">
          </div>
          <div class="mb-6">
            <label class="block mb-1.5 text-sm text-gray-900 font-semibold" for="">Email</label>
            <input class="w-full py-3 px-4 text-sm text-gray-900 placeholder-gray-400 border border-gray-200 focus:border-purple-500 focus:outline-purple rounded-lg" type="email" placeholder="pat@saturn.dev">
          </div>
          <div class="mb-6">
            <label class="block mb-1.5 text-sm text-gray-900 font-semibold" for="">Password</label>
            <div class="relative">
              <input class="w-full py-3 px-4 text-sm text-gray-900 placeholder-gray-400 border border-gray-200 focus:border-purple-500 focus:outline-purple rounded-lg" type="password" placeholder="min 12 cars">
              <button class="absolute top-1/2 right-0 mr-3 transform -translate-y-1/2 inline-block hover:scale-110 transition duration-100">
                <img src="saturn-assets/images/sign-up/icon-eye.svg" alt="">
              </button>
            </div>
          </div>
          <div class="flex mb-6 items-center">
            <input type="checkbox" value="" id="">
            <label class="ml-2 text-xs text-gray-800" for="">Remember me</label>
          </div>
          <button class="relative group block w-full mb-6 py-3 px-5 text-center text-sm font-semibold text-orange-50 bg-orange-900 rounded-full overflow-hidden" type="submit">
            <div class="absolute top-0 right-full w-full h-full bg-gray-900 transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
            <span class="relative">Login</span>
          </button>
          <span class="text-xs font-semibold text-gray-900">
            <span>Already have an account?</span>
            <a class="inline-block ml-1 text-orange-900 hover:text-orange-700" href="#">Sign in</a>
          </span>
        </form>
      </div>
    </div>
  </div>
</section>