<section class="bg-neutral-50 py-12 md:py-24">
  <div class="container mx-auto px-4">
    <h1 class="text-6xl sm:text-9xl xl:text-11xl font-semibold mb-12 text-center font-heading">
      <span>Have</span>
      <span class="bg-green-100 px-4 py-1 rounded-lg">questions?</span>
    </h1>
    <p class="text-neutral-600 text-2xl font-semibold mb-16 md:mb-32 text-center tracking-tight">Your journey to digital excellence starts here.</p>
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
          <div class="mb-4">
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
          <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">What services does Migra offer?</h6>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
              <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">How can I get started with Migra?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">Do I need a big budget for digital marketing?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">What is digital marketing, and why is it important for my business?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">How do I measure the success of my digital marketing campaigns?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">What services does Migra offer?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">What is digital marketing, and why is it important for my business?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">How do I measure the success of my digital marketing campaigns?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="bg-white rounded-3xl px-10 pt-10 pb-16 h-full" x-data="{ accordion: false }">
            <div class="mb-4">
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
            <h6 class="text-4xl font-semibold mb-6 max-w-xs font-heading">What services does Migra offer?</h6>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-neutral-600 text-lg font-medium max-w-sm tracking-tight">Digital marketing encompasses various online strategies to promote your business. It's essential because it allows you to reach a wider audience, track performance, and adapt your campaigns for better results.</p>
            </div>
          </div>
      </div>
    </div>
  </div>
</section>