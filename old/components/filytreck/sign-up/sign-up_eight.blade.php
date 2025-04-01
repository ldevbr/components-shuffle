<section class="pt-24 pb-36 bg-black">
    <div class="container mx-auto px-4">
        <h3 class="mb-20 font-heading text-4xl font-medium text-center text-white">Already don't have an account?</h3>
        <div class="flex flex-wrap -m-2.5">
            <div class="w-full md:w-1/2 p-2.5">
                <div class="pt-20 pb-16 px-10 md:px-16 h-full bg-white bg-opacity-5 rounded-3xl">
                    <h3 class="mb-6 font-heading text-3xl font-medium text-white">Sign up</h3>
                    <form action="#" class="max-w-lg mx-auto">
                        <a href="#" class="inline-flex justify-center items-center text-center w-full mb-4 h-14 py-6 px-10 font-semibold text-white hover:text-white focus:text-white bg-transparent hover:bg-transparent focus:bg-bg-transparent border border-white border-opacity-40 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">
                            <img class="mr-3" src="fily-assets/sign-up/google-play.svg" alt="">
                            <span>Continue with Google</span>
                        </a>
                        <a href="#" class="inline-flex justify-center items-center text-center w-full mb-12 h-14 py-6 px-10 font-semibold text-white hover:text-white focus:text-white bg-transparent hover:bg-transparent focus:bg-bg-transparent border border-white border-opacity-40 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">
                            <img class="mr-3" src="fily-assets/sign-up/apple-white.svg" alt="">
                            <span>Continue with Apple</span>
                        </a>
                        <div class="flex flex-wrap items-center gap-4 mb-12">
                            <div class="flex-1">
                                <div class="h-px bg-white bg-opacity-40"></div>
                            </div>
                            <div class="w-auto">
                                <span class="text-white font-semibold">or</span>
                            </div>
                            <div class="flex-1">
                                <div class="h-px bg-white bg-opacity-40"></div>
                            </div>
                        </div>
                        <div class="flex flex-wrap -m-3 mb-7">
                            <div class="w-full p-3">
                                <label for="signup-input-04-1" class="mb-2 inline-block text-sm text-white font-medium">Email</label>
                                <input id="signup-input-04-1" type="text" placeholder="Enter your email" class="w-full px-6 h-14 bg-transparent font-semibold text-white placeholder-gray-500 outline-none border border-white border-opacity-40 focus:ring-4 focus:ring-blue-200 rounded-full transition duration-200">
                            </div>
                            <div class="w-full p-3">
                                <div class="relative">
                                    <label for="signup-input-04-2" class="mb-2 inline-block text-sm text-white font-medium">Password</label>
                                    <div class="relative" x-data="{ visible: false }">
                                        <input id="signup-input-04-2" :type="visible ? 'text': 'password'" type="password" placeholder="Your password" class="w-full px-6 pr-12 h-14 bg-transparent font-semibold text-white placeholder-gray-500 outline-none border border-white border-opacity-40 focus:ring-4 focus:ring-blue-200 rounded-full transition duration-200">
                                        <div x-on:click="visible = !visible" class="absolute right-6 top-1/2 transform -translate-y-1/2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                                <g clip-path="url(#clip0_474_138)">
                                                    <path d="M17.4527 7.06421C16.2894 5.16971 13.6434 1.99121 8.99943 1.99121C4.35543 1.99121 1.70943 5.16971 0.546178 7.06421C0.186574 7.64584 -0.00390625 8.31614 -0.00390625 8.99996C-0.00390625 9.68378 0.186574 10.3541 0.546178 10.9357C1.70943 12.8302 4.35543 16.0087 8.99943 16.0087C13.6434 16.0087 16.2894 12.8302 17.4527 10.9357C17.8123 10.3541 18.0028 9.68378 18.0028 8.99996C18.0028 8.31614 17.8123 7.64584 17.4527 7.06421ZM16.1739 10.1505C15.1749 11.775 12.9137 14.5087 8.99943 14.5087C5.08518 14.5087 2.82393 11.775 1.82493 10.1505C1.61128 9.80475 1.49812 9.40637 1.49812 8.99996C1.49812 8.59356 1.61128 8.19518 1.82493 7.84946C2.82393 6.22496 5.08518 3.49121 8.99943 3.49121C12.9137 3.49121 15.1749 6.22196 16.1739 7.84946C16.3876 8.19518 16.5007 8.59356 16.5007 8.99996C16.5007 9.40637 16.3876 9.80475 16.1739 10.1505Z" fill="#696D81"></path>
                                                    <path d="M9 5.25C8.25832 5.25 7.5333 5.46993 6.91661 5.88199C6.29993 6.29404 5.81928 6.87971 5.53545 7.56494C5.25162 8.25016 5.17736 9.00416 5.32206 9.73159C5.46675 10.459 5.8239 11.1272 6.34835 11.6517C6.8728 12.1761 7.54098 12.5333 8.26841 12.6779C8.99584 12.8226 9.74984 12.7484 10.4351 12.4645C11.1203 12.1807 11.706 11.7001 12.118 11.0834C12.5301 10.4667 12.75 9.74168 12.75 9C12.7488 8.0058 12.3533 7.05267 11.6503 6.34966C10.9473 5.64666 9.9942 5.25119 9 5.25ZM9 11.25C8.55499 11.25 8.11998 11.118 7.74997 10.8708C7.37996 10.6236 7.09157 10.2722 6.92127 9.86104C6.75098 9.4499 6.70642 8.9975 6.79323 8.56105C6.88005 8.12459 7.09434 7.72368 7.40901 7.40901C7.72368 7.09434 8.12459 6.88005 8.56105 6.79323C8.99751 6.70642 9.44991 6.75097 9.86104 6.92127C10.2722 7.09157 10.6236 7.37996 10.8708 7.74997C11.118 8.11998 11.25 8.55499 11.25 9C11.25 9.59674 11.0129 10.169 10.591 10.591C10.169 11.0129 9.59674 11.25 9 11.25Z" fill="#696D81"></path>
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_474_138">
                                                        <rect width="18" height="18" fill="white"></rect>
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="inline-flex justify-center items-center text-center w-full mb-10 h-14 py-6 px-10 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">Create account</button>
                        <span class="font-medium text-center text-gray-500">Already have an account? <a href="#" class="font-semibold text-white hover:text-gray-100">Log in</a></span>
                    </form> 
                </div>
            </div>
            <div class="w-full md:w-1/2 p-2.5">
                <div class="relative h-full overflow-hidden rounded-3xl" style="height: 800px;">
                    <img class="w-full h-full object-cover transform hover:scale-105 transition duration-200" src="fily-assets/sign-up/pic2.jpg" alt="">
                </div>
            </div>
        </div>
    </div>
</section>