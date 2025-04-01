<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="relative pt-24 pb-24 lg:pb-20 lg:pt-32 overflow-hidden">
  <img class="absolute top-0 left-0" src="saturn-assets/images/testimonials/blue-light.png" alt="">
  <img class="absolute top-0 right-0" src="saturn-assets/images/testimonials/orange-light.png" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="max-w-xl mb-24 mx-auto text-center">
        <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-orange-900 bg-orange-50 rounded-full">TESTIMONIALS</span>
        <h1 class="font-heading text-4xl xs:text-6xl font-bold text-gray-900 mb-6">
          <span>Customer said about</span>
          <span class="font-serif italic">Saturn</span>
        </h1>
      </div>
    </div>
  </div>
  <div class="relative" style="height:600px;">
    <div class="overflow-hidden h-full">
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 h-full w-full p-5">
                    <div class="flex mb-8 justify-center">
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">It was a pleasure working with the Saturn. They understood the brief correctly and delivered great designs exceeding the expectations.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Working with Saturn was an absolute pleasure. They not only understood our design needs correctly but also went above and beyond.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-1.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Jerome Bell</span>
                              <span class="block text-sm text-gray-500">Founder of Uranus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Saturn's attention to detail and creative flair made our collaboration truly enjoyable. The designs they delivered were impressive.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-4.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kathryn Murphy</span>
                              <span class="block text-sm text-gray-500">CEO of Coca Soft</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Saturn is a design partner you can rely on. They grasped our brief accurately and produced designs.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-5.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kristin Watson</span>
                              <span class="block text-sm text-gray-500">Founder of Neptunus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Their design expertise is unmatched. They met our unique needs and added a touch of creativity that set our project apart.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">The designs provided were of the highest quality, showcasing innovation.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="flex mb-15 justify-center">
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Thrilled with the results! This team's creativity knows no bounds. Our project just got a serious upgrade.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-7.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Jerome Bell</span>
                              <span class="block text-sm text-gray-500">Founder of Uranus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Kudos to this design crew! They took our ideas and ran with them, delivering top-notch designs that wowed everyone.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-5.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Albert Flores</span>
                              <span class="block text-sm text-gray-500">CEO of Coca Soft</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Impressed doesn't cover it! Our project went from good to outstanding. This design team understands perfection.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-6.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kristin Watson</span>
                              <span class="block text-sm text-gray-500">Founder of Neptunus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Working with this design team was fantastic! They nailed our vision, delivering designs that blew us away. Highly recommend!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-1.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Brooklyn Simmons</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Working with these design wizards was pure joy! They not only got our vision but elevated it with designs that left us speechless.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 h-full w-full p-5">
                    <div class="flex mb-8 justify-center">
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">An absolute pleasure working with this design powerhouse! They not only grasped our brief but delivered designs that were pure magic. Highly impressed!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Spectacular designs that exceeded expectations! This team's creativity knows no bounds. Our project got the wow factor it needed.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-1.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Jerome Bell</span>
                              <span class="block text-sm text-gray-500">Founder of Uranus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Working with these artistic geniuses was a game-changer! They understood our unique needs and delivered designs that were nothing short of brilliant.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-4.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kathryn Murphy</span>
                              <span class="block text-sm text-gray-500">CEO of Coca Soft</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Incredible design expertise! This team took our project to new heights with their innovative and high-quality designs. Thrilled with the outcome!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-5.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kristin Watson</span>
                              <span class="block text-sm text-gray-500">Founder of Neptunus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Hats off to this team of design maestros! Their attention to detail and creativity are unmatched. They not only met but exceeded our design expectations. Stellar work!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">A fantastic collaboration with this design powerhouse! They captured our vision flawlessly and delivered designs that were nothing short of perfection.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="flex mb-15 justify-center">
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Outstanding designs that exceeded all expectations! This team's creative prowess took our project to new heights. Truly impressed!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-7.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Jerome Bell</span>
                              <span class="block text-sm text-gray-500">Founder of Uranus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Working with these creative minds was a delight! They not only understood our brand but brought it to life with designs that left us in awe. An exceptional team!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-5.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Albert Flores</span>
                              <span class="block text-sm text-gray-500">CEO of Coca Soft</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Incredible creativity! Our project received a transformative touch from this team's innovative designs. Highly satisfied with the results!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-6.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kristin Watson</span>
                              <span class="block text-sm text-gray-500">Founder of Neptunus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">An absolute joy to collaborate with! This team's designs not only met but surpassed our expectations, turning our vision into a visual masterpiece. Highly recommended!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-1.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Brooklyn Simmons</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">A phenomenal experience working with this design powerhouse! They not only understood our aspirations but crafted designs that were truly marvels.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 h-full w-full p-5">
                    <div class="flex mb-8 justify-center">
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Stunning designs that surpassed every expectation! This team's creative genius added an extraordinary touch to our project. Exceptional work!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Collaborating with these creative virtuosos was a dream! They not only interpreted our vision but elevated it with designs that left a lasting impression. Highly impressed!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-1.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Jerome Bell</span>
                              <span class="block text-sm text-gray-500">Founder of Uranus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Unparalleled creativity! Our project took a quantum leap with this team's innovative designs. Thrilled with the outcome!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-4.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kathryn Murphy</span>
                              <span class="block text-sm text-gray-500">CEO of Coca Soft</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">A pleasure to work with! This team's designs not only met but exceeded our expectations, turning our ideas into a visual masterpiece. Highly recommended!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-5.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kristin Watson</span>
                              <span class="block text-sm text-gray-500">Founder of Neptunus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Incredible artistic creativity! Our project received a unique and transformative touch from this team's innovative designs. Extremely satisfied with the results!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">It was a pleasure working with the Saturn. They understood the brief correctly and delivered great designs exceeding the expectations.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="flex mb-15 justify-center">
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-3.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Marvin McKinney</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Working with this design team was pure alchemy! They understood our brand essence and turned it into designs that were pure magic.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-7.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Jerome Bell</span>
                              <span class="block text-sm text-gray-500">Founder of Uranus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Designs that left us spellbound! This team's creative alchemy took our project to a whole new level. Exceptional work with an innovative touch.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-5.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Albert Flores</span>
                              <span class="block text-sm text-gray-500">CEO of Coca Soft</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Unparalleled creativity at its finest! Our project underwent a transformation with this team's innovative designs. Thrilled with the results!</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-6.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Kristin Watson</span>
                              <span class="block text-sm text-gray-500">Founder of Neptunus</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">An absolute pleasure to collaborate with! This team's designs not only met but surpassed our expectations, turning our ideas into a visual symphony.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm flex-shrink-0 mr-8">
                        <div class="p-6 bg-white rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            <img class="block w-15 h-15 rounded-full" src="saturn-assets/images/testimonials/avatar-group-1.png" alt="">
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">Brooklyn Simmons</span>
                              <span class="block text-sm text-gray-500">CEO of Sans Design</span>
                            </div>
                          </div>
                          <p class="text-sm text-gray-900 mb-6">Designs that left us in awe! This team's creative brilliance took our project to extraordinary heights. Exceptional work coupled with an innovative edge.</p>
                          <div class="flex items-center">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                            <img class="block mr-1.5" src="saturn-assets/images/testimonials/star.svg" alt="">
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="px-5">
      <div class="relative flex items-center justify-center">
        <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" :class="{'bg-orange-900': activeSlide === 0, 'bg-gray-400 hover:bg-orange-300': activeSlide !== 0 }" class="bg-orange-900 inline-block mr-1 w-7 h-1 bg-orange-900"></button>
        <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" :class="{'bg-orange-900': activeSlide === 1, 'bg-gray-400 hover:bg-orange-300': activeSlide !== 1 }" class="inline-block mr-1 w-7 h-1 bg-gray-400 hover:bg-orange-300"></button>
        <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" :class="{'bg-orange-900': activeSlide === 2, 'bg-gray-400 hover:bg-orange-300': activeSlide !== 2 }" class="inline-block w-7 h-1 bg-gray-400 hover:bg-orange-300"></button>
      </div>
    </div>
  </div>
</section>