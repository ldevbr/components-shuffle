<section x-data="{ showContent: false }" class="py-16 bg-neutral-50 overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/3 p-8">
        <h6 class="mb-6 text-5xl font-medium font-heading">Testimonials</h6>
        <p class="mb-16 text-2xl text-neutral-600 font-semibold tracking-tight max-w-xs">At the heart of our success is a diverse and talented team, united by a shared commitment to excellence.</p>
        <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-flex justify-center items-center text-center h-20 p-5 font-semibold tracking-tight text-2xl text-white bg-neutral-900 hover:bg-neutral-800 focus:bg-neutral-800 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
      </div>
      <div class="w-full md:w-2/3 p-8">
        <div class="flex flex-wrap -m-3">
          <div class="w-full xl:w-1/2 p-3">
            <div class="px-10 py-14 bg-white rounded-4xl">
              <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">Working with Migra has been a game-changer for our business. Their digital marketing strategies increased our online visibility and drove significant growth in traffic and conversions. Highly recommended!</p>
              <div class="flex flex-wrap items-end justify-between -m-4">
                <div class="w-auto p-4">
                  <p class="mb-1 text-xl font-medium tracking-tight">Savia Ellianson</p>
                  <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
                </div>
                <div class="w-auto p-4">
                  <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewBox="0 0 46 30" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="#19191B"></path>
                  </svg>
                </div>
              </div>
            </div>
            <div :class="{ 'hidden': !showContent }" class="hidden mt-6">
              <div class="px-10 py-14 bg-white rounded-4xl">
                <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">"We are absolutely thrilled with the exceptional team at Mirga, their outstanding work, and the incredible projects they've undertaken."</p>
                <div class="flex flex-wrap items-end justify-between -m-4">
                  <div class="w-auto p-4">
                    <p class="mb-1 text-xl font-medium tracking-tight">Stella Brighton</p>
                    <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
                  </div>
                  <div class="w-auto p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewBox="0 0 46 30" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="#19191B"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full xl:w-1/2 p-3">
            <div class="mb-6 px-10 py-14 bg-white rounded-4xl">
              <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">Fantastic team, fantastic work and fantastic projects. We’re very happy. So, yeah, was great!</p>
              <div class="flex flex-wrap items-end justify-between -m-4">
                <div class="w-auto p-4">
                  <p class="mb-1 text-xl font-medium tracking-tight">Elisa Wellington</p>
                  <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
                </div>
                <div class="w-auto p-4">
                  <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewBox="0 0 46 30" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="#19191B"></path>
                  </svg>
                </div>
              </div>
            </div>
            <div class="px-10 py-14 bg-white rounded-4xl">
              <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">We’re veerry happy. Fantastic team, fantastic work and fantastic projects. So, yeah, was great!</p>
              <div class="flex flex-wrap items-end justify-between -m-4">
                <div class="w-auto p-4">
                  <p class="mb-1 text-xl font-medium tracking-tight">Mark Johanson Jr</p>
                  <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
                </div>
                <div class="w-auto p-4">
                  <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewBox="0 0 46 30" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="#19191B"></path>
                  </svg>
                </div>
              </div>
            </div>
            <div :class="{ 'hidden': !showContent }" class="hidden mt-6">
              <div class="px-10 py-14 bg-white rounded-4xl">
                <p class="mb-10 text-4xl font-semibold tracking-tight max-w-xs">"We are overjoyed! An extraordinary team, phenomenal work, and projects that truly stand out. So, yes, it was an absolutely fantastic experience!"</p>
                <div class="flex flex-wrap items-end justify-between -m-4">
                  <div class="w-auto p-4">
                    <p class="mb-1 text-xl font-medium tracking-tight">Caleb Bennett</p>
                    <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
                  </div>
                  <div class="w-auto p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="30" viewBox="0 0 46 30" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M26.3542 0H45.5208V29.9479H33.5417V17.6979H26.3542V0ZM5.98959 0H0V18.6979H7.1875V29.9479H19.1667V0H5.98959Z" fill="#19191B"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>