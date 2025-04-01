<section class="bg-darkGreen-900 py-28" x-data="{ tab: 'trending' }">
    <div class="container mx-auto px-4">
        <div class="mb-24 relative">
            <div class="absolute bottom-0 left-0 w-full bg-white bg-opacity-10 h-px"></div>
            <div class="overflow-x-auto">
                <div class="flex items-center justify-between gap-12">
                    <div class="flex gap-10">
                        <a href="#" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 hover:text-green-500 transition duration-200" :class="tab=='trending' ? 'border-green-500 text-green-500 font-semibold' : 'text-gray-400'" x-on:click.prevent="tab='trending'">Trending</a>
                        <a href="#" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 hover:text-green-500 transition duration-200" :class="tab=='accounting' ? 'border-green-500 text-green-500 font-semibold' : 'text-gray-400'" x-on:click.prevent="tab='accounting'">Accounting</a>
                        <a href="#" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 hover:text-green-500 transition duration-200" :class="tab=='entrepreneurship' ? 'border-green-500 text-green-500 font-semibold' : 'text-gray-400'" x-on:click.prevent="tab='entrepreneurship'">Entrepreneurship</a>
                        <a href="#" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 hover:text-green-500 transition duration-200" :class="tab=='payments' ? 'border-green-500 text-green-500 font-semibold' : 'text-gray-400'" x-on:click.prevent="tab='payments'">Payments</a>
                        <a href="#" class="inline-block pb-4 border-b-2 border-transparent hover:border-green-500 hover:text-green-500 transition duration-200" :class="tab=='company' ? 'border-green-500 text-green-500 font-semibold' : 'text-gray-400'" x-on:click.prevent="tab='company'">Company</a>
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
        <div class="pb-24 border-b border-white border-opacity-20 mb-24">
            <div class="lg:px-20">
                <div class="w-full bg-gradient-to-t from-green-400 via-green-500 to-darkGreen-900 rounded-2xl p-8 flex flex-col items-center justify-center mb-12" style="height:560px">
                    <div class="flex flex-wrap items-center gap-4 mb-4">
                        <p class="text-white text-sm font-medium">17 Jul 2024</p>
                        <span class="px-2 py-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-md text-white text-xs font-medium">Accounting</span>
                    </div>
                    <h1 class="font-heading text-white text-center text-3xl md:text-5xl font-bold max-w-2xl md:max-w-4xl mb-4">Mastering Cash Basis Accounting: A Step-by-Step Guide</h1>
                    <div class="flex flex-wrap gap-4">
                        <p class="text-white text-opacity-50">Written by</p>
                        <div class="flex items-center gap-3">
                            <img class="h-6" src="vista-assets/images/blog-content/avatar.png" alt="">
                            <span class="text-white font-semibold">Madelyn</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="max-w-3xl mx-auto mb-12">
                <p class="text-white text-opacity-70 text-xl mb-12 max-w-4xl">Cash basis accounting simplifies tracking by only recording transactions when cash enters or exits your business, regardless of when they're earned or billed. It's commonly used by individuals and small businesses with straightforward cash flows. While it offers simplicity and clarity regarding available cash, it may not provide a complete picture of business health or growth opportunities.</p>
                <h2 class="text-white text-4xl font-bold mb-6">What is cash basis accounting?</h2>
                <p class="text-white text-opacity-70 text-xl mb-12 max-w-4xl">Cash basis accounting is when you only record transactions when the money enters or leaves your business, even if they were earned or billed earlier.</p>
                <h2 class="text-white text-4xl font-bold mb-6">How does cash accounting work?</h2>
                <p class="text-white text-opacity-70 text-xl mb-6 max-w-4xl">Cash basis accounting is a simple way to track the cash that’s flowing in and out of your business.</p>
                <p class="text-white text-opacity-70 text-xl mb-6 max-w-4xl">Here are a few examples of what it can look like:</p>
                <ul class="list-disc pl-6 flex flex-col gap-6 mb-12">
                    <li class="text-white text-opacity-70 text-xl max-w-3xl">With cash basis accounting, you record payments for products as they're received, not beforehand, even with flexible payment options like installment plans for your online shop.</li>
                    <li class="text-white text-opacity-70 text-xl max-w-3xl">If customers pay with credit cards, revenue isn't recorded immediately but when the payment is received from the credit card company.</li>
                    <li class="text-white text-opacity-70 text-xl max-w-3xl">You’re a graphic designer who spends a week in April creating a brochure for a local gallery. You submit an invoice of net 30, which means that the gallery is paying you in May. With cash basis accounting, you’d recognize that income in May when you receive the payment rather than in April, when you did the work.</li>
                    <li class="text-white text-opacity-70 text-xl max-w-3xl">In cash basis accounting for your online clothing shop, sales are only recorded when payment is received via debit or cash, not credit.</li>
                </ul>
                <h2 class="text-white text-4xl font-bold mb-6">The bottom line on cash basis accounting</h2>
                <div class="flex items-center gap-6">
                    <div class="bg-green-500 w-1 h-16 flex-shrink-0"></div>
                    <p class="text-sweetGreen-500 text-xl font-medium max-w-3xl">Cash basis accounting is a good option for small businesses or individuals, especially those who almost exclusively deal with cash.</p>
                </div>
            </div>
            <p class="text-white text-opacity-50 text-center mb-4">Share this article</p>
            <div class="flex justify-center gap-6 flex-wrap">
                <a href="#" class="inline-block">
                    <img class="h-6" src="vista-assets/images/logos/twitter-x-logo.svg" alt="">
                </a>
                <a href="#" class="inline-block">
                    <img class="h-6" src="vista-assets/images/logos/linkedin-logo.svg" alt="">
                </a>
                <a href="#" class="inline-block">
                    <img class="h-6" src="vista-assets/images/logos/instagram-logo.svg" alt="">
                </a>
                <a href="#" class="inline-block">
                    <img class="h-6" src="vista-assets/images/logos/facebook-logo.svg" alt="">
                </a>
            </div>
        </div>
        <h2 class="font-heading text-white text-center text-3xl font-bold mb-10">Continue Reading</h2>
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <a href="#" class="group">
                    <img class="h-60 w-full object-cover rounded-2xl mb-6" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                    <p class="text-white text-xl font-bold group-hover:underline max-w-xs">7 Black Friday tips for small businesses</p>
                </a>
            </div>
            <div class="w-full lg:w-1/3 p-4">
                <a href="#" class="group">
                    <img class="h-60 w-full object-cover rounded-2xl mb-6" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                    <p class="text-white text-xl font-bold group-hover:underline max-w-xs">5 ways to get paid faster with automated invoicing</p>
                </a>
            </div>
            <div class="w-full lg:w-1/3 p-4">
                <a href="#" class="group">
                    <img class="h-60 w-full object-cover rounded-2xl mb-6" src="vista-assets/images/blog-content/placeholder-green-small.png" alt="">
                    <p class="text-white text-xl font-bold group-hover:underline max-w-xs">How to prepare for a business tax audit</p>
                </a>
            </div>
        </div>
    </div> 
</section>