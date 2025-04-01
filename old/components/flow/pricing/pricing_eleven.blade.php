<section x-data="{toggle: false}" class="relative py-12 lg:py-24 bg-teal-900 overflow-hidden">
        <img class="absolute top-0 right-0" src="flow-assets/pricing/waves-right-top.png" alt="">
        <div class="container mx-auto px-4 relative">
            <div class="max-w-2xl mb-20">
                <h1 class="font-heading text-5xl sm:text-6xl tracking-xs text-white mb-6">Pricing</h1>
                <p class="text-lg text-white opacity-80">Our pricing plans are simple and designed to cater to households and companies of various sizes. Choose a plan that suits your needs and budget.</p>
            </div>
            <div class="flex md:flex-row flex-col mb-12 items-start md:items-center">
                <div>
                    <div class="flex justify-center items-center">
                        <div class="relative flex h-5 px-0.5 items-center justify-between transition duration-200 ease-linear rounded-full bg-gray-200 shadow">
                            <a x-on:click.prevent="toggle = !toggle" class="inline-block w-4 h-4 bg-white rounded-full" :class="{'bg-white': !toggle, 'bg-transparent': toggle }" href="#"></a>
                            <a x-on:click.prevent="toggle = !toggle" class="inline-block w-4 h-4 rounded-full" :class="{'bg-transparent': !toggle, 'bg-white': toggle }" href="#"></a>
                        </div>
                        <span :class="{'hidden': toggle}" class="ml-4 font-medium text-white">Monthly</span>
                        <span :class="{'hidden': !toggle}" class="hidden ml-4 font-medium text-white">Annually</span>
                    </div>
                </div>
                <span class="inline-block mt-5 md:mt-0 md:ml-6 px-2 text-sm leading-6 text-teal-800 font-medium bg-lime-50 rounded-full">SAVE 15% with annual billing</span>
            </div>
            <div>
                <div class="relative mb-8 p-8 bg-white shadow-md rounded-2xl overflow-hidden">
                    <div class="absolute top-0 left-0 h-1 w-full bg-lime-500"></div>
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                <span class="block text-2xl font-medium mb-6">Basic</span>     
                                <div class="flex items-center mb-6">
                                    <span :class="{'hidden': toggle}" class="text-6xl">$59</span>
                                    <span :class="{'hidden': !toggle}" class="hidden text-6xl">$118</span>
                                    <span :class="{'hidden': toggle}" class="ml-4 text-xl font-medium text-gray-700">per month</span>
                                    <span :class="{'hidden': !toggle}" class="hidden ml-4 text-xl font-medium text-gray-700">per annually</span>
                                </div>  
                                <p class="text-lg mb-8">For small households or businesses with moderate energy consumption</p>
                                <a href="#" class="inline-flex group py-4 px-6 items-center justify-center text-lg font-medium text-black hover:text-white border border-teal-900 hover:bg-teal-900 rounded-full transition duration-200">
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
                        <div class="w-full md:w-1/2 px-4">
                            <div>
                                <span class="block text-xl font-medium mb-6">What’s included</span>
                                <ul>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                        
                                        <span class="ml-3">Fixed amount of renewable energy supply</span>
                                    </li>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                         
                                        <span class="ml-3">Installation support for chosen energy type</span>
                                    </li>
                                    <li class="flex items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                      
                                        <span class="ml-3">Basic customer support included</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative mb-8 p-8 bg-white shadow-md rounded-2xl overflow-hidden">
                    <div class="absolute top-0 left-0 h-1 w-full bg-lime-500"></div>
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                <span class="block text-2xl font-medium mb-6">Premium</span>     
                                <div class="flex items-center mb-6">
                                    <span :class="{'hidden': toggle}" class="text-6xl">$129</span>
                                    <span :class="{'hidden': !toggle}" class="hidden text-6xl">$258</span>
                                    <span :class="{'hidden': toggle}" class="ml-4 text-xl font-medium text-gray-700">per month</span>
                                    <span :class="{'hidden': !toggle}" class="hidden ml-4 text-xl font-medium text-gray-700">per annually</span>
                                </div>  
                                <p class="text-lg mb-8">For larger households or businesses with higher energy needs</p>
                                <a href="#" class="inline-flex group py-4 px-6 items-center justify-center text-lg font-medium text-black hover:text-white border border-teal-900 hover:bg-teal-900 rounded-full transition duration-200">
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
                        <div class="w-full md:w-1/2 px-4">
                            <div>
                                <span class="block text-xl font-medium mb-6">What’s included</span>
                                <ul>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                        
                                        <span class="ml-3">Fixed amount of renewable energy supply</span>
                                    </li>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                         
                                        <span class="ml-3">Installation support for chosen energy type</span>
                                    </li>
                                    <li class="flex items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.40002L8.19995 13L5.19995 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>   
                                        </span>                                                                                                      
                                        <span class="ml-3">Basic customer support included</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative p-8 bg-lime-500 shadow-md rounded-2xl overflow-hidden">
                    <div class="absolute top-0 left-0 h-1 w-full bg-white"></div>
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <div class="max-w-md">
                                <span class="block text-2xl font-medium mb-6">Enterprise</span>     
                                <span class="block text-6xl mb-6">Custom</span>
                                <p class="text-lg opacity-80 mb-8">For larger households or businesses with higher energy needs</p>
                                <a href="#" class="inline-flex group py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-teal-900 border border-teal-900 hover:border-white bg-teal-900 hover:bg-white rounded-full transition duration-200">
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
                        <div class="w-full md:w-1/2 px-4">
                            <div>
                                <span class="block text-xl font-medium mb-6">What’s included</span>
                                <ul>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.3999L8.19995 12.9999L5.19995 9.9999" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>                                                                             
                                        </span>                                                                                                        
                                        <span class="ml-3">Fixed amount of renewable energy supply</span>
                                    </li>
                                    <li class="flex mb-4 items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.3999L8.19995 12.9999L5.19995 9.9999" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>                                                                                             
                                        </span>                                                                                                         
                                        <span class="ml-3">Installation support for chosen energy type</span>
                                    </li>
                                    <li class="flex items-center">
                                        <span class="flex-shrink-0">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="20" height="20" rx="10" fill="#022C22"></rect>
                                                <path d="M14.8 6.3999L8.19995 12.9999L5.19995 9.9999" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>                                                                                      
                                        </span>                                                                                                      
                                        <span class="ml-3">Basic customer support included</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>