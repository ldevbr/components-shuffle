<section class="py-32" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <ul>
                    <li class="mb-6">
                        <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="text-xl font-bold" :class="{'text-green-500': tab == $refs.tab1.textContent, 'text-gray-300': tab != $refs.tab1.textContent}" href="#">Lorem ipsum</a>
                    </li>
                    <li class="mb-6">
                        <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="text-xl font-bold" :class="{'text-green-500': tab == $refs.tab2.textContent, 'text-gray-300': tab != $refs.tab2.textContent}" href="#">Dolor sit amet consectutar</a>
                    </li>
                    <li class="mb-6">
                        <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="text-xl font-bold" :class="{'text-green-500': tab == $refs.tab3.textContent, 'text-gray-300': tab != $refs.tab3.textContent}" href="#">Cras sed metus sed nisi</a>
                    </li>
                    <li>
                        <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" class="text-xl font-bold" :class="{'text-green-500': tab == $refs.tab4.textContent, 'text-gray-300': tab != $refs.tab4.textContent}" href="#">Sed in consectetur dui</a>
                    </li>
                </ul>
            </div>
            <div class="w-full lg:w-2/3 p-4">
                <div class="flex flex-wrap -m-4">
                    <div class="w-full lg:w-1/3 p-4">
                        <img class="w-full object-cover" style="height: 445px;" src="https://images.unsplash.com/photo-1572025442416-e95a1b9aa3f2?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=400&amp;q=80" alt="">
                    </div>
                    <div class="w-full lg:w-2/3 p-4">
                        <div class="relative">
                            <img class="absolute hidden lg:block top-0 right-0 -mr-40" src="cronos-assets/elements/warning-group-square.svg" alt="">
                            <img class="w-full object-cover" style="height: 445px;" src="https://images.unsplash.com/photo-1590102425828-07f1fa2ed1f6?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        </div>
                    </div>
                    <div class="w-full lg:w-2/3 p-4">
                        <div class="relative">
                            <img class="absolute hidden lg:block bottom-0 left-0 w-60 -ml-32 z-10" src="cronos-assets/elements/light-squares.svg" alt="">
                            <img class="w-full object-cover" style="height: 445px;" src="https://images.unsplash.com/photo-1572025442785-0c3bde5bdef7?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=626&amp;q=80" alt="">
                        </div>
                    </div>
                    <div class="w-full lg:w-1/3 p-4">
                        <div class="relative">
                            <img class="absolute hidden lg:block bottom-0 right-0 w-56 -mr-28 z-10" src="cronos-assets/elements/light-warning-dark-green.svg" alt="">
                            <img class="w-full object-cover" style="height: 445px;" src="https://images.unsplash.com/photo-1611703372231-02ffff8abee6?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=333&amp;q=80" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>