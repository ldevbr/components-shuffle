<section class="py-20" x-data="{ activeSlide: 1, slideCount: 3 }">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <img class="mb-8 w-16" src="cronos-assets/elements/quote.svg" alt="">
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                        <div class="flex-shrink-0 px-4 w-full">
                            <h2 class="font-heading text-4xl font-bold max-w-md mb-10">Lorem ipsum dolor sit amet consectutar domor at elis.</h2>
                            <p class="text-green-500 font-bold text-xl mb-1">Danny Bailey</p>
                            <p class="font-bold mb-10">CEO &amp; Founder</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h2 class="font-heading text-4xl font-bold max-w-md mb-10">Unlock Your Business Potential with Strategic Growth Subtitle</h2>
                            <p class="text-green-500 font-bold text-xl mb-1">Darrell Steward</p>
                            <p class="font-bold mb-10">Chief Operating Officer</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h2 class="font-heading text-4xl font-bold max-w-md mb-10">Master the Art of Branding for Business Success Subtitle</h2>
                            <p class="text-green-500 font-bold text-xl mb-1">Esther Howards</p>
                            <p class="font-bold mb-10">Chief Technology Officer</p>
                        </div>
                    </div>
                </div>
                <div class="flex">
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
            </div>
            <div class="w-full lg:w-1/2 relative p-4 lg:p-0">
                <div class="relative" style="height: 445px;">
                    <img class="absolute bottom-0 left-0 z-10 -ml-20" src="cronos-assets/elements/green-light-left.svg" alt="">
                    <img class="absolute top-0 right-0 z-10" src="cronos-assets/elements/dark-green-dark-warning.svg" alt="">
                    <img class="w-full object-cover" style="height: 445px" src="https://images.unsplash.com/photo-1568602471122-7832951cc4c5?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                </div>
                <img class="absolute hidden lg:block object-cover top-0 right-0 w-full opacity-60" style="width: 512px; height: 445px; margin-right: -550px;" src="https://images.unsplash.com/photo-1569124589354-615739ae007b?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
            </div>
        </div>
    </div>
</section>