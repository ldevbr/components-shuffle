<section x-data="{toggle: false}" class="py-12 lg:py-24 bg-orange-50">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mx-auto lg:max-w-none">
                <div class="max-w-2xl mb-14 md:mb-20">
                    <h1 class="font-heading text-5xl sm:text-6xl mb-6">Pricing</h1>
                    <p class="text-lg text-gray-700">Our pricing plans are simple and designed to cater to households and companies of various sizes. Choose a plan that suits your needs and budget.</p>
                </div>
                <div class="flex md:flex-row flex-col mb-12 items-start md:items-center justify-end">
                    <div>
                        <div class="flex justify-center items-center">
                            <div class="relative flex h-5 px-0.5 items-center justify-between transition duration-200 ease-linear rounded-full bg-gray-200 shadow">
                                <a x-on:click.prevent="toggle = !toggle" class="inline-block w-4 h-4 bg-white rounded-full" :class="{'bg-white': !toggle, 'bg-transparent': toggle }" href="#"></a>
                                <a x-on:click.prevent="toggle = !toggle" class="inline-block w-4 h-4 rounded-full" :class="{'bg-transparent': !toggle, 'bg-white': toggle }" href="#"></a>
                            </div>
                            <span :class="{'hidden': toggle}" class="ml-4 font-medium">Monthly</span>
                            <span :class="{'hidden': !toggle}" class="hidden ml-4 font-medium">Annually</span>
                        </div>
                    </div>
                    <span class="inline-block mt-5 md:mt-0 md:ml-6 px-2 text-sm leading-6 text-teal-800 font-medium bg-lime-50 rounded-full">SAVE 15% with annual billing</span>
                </div>
                <div class="flex flex-wrap -mx-4 mb-20">
                    <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
                        <div class="relative xl:h-87 p-8 mb-10 bg-white rounded-2xl shadow-md overflow-hidden">
                            <img class="absolute top-0 left-0 w-full h-full" src="flow-assets/pricing/waves-pricing-card.svg" alt="">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-6">
                                    <span class="block mb-6 text-2xl font-medium">Basic</span>
                                    <div class="flex items-center">
                                        <span :class="{'hidden': toggle}" class="text-6xl">$59</span>
                                        <span :class="{'hidden': !toggle}" class="hidden text-6xl">$118</span>
                                        <span :class="{'hidden': toggle}" class="ml-4 text-xl font-medium text-gray-700">per month</span>
                                        <span :class="{'hidden': !toggle}" class="hidden ml-4 text-xl font-medium text-gray-700">per annually</span>
                                    </div>  
                                </div>
                                <p class="text-lg mb-8">For small households or businesses with moderate energy consumption</p>                   
                                <a href="#" class="inline-flex group w-full py-4 px-6 items-center justify-center text-lg font-medium text-black hover:text-white border border-teal-900 hover:bg-teal-900 rounded-full transition duration-200">
                                    <span class="mr-2">Get started</span>
                                    <span class="transform group-hover:translate-x-1 transition-transform duration-200">
                                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>        
                                    </span>                        
                                </a>
                            </div>
                        </div>
                        <div>
                            <div>
                                <span class="block text-xl font-medium mb-6">What’s included</span>
                                <ul>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#BEF264"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                      
                                        <span class="ml-3">Increased renewable energy allocation</span>
                                    </li>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#BEF264"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                          
                                        <span class="ml-3">Installation support for chosen energy type</span>
                                    </li>
                                    <li class="flex items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#BEF264"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                         
                                        <span class="ml-3">24/7 priority customer support</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 px-4">
                        <div class="relative xl:h-87 p-8 mb-10 rounded-2xl bg-teal-900 shadow-md overflow-hidden">
                            <img class="absolute top-0 left-0 w-full h-full" src="flow-assets/pricing/waves-pricing-card.svg" alt="">
                            <div class="relative flex flex-col h-full">
                                <div class="mb-8">
                                    <span class="block mb-6 text-2xl font-medium text-white">Enterprise</span>
                                    <span class="block mb-6 text-6xl text-white">Custom</span>
                                    <p class="text-lg text-white opacity-80">Tailored for businesses with significant energy demands</p>                   
                                </div>
                                <a href="#" class="inline-flex group mt-auto w-full py-4 px-6 items-center justify-center text-lg font-medium text-black border border-lime-500 hover:border-white bg-lime-500 hover:bg-white rounded-full transition duration-200">
                                    <span class="mr-2">Get started</span>
                                    <span class="transform group-hover:translate-x-1 transition-transform duration-200">
                                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>     
                                    </span>                           
                                </a>
                            </div>
                        </div>
                        <div>
                            <div>
                                <span class="block text-xl font-medium mb-6">What’s included</span>
                                <ul>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#BEF264"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                      
                                        <span class="ml-3">Increased renewable energy allocation</span>
                                    </li>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#BEF264"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                          
                                        <span class="ml-3">Installation support for chosen energy type</span>
                                    </li>
                                    <li class="flex items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#BEF264"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                         
                                        <span class="ml-3">24/7 priority customer support</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:flex py-10 px-5 sm:px-10 bg-lime-500 rounded-2xl">
                    <div class="mb-4 sm:mb-0 sm:mr-6">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 8C0 3.58172 3.58172 0 8 0H40C44.4183 0 48 3.58172 48 8V40C48 44.4183 44.4183 48 40 48H8C3.58172 48 0 44.4183 0 40V8Z" fill="white"></path>
                            <path d="M13.6761 15.5618C11.7952 17.8602 10.6667 20.7983 10.6667 24C10.6667 27.2017 11.7952 30.1399 13.6761 32.4384L18.9201 27.1944C18.3372 26.2694 18 25.1741 18 24C18 22.826 18.3372 21.7307 18.9201 20.8058L13.6761 15.5618Z" fill="#022C22"></path>
                            <path d="M15.5617 13.6761L20.8057 18.9201C21.7306 18.3372 22.8259 18 24 18C25.1741 18 26.2694 18.3372 27.1944 18.9201L32.4384 13.6761C30.1399 11.7952 27.2017 10.6667 24 10.6667C20.7983 10.6667 17.8602 11.7952 15.5617 13.6761Z" fill="#022C22"></path>
                            <path d="M34.324 15.5618L29.08 20.8058C29.6628 21.7307 30 22.826 30 24C30 25.1741 29.6628 26.2694 29.0799 27.1944L34.3239 32.4384C36.2049 30.1399 37.3334 27.2017 37.3334 24C37.3334 20.7984 36.2049 17.8603 34.324 15.5618Z" fill="#022C22"></path>
                            <path d="M32.4383 34.324L27.1943 29.08C26.2693 29.6628 25.1741 30 24 30C22.826 30 21.7307 29.6628 20.8058 29.08L15.5618 34.324C17.8603 36.2049 20.7984 37.3334 24 37.3334C27.2017 37.3334 30.1398 36.2049 32.4383 34.324Z" fill="#022C22"></path>
                        </svg>                                               
                    </div>
                    <div>
                        <h5 class="text-xl font-medium mb-4">Still have questions?</h5>
                        <p>
                            <span>For assistance, please visit our</span>
                            <a href="#" class="inline-block text-black font-medium underline">Contact Us</a>
                            <span>page or call our customer support hotline at</span>
                            <span class="text-black font-medium">(671) 555-0110</span>
                            <span>. Our dedicated team is ready to help you on your journey to a greener, more sustainable future.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>