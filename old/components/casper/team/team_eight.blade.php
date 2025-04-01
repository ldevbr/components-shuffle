<section x-data="{ showContent: false }" class="relative p-8 bg-body overflow-hidden">
  <div class="relative py-20 overflow-hidden rounded-3xl">
    <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/gradient-color-bg.png" alt="">
    <div class="relative container mx-auto px-4">
      <div class="flex flex-wrap -mx-4">
        <div class="relative w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
          <img class="absolute top-0 right-0 -mt-12 xs:-mt-0 w-52 xs:w-auto xs:mr-20" src="casper-assets/team/chip-side.png" alt="">
          <div class="relative pt-40 xs:pt-52 lg:pb-40 max-w-lg mx-auto lg:mx-0">
            <h2 class="max-w-md font-heading text-4xl xs:text-5xl sm:text-6xl font-medium tracking-tight mb-6">Meet our amazing Team</h2>
            <p class="text-xl text-gray-500 tracking-tight mb-8">Mi turpis turpis in justo pellentesque id nibh praesent.</p>
            <a x-show="!showContent" x-on:click.prevent="showContent = true" class="group inline-flex w-full md:w-auto h-14 px-7 items-center justify-center text-base font-medium text-black hover:text-white bg-violet-500 hover:bg-violet-600 transition duration-200 rounded-full" href="#">
              <span class="mr-2">SHOW ALL PEOPLE</span>
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.9199 6.62C17.8185 6.37565 17.6243 6.18147 17.3799 6.08C17.2597 6.02876 17.1306 6.00158 16.9999 6H6.99994C6.73472 6 6.48037 6.10536 6.29283 6.29289C6.1053 6.48043 5.99994 6.73478 5.99994 7C5.99994 7.26522 6.1053 7.51957 6.29283 7.70711C6.48037 7.89464 6.73472 8 6.99994 8H14.5899L6.28994 16.29C6.19621 16.383 6.12182 16.4936 6.07105 16.6154C6.02028 16.7373 5.99414 16.868 5.99414 17C5.99414 17.132 6.02028 17.2627 6.07105 17.3846C6.12182 17.5064 6.19621 17.617 6.28994 17.71C6.3829 17.8037 6.4935 17.8781 6.61536 17.9289C6.73722 17.9797 6.86793 18.0058 6.99994 18.0058C7.13195 18.0058 7.26266 17.9797 7.38452 17.9289C7.50638 17.8781 7.61698 17.8037 7.70994 17.71L15.9999 9.41V17C15.9999 17.2652 16.1053 17.5196 16.2928 17.7071C16.4804 17.8946 16.7347 18 16.9999 18C17.2652 18 17.5195 17.8946 17.707 17.7071C17.8946 17.5196 17.9999 17.2652 17.9999 17V7C17.9984 6.86932 17.9712 6.74022 17.9199 6.62Z" fill="currentColor"></path>
              </svg>
            </a>
          </div>
        </div>
        <div class="relative w-full lg:w-1/2 px-4">
          <div class="max-w-lg md:max-w-none lg:max-w-xl 2xl:max-w-2xl mx-auto lg:mr-0">
            <div class="flex flex-wrap -mx-4">
              <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                <div class="relative flex items-end h-80 px-6 pt-6 pb-7 mb-8 rounded-3xl overflow-hidden">
                  <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/people-photos-1.png" alt="">
                  <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
                  <div class="relative">
                    <span class="block text-xl text-white font-medium">Dianne Russell</span>
                    <span class="block text-base text-gray-500 font-medium">CEO &amp; Founder</span>
                  </div>
                </div>
                <div class="relative flex items-end h-80 px-6 pt-6 pb-7 mb-8 rounded-3xl overflow-hidden">
                  <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/people-photos-2.png" alt="">
                  <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
                  <div class="relative">
                    <span class="block text-xl text-white font-medium">Bessie Cooper</span>
                    <span class="block text-base text-gray-500 font-medium">Marketing Manager</span>
                  </div>
                </div>
                <div x-show="showContent" class="visibility-item">
                  <div class="relative flex items-end h-80 px-6 pt-6 pb-7 rounded-3xl overflow-hidden">
                    <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/people-photos-3.png" alt="">
                    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
                    <div class="relative">
                      <span class="block text-xl text-white font-medium">Mason Ramirez</span>
                      <span class="block text-base text-gray-500 font-medium">PM</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="w-full md:w-1/2 px-4 md:pt-18">
                <div class="relative flex items-end h-80 px-6 pt-6 pb-7 mb-8 rounded-3xl overflow-hidden">
                  <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/people-photos-3.png" alt="">
                  <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
                  <div class="relative">
                    <span class="block text-xl text-white font-medium">Kathryn Murphy</span>
                    <span class="block text-base text-gray-500 font-medium">Tech Lead</span>
                  </div>
                </div>
                <div class="relative flex items-end h-80 px-6 pt-6 pb-7 mb-8 rounded-3xl overflow-hidden">
                  <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/people-photos-4.png" alt="">
                  <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
                  <div class="relative">
                    <span class="block text-xl text-white font-medium">Ralph Edwards</span>
                    <span class="block text-base text-gray-500 font-medium">Product Designer</span>
                  </div>
                </div>
                <div x-show="showContent" class="visibility-item">
                  <div class="relative flex items-end h-80 px-6 pt-6 pb-7 rounded-3xl overflow-hidden">
                    <img class="absolute top-0 left-0 w-full h-full object-cover" src="casper-assets/team/people-photos-2.png" alt="">
                    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-black to-transparent"></div>
                    <div class="relative">
                      <span class="block text-xl text-white font-medium">Logan Hayes</span>
                      <span class="block text-base text-gray-500 font-medium">Designer</span>
                    </div>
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