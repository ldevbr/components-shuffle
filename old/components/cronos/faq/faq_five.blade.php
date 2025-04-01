<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <ul>
                <li class="mb-6 px-8 bg-gray-50" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="py-16 flex justify-between items-center w-full" href="#">
                      <h6 class="text-xl font-bold text-gray-600">Fusce eget nunc et libero accumsan rutrum quis nec lectus?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 max-w-2xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="mb-6 px-8 bg-gray-50" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="py-16 flex justify-between items-center w-full" href="#">
                      <h6 class="text-xl font-bold text-gray-600">Donec sed leo sit amet ante ornare laoreet in quis est?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 max-w-2xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="mb-6 px-8 bg-gray-50" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="py-16 flex justify-between items-center w-full" href="#">
                      <h6 class="text-xl font-bold text-gray-600">Mauris vitae ex ut lectus cursus ornare?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 max-w-2xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="mb-6 px-8 bg-gray-50" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="py-16 flex justify-between items-center w-full" href="#">
                      <h6 class="text-xl font-bold text-gray-600">Nam consequat, augue sed rutrum faucibus?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 max-w-2xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
                <li class="px-8 bg-gray-50" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="py-16 flex justify-between items-center w-full" href="#">
                      <h6 class="text-xl font-bold text-gray-600">Cras at ante non ligula pharetra elementum?</h6>
                      <span class="transform" :class="{'rotate-180': accordion}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                        </svg>
                      </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p class="text-gray-600 max-w-2xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>