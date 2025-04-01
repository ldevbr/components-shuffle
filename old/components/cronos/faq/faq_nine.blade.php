<section class="py-20" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="bg-yellow-100 inline-block px-2 py-1 text-xs font-bold">Lorem ipsum</div>
        </div>
        <h1 class="font-heading text-4xl lg:text-5xl text-center mx-auto mb-16 font-bold max-w-lg lg:max-w-3xl">Lorem ipsum dolor sit amet consectutar domor at elis</h1>
        <div class="flex flex-wrap justify-center -m-4 mb-16">
            <div class="w-full md:w-1/2 lg:w-1/6 p-4">
                <button x-on:click="tab = $refs.tab1.textContent" class="py-14 px-8 w-full" :class="{'bg-green-500': tab == $refs.tab1.textContent, 'bg-green-50': tab != $refs.tab1.textContent}">
                    <span>
                        <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12ZM14.665 8C14.1428 5.03217 13.0819 3 12 3C10.9181 3 9.85717 5.03217 9.33498 8H14.665ZM3.93552 8H8.31375C8.65216 5.96286 9.24889 4.27723 10.028 3.21671C7.35208 3.81488 5.1259 5.60466 3.93552 8ZM8.1719 15H3.51212C3.18046 14.0617 3 13.0519 3 12C3 10.9481 3.18046 9.93834 3.51212 9H8.1719C8.05949 9.94765 8 10.9555 8 12C8 13.0445 8.05949 14.0524 8.1719 15ZM10.028 20.7833C7.35208 20.1851 5.1259 18.3953 3.93552 16H8.31375C8.65216 18.0371 9.24889 19.7228 10.028 20.7833ZM20.4879 15C20.8195 14.0617 21 13.0519 21 12C21 10.9481 20.8195 9.93834 20.4879 9H15.8281C15.9405 9.94765 16 10.9555 16 12C16 13.0445 15.9405 14.0524 15.8281 15H20.4879ZM15.6862 16H20.0645C18.8741 18.3953 16.6479 20.1851 13.972 20.7833C14.7511 19.7228 15.3478 18.0371 15.6862 16ZM9.1844 15H14.8156C14.934 14.0624 15 13.0528 15 12C15 10.9472 14.934 9.93761 14.8156 9H9.1844C9.06598 9.93761 9 10.9472 9 12C9 13.0528 9.06598 14.0624 9.1844 15ZM12 21C10.9181 21 9.85717 18.9678 9.33498 16H14.665C14.1428 18.9678 13.0819 21 12 21ZM13.972 3.21671C16.6479 3.81488 18.8741 5.60466 20.0645 8H15.6862C15.3478 5.96286 14.7511 4.27723 13.972 3.21671Z" fill="#CCE0DC"></path>
                        </svg>
                    </span>
                    <h6 x-ref="tab1" class="text-xl font-bold text-center mt-2" :class="{'text-white': tab == $refs.tab1.textContent, 'text-green-500': tab != $refs.tab1.textContent}">General</h6>
                </button>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/6 p-4">
                <button x-on:click="tab = $refs.tab2.textContent" class="py-14 px-8 w-full" :class="{'bg-green-500': tab == $refs.tab2.textContent, 'bg-green-50': tab != $refs.tab2.textContent}">
                    <span>
                        <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12ZM16 12.5101V20.0645C18.9634 18.5918 21 15.5337 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 15.5337 5.03656 18.5918 8 20.0645V12.5101C7.99835 12.4316 8.01523 12.3515 8.05279 12.2764C8.05834 12.2653 8.06425 12.2545 8.0705 12.244L11.5681 6.24806C11.761 5.91731 12.239 5.91731 12.4319 6.24806L15.9295 12.244C15.9357 12.2545 15.9417 12.2653 15.9472 12.2764C15.9848 12.3515 16.0016 12.4316 16 12.5101ZM12 7.49232L14.7984 12.2896C13.9812 12.6598 13.0278 12.5843 12.2774 12.084C12.1094 11.972 11.8906 11.972 11.7226 12.084C10.9722 12.5843 10.0188 12.6598 9.20157 12.2896L12 7.49232ZM12 13.0835C12.9226 13.5855 14.0191 13.6597 15 13.2882V20.4879C14.0617 20.8195 13.0519 21 12 21C10.9481 21 9.93834 20.8195 9 20.4879V13.2882C9.98092 13.6597 11.0774 13.5855 12 13.0835Z" fill="#66A197"></path>
                        </svg>
                    </span>
                    <h6 x-ref="tab2" class="text-xl font-bold text-center mt-2" :class="{'text-white': tab == $refs.tab2.textContent, 'text-green-500': tab != $refs.tab2.textContent}">Tool</h6>
                </button>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/6 p-4">
                <button x-on:click="tab = $refs.tab3.textContent" class="py-14 px-8 w-full" :class="{'bg-green-500': tab == $refs.tab3.textContent, 'bg-green-50': tab != $refs.tab3.textContent}">
                    <span>
                        <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.54138 16.0349C5.60627 16.0349 5.66827 16.0225 5.72515 16H19.5C20.8807 16 22 14.8807 22 13.5V6.5C22 5.11929 20.8807 4 19.5 4H4.5C3.11929 4 2 5.11929 2 6.5V13.5C2 14.8807 3.11929 16 4.5 16H5.35761C5.4145 16.0225 5.4765 16.0349 5.54138 16.0349ZM6 5.5V5H18V5.5C18 6.88071 19.1193 8 20.5 8H21V12H20.5C19.1193 12 18 13.1193 18 14.5V15H6.04138V14.5C6.04138 13.1193 4.92209 12 3.54138 12H3V8H3.5C4.88071 8 6 6.88071 6 5.5ZM4.5 5H5V5.5C5 6.32843 4.32843 7 3.5 7H3V6.5C3 5.67157 3.67157 5 4.5 5ZM5.04138 15V14.5C5.04138 13.6716 4.36981 13 3.54138 13H3V13.5C3 14.3284 3.67157 15 4.5 15H5.04138ZM19 15H19.5C20.3284 15 21 14.3284 21 13.5V13H20.5C19.6716 13 19 13.6716 19 14.5V15ZM19 5.5V5H19.5C20.3284 5 21 5.67157 21 6.5V7H20.5C19.6716 7 19 6.32843 19 5.5ZM12 14C9.79086 14 8 12.2091 8 10C8 7.79086 9.79086 6 12 6C14.2091 6 16 7.79086 16 10C16 12.2091 14.2091 14 12 14ZM15 10C15 11.6569 13.6569 13 12 13C10.3431 13 9 11.6569 9 10C9 8.34315 10.3431 7 12 7C13.6569 7 15 8.34315 15 10ZM2.5 18C2.22386 18 2 17.7761 2 17.5C2 17.2239 2.22386 17 2.5 17H21.5C21.7761 17 22 17.2239 22 17.5C22 17.7761 21.7761 18 21.5 18H2.5ZM2 19.5C2 19.7761 2.22386 20 2.5 20H21.5C21.7761 20 22 19.7761 22 19.5C22 19.2239 21.7761 19 21.5 19H2.5C2.22386 19 2 19.2239 2 19.5Z" fill="#66A197"></path>
                        </svg>
                    </span>
                    <h6 x-ref="tab3" class="text-xl font-bold text-center mt-2" :class="{'text-white': tab == $refs.tab3.textContent, 'text-green-500': tab != $refs.tab3.textContent}">Payments</h6>
                </button>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/6 p-4">
                <button x-on:click="tab = $refs.tab4.textContent" class="py-14 px-8 w-full" :class="{'bg-green-500': tab == $refs.tab4.textContent, 'bg-green-50': tab != $refs.tab4.textContent}">
                    <span>
                        <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.5 3H19.5C20.881 3 22 4.119 22 5.5V18.5C22 19.881 20.881 21 19.5 21H4.5C3.119 21 2 19.881 2 18.5V5.5C2 4.119 3.119 3 4.5 3ZM21 8.5C20.582 8.186 20.063 8 19.5 8H18.95C18.718 6.859 17.709 6 16.5 6H7.5C6.291 6 5.282 6.859 5.05 8H4.5C3.671 8 3 7.329 3 6.5V5.5C3 4.671 3.671 4 4.5 4H19.5C20.329 4 21 4.671 21 5.5V8.5ZM6.085 8C6.291 7.417 6.847 7 7.5 7H16.5C17.153 7 17.709 7.417 17.915 8H6.085ZM17.5 12H21V10.5C21 9.672 20.329 9 19.5 9H4.5C3.937 9 3.418 8.814 3 8.5V18.5C3 19.328 3.671 20 4.5 20H19.5C20.329 20 21 19.328 21 18.5V17H17.5C16.119 17 15 15.881 15 14.5C15 13.119 16.119 12 17.5 12ZM21 16H17.5C16.671 16 16 15.328 16 14.5C16 13.672 16.671 13 17.5 13H21V16Z" fill="#66A197"></path>
                        </svg>
                    </span>
                    <h6 x-ref="tab4" class="text-xl font-bold text-center mt-2" :class="{'text-white': tab == $refs.tab4.textContent, 'text-green-500': tab != $refs.tab4.textContent}">Returns</h6>
                </button>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/6 p-4">
                <button x-on:click="tab = $refs.tab5.textContent" class="py-14 px-8 w-full" :class="{'bg-green-500': tab == $refs.tab5.textContent, 'bg-green-50': tab != $refs.tab5.textContent}">
                    <span>
                        <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3 5.5C3 4.11929 4.11929 3 5.5 3H18.5C19.8807 3 21 4.11929 21 5.5V18.5C21 19.8807 19.8807 21 18.5 21H5.5C4.11929 21 3 19.8807 3 18.5V5.5ZM20 5.5V17H4V5.5C4 4.67157 4.67157 4 5.5 4H18.5C19.3284 4 20 4.67157 20 5.5ZM4 18.5V18H20V18.5C20 19.3284 19.3284 20 18.5 20H5.5C4.67157 20 4 19.3284 4 18.5ZM14.1877 12.1096L12 13.8597L9.81235 12.1096C9.59672 11.9371 9.28207 11.972 9.10957 12.1877C8.93706 12.4033 8.97202 12.7179 9.18765 12.8904L11.6877 14.8904C11.8703 15.0365 12.1297 15.0365 12.3123 14.8904L14.8123 12.8904C15.028 12.7179 15.0629 12.4033 14.8904 12.1877C14.7179 11.972 14.4033 11.9371 14.1877 12.1096Z" fill="#66A197"></path>
                        </svg>
                    </span>
                    <h6 x-ref="tab5" class="text-xl font-bold text-center mt-2" :class="{'text-white': tab == $refs.tab5.textContent, 'text-green-500': tab != $refs.tab5.textContent}">Extensions</h6>
                </button>
            </div>
        </div>
        <div class="max-w-6xl mx-auto">
            <ul>
                <li class="mb-6 px-8 border border-gray-200" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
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
                <li class="mb-6 px-8 border border-gray-200" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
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
                <li class="mb-6 px-8 border border-gray-200" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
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
                <li class="mb-6 px-8 border border-gray-200" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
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
                <li class="px-8 border border-gray-200" :class="{'pb-6': accordion}" x-data="{ accordion: false }">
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