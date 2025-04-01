<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <h1 class="font-heading text-4xl font-bold mb-6">Decisions To Consider Before Wireframing</h1>
            <ul>
                <li class="py-5" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="mb-4 flex justify-between items-center w-full" href="#">
                        <span class="font-bold">Creating Content Wireframes For Responsive Design</span>
                        <span class="transform" :class="{'rotate-180': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                            </svg>
                        </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
                    </div>
                </li>
                <li class="py-5" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="mb-4 flex justify-between items-center w-full" href="#">
                        <span class="font-bold">The Skeptic’s Guide To Low-Fidelity Prototyping</span>
                        <span class="transform" :class="{'rotate-180': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                            </svg>
                        </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
                    </div>
                </li>
                <li class="py-5" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="mb-4 flex justify-between items-center w-full" href="#">
                        <span class="font-bold">Beyond Wireframing: The Real-Life UX Design Process</span>
                        <span class="transform" :class="{'rotate-180': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                            </svg>
                        </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
                    </div>
                </li>
                <li class="py-5" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="mb-4 flex justify-between items-center w-full" href="#">
                        <span class="font-bold">Design Better And Faster With Rapid Prototyping</span>
                        <span class="transform" :class="{'rotate-180': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                            </svg>
                        </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
                    </div>
                </li>
                <li class="py-5" x-data="{ accordion: false }">
                    <a x-on:click.prevent="accordion = !accordion" class="mb-4 flex justify-between items-center w-full" href="#">
                        <span class="font-bold">Choosing The Right Prototyping Tool</span>
                        <span class="transform" :class="{'rotate-180': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M15.1746 10.1204C15.3843 9.94067 15.6999 9.96495 15.8796 10.1746C16.0593 10.3843 16.0351 10.6999 15.8254 10.8796L12.3254 13.8796C12.1382 14.0401 11.8619 14.0401 11.6746 13.8796L8.17461 10.8796C7.96495 10.6999 7.94067 10.3843 8.12038 10.1746C8.30009 9.96495 8.61574 9.94067 8.8254 10.1204L12 12.8415L15.1746 10.1204Z" fill="#001410"></path>
                            </svg>
                        </span>
                    </a>
                    <div x-ref="container" :style="`${accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''}`" class="overflow-hidden transition-all max-h-0 duration-500">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>