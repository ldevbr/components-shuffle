<section class="py-20" x-data="{ activeSlide: 1, slideCount: 3 }">
    <div class="container mx-auto px-4">
        <div class="bg-yellow-100 inline-block px-2 py-1 mb-6 text-xs font-bold">Lorem ipsum</div>
        <div class="flex items-center justify-between gap-4 flex-wrap mb-8">
            <h1 class="font-heading text-4xl lg:text-5xl font-bold max-w-md lg:max-w-xl">Lorem ipsum dolor sit amet consectutar</h1>
            <div class="flex">
                <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="w-16 h-16 bg-gray-100 flex items-center justify-center mr-4">
                    <svg class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.70711 12H18.5C18.7761 12 19 12.2239 19 12.5C19 12.7761 18.7761 13 18.5 13H8.70711L11.8536 16.1464C12.0488 16.3417 12.0488 16.6583 11.8536 16.8536C11.6583 17.0488 11.3417 17.0488 11.1464 16.8536L7.14645 12.8536C6.95118 12.6583 6.95118 12.3417 7.14645 12.1464L11.1464 8.14645C11.3417 7.95118 11.6583 7.95118 11.8536 8.14645C12.0488 8.34171 12.0488 8.65829 11.8536 8.85355L8.70711 12Z" fill="#1C1917"></path>
                    </svg>
                </button>
                <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="w-16 h-16 bg-gray-100 flex items-center justify-center">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M17.2929 13H7.5C7.22386 13 7 12.7761 7 12.5C7 12.2239 7.22386 12 7.5 12H17.2929L14.1464 8.85355C13.9512 8.65829 13.9512 8.34171 14.1464 8.14645C14.3417 7.95118 14.6583 7.95118 14.8536 8.14645L18.8536 12.1464C19.0488 12.3417 19.0488 12.6583 18.8536 12.8536L14.8536 16.8536C14.6583 17.0488 14.3417 17.0488 14.1464 16.8536C13.9512 16.6583 13.9512 16.3417 14.1464 16.1464L17.2929 13Z" fill="#1C1917"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div class="flex justify-center">
        <div class="w-full hidden lg:block">
            <img class="w-full object-cover opacity-50" style="height: 512px;" src="https://images.unsplash.com/photo-1488751045188-3c55bbf9a3fa?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
        </div>
        <div class="px-6">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                    <div class="flex-shrink-0 px-4 w-full">
                        <div class="w-full">
                            <div class="mb-8 relative" style="height: 512px;">
                                <img class="absolute bottom-0 left-0 z-10" src="cronos-assets/elements/light-warning-dark-green.svg" alt="">
                                <img class="absolute top-0 right-0 z-10" src="cronos-assets/elements/dark-green-dark-warning.svg" alt="">
                                <img class="w-full object-cover" style="height: 512px;" src="https://images.unsplash.com/photo-1598826859769-e62543ab62b0?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                            </div>
                            <h6 class="text-xl font-bold mb-4">Neque porro quisquam est</h6>
                            <p class="text-gray-500">Etiam pellentesque non nibh non pulvinar. Mauris posuere, tellus sit amet tempus vestibulum, erat augue imperdiet neque, quis rutrum odio sem vitae velit. Donec sodales nibh eu risus laoreet molestie.</p>
                        </div>
                    </div>
                    <div class="flex-shrink-0 px-4 w-full">
                        <div class="w-full">
                            <div class="mb-8 relative" style="height: 512px;">
                                <img class="absolute bottom-0 left-0 z-10" src="cronos-assets/elements/light-warning-dark-green.svg" alt="">
                                <img class="absolute top-0 right-0 z-10" src="cronos-assets/elements/dark-green-dark-warning.svg" alt="">
                                <img class="w-full object-cover" style="height: 512px;" src="https://images.unsplash.com/photo-1598826859769-e62543ab62b0?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                            </div>
                            <h6 class="text-xl font-bold mb-4">Vestibulum ante ipsum primis in faucibus orci</h6>
                            <p class="text-gray-500">Vivamus ultricies velit eget justo finibus, vel dictum purus eleifend. Integer a justo vel mauris maximus eleifend nec in elit. Sed vitae lorem vitae nulla vehicula consequat. Proin aliquet fermentum mauris, id lacinia ligula finibus at.</p>
                        </div>
                    </div>
                    <div class="flex-shrink-0 px-4 w-full">
                        <div class="w-full">
                            <div class="mb-8 relative" style="height: 512px;">
                                <img class="absolute bottom-0 left-0 z-10" src="cronos-assets/elements/light-warning-dark-green.svg" alt="">
                                <img class="absolute top-0 right-0 z-10" src="cronos-assets/elements/dark-green-dark-warning.svg" alt="">
                                <img class="w-full object-cover" style="height: 512px;" src="https://images.unsplash.com/photo-1598826859769-e62543ab62b0?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                            </div>
                            <h6 class="text-xl font-bold mb-4">Sed consequat justo non nulla feugiat, sit amet ornare nisi aliquet</h6>
                            <p class="text-gray-500">Fusce euismod nisi eu lorem pharetra, eget volutpat sem scelerisque. Nullam vestibulum magna et turpis commodo, sed vestibulum nulla suscipit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full hidden lg:block">
            <img class="w-full object-cover opacity-50" style="height: 512px;" src="https://images.unsplash.com/photo-1556761175-4b46a572b786?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=667&amp;q=80" alt="">
        </div>
    </div>
</section>