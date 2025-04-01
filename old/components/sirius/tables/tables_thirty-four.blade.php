<section class="py-6" x-data="{ tab: 1 }">
    <div class="container mx-auto px-4">
        <div class="p-8 border border-gray-200 rounded-2xl">
            <div class="flex items-center justify-between flex-wrap gap-4 mb-8">
                <h6 class="text-blue-900 font-semibold">Task overview</h6>
                <select class="px-6 py-2 rounded-2xl border border-gray-200">
                    <option value="1">Daily</option>
                    <option value="2">Weekly</option>
                    <option value="3">Monthly</option>
                    <option value="4">Yearly</option>
                </select>
            </div>
            <div class="flex flex-wrap gap-4 mb-4">
                <a x-on:click.prevent="tab=1" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==1, 'bg-white': tab!=1}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==1, 'text-gray-500': tab!=1}">Mon</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==1, 'text-blue-900': tab!=1}">20</p>
                </a>
                <a x-on:click.prevent="tab=2" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==2, 'bg-white': tab!=2}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==2, 'text-gray-500': tab!=2}">Tue</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==2, 'text-blue-900': tab!=2}">21</p>
                </a>
                <a x-on:click.prevent="tab=3" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==3, 'bg-white': tab!=3}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==3, 'text-gray-500': tab!=3}">Wed</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==3, 'text-blue-900': tab!=3}">22</p>
                </a>
                <a x-on:click.prevent="tab=4" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==4, 'bg-white': tab!=4}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==4, 'text-gray-500': tab!=4}">Thu</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==4, 'text-blue-900': tab!=4}">23</p>
                </a>
                <a x-on:click.prevent="tab=5" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==5, 'bg-white': tab!=5}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==5, 'text-gray-500': tab!=5}">Fri</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==5, 'text-blue-900': tab!=5}">24</p>
                </a>
                <a x-on:click.prevent="tab=6" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==6, 'bg-white': tab!=6}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==6, 'text-gray-500': tab!=6}">Sat</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==6, 'text-blue-900': tab!=6}">25</p>
                </a>
                <a x-on:click.prevent="tab=7" href="#" class="flex flex-col items-center justify-center text-center rounded-lg w-14 h-14" :class="{'bg-blue-50': tab==7, 'bg-white': tab!=7}">
                    <p class="text-xs mb-1" :class="{'text-blue-500': tab==7, 'text-gray-500': tab!=7}">Sun</p>
                    <p class="text-sm font-semibold" :class="{'text-blue-500': tab==7, 'text-blue-900': tab!=7}">26</p>
                </a>
            </div>
            <div class="flex items-center justify-between py-6 flex-wrap border-b border-gray-200">
                <div class="w-full sm:w-auto mb-8 sm:mb-0">
                  <div class="inline-flex items-center">
                    <span class="inline-flex mr-4 items-center justify-center rounded-2xl bg-red-50 text-red-500 w-12 h-12">D</span>
                    <div>
                        <p class="text-blue-900 text-sm font-semibold mb-1">Daily call</p>
                        <p class="text-gray-500 text-xs">3 people attending</p>
                    </div>
                  </div>
                </div>
                <div class="w-full sm:w-auto">
                  <div class="flex items-center">
                    <span class="px-3 py-1 rounded-md bg-purple-50 text-purple-500 text-xs font-bold uppercase">5:00 - 6:00 AM</span>
                    <div class="mx-6 flex">
                        <img class="rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1593789382576-54f489574d26?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1566576912307-ffbc957001f4?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1612404834746-1ffba06de133?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                    </div>
                    <a href="#" class="inline-block">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                            <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                        </svg>
                    </a>
                  </div>
                </div>
            </div>
            <div class="flex items-center justify-between py-6 flex-wrap border-b border-gray-200">
                <div class="w-full sm:w-auto mb-8 sm:mb-0">
                  <div class="inline-flex items-center">
                    <span class="inline-flex mr-4 items-center justify-center rounded-2xl bg-red-50 text-red-500 w-12 h-12">D</span>
                    <div>
                        <p class="text-blue-900 text-sm font-semibold mb-1">Daily call</p>
                        <p class="text-gray-500 text-xs">3 people attending</p>
                    </div>
                  </div>
                </div>
                <div class="w-full sm:w-auto">
                  <div class="flex items-center">
                    <span class="px-3 py-1 rounded-md bg-purple-50 text-purple-500 text-xs font-bold uppercase">5:00 - 6:00 AM</span>
                    <div class="mx-6 flex">
                        <img class="rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1593789382576-54f489574d26?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1566576912307-ffbc957001f4?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1612404834746-1ffba06de133?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                    </div>
                    <a href="#" class="inline-block">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                            <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                        </svg>
                    </a>
                  </div>
                </div>
            </div>
            <div class="flex items-center justify-between py-6 flex-wrap border-b border-gray-200">
                <div class="w-full sm:w-auto mb-8 sm:mb-0">
                  <div class="inline-flex items-center">
                    <span class="inline-flex mr-4 items-center justify-center rounded-2xl bg-red-50 text-red-500 w-12 h-12">D</span>
                    <div>
                        <p class="text-blue-900 text-sm font-semibold mb-1">Daily call</p>
                        <p class="text-gray-500 text-xs">3 people attending</p>
                    </div>
                  </div>
                </div>
                <div class="w-full sm:w-auto">
                  <div class="flex items-center">
                    <span class="px-3 py-1 rounded-md bg-purple-50 text-purple-500 text-xs font-bold uppercase">5:00 - 6:00 AM</span>
                    <div class="mx-6 flex">
                        <img class="rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1593789382576-54f489574d26?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1566576912307-ffbc957001f4?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1612404834746-1ffba06de133?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                    </div>
                    <a href="#" class="inline-block">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                            <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                        </svg>
                    </a>
                  </div>
                </div>
            </div>
            <div class="flex items-center justify-between py-6 flex-wrap">
                <div class="w-full sm:w-auto mb-8 sm:mb-0">
                  <div class="inline-flex items-center">
                    <span class="inline-flex mr-4 items-center justify-center rounded-2xl bg-red-50 text-red-500 w-12 h-12">D</span>
                    <div>
                        <p class="text-blue-900 text-sm font-semibold mb-1">Daily call</p>
                        <p class="text-gray-500 text-xs">3 people attending</p>
                    </div>
                  </div>
                </div>
                <div class="w-full sm:w-auto">
                  <div class="flex items-center">
                    <span class="px-3 py-1 rounded-md bg-purple-50 text-purple-500 text-xs font-bold uppercase">5:00 - 6:00 AM</span>
                    <div class="mx-6 flex">
                        <img class="rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1593789382576-54f489574d26?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1566576912307-ffbc957001f4?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                        <img class="-ml-2 rounded-md h-6 w-6" src="https://images.unsplash.com/photo-1612404834746-1ffba06de133?ixlib=rb-1.2.1&amp;q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=128&amp;w=128" alt="">
                    </div>
                    <a href="#" class="inline-block">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                            <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                        </svg>
                    </a>
                  </div>
                </div>
            </div>
        </div>
    </div>
</section>