<section class="relative pb-24 overflow-hidden" x-data="{ mobileNavOpen: false, slideWidth: 0, activeSlide: 0, slideCount: 6 }">
  <nav class="flex h-20 px-6 items-center justify-between bg-white relative">
    <a class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 inline-block text-2xl font-bold" href="#">
      <img src="shopal-assets/logos/shopal-logo.svg" alt="">
    </a>
    <div class="hidden lg:inline-flex items-center">
      <ul class="flex items-center">
        <li class="mr-6">
          <button class="relative group inline-flex items-center text-left text-base font-bold text-black hover:text-indigo-500">
            <span class="mr-2">Category</span>
            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
            </svg>
            <div class="hidden group-hover:block absolute z-50 bottom-0 left-0 transform translate-y-full w-56 pt-6">
              <div class="p-2 bg-white border-2 border-black rounded-md shadow"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </div>
          </button>
        </li>
        <li class="mr-6">
          <button class="relative group inline-flex items-center text-left text-base font-bold text-black hover:text-indigo-500">
            <span class="mr-2">Collection</span>
            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
            </svg>
            <div class="hidden group-hover:block absolute z-50 bottom-0 left-0 transform translate-y-full w-56 pt-6">
              <div class="p-2 bg-white border-2 border-black rounded-md shadow"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </div>
          </button>
        </li>
        <li class="mr-6"><a class="inline-block font-bold text-gray-900 hover:text-indigo-500" href="#">Story</a></li>
        <li><a class="inline-block font-bold text-gray-900 hover:text-indigo-500" href="#">Brand</a></li>
      </ul>
    </div>
    <div class="hidden lg:block w-auto">
      <a class="inline-block mr-8 text-gray-900 hover:text-indigo-500 transition duration-150" href="#">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M19.24 5.58006H18.84L15.46 2.20006C15.19 1.93006 14.75 1.93006 14.47 2.20006C14.2 2.47006 14.2 2.91006 14.47 3.19006L16.86 5.58006H7.14L9.53 3.19006C9.8 2.92006 9.8 2.48006 9.53 2.20006C9.26 1.93006 8.82 1.93006 8.54 2.20006L5.17 5.58006H4.77C3.87 5.58006 2 5.58006 2 8.14006C2 9.11006 2.2 9.75006 2.62 10.1701C2.86 10.4201 3.15 10.5501 3.46 10.6201C3.75 10.6901 4.06 10.7001 4.36 10.7001H19.64C19.95 10.7001 20.24 10.6801 20.52 10.6201C21.36 10.4201 22 9.82006 22 8.14006C22 5.58006 20.13 5.58006 19.24 5.58006Z" fill="currentColor"></path>
          <path d="M19.0502 12H4.87016C4.25016 12 3.78016 12.55 3.88016 13.16L4.72016 18.3C5.00016 20.02 5.75015 22 9.08015 22H14.6902C18.0602 22 18.6602 20.31 19.0202 18.42L20.0302 13.19C20.1502 12.57 19.6802 12 19.0502 12ZM10.6102 18.45C10.6102 18.84 10.3002 19.15 9.92016 19.15C9.53016 19.15 9.22016 18.84 9.22016 18.45V15.15C9.22016 14.77 9.53016 14.45 9.92016 14.45C10.3002 14.45 10.6102 14.77 10.6102 15.15V18.45ZM14.8902 18.45C14.8902 18.84 14.5802 19.15 14.1902 19.15C13.8102 19.15 13.4902 18.84 13.4902 18.45V15.15C13.4902 14.77 13.8102 14.45 14.1902 14.45C14.5802 14.45 14.8902 14.77 14.8902 15.15V18.45Z" fill="currentColor"></path>
        </svg>
      </a>
      <a class="inline-block text-gray-900 hover:text-indigo-500 transition duration-150" href="#">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="currentColor"></path>
          <path d="M12.0002 14.5C6.99016 14.5 2.91016 17.86 2.91016 22C2.91016 22.28 3.13016 22.5 3.41016 22.5H20.5902C20.8702 22.5 21.0902 22.28 21.0902 22C21.0902 17.86 17.0102 14.5 12.0002 14.5Z" fill="currentColor"></path>
        </svg>
      </a>
    </div>
    <div class="lg:hidden ml-auto">
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3 18H21" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M3 12H21" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M3 6H21" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
    </div>
  </nav>
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center justify-between">
      <div class="w-full xl:w-2/5 px-4 mb-18 xl:mb-0 pt-20 xl:pt-32 xl:pb-44">
        <div class="max-w-md xl:max-w-lg 2xl:max-w-xl mx-auto">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <h1 class="font-heading text-3xl xs:text-4xl 2xl:text-5xl font-black mb-6">Take care of your performance every day.</h1>
                        <p class="max-w-md text-lg font-bold mb-12">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <h1 class="font-heading text-3xl xs:text-4xl 2xl:text-5xl font-black mb-6">Elevating Your Brand Every Day.</h1>
                        <p class="max-w-md text-lg font-bold mb-12">Crafting a Memorable Brand Identity Through Daily Dedication and Sustained Effort, Building Trust and Resonance with Your Audience Over Time.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <h1 class="font-heading text-3xl xs:text-4xl 2xl:text-5xl font-black mb-6">Cultivating Excellence in Performance.</h1>
                        <p class="max-w-md text-lg font-bold mb-12">Harnessing Daily Efforts to Nurture a Brand That Captivates, Infusing Each Interaction with Authenticity and Quality to Forge Lasting Connections.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                        <h1 class="font-heading text-3xl xs:text-4xl 2xl:text-5xl font-black mb-6">Daily Practices for Brand Development.</h1>
                        <p class="max-w-md text-lg font-bold mb-12">Sculpting a Resonant Brand Image through Consistent Effort, Fostering Growth and Recognition Through Daily Refinement and Attention to Detail.</p>
                    </div>
                    <div x-ref="slide5" class="flex-shrink-0 w-full p-3">
                        <h1 class="font-heading text-3xl xs:text-4xl 2xl:text-5xl font-black mb-6">Sustaining Excellence.</h1>
                        <p class="max-w-md text-lg font-bold mb-12">Nurturing Your Brand’s Reputation Through Daily Commitment, Cultivating a Culture of Excellence and Reliability to Inspire Loyalty and Confidence.</p>
                    </div>
                    <div x-ref="slide6" class="flex-shrink-0 w-full p-3">
                        <h1 class="font-heading text-3xl xs:text-4xl 2xl:text-5xl font-black mb-6">The Path to a Beloved Brand.</h1>
                        <p class="max-w-md text-lg font-bold mb-12">Embracing Daily Rituals to Cultivate an Exceptional Brand Experience, Infusing Every Interaction with Care and Purpose to Build Lasting Relationships and Recognition.</p>
                    </div>
                </div>
            </div>
          <div class="sm:flex mb-24 items-center">
            <a class="group relative inline-block h-12 w-full sm:w-48 mb-2 sm:mb-0 sm:mr-6 bg-blueGray-900 rounded-md" href="#">
              <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                <div class="flex h-full w-full items-center justify-center bg-green-600 border-2 border-black rounded-md">
                  <span class="text-base font-black text-black">Check our Catalog</span>
                </div>
              </div>
            </a>
            <a class="group relative inline-block h-12 w-full sm:w-36 bg-blueGray-900 rounded-md" href="#">
              <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                <div class="flex h-full w-full items-center justify-center bg-indigo-500 border-2 border-black rounded-md">
                  <span class="text-base font-black text-white">Start Buying</span>
                </div>
              </div>
            </a>
          </div>
          <div class="flex items-center">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block mr-3 w-2 h-2 border-2 rounded-full bg-green-500 border-green-500 hover:bg-green-500 hover:border-green-500" :class="{ 'bg-green-500 border-green-500': activeSlide == 0, 'border-black': activeSlide != 0 }"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block mr-3 w-2 h-2 border-2 rounded-full border-black hover:bg-green-500 hover:border-green-500" :class="{ 'bg-green-500 border-green-500': activeSlide == 1, 'border-black': activeSlide != 1 }"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block mr-3 w-2 h-2 border-2 rounded-full border-black hover:bg-green-500 hover:border-green-500" :class="{ 'bg-green-500 border-green-500': activeSlide == 2, 'border-black': activeSlide != 2 }"></button>
            <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="inline-block mr-3 w-2 h-2 border-2 rounded-full border-black hover:bg-green-500 hover:border-green-500" :class="{ 'bg-green-500 border-green-500': activeSlide == 3, 'border-black': activeSlide != 3 }"></button>
            <button x-on:click="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4" class="inline-block mr-3 w-2 h-2 border-2 rounded-full border-black hover:bg-green-500 hover:border-green-500" :class="{ 'bg-green-500 border-green-500': activeSlide == 4, 'border-black': activeSlide != 4 }"></button>
            <button x-on:click="activeSlide = 5, slideWidth = $refs['slide6'].offsetWidth * 5" class="inline-block mr-3 w-2 h-2 border-2 rounded-full border-black hover:bg-green-500 hover:border-green-500" :class="{ 'bg-green-500 border-green-500': activeSlide == 5, 'border-black': activeSlide != 5 }"></button>
          </div>
        </div>
      </div>
      <div class="w-full xl:w-3/5 px-4">
        <img class="img-fluid w-full max-w-md xl:max-w-xl 2xl:max-w-2xl mx-auto xl:mr-0" src="shopal-assets/images/four-photos-with-shapes.png" alt="">
      </div>
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 backdrop-blur-xl backdrop-filter bg-gray-900 bg-opacity-80"></div>
    <nav class="relative pt-7 pb-8 bg-white h-full overflow-y-auto">
      <div class="flex flex-col px-6 h-full">
        <a class="inline-block ml-4 mb-7" href="#">
          <img src="shopal-assets/logos/shopal-logo.svg" alt="">
        </a>
        <ul class="w-full mb-auto pb-16">
          <li class="mb-6">
            <button class="relative group inline-flex flex-wrap items-center text-left text-base font-bold text-black">
              <span class="mr-2">Category</span>
              <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
              </svg>
              <div class="hidden group-hover:block w-full pt-2 px-2"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </button>
          </li>
          <li class="mb-6">
            <button class="relative group inline-flex flex-wrap items-center text-left text-base font-bold text-black">
              <span class="mr-2">Pages</span>
              <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
              </svg>
              <div class="hidden group-hover:block w-full pt-2 px-2"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </button>
          </li>
          <li class="mb-6">
            <button class="relative group inline-flex flex-wrap items-center text-left text-base font-bold text-black">
              <span class="mr-2">Products</span>
              <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
              </svg>
              <div class="hidden group-hover:block w-full pt-2 px-2"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </button>
          </li>
          <li class="mb-6"><a class="inline-block pl-1 font-bold" href="#">Blog</a></li>
          <li class="mb-6"><a class="inline-block pl-1 font-bold" href="#">Shop</a></li>
          <li><a class="inline-block pl-1 font-bold" href="#">Contact</a></li>
        </ul>
        <div class="w-full">
          <button class="block w-full py-4 px-4 mb-4 font-bold border-2 border-gray-900 rounded-md shadow">Log in</button>
          <button class="block w-full py-4 px-4 mb-8 font-bold border-2 border-gray-900 rounded-md shadow text-gray-900 bg-green-500">Sign up</button>
          <p class="pl-2 text-sm">2022 © Shuffle</p>
        </div>
      </div>
    </nav>
  </div>
</section>