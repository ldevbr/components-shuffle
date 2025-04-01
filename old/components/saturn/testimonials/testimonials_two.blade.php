<section x-data="{ current: 0 }" class="relative py-20 lg:py-32 overflow-hidden">
  <img class="absolute top-0 left-0" src="saturn-assets/images/testimonials/blue-light.png" alt="">
  <img class="absolute bottom-0 right-0" src="saturn-assets/images/testimonials/orange-light.png" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-lg lg:max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-18 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="max-w-md xl:max-w-xl">
            <h1 class="font-heading text-4xl xs:text-6xl font-bold text-gray-900">
              <span>Our</span>
              <span class="font-serif italic">happy</span>
              <span>clients says about us</span>
            </h1>
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-md lg:ml-auto">
            <p class="text-gray-500">Risus viverra justo sagittis vestibulum metus. Massa lacinia eros posuere cursus sed vestibulum massa gravida. Turpis volutpat faucibus hac sed suspendisse convallis vestibulum massa.</p>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="lg:max-w-md xl:max-w-lg">
            <img class="block w-full" src="saturn-assets/images/testimonials/men-photo.png" alt="">
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-lg">
            <img class="block mb-8" src="saturn-assets/images/testimonials/quote.svg" alt="">
            <div :class="{ 'hidden': current != 0 }">
                <p class="text-2xl font-semibold text-gray-900 mb-5">“They are able to help a startup like mine scale and are very responsive to all our unique needs”</p>
                <span class="block text-gray-900 font-semibold mb-1">— Yacob Sudarmaji</span>
                <span class="block text-gray-500 mb-10">Product Manager, XYZ Tech</span>
            </div>
            <div :class="{ 'hidden': current != 1 }" class="hidden">
                <p class="text-2xl font-semibold text-gray-900 mb-5">“The best solution for anyone who wants to work a flexible schedule but still earn a full-time income”</p>
                <span class="block text-gray-900 font-semibold mb-1">— Darren Dunlap</span>
                <span class="block text-gray-500 mb-10">Founder of Saturn</span>
            </div>
            <div :class="{ 'hidden': current != 2 }" class="hidden">
                <p class="text-2xl font-semibold text-gray-900 mb-5">“Saturn has proven to be a reliable partner for scaling our business. Their responsiveness to our startup's unique needs has been crucial in navigating challenges and achieving success”</p>
                <span class="block text-gray-900 font-semibold mb-1">— John Doe</span>
                <span class="block text-gray-500 mb-10">CTO of Coca Soft</span>
            </div>
            <div :class="{ 'hidden': current != 3 }" class="hidden">
                <p class="text-2xl font-semibold text-gray-900 mb-5">“Saturn has been an exceptional growth partner for our agency. Their ability to assist our startup in scaling and their responsiveness to our specific needs have been invaluable”</p>
                <span class="block text-gray-900 font-semibold mb-1">— David P. Pry</span>
                <span class="block text-gray-500 mb-10">CEO of Sans Design</span>
            </div>
            <div>
              <div x-on:click="current = 0" :class="{'bg-orange-900': current === 0, 'bg-gray-200': current !== 0 }" class="inline-block mr-3 w-3 h-3 bg-orange-900 rounded-full cursor-pointer"></div>
              <div x-on:click="current = 1" :class="{'bg-orange-900': current === 1, 'bg-gray-200': current !== 1 }" class="inline-block mr-3 w-3 h-3 bg-gray-200 rounded-full cursor-pointer"></div>
              <div x-on:click="current = 2" :class="{'bg-orange-900': current === 2, 'bg-gray-200': current !== 2 }" class="inline-block mr-3 w-3 h-3 bg-gray-200 rounded-full cursor-pointer"></div>
              <div x-on:click="current = 3" :class="{'bg-orange-900': current === 3, 'bg-gray-200': current !== 3 }" class="inline-block mr-3 w-3 h-3 bg-gray-200 rounded-full cursor-pointer"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>