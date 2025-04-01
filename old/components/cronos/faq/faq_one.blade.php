<section class="py-20" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="bg-yellow-100 inline-block px-2 py-1 text-xs font-bold">Lorem ipsum</div>
        </div>
        <h1 class="font-heading text-4xl lg:text-5xl text-center mx-auto mb-8 font-bold max-w-md lg:max-w-xl">Lorem ipsum dolor sit amet consectutar</h1>
        <p class="text-gray-600 max-w-lg mx-auto text-center mb-8">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
        <div class="flex flex-wrap justify-center mb-16">
            <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="w-full sm:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab1.textContent, 'text-gray-500': tab != $refs.tab1.textContent}" href="#">General</a>
            <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="w-full sm:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab2.textContent, 'text-gray-500': tab != $refs.tab2.textContent}" href="#">Payments</a>
            <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="w-full sm:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab3.textContent, 'text-gray-500': tab != $refs.tab3.textContent}" href="#">Returns</a>
            <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" class="w-full sm:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab4.textContent, 'text-gray-500': tab != $refs.tab4.textContent}" href="#">Refunds</a>
        </div>
        <div class="max-w-3xl mx-auto">
            <ul>
                <li class="mb-8 px-6 pb-8 border-b border-gray-100" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="flex justify-between items-center w-full" href="#">
                      <h6 class="text-gray-600 text-xl font-bold">Fusce eget nunc et libero accumsan rutrum quis nec lectus?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 mt-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="mb-8 px-6 pb-8 border-b border-gray-100" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="flex justify-between items-center w-full" href="#">
                      <h6 class="text-gray-600 text-xl font-bold">Donec sed leo sit amet ante ornare laoreet in quis est?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 mt-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="mb-8 px-6 pb-8 border-b border-gray-100" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="flex justify-between items-center w-full" href="#">
                      <h6 class="text-gray-600 text-xl font-bold">Mauris vitae ex ut lectus cursus ornare?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 mt-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="mb-8 px-6 pb-8 border-b border-gray-100" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="flex justify-between items-center w-full" href="#">
                      <h6 class="text-gray-600 text-xl font-bold">Nam consequat, augue sed rutrum faucibus?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 mt-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="px-6 pb-4" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="flex justify-between items-center w-full" href="#">
                      <h6 class="text-gray-600 text-xl font-bold">Cras at ante non ligula pharetra elementum?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 mt-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>