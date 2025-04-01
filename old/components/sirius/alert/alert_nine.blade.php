<section x-data="{ open: true }" :class="{'hidden': !open}">
    <div class="bg-blue-500 py-10 px-10 lg:px-20">
        <div class="container mx-auto px-4">
            <div class="lg:hidden">
                <button class="block ml-auto" x-on:click="open=false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g clip-path="url(#clip0_708_3760)">
                          <path d="M15.625 4.375L4.375 15.625" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                          <path d="M15.625 15.625L4.375 4.375" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                        <defs>
                          <clipPath id="clip0_708_3760">
                            <rect width="20" height="20" fill="white"></rect>
                          </clipPath>
                        </defs>
                    </svg>
                </button>
            </div>
            <div class="flex flex-wrap justify-between gap-6 mt-6 lg:mt-0">
                <div class="flex items-center flex-wrap gap-4">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_708_3594)">
                              <path d="M10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10C2.5 14.1421 5.85786 17.5 10 17.5Z" stroke="#2796CE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M9.375 9.375H10V13.75H10.625" stroke="#2796CE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M10 7.5C10.5178 7.5 10.9375 7.08027 10.9375 6.5625C10.9375 6.04473 10.5178 5.625 10 5.625C9.48223 5.625 9.0625 6.04473 9.0625 6.5625C9.0625 7.08027 9.48223 7.5 10 7.5Z" fill="#2796CE"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_708_3594">
                                <rect width="20" height="20" fill="white"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <p class="text-white font-medium text-sm">
                        <span>By clicking on agree you agree with this.</span>
                        <a class="underline" href="#">Read more about our privacy policy.</a>
                    </p>
                </div>
                <div class="flex items-center flex-wrap gap-2 w-full sm:w-auto">
                    <div class="flex flex-wrap gap-4 lg:mr-6 w-full sm:w-auto">
                        <a href="#" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-2 rounded-2xl text-white text-sm font-medium border border-white border-opacity-20 shadow-sm bg-white bg-opacity-10 hover:bg-opacity-20 focus:ring focus:ring-white focus:ring-opacity-30 transition duration-200">
                            <span class="mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                    <g clip-path="url(#clip0_708_3423)">
                                      <path d="M6.375 8.06219L1.875 8.06221" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                      <path d="M10.125 8.06221L7.875 8.06219" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                      <path d="M3.375 3.93724L1.875 3.93716" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                      <path d="M10.125 3.93716L4.875 3.93724" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                      <path d="M4.875 2.81219V5.0622" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                      <path d="M7.875 9.18719V6.93719" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </g>
                                    <defs>
                                      <clipPath id="clip0_708_3423">
                                        <rect width="12" height="12" fill="white"></rect>
                                      </clipPath>
                                    </defs>
                                </svg>
                            </span>
                            <span>Manage cookies</span>
                        </a>
                        <a href="#" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-2 rounded-2xl text-white text-sm font-medium shadow-sm bg-red-500 hover:bg-red-600 focus:ring focus:ring-red-400 transition duration-200">
                            <span class="mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                    <g clip-path="url(#clip0_708_3354)">
                                      <path d="M10.125 3.37524L4.875 8.62501L2.25 6.00024" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </g>
                                    <defs>
                                      <clipPath id="clip0_708_3354">
                                        <rect width="12" height="12" fill="white"></rect>
                                      </clipPath>
                                    </defs>
                                </svg>
                            </span>
                            <span>Accept cookies</span>
                        </a>
                    </div>
                    <div class="hidden lg:block">
                        <button x-on:click="open=false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <g clip-path="url(#clip0_708_3760)">
                                  <path d="M15.625 4.375L4.375 15.625" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                  <path d="M15.625 15.625L4.375 4.375" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                                <defs>
                                  <clipPath id="clip0_708_3760">
                                    <rect width="20" height="20" fill="white"></rect>
                                  </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>