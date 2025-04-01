<section class="bg-darkGreen-900 py-24" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-white font-bold text-4xl md:text-6xl mb-16">Blog</h1>
        <div class="mb-16 relative">
            <div class="absolute bottom-0 left-0 w-full bg-white bg-opacity-10 h-px"></div>
            <div class="overflow-x-auto">
                <div class="flex items-center justify-between gap-12">
                    <div class="flex gap-10">
                        <a href="#" x-ref="tab1" class="inline-block pb-4 border-b-2 border-green-500 hover:border-green-500 text-green-500 hover:text-green-500 font-semibold transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab1.textContent == tab, 'border-transparent text-gray-400': $refs.tab1.textContent != tab}" x-on:click.prevent="tab = $refs.tab1.textContent">Trending</a>
                        <a href="#" x-ref="tab2" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab2.textContent == tab, 'border-transparent text-gray-400': $refs.tab2.textContent != tab}" x-on:click.prevent="tab = $refs.tab2.textContent">Accounting</a>
                        <a href="#" x-ref="tab3" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab3.textContent == tab, 'border-transparent text-gray-400': $refs.tab3.textContent != tab}" x-on:click.prevent="tab = $refs.tab3.textContent">Entrepreneurship</a>
                        <a href="#" x-ref="tab4" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab4.textContent == tab, 'border-transparent text-gray-400': $refs.tab4.textContent != tab}" x-on:click.prevent="tab = $refs.tab4.textContent">Payments</a>
                        <a href="#" x-ref="tab5" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab5.textContent == tab, 'border-transparent text-gray-400': $refs.tab5.textContent != tab}" x-on:click.prevent="tab = $refs.tab5.textContent">Company</a>
                    </div>
                    <a href="#" class="inline-flex items-center gap-4 pb-4 text-gray-500 hover:text-white transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M9.58335 17.5C13.9556 17.5 17.5 13.9556 17.5 9.58335C17.5 5.2111 13.9556 1.66669 9.58335 1.66669C5.2111 1.66669 1.66669 5.2111 1.66669 9.58335C1.66669 13.9556 5.2111 17.5 9.58335 17.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18.3334 18.3334L16.6667 16.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span>Search</span>
                    </a>
                </div>
            </div>
        </div>
        <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md text-white text-xs inline-block font-medium mb-4">Accounting</span>
        <h2 class="text-white text-4xl font-bold mb-4">Effective email marketing on a budget</h2>
        <p class="text-white text-opacity-70 mb-8">Read on to find out what the technique is, what it’s used for, and how you can apply it to your studies.</p>
        <img class="object-cover rounded-2xl w-full mb-20" style="height:600px" src="vista-assets/images/blog-content/placeholder-green.png" alt="">
        <h2 class="font-heading text-white text-3xl font-bold mb-10">Latest articles</h2>
        <div class="flex flex-wrap -m-4">
            <div class="w-full sm:w-1/2 p-4">
                <a href="#" class="inline-block group">
                    <div class="flex items-center flex-wrap gap-8">
                        <img class="h-36 object-cover rounded-2xl w-full sm:w-auto" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                        <div>
                            <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md inline-block text-white text-xs font-medium mb-3">Accounting</span>
                            <p class="text-white text-xl max-w-xs font-bold group-hover:underline">Make Your Phone Your Best Study Tool</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="w-full sm:w-1/2 p-4">
                <a href="#" class="inline-block group">
                    <div class="flex items-center flex-wrap gap-8">
                        <img class="h-36 object-cover rounded-2xl w-full sm:w-auto" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                        <div>
                            <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md inline-block text-white text-xs font-medium mb-3">Accounting</span>
                            <p class="text-white text-xl max-w-xs font-bold group-hover:underline">Make Your Phone Your Best Study Tool</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="w-full sm:w-1/2 p-4">
                <a href="#" class="inline-block group">
                    <div class="flex items-center flex-wrap gap-8">
                        <img class="h-36 object-cover rounded-2xl w-full sm:w-auto" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                        <div>
                            <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md inline-block text-white text-xs font-medium mb-3">Accounting</span>
                            <p class="text-white text-xl max-w-xs font-bold group-hover:underline">Make Your Phone Your Best Study Tool</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="w-full sm:w-1/2 p-4">
                <a href="#" class="inline-block group">
                    <div class="flex items-center flex-wrap gap-8">
                        <img class="h-36 object-cover rounded-2xl w-full sm:w-auto" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                        <div>
                            <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md inline-block text-white text-xs font-medium mb-3">Accounting</span>
                            <p class="text-white text-xl max-w-xs font-bold group-hover:underline">Make Your Phone Your Best Study Tool</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>