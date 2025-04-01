<section class="py-24 md:py-36 bg-gray-50" x-data="{ activeSlide: 1, slideCount: 2 }">
    <div class="container mx-auto px-4">
        <h2 class="mb-12 md:mb-20 font-heading text-4xl md:text-5xl text-center font-bold">What others say about us</h2>
        <div class="md:hidden flex flex-wrap justify-center mb-16">
            <div class="w-auto p-4">
                <a href="#" x-on:click.prevent="activeSlide > 1 ? activeSlide -= 1 : activeSlide = 1" class="flex items-center justify-center w-14 h-14 text-gray-500 hover:text-white focus:text-white bg-white hover:bg-blue-500 focus:bg-blue-500 focus:ring focus:ring-blue-200 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M7.31536 13.7141C7.40574 13.6211 7.47747 13.5105 7.52643 13.3886C7.57538 13.2667 7.60059 13.1359 7.60059 13.0039C7.60059 12.8718 7.57538 12.7411 7.52643 12.6192C7.47747 12.4973 7.40574 12.3867 7.31536 12.2937L4.14286 9.00276L13.7857 9.00276C14.0415 9.00276 14.2867 8.89738 14.4676 8.70979C14.6484 8.5222 14.75 8.26777 14.75 8.00248C14.75 7.73719 14.6484 7.48277 14.4676 7.29518C14.2867 7.10759 14.0415 7.0022 13.7857 7.0022L4.14286 7.0022L7.31536 3.71127C7.40574 3.61828 7.47747 3.50765 7.52643 3.38576C7.57539 3.26387 7.60059 3.13312 7.60059 3.00107C7.60059 2.86903 7.57539 2.73828 7.52643 2.61639C7.47747 2.4945 7.40574 2.38386 7.31536 2.29087C7.13469 2.10457 6.89029 2 6.63553 2C6.38078 2 6.13638 2.10457 5.95571 2.29087L1.81893 6.59209C1.45675 6.96554 1.25215 7.47276 1.25 8.00248C1.25469 8.52874 1.4591 9.03187 1.81893 9.40288L5.95571 13.7041C6.13511 13.8917 6.37879 13.9981 6.63355 14C6.8883 14.0018 7.13341 13.8991 7.31536 13.7141Z" fill="currentColor"></path>
                    </svg>
                </a>
            </div>
            <div class="w-auto p-4">
                <a href="#" x-on:click.prevent="activeSlide < slideCount ? activeSlide += 1 : activeSlide = slideCount" class="flex items-center justify-center w-14 h-14 text-gray-500 hover:text-white focus:text-white bg-white hover:bg-blue-500 focus:bg-blue-500 focus:ring focus:ring-blue-200 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8.68464 2.28591C8.59426 2.3789 8.52253 2.48953 8.47357 2.61142C8.42461 2.73332 8.39941 2.86406 8.39941 2.99611C8.39941 3.12816 8.42461 3.2589 8.47357 3.38079C8.52253 3.50269 8.59426 3.61332 8.68464 3.70631L11.8571 6.99723L2.21429 6.99724C1.95854 6.99724 1.71327 7.10262 1.53243 7.29021C1.35159 7.4778 1.25 7.73223 1.25 7.99752C1.25 8.26281 1.35159 8.51723 1.53243 8.70482C1.71327 8.89241 1.95854 8.9978 2.21429 8.9978L11.8571 8.9978L8.68464 12.2887C8.59426 12.3817 8.52253 12.4923 8.47357 12.6142C8.42461 12.7361 8.39941 12.8669 8.39941 12.9989C8.39941 13.131 8.42461 13.2617 8.47357 13.3836C8.52253 13.5055 8.59426 13.6161 8.68464 13.7091C8.86531 13.8954 9.10971 14 9.36447 14C9.61922 14 9.86362 13.8954 10.0443 13.7091L14.1811 9.40791C14.5432 9.03446 14.7478 8.52724 14.75 7.99752C14.7453 7.47126 14.5409 6.96812 14.1811 6.59712L10.0443 2.29591C9.86489 2.10827 9.62121 2.0019 9.36645 2.00002C9.1117 1.99815 8.86659 2.10093 8.68464 2.28591Z" fill="currentColor"></path>
                    </svg>
                </a>
            </div>
        </div>
        <div class="flex items-center px-4 -m-10">
            <div class="hidden md:block w-auto p-10">
                <a href="#" x-on:click.prevent="activeSlide > 1 ? activeSlide -= 1 : activeSlide = 1" class="flex items-center justify-center w-14 h-14 text-gray-500 hover:text-white focus:text-white bg-white hover:bg-blue-500 focus:bg-blue-500 focus:ring focus:ring-blue-200 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M7.31536 13.7141C7.40574 13.6211 7.47747 13.5105 7.52643 13.3886C7.57538 13.2667 7.60059 13.1359 7.60059 13.0039C7.60059 12.8718 7.57538 12.7411 7.52643 12.6192C7.47747 12.4973 7.40574 12.3867 7.31536 12.2937L4.14286 9.00276L13.7857 9.00276C14.0415 9.00276 14.2867 8.89738 14.4676 8.70979C14.6484 8.5222 14.75 8.26777 14.75 8.00248C14.75 7.73719 14.6484 7.48277 14.4676 7.29518C14.2867 7.10759 14.0415 7.0022 13.7857 7.0022L4.14286 7.0022L7.31536 3.71127C7.40574 3.61828 7.47747 3.50765 7.52643 3.38576C7.57539 3.26387 7.60059 3.13312 7.60059 3.00107C7.60059 2.86903 7.57539 2.73828 7.52643 2.61639C7.47747 2.4945 7.40574 2.38386 7.31536 2.29087C7.13469 2.10457 6.89029 2 6.63553 2C6.38078 2 6.13638 2.10457 5.95571 2.29087L1.81893 6.59209C1.45675 6.96554 1.25215 7.47276 1.25 8.00248C1.25469 8.52874 1.4591 9.03187 1.81893 9.40288L5.95571 13.7041C6.13511 13.8917 6.37879 13.9981 6.63355 14C6.8883 14.0018 7.13341 13.8991 7.31536 13.7141Z" fill="currentColor"></path>
                    </svg>
                </a>
            </div>
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex transition-transform duration-500 ease-in-out">
                    <div class="flex-shrink-0 w-full px-6">
                        <div class="flex flex-wrap -m-5">
                            <div class="w-full lg:w-1/2 p-5">
                                <div class="bg-white overflow-hidden rounded-3xl">
                                    <div style="background: url('fily-assets/gradients/gradient-header.jpg'); background-size: cover;">
                                        <div class="py-6 px-10">
                                            <div class="flex flex-wrap -m-2">
                                                <div class="w-full md:flex-1 p-2">
                                                    <div class="flex flex-wrap items-center -m-3">
                                                        <div class="w-auto p-3">
                                                            <img class="h-18 obejct-cover rounded-2xl" src="fily-assets/testimonials/pic.jpg" alt="">
                                                        </div>
                                                        <div class="w-auto p-3">
                                                            <h3 class="font-heading text-xl text-white font-bold">Natasha Adams</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="w-full md:w-auto p-2">
                                                    <div class="inline-flex items-center px-2.5 h-8 bg-white rounded-xl gap-1">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5 mr-1.5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <span class="font-medium">4.9</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-14 px-10">
                                        <p class="mb-12 text-xl font-medium leading-relaxed">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante ipsum primis in faucibus orci.</p>
                                        <div class="mb-3 p-8 bg-green-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Advantages</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="p-8 bg-gray-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Defects</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Class aptent taciti sociosqu ad litora torquent</p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Proin condimentum orci tortor, faucibus auctor</p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full lg:w-1/2 p-5">
                                <div class="bg-white overflow-hidden rounded-3xl">
                                    <div style="background: url('fily-assets/gradients/gradient-header.jpg'); background-size: cover;">
                                        <div class="py-6 px-10">
                                            <div class="flex flex-wrap -m-2">
                                                <div class="w-full md:flex-1 p-2">
                                                    <div class="flex flex-wrap items-center -m-3">
                                                        <div class="w-auto p-3">
                                                            <img class="h-18 obejct-cover rounded-2xl" src="fily-assets/testimonials/pic2.jpg" alt="">
                                                        </div>
                                                        <div class="w-auto p-3">
                                                            <h3 class="font-heading text-xl text-white font-bold">Stephen Leblanc</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="w-full md:w-auto p-2">
                                                    <div class="inline-flex items-center px-2.5 h-8 bg-white rounded-xl gap-1">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5 mr-1.5" src="fily-assets/testimonials/star-half.svg" alt="">
                                                        <span class="font-medium">4.3</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-14 px-10">
                                        <p class="mb-12 text-xl font-medium leading-relaxed">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante ipsum primis in faucibus orci.</p>
                                        <div class="mb-3 p-8 bg-green-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Advantages</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="p-8 bg-gray-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Defects</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Class aptent taciti sociosqu ad litora torquent</p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Proin condimentum orci tortor, faucibus auctor</p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex-shrink-0 w-full px-6">
                        <div class="flex flex-wrap -m-5">
                            <div class="w-full lg:w-1/2 p-5">
                                <div class="bg-white overflow-hidden rounded-3xl">
                                    <div style="background: url('fily-assets/gradients/gradient-header.jpg'); background-size: cover;">
                                        <div class="py-6 px-10">
                                            <div class="flex flex-wrap -m-2">
                                                <div class="w-full md:flex-1 p-2">
                                                    <div class="flex flex-wrap items-center -m-3">
                                                        <div class="w-auto p-3">
                                                            <img class="h-18 obejct-cover rounded-2xl" src="fily-assets/testimonials/pic.jpg" alt="">
                                                        </div>
                                                        <div class="w-auto p-3">
                                                            <h3 class="font-heading text-xl text-white font-bold">Lily Johnson</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="w-full md:w-auto p-2">
                                                    <div class="inline-flex items-center px-2.5 h-8 bg-white rounded-xl gap-1">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5 mr-1.5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <span class="font-medium">4.9</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-14 px-10">
                                        <p class="mb-12 text-xl font-medium leading-relaxed">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante ipsum primis in faucibus orci.</p>
                                        <div class="mb-3 p-8 bg-green-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Advantages</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="p-8 bg-gray-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Defects</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Class aptent taciti sociosqu ad litora torquent</p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Proin condimentum orci tortor, faucibus auctor</p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full lg:w-1/2 p-5">
                                <div class="bg-white overflow-hidden rounded-3xl">
                                    <div style="background: url('fily-assets/gradients/gradient-header.jpg'); background-size: cover;">
                                        <div class="py-6 px-10">
                                            <div class="flex flex-wrap -m-2">
                                                <div class="w-full md:flex-1 p-2">
                                                    <div class="flex flex-wrap items-center -m-3">
                                                        <div class="w-auto p-3">
                                                            <img class="h-18 obejct-cover rounded-2xl" src="fily-assets/testimonials/pic2.jpg" alt="">
                                                        </div>
                                                        <div class="w-auto p-3">
                                                            <h3 class="font-heading text-xl text-white font-bold">Gareth Leblanc</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="w-full md:w-auto p-2">
                                                    <div class="inline-flex items-center px-2.5 h-8 bg-white rounded-xl gap-1">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                                        <img class="h-5 mr-1.5" src="fily-assets/testimonials/star-half.svg" alt="">
                                                        <span class="font-medium">4.3</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-14 px-10">
                                        <p class="mb-12 text-xl font-medium leading-relaxed">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante ipsum primis in faucibus orci.</p>
                                        <div class="mb-3 p-8 bg-green-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Advantages</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/plus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Cras sit amet nulla vel nulla euismod gravida </p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="p-8 bg-gray-50 rounded-3xl">
                                            <h3 class="mb-6 font-heading text-xl font-bold">Defects</h3>
                                            <ul>
                                                <li class="flex flex-wrap gap-3 mb-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Class aptent taciti sociosqu ad litora torquent</p>
                                                    </div>
                                                </li>
                                                <li class="flex flex-wrap gap-3">
                                                    <div class="w-auto">
                                                        <img class="relative top-0.5 h-5" src="fily-assets/testimonials/minus.svg" alt="">
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="text-gray-500 font-medium">Proin condimentum orci tortor, faucibus auctor</p>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hidden md:block w-auto p-10">
                <a href="#" x-on:click.prevent="activeSlide < slideCount ? activeSlide += 1 : activeSlide = slideCount" class="flex items-center justify-center w-14 h-14 text-gray-500 hover:text-white focus:text-white bg-white hover:bg-blue-500 focus:bg-blue-500 focus:ring focus:ring-blue-200 rounded-full transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8.68464 2.28591C8.59426 2.3789 8.52253 2.48953 8.47357 2.61142C8.42461 2.73332 8.39941 2.86406 8.39941 2.99611C8.39941 3.12816 8.42461 3.2589 8.47357 3.38079C8.52253 3.50269 8.59426 3.61332 8.68464 3.70631L11.8571 6.99723L2.21429 6.99724C1.95854 6.99724 1.71327 7.10262 1.53243 7.29021C1.35159 7.4778 1.25 7.73223 1.25 7.99752C1.25 8.26281 1.35159 8.51723 1.53243 8.70482C1.71327 8.89241 1.95854 8.9978 2.21429 8.9978L11.8571 8.9978L8.68464 12.2887C8.59426 12.3817 8.52253 12.4923 8.47357 12.6142C8.42461 12.7361 8.39941 12.8669 8.39941 12.9989C8.39941 13.131 8.42461 13.2617 8.47357 13.3836C8.52253 13.5055 8.59426 13.6161 8.68464 13.7091C8.86531 13.8954 9.10971 14 9.36447 14C9.61922 14 9.86362 13.8954 10.0443 13.7091L14.1811 9.40791C14.5432 9.03446 14.7478 8.52724 14.75 7.99752C14.7453 7.47126 14.5409 6.96812 14.1811 6.59712L10.0443 2.29591C9.86489 2.10827 9.62121 2.0019 9.36645 2.00002C9.1117 1.99815 8.86659 2.10093 8.68464 2.28591Z" fill="currentColor"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>