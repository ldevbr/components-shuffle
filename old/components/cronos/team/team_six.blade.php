<section class="py-20" x-data="{ activeSlide: 1, slideCount: 4 }">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="bg-yellow-100 px-2 py-1 text-xs font-bold inline-block">Lorem ipsum</div>
        </div>
        <h1 class="font-heading text-center text-4xl lg:text-5xl font-bold mb-4 max-w-3xl mx-auto">Lorem ipsum dolor sit amet consectutar</h1>
        <p class="text-gray-600 text-center mb-12 max-w-2xl mx-auto">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
        <div class="flex flex-wrap items-center justify-center mb-16">
            <div class="hidden lg:block">
                <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="w-16 h-16 mt-24 bg-green-500 flex items-center justify-center">
                  <svg class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.70711 12H18.5C18.7761 12 19 12.2239 19 12.5C19 12.7761 18.7761 13 18.5 13H8.70711L11.8536 16.1464C12.0488 16.3417 12.0488 16.6583 11.8536 16.8536C11.6583 17.0488 11.3417 17.0488 11.1464 16.8536L7.14645 12.8536C6.95118 12.6583 6.95118 12.3417 7.14645 12.1464L11.1464 8.14645C11.3417 7.95118 11.6583 7.95118 11.8536 8.14645C12.0488 8.34171 12.0488 8.65829 11.8536 8.85355L8.70711 12Z" fill="white"></path>
                  </svg>
                </button>
            </div>
            <div class="mb-10 flex lg:hidden justify-center w-full">
                <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="w-16 h-16 bg-green-500 flex items-center justify-center mr-4">
                    <svg class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.70711 12H18.5C18.7761 12 19 12.2239 19 12.5C19 12.7761 18.7761 13 18.5 13H8.70711L11.8536 16.1464C12.0488 16.3417 12.0488 16.6583 11.8536 16.8536C11.6583 17.0488 11.3417 17.0488 11.1464 16.8536L7.14645 12.8536C6.95118 12.6583 6.95118 12.3417 7.14645 12.1464L11.1464 8.14645C11.3417 7.95118 11.6583 7.95118 11.8536 8.14645C12.0488 8.34171 12.0488 8.65829 11.8536 8.85355L8.70711 12Z" fill="white"></path>
                    </svg>
                </button>
                <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="w-16 h-16 bg-green-500 flex items-center justify-center">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M17.2929 13H7.5C7.22386 13 7 12.7761 7 12.5C7 12.2239 7.22386 12 7.5 12H17.2929L14.1464 8.85355C13.9512 8.65829 13.9512 8.34171 14.1464 8.14645C14.3417 7.95118 14.6583 7.95118 14.8536 8.14645L18.8536 12.1464C19.0488 12.3417 19.0488 12.6583 18.8536 12.8536L14.8536 16.8536C14.6583 17.0488 14.3417 17.0488 14.1464 16.8536C13.9512 16.6583 13.9512 16.3417 14.1464 16.1464L17.2929 13Z" fill="white"></path>
                    </svg>
                </button>
            </div>
            <div class="flex-1 w-full pt-24">
                <div class="relative bg-gray-50 px-12 pb-12 pt-24 lg:mx-12">
                    <div class="absolute top-0 right-0 left-0 -mt-18">
                        <img class="mx-auto block object-cover w-36 h-36" src="https://images.unsplash.com/photo-1568602471122-7832951cc4c5?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                    </div>
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                            <div class="flex-shrink-0 px-4 w-full">
                                <h2 class="text-green-500 text-xl font-bold text-center mb-1">Ian Brown</h2>
                                <h2 class="text-center font-bold mb-4">CEO &amp; CTO</h2>
                                <p class="text-center text-gray-500 max-w-xl mx-auto">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <h2 class="text-green-500 text-xl font-bold text-center mb-1">Darrell Steward</h2>
                                <h2 class="text-center font-bold mb-4">CEO &amp; Founder</h2>
                                <p class="text-center text-gray-500 max-w-xl mx-auto">Vivamus ultricies velit eget justo finibus, vel dictum purus eleifend. Integer a justo vel mauris maximus eleifend nec in elit.</p>
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <h2 class="text-green-500 text-xl font-bold text-center mb-1">Esther Howards</h2>
                                <h2 class="text-center font-bold mb-4">Co-Founder &amp; Chief Operating Officer</h2>
                                <p class="text-center text-gray-500 max-w-xl mx-auto">Fusce euismod nisi eu lorem pharetra, eget volutpat sem scelerisque. Nullam vestibulum magna et turpis commodo, sed vestibulum nulla suscipit.</p>
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <h2 class="text-green-500 text-xl font-bold text-center mb-1">Michael Johnson</h2>
                                <h2 class="text-center font-bold mb-4">Chief Technology Officer</h2>
                                <p class="text-center text-gray-500 max-w-xl mx-auto">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hidden lg:block">
                <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="w-16 h-16 mt-24 bg-green-500 flex items-center justify-center">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M17.2929 13H7.5C7.22386 13 7 12.7761 7 12.5C7 12.2239 7.22386 12 7.5 12H17.2929L14.1464 8.85355C13.9512 8.65829 13.9512 8.34171 14.1464 8.14645C14.3417 7.95118 14.6583 7.95118 14.8536 8.14645L18.8536 12.1464C19.0488 12.3417 19.0488 12.6583 18.8536 12.8536L14.8536 16.8536C14.6583 17.0488 14.3417 17.0488 14.1464 16.8536C13.9512 16.6583 13.9512 16.3417 14.1464 16.1464L17.2929 13Z" fill="white"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div class="flex justify-center gap-2">
            <button x-on:click="activeSlide=1" class="w-3 h-3 bg-gray-100 transform rotate-45" :class="{'bg-green-500': activeSlide==1, 'bg-gray-100': activeSlide!=1}"></button>
            <button x-on:click="activeSlide=2" class="w-3 h-3 bg-gray-100 transform rotate-45" :class="{'bg-green-500': activeSlide==2, 'bg-gray-100': activeSlide!=2}"></button>
            <button x-on:click="activeSlide=3" class="w-3 h-3 bg-gray-100 transform rotate-45" :class="{'bg-green-500': activeSlide==3, 'bg-gray-100': activeSlide!=3}"></button>
            <button x-on:click="activeSlide=4" class="w-3 h-3 bg-gray-100 transform rotate-45" :class="{'bg-green-500': activeSlide==4, 'bg-gray-100': activeSlide!=4}"></button>
        </div>
    </div>
</section>