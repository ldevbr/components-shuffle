<div :class="{'hidden': !open}" class="fixed bottom-0 left-0 z-40 w-full p-6" x-data="{ open: true }">
    <div class="py-14 px-10 bg-white max-w-md overflow-hidden rounded-3xl">
        <div class="max-w-sm mx-auto">
            <h2 class="mb-6 font-heading text-xl font-medium text-center">We use third-party cookies to personalize content, ads, and analyze site traffic.</h2>
            <a href="#" class="mb-12 flex items-center justify-center text-blue-500 hover:text-blue-600">
                <span class="mr-2 font-semibold">Learn more</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none">
                    <path d="M7.01348 1.71443C6.9457 1.78417 6.89189 1.86715 6.85518 1.95857C6.81846 2.04999 6.79956 2.14804 6.79956 2.24708C6.79956 2.34612 6.81846 2.44417 6.85518 2.53559C6.89189 2.62701 6.9457 2.70999 7.01348 2.77973L9.39286 5.24793L2.16071 5.24793C1.96891 5.24793 1.78495 5.32697 1.64932 5.46766C1.5137 5.60835 1.4375 5.79917 1.4375 5.99814C1.4375 6.19711 1.5137 6.38793 1.64932 6.52862C1.78495 6.66931 1.96891 6.74835 2.16071 6.74835L9.39286 6.74835L7.01348 9.21654C6.9457 9.28629 6.89189 9.36926 6.85518 9.46068C6.81846 9.5521 6.79956 9.65016 6.79956 9.74919C6.79956 9.84823 6.81846 9.94629 6.85518 10.0377C6.89189 10.1291 6.9457 10.2121 7.01348 10.2818C7.14899 10.4216 7.33229 10.5 7.52335 10.5C7.71441 10.5 7.89771 10.4216 8.03322 10.2818L11.1358 7.05593C11.4074 6.77584 11.5609 6.39543 11.5625 5.99814C11.559 5.60345 11.4057 5.22609 11.1358 4.94784L8.03322 1.72193C7.89867 1.5812 7.71591 1.50142 7.52484 1.50002C7.33378 1.49861 7.14994 1.5757 7.01348 1.71443Z" fill="currentColor"></path>
                </svg>
            </a>
            <div class="flex flex-wrap gap-3">
                <a href="#" x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full h-12 p-5 px-6 font-semibold text-white hover:text-white focus:text-white bg-black hover:bg-gray-800 focus:bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-200 transition duration-200">Allow cookies</a>
                <a href="#" x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full h-12 p-5 px-6 font-semibold text-black hover:text-black focus:text-black bg-transparent hover:bg-white focus:bg-white border border-gray-200 rounded-full focus:ring-4 focus:ring-gray-200 focus:ring-opacity-50 transition duration-200">Decline</a>
            </div>
        </div>
    </div>
</div>