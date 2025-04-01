<section class="pt-6" x-data="{ tab: 1 }">
    <div class="container mx-auto px-4">
        <h4 class="text-blue-900 text-xl font-semibold mb-6">Project Sirius</h4>
        <div class="flex flex-wrap gap-2">
            <a x-on:click.prevent="tab=1" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==1, 'border-transparent text-gray-500': tab!=1}">Tab 1</a>
            <a x-on:click.prevent="tab=2" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==2, 'border-transparent text-gray-500': tab!=2}">Tab 2</a>
            <a x-on:click.prevent="tab=3" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==3, 'border-transparent text-gray-500': tab!=3}">Tab 3</a>
            <a x-on:click.prevent="tab=4" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==4, 'border-transparent text-gray-500': tab!=4}">Tab 4</a>
            <a x-on:click.prevent="tab=5" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==5, 'border-transparent text-gray-500': tab!=5}">Tab 5</a>
        </div>
    </div>
</section>