<section class="py-24 relative" x-data="{ activeTab: '' }" x-init="activeTab = $refs.tab1.textContent"><img class="absolute top-0 left-0 object-cover" src="pstls-assets/images/teams/team-3-shadow.png" alt="">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-20 md:mb-0">
        <ul>
          <li class="flex mb-6">
            <span class="pr-4 text-sm text-gray-500" >01</span><a x-ref="tab1" x-on:click.prevent="activeTab = $refs.tab1.textContent" class="inline-block text-3xl md:text-4xl lg:text-5xl text-indigo-200 font-heading" :class="{ 'text-indigo-200': activeTab == $refs.tab1.textContent }" href="#" >Wanda Hurt</a>
          </li>
          <li class="flex mb-6">
            <span class="pr-4 text-sm text-gray-500" >02</span><a x-ref="tab2" x-on:click.prevent="activeTab = $refs.tab2.textContent" class="inline-block text-3xl md:text-4xl lg:text-5xl font-heading" :class="{ 'text-indigo-200': activeTab == $refs.tab2.textContent }" href="#" >Jeffrey Helms</a>
          </li>
          <li class="flex mb-6">
            <span class="pr-4 text-sm text-gray-500" >03</span><a x-ref="tab3" x-on:click.prevent="activeTab = $refs.tab3.textContent" class="inline-block text-3xl md:text-4xl lg:text-5xl font-heading" :class="{ 'text-indigo-200': activeTab == $refs.tab3.textContent }" href="#" >Keith Shen</a>
          </li>
          <li class="flex mb-6">
            <span class="pr-4 text-sm text-gray-500" >04</span><a x-ref="tab4" x-on:click.prevent="activeTab = $refs.tab4.textContent" class="inline-block text-3xl md:text-4xl lg:text-5xl font-heading" :class="{ 'text-indigo-200': activeTab == $refs.tab4.textContent }" href="#" >Patricia Greenberg</a>
          </li>
          <li class="flex">
            <span class="pr-4 text-sm text-gray-500" >05</span><a x-ref="tab5" x-on:click.prevent="activeTab = $refs.tab5.textContent" class="inline-block text-3xl md:text-4xl lg:text-5xl font-heading" :class="{ 'text-indigo-200': activeTab == $refs.tab5.textContent }" href="#" >Thelma  Turner</a>
          </li>
        </ul>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="max-w-md xl:max-w-none mx-auto">
          
          <div :class="{ 'hidden': activeTab != $refs.tab1.textContent }">
            <img src="pstls-assets/images/teams/team-3-woman.jpg" alt="" >
            <div class="bg-black p-10 max-w-xs xl:max-w-sm">
              <h5 class="text-xl font-heading text-white mb-1" >Wanda Hurt</h5><span class="text-sm text-gray-500" >CTO at Shuffle</span>
              
              <div class="mt-6 mb-6"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
              
              <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
            </div>
          </div>
          <div class="hidden" :class="{ 'hidden': activeTab != $refs.tab2.textContent }">
            <img src="pstls-assets/images/teams/team-3-woman.jpg" alt="" >
            <div class="bg-black p-10 max-w-xs xl:max-w-sm">
              <h5 class="text-xl font-heading text-white mb-1" >Jeffrey Helms</h5><span class="text-sm text-gray-500" >CTO at Shuffle</span>
              
              <div class="mt-6 mb-6"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
              
              <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
            </div>
          </div>
          <div class="hidden" :class="{ 'hidden': activeTab != $refs.tab3.textContent }">
            <img src="pstls-assets/images/teams/team-3-woman.jpg" alt="" >
            <div class="bg-black p-10 max-w-xs xl:max-w-sm">
              <h5 class="text-xl font-heading text-white mb-1" >Keith Shen</h5><span class="text-sm text-gray-500" >CTO at Shuffle</span>
              
              <div class="mt-6 mb-6"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
              
              <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
            </div>
          </div>
          <div class="hidden" :class="{ 'hidden': activeTab != $refs.tab4.textContent }">
            <img src="pstls-assets/images/teams/team-3-woman.jpg" alt="" >
            <div class="bg-black p-10 max-w-xs xl:max-w-sm">
              <h5 class="text-xl font-heading text-white mb-1" >Patricia Greenberg</h5><span class="text-sm text-gray-500" >CTO at Shuffle</span>
              
              <div class="mt-6 mb-6"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
              
              <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
            </div>
          </div>
          <div class="hidden" :class="{ 'hidden': activeTab != $refs.tab5.textContent }">
            <img src="pstls-assets/images/teams/team-3-woman.jpg" alt="" >
            <div class="bg-black p-10 max-w-xs xl:max-w-sm">
              <h5 class="text-xl font-heading text-white mb-1" >Thelma Turner</h5><span class="text-sm text-gray-500" >CTO at Shuffle</span>
              
              <div class="mt-6 mb-6"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
              
              <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>