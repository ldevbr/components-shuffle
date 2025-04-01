<section class="bg-neutral-50 py-12 md:py-24">
  <div class="container mx-auto px-4">
    <h1 class="text-6xl sm:text-9xl xl:text-11xl font-semibold mb-10 relative max-w-xs sm:max-w-sm md:max-w-xl xl:max-w-2xl font-heading">
      <span class="mr-3">Have</span>
      <span class="relative inline-block">
        <span class="relative z-10">questions?</span>
        <span class="absolute -bottom-2 left-0 h-2.5 w-full bg-green-100 rounded-full"></span>
      </span>
    </h1>
    <p class="text-neutral-600 text-2xl font-semibold tracking-tight mb-18">Your journey to digital excellence starts here.</p>
    <div class="flex flex-wrap -m-2 mb-16">
      <div class="w-full md:w-1/2 xl:w-1/3 p-2">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 mb-4" x-data="{ accordion: false }">
          <div class="flex items-start justify-between gap-2">
            <h2 class="text-4xl font-semibold max-w-xs font-heading">What services does Migra offer?</h2>
            <button class="text-green-100 hover:text-green-200 transition duration-200" x-on:click="accordion = !accordion">
                <div class="hidden" :class="{ 'hidden': !accordion }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="#19191B"></rect>
                    </svg>
                </div>
                <div :class="{ 'hidden': accordion }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                      <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                      <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="#19191B"></path>
                    </svg>
                </div>
            </button>
          </div>
          <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
            <p class="text-neutral-600 text-lg font-medium tracking-tight max-w-sm mt-6">It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
          </div>
        </div>
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 mb-4" x-data="{ accordion: false }">
            <div class="flex items-start justify-between gap-2">
              <h2 class="text-4xl font-semibold max-w-xs font-heading">How can I get started with Migra?</h2>
              <button class="text-green-100 hover:text-green-200 transition duration-200" x-on:click="accordion = !accordion">
                  <div class="hidden" :class="{ 'hidden': !accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                          <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                          <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="#19191B"></rect>
                      </svg>
                  </div>
                  <div :class="{ 'hidden': accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="#19191B"></path>
                      </svg>
                  </div>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
              <p class="text-neutral-600 text-lg font-medium tracking-tight max-w-sm mt-6">It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
          <div class="bg-white rounded-3xl px-10 pt-10 pb-16 mb-4" x-data="{ accordion: false }">
            <div class="flex items-start justify-between gap-2">
              <h2 class="text-4xl font-semibold max-w-xs font-heading">Do I need a big budget for digital marketing?</h2>
              <button class="text-green-100 hover:text-green-200 transition duration-200" x-on:click="accordion = !accordion">
                  <div class="hidden" :class="{ 'hidden': !accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                          <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                          <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="#19191B"></rect>
                      </svg>
                  </div>
                  <div :class="{ 'hidden': accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="#19191B"></path>
                      </svg>
                  </div>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
              <p class="text-neutral-600 text-lg font-medium tracking-tight max-w-sm mt-6">It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
          <div class="bg-white rounded-3xl px-10 pt-10 pb-16 mb-4" x-data="{ accordion: false }">
            <div class="flex items-start justify-between gap-2">
              <h2 class="text-4xl font-semibold max-w-xs font-heading">Do I need a big budget for digital marketing?</h2>
              <button class="text-green-100 hover:text-green-200 transition duration-200" x-on:click="accordion = !accordion">
                  <div class="hidden" :class="{ 'hidden': !accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                          <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                          <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="#19191B"></rect>
                      </svg>
                  </div>
                  <div :class="{ 'hidden': accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="#19191B"></path>
                      </svg>
                  </div>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
              <p class="text-neutral-600 text-lg font-medium tracking-tight max-w-sm mt-6">It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-2/3 p-2">
        <div class="flex flex-col h-full">
          <div class="mb-4">
            <img class="h-full w-full object-cover rounded-3xl" style="height: 820px;" src="mirga-assets/images/faq/picture4.png" alt="">
          </div>
          <div class="bg-white rounded-3xl px-10 pt-10 pb-16 mb-4" x-data="{ accordion: false }">
            <div class="flex items-start justify-between gap-2">
              <h2 class="text-4xl font-semibold max-w-lg font-heading">Do I need a big budget for digital marketing?</h2>
              <button class="text-green-100 hover:text-green-200 transition duration-200" x-on:click="accordion = !accordion">
                  <div class="hidden" :class="{ 'hidden': !accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                          <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                          <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="#19191B"></rect>
                      </svg>
                  </div>
                  <div :class="{ 'hidden': accordion }">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="#19191B"></path>
                      </svg>
                  </div>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
              <p class="text-neutral-600 text-lg font-medium tracking-tight max-w-lg mt-6">It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-lg text-white bg-neutral-900 hover:bg-neutral-800 focus:bg-neutral-800 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
  </div>
</section>