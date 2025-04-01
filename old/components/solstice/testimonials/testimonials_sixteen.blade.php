<section class="py-24 xl:py-36 bg-purple-900 overflow-hidden" x-data="{ slide: 0 }">
  <div class="container mx-auto px-4">
    <div class="border border-purple-600 rounded-3xl p-8 lg:p-16 relative">
      <div class="lg:max-w-md xl:max-w-2xl">
        <h1 :class="{ 'hidden': slide != 0 }" class="text-white text-3xl lg:text-4xl font-semibold mb-16 max-w-lg">“I just wanted to say that Solstice alone is a real lifesaver, but the platform is really next level!”</h1>
        <h1 :class="{ 'hidden': slide != 1 }" class="hidden text-white text-3xl lg:text-4xl font-semibold mb-16 max-w-lg">“Solstice on its own is an absolute game-changer, but the platform takes things to a whole new level!”</h1>
        <h1 :class="{ 'hidden': slide != 2 }" class="hidden text-white text-3xl lg:text-4xl font-semibold mb-16 max-w-lg">“Solstice by itself is incredibly helpful, but the platform truly elevates the experience to the next level!”</h1>
        <div class="flex items-center justify-between flex-wrap gap-4">
          <div :class="{ 'hidden': slide != 0 }">
            <h2 class="text-white text-lg font-semibold mb-1">Hanna Stanton</h2>
            <p class="text-white">Student</p>
          </div>
          <div :class="{ 'hidden': slide != 1 }" class="hidden">
            <h2 class="text-white text-lg font-semibold mb-1">Olivia Martinez</h2>
            <p class="text-white">Student</p>
          </div>
          <div :class="{ 'hidden': slide != 2 }" class="hidden">
            <h2 class="text-white text-lg font-semibold mb-1">Ethan Thompson</h2>
            <p class="text-white">Student</p>
          </div>
          <div class="flex items-center gap-3">
            <a x-on:click.prevent="slide = 0" class="text-purple-700 hover:text-orange-50 transition duration-200" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            </a>
            <a x-on:click.prevent="slide = 1" class="text-orange-50" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7.5" fill="#530031" stroke="currentColor"></circle><circle cx="8" cy="8" r="5" fill="currentColor"></circle></svg>
            </a>
            <a x-on:click.prevent="slide = 2" class="text-purple-700 hover:text-orange-50 transition duration-200" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            </a>
          </div>
        </div>
      </div>
      <div class="hidden lg:block absolute right-0 top-1/2 transform -translate-y-1/2 h-128 w-96">
        <div class="relative h-full">
          <img class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20" src="solstice-assets/images/testimonials/woman-picture.png" alt="">
          <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 w-full bg-orange-500 rounded-4xl transform rotate-6 h-full"></div>
          <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full bg-purple-700 rounded-4xl transform rotate-12 h-full"></div>
        </div>
      </div>
    </div>
  </div>
</section>