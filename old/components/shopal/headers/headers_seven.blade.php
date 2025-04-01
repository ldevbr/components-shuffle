<section class="relative overflow-hidden" x-data="{ mobileNavOpen: false, slideWidth: 0, activeSlide: 0, slideCount: 6 }">
  <nav class="flex h-20 px-6 items-center justify-between bg-white relative z-10">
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
      <a class="group inline-flex mr-8 items-center" href="#">
        <span class="text-green-500 transition duration-200">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.17496 16.6833C13.3217 16.6833 16.6833 13.3217 16.6833 9.17499C16.6833 5.02825 13.3217 1.66666 9.17496 1.66666C5.02822 1.66666 1.66663 5.02825 1.66663 9.17499C1.66663 13.3217 5.02822 16.6833 9.17496 16.6833Z" fill="currentColor"></path>
            <path d="M18.325 15.7917C18.05 15.2833 17.4666 15 16.6833 15C16.0916 15 15.5833 15.2417 15.2833 15.6583C14.9833 16.075 14.9166 16.6333 15.1 17.1917C15.4583 18.275 16.0833 18.5167 16.425 18.5583C16.475 18.5667 16.525 18.5667 16.5833 18.5667C16.95 18.5667 17.5166 18.4083 18.0666 17.5833C18.5083 16.9417 18.5916 16.3 18.325 15.7917Z" fill="currentColor"></path>
          </svg>
        </span>
        <span class="ml-2 font-bold text-gray-900 group-hover:text-indigo-500 transition duration-200">Search</span>
      </a>
      <a class="group inline-flex mr-8 items-center" href="#">
        <span class="text-green-500 transition duration-200">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.0333 4.65H15.7L12.8833 1.83333C12.6583 1.60833 12.2916 1.60833 12.0583 1.83333C11.8333 2.05833 11.8333 2.425 12.0583 2.65833L14.05 4.65H5.94996L7.94163 2.65833C8.16663 2.43333 8.16663 2.06666 7.94163 1.83333C7.71663 1.60833 7.34996 1.60833 7.11663 1.83333L4.30829 4.65H3.97496C3.22496 4.65 1.66663 4.65 1.66663 6.78333C1.66663 7.59166 1.83329 8.125 2.18329 8.475C2.38329 8.68333 2.62496 8.79166 2.88329 8.85C3.12496 8.90833 3.38329 8.91666 3.63329 8.91666H16.3666C16.625 8.91666 16.8666 8.9 17.1 8.85C17.8 8.68333 18.3333 8.18333 18.3333 6.78333C18.3333 4.65 16.775 4.65 16.0333 4.65Z" fill="currentColor"></path>
            <path d="M15.875 10H4.05838C3.54171 10 3.15005 10.4583 3.23338 10.9667L3.93338 15.25C4.16671 16.6833 4.79171 18.3333 7.56671 18.3333H12.2417C15.05 18.3333 15.55 16.925 15.85 15.35L16.6917 10.9917C16.7917 10.475 16.4 10 15.875 10ZM8.84171 15.375C8.84171 15.7 8.58338 15.9583 8.26671 15.9583C7.94171 15.9583 7.68338 15.7 7.68338 15.375V12.625C7.68338 12.3083 7.94171 12.0417 8.26671 12.0417C8.58338 12.0417 8.84171 12.3083 8.84171 12.625V15.375ZM12.4084 15.375C12.4084 15.7 12.15 15.9583 11.825 15.9583C11.5084 15.9583 11.2417 15.7 11.2417 15.375V12.625C11.2417 12.3083 11.5084 12.0417 11.825 12.0417C12.15 12.0417 12.4084 12.3083 12.4084 12.625V15.375Z" fill="currentColor"></path>
          </svg>
        </span>
        <span class="ml-2 font-bold text-gray-900 group-hover:text-indigo-500 transition duration-200">My cart</span>
      </a>
      <a class="group inline-flex items-center" href="#">
        <span class="text-green-500 transition duration-200">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.99992 9.99999C12.3011 9.99999 14.1666 8.13451 14.1666 5.83332C14.1666 3.53214 12.3011 1.66666 9.99992 1.66666C7.69873 1.66666 5.83325 3.53214 5.83325 5.83332C5.83325 8.13451 7.69873 9.99999 9.99992 9.99999Z" fill="currentColor"></path>
            <path d="M10 12.0833C5.82505 12.0833 2.42505 14.8833 2.42505 18.3333C2.42505 18.5667 2.60838 18.75 2.84172 18.75H17.1584C17.3917 18.75 17.575 18.5667 17.575 18.3333C17.575 14.8833 14.175 12.0833 10 12.0833Z" fill="currentColor"></path>
          </svg>
        </span>
        <span class="ml-2 font-bold text-gray-900 group-hover:text-indigo-500 transition duration-200">Login</span>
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
  <img class="hidden lg:block absolute top-0 right-0 img-fluid max-w-xl mt-32 xl:max-w-none" src="shopal-assets/images/shapes-with-photos.png" alt="">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-md xl:max-w-lg 2xl:max-w-xl mx-auto lg:mx-0 pt-20 lg:pt-32 lg:pb-44">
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
  <img class="lg:hidden img-fluid pl-5 ml-auto mt-24" src="shopal-assets/images/shapes-with-photos.png" alt="">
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