<section x-data="{ activeSlide: 1, slideCount: 3 }" class="bg-neutral-50 py-12 md:py-24">
  <div class="container mx-auto px-4">
    <h1 class="tracking-tight text-6xl sm:text-9xl xl:text-11xl font-semibold mb-10 max-w-sm md:max-w-lg lg:max-w-2xl xl:max-w-4xl font-heading">Our dedicated team of experts</h1>
    <p class="text-neutral-600 text-xl md:text-2xl font-semibold mb-16 md:mb-32 tracking-tight">At the heart of our success is a diverse and talented team.</p>
    <div class="mb-20 overflow-hidden">
      <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
        <div class="inline-block w-full whitespace-normal">
          <div class="flex flex-wrap -m-1">
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Team leader</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar4.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Laureen Smith</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Co-Founder</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Creative</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar2.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Henrick Beeman</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Co-Founder</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Creative and Realist</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar3.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Hannah I. Keaton</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Creative Director</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Artist</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar4.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Cola Puncianno</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Photographer</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
          </div>
        </div>
        <div class="inline-block w-full whitespace-normal">
          <div class="flex flex-wrap -m-1">
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Team leader</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar4.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Ethan Blackwell</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">PM</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Creative</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar2.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Oliver Hawthorne</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Designer</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Creative and Realist</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar3.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Sophia Carmichael</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Creative Director</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Artist</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar4.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Grace Mont</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Product Designer</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
          </div>
        </div>
        <div class="inline-block w-full whitespace-normal">
          <div class="flex flex-wrap -m-1">
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Team leader</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar4.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Isabella Sterling</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Support</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Creative</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar2.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Mason Archer</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Co-Founder</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Creative and Realist</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar3.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Ava Kensington</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Backend Developer</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-1">
              <div class="bg-neutral-100 rounded-t-3xl border-b border-neutral-200 px-10 py-4">
                <h2 class="text-neutral-600 text-2xl font-semibold tracking-tight font-heading">Artist</h2>
              </div>
              <div class="bg-white rounded-b-3xl py-10 px-8">
                <img class="mb-4 w-32 h-32 object-cover rounded-full" src="mirga-assets/images/team/avatar4.png" alt="">
                <h2 class="text-3xl font-semibold mb-2 tracking-tight font-heading">Maya Winslow</h2>
                <p class="text-neutral-600 text-xl font-medium mb-6 tracking-tight">Photographer</p>
                <div class="flex flex-wrap -m-1.5 mb-8">
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.59391 18.8946V12.6047H6.30815V10.002H8.59391V8.01827C8.59391 5.76115 9.93802 4.51549 11.9934 4.51549C12.9781 4.51549 14.0083 4.69145 14.0083 4.69145V6.9068H12.8731C11.7542 6.9068 11.4062 7.60179 11.4062 8.31323V10.002H13.902L13.5033 12.6047H11.4062V18.8946C15.7088 18.2194 19 14.4951 19 10.0019C19 5.03029 14.9706 1 10 1C5.02944 1 1 5.03029 1 10.0019C1 14.4951 4.29123 18.2194 8.59391 18.8946Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M19.0837 5.83317C19.0837 3.11983 16.8803 0.916504 14.167 0.916504H5.83366C3.12033 0.916504 0.916992 3.11983 0.916992 5.83317V14.1665C0.916992 16.8798 3.12033 19.0832 5.83366 19.0832H14.167C16.8803 19.0832 19.0837 16.8798 19.0837 14.1665V5.83317ZM17.5837 5.83317V14.1665C17.5837 16.0523 16.0528 17.5832 14.167 17.5832H5.83366C3.94783 17.5832 2.41699 16.0523 2.41699 14.1665V5.83317C2.41699 3.94733 3.94783 2.41649 5.83366 2.41649H14.167C16.0528 2.41649 17.5837 3.94733 17.5837 5.83317ZM14.0753 9.36484C13.8128 7.59067 12.4095 6.18733 10.6353 5.92483C10.437 5.89483 10.237 5.88067 10.0362 5.88067C7.79616 5.88067 5.95282 7.724 5.95282 9.964C5.95282 12.204 7.79616 14.0473 10.0362 14.0473C12.2762 14.0473 14.1195 12.204 14.1195 9.964C14.1195 9.76317 14.1053 9.56317 14.0753 9.36484ZM12.592 9.58483C12.6103 9.71066 12.6195 9.83733 12.6195 9.964C12.6195 11.3807 11.4537 12.5473 10.0362 12.5473C8.61949 12.5473 7.45283 11.3807 7.45283 9.964C7.45283 8.5465 8.61949 7.38066 10.0362 7.38066C10.1628 7.38066 10.2895 7.38983 10.4153 7.40816C11.5378 7.57483 12.4253 8.46233 12.592 9.58483ZM14.5837 4.6665C14.9978 4.6665 15.3337 5.00233 15.3337 5.4165C15.3337 5.83067 14.9978 6.16649 14.5837 6.16649C14.1695 6.16649 13.8337 5.83067 13.8337 5.4165C13.8337 5.00233 14.1695 4.6665 14.5837 4.6665Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-auto p-1.5">
                    <a class="inline-flex items-center justify-center w-12 h-12 bg-neutral-50 hover:bg-opacity-80 rounded-full transition duration-200" href="#">
                      <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.82161 6.98736L15.9648 0H14.5092L9.17271 6.06576L4.91356 0H0L6.44212 9.17332L0 16.5H1.45554L7.08757 10.0929L11.5864 16.5H16.5L9.82161 6.98736ZM7.82739 9.25385L7.17367 8.33982L1.98044 1.07371H4.21644L8.40878 6.93987L9.05974 7.8539L14.5085 15.4786H12.2725L7.82739 9.25385Z" fill="#19191B"></path>
                      </svg>
                    </a>
                  </div>
                </div>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="flex justify-center gap-4">
      <a x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="inline-flex items-center justify-center focus:ring-4 focus:ring-neutral-400 rounded-lg h-16 bg-neutral-900 hover:bg-opacity-90 transition duration-200 px-4 py-6" href="#">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
        </svg>
      </a>
      <a x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="inline-flex items-center justify-center focus:ring-4 focus:ring-neutral-400 rounded-lg h-16 bg-neutral-900 hover:bg-opacity-90 transition duration-200 px-4 py-6" href="#">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
        </svg>
      </a>
    </div>
  </div>
</section>