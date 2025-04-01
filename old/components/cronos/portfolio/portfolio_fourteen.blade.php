<section class="py-32" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="bg-yellow-100 inline-block px-2 py-1 text-xs font-bold">Lorem ipsum</div>
        </div>
        <h1 class="font-heading text-4xl lg:text-5xl text-center mx-auto mb-12 font-bold max-w-md lg:max-w-xl">Lorem ipsum dolor sit amet consectutar</h1>
        <div class="flex flex-wrap justify-center mb-16">
            <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab1.textContent, 'text-gray-500': tab != $refs.tab1.textContent}" href="#">Casual</a>
            <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab2.textContent, 'text-gray-500': tab != $refs.tab2.textContent}" href="#">Pure Nature</a>
            <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab3.textContent, 'text-gray-500': tab != $refs.tab3.textContent}" href="#">Startup</a>
            <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" class="w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab4.textContent, 'text-gray-500': tab != $refs.tab4.textContent}" href="#">Architecture</a>
        </div>
        <div class="flex flex-wrap -m-4 mb-16">
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex flex-wrap -m-4">
                    <div class="w-full lg:w-1/2 p-4">
                        <img class="w-full object-cover h-64" src="https://images.unsplash.com/photo-1556761175-4b46a572b786?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=667&amp;q=80" alt="">
                    </div>
                    <div class="w-full lg:w-1/2 p-4">
                        <img class="w-full object-cover h-64" src="https://images.unsplash.com/photo-1576073462278-61bf2e5cf599?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=626&amp;q=80" alt="">
                    </div>
                </div>
                <div class="w-full p-4">
                    <div class="relative">
                        <img class="absolute hidden lg:block bottom-0 left-0 -mb-20 -ml-20 z-10" src="cronos-assets/elements/dark-green-dark-warning.svg" alt="">
                        <img class="w-full object-cover" style="height: 510px;" src="https://images.unsplash.com/photo-1488751045188-3c55bbf9a3fa?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex flex-wrap -m-4">
                    <div class="w-full p-4">
                        <div class="relative">
                            <img class="absolute hidden lg:block top-0 right-0 -mt-20 -mr-20 z-10" src="cronos-assets/elements/dark-green-dark-warning-right.svg" alt="">
                            <img class="w-full object-cover" style="height: 510px;" src="https://images.unsplash.com/photo-1467007849282-42dad96c2312?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=755&amp;q=80" alt="">
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 p-4">
                        <img class="w-full object-cover h-64" src="https://images.unsplash.com/photo-1572025442416-e95a1b9aa3f2?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=400&amp;q=80" alt="">
                    </div>
                    <div class="w-full lg:w-1/2 p-4">
                        <img class="w-full object-cover h-64" src="https://images.unsplash.com/flagged/photo-1576073462202-544a0f5e3d37?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="flex justify-center">
            <a class="px-6 py-3 block text-center w-full sm:w-auto bg-green-500 text-white text-sm font-bold hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200" href="#">Learn More</a>
        </div>
    </div>
</section>