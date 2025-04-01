<section class="bg-darkGreen-900 py-24" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-white text-center font-bold text-4xl md:text-6xl mb-20">Blog</h1>
        <div class="flex items-center flex-wrap justify-center gap-3 mb-4">
            <p class="text-white text-sm font-medium">17 Jul 2023</p>
            <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md text-white text-xs font-medium">Accounting</span>
        </div>
        <h2 class="text-white text-center text-4xl font-bold mb-4">Effective email marketing on a budget</h2>
        <p class="text-white text-center text-opacity-70 mb-8">Read on to find out what the technique is, what it’s used for, and how you can apply it to your studies.</p>
        <img class="object-cover rounded-2xl w-full mb-20" style="height:600px" src="vista-assets/images/blog-content/placeholder-green.png" alt="">
        <h2 class="font-heading text-white text-center text-3xl font-bold mb-10">Browse by category</h2>
        <div class="mb-10 relative">
            <div class="absolute bottom-0 left-0 w-full bg-white bg-opacity-10 h-px"></div>
            <div class="overflow-x-auto">
                <div class="flex items-center justify-center gap-10">
                    <a href="#" x-ref="tab1" class="inline-block pb-4 border-b-2 border-green-500 hover:border-green-500 text-green-500 hover:text-green-500 font-semibold transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab1.textContent == tab, 'border-transparent text-gray-400': $refs.tab1.textContent != tab}" x-on:click.prevent="tab = $refs.tab1.textContent">Trending</a>
                    <a href="#" x-ref="tab2" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab2.textContent == tab, 'border-transparent text-gray-400': $refs.tab2.textContent != tab}" x-on:click.prevent="tab = $refs.tab2.textContent">Accounting</a>
                    <a href="#" x-ref="tab3" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab3.textContent == tab, 'border-transparent text-gray-400': $refs.tab3.textContent != tab}" x-on:click.prevent="tab = $refs.tab3.textContent">Entrepreneurship</a>
                    <a href="#" x-ref="tab4" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab4.textContent == tab, 'border-transparent text-gray-400': $refs.tab4.textContent != tab}" x-on:click.prevent="tab = $refs.tab4.textContent">Payments</a>
                    <a href="#" x-ref="tab5" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 text-gray-400 hover:text-green-500 transition duration-200" :class="{'border-green-500 text-green-500 font-semibold': $refs.tab5.textContent == tab, 'border-transparent text-gray-400': $refs.tab5.textContent != tab}" x-on:click.prevent="tab = $refs.tab5.textContent">Company</a>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap -m-4">
            <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                <a href="#" class="group">
                    <img class="h-60 w-full object-cover rounded-2xl mb-6" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                    <div class="flex justify-between items-center flex-wrap gap-4 mb-3">
                        <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md text-white text-xs font-medium">Accounting</span>
                        <p class="text-sm font-medium text-white">17 Jul 2023</p>
                    </div>
                    <p class="text-white text-xl font-bold group-hover:underline mb-3">Make Your Phone Your Best Study Tool</p>
                    <p class="text-gray-400 text-sm mb-6 max-w-sm">How do we make our phone best study tool? Read on to find out more.</p>
                </a>
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                <a href="#" class="group">
                    <img class="h-60 w-full object-cover rounded-2xl mb-6" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                    <div class="flex justify-between items-center flex-wrap gap-4 mb-3">
                        <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md text-white text-xs font-medium">Accounting</span>
                        <p class="text-sm font-medium text-white">17 Jul 2023</p>
                    </div>
                    <p class="text-white text-xl font-bold group-hover:underline mb-3">Make Your Phone Your Best Study Tool</p>
                    <p class="text-gray-400 text-sm mb-6 max-w-sm">How do we make our phone best study tool? Read on to find out more.</p>
                </a>
            </div>
            <div class="w-full sm:w-1/2 lg:w-1/3 p-4">
                <a href="#" class="group">
                    <img class="h-60 w-full object-cover rounded-2xl mb-6" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                    <div class="flex justify-between items-center flex-wrap gap-4 mb-3">
                        <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md text-white text-xs font-medium">Accounting</span>
                        <p class="text-sm font-medium text-white">17 Jul 2023</p>
                    </div>
                    <p class="text-white text-xl font-bold group-hover:underline mb-3">Make Your Phone Your Best Study Tool</p>
                    <p class="text-gray-400 text-sm mb-6 max-w-sm">How do we make our phone best study tool? Read on to find out more.</p>
                </a>
            </div>
        </div>
    </div>
</section>