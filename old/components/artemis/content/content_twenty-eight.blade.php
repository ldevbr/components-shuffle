<section class="py-8" x-data="{ activeSlide: 1 }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-stretch -m-4">
      <div class="w-full lg:w-2/3 p-4">
        <div class="bg-white shadow rounded overflow-hidden">
          <div class="pt-6 px-6 mb-8">
            <div class="flex mb-8 justify-between items-center">
              <p class="text-sm text-gray-500">Important information</p>
              <div>
                <button x-on:click="activeSlide = 1" class="inline-block w-2 h-2 mr-3 rounded-full bg-indigo-500" :class="{'bg-indigo-500': activeSlide == 1, 'bg-gray-100': activeSlide != 1 }"></button>
                <button x-on:click="activeSlide = 2" class="inline-block w-2 h-2 mr-3 rounded-full bg-gray-100" :class="{'bg-indigo-500': activeSlide == 2, 'bg-gray-100': activeSlide != 2 }"></button>
                <button x-on:click="activeSlide = 3" class="inline-block w-2 h-2 mr-3 rounded-full bg-gray-100" :class="{'bg-indigo-500': activeSlide == 3, 'bg-gray-100': activeSlide != 3 }"></button>
                <button x-on:click="activeSlide = 4" class="inline-block w-2 h-2 rounded-full bg-gray-100" :class="{'bg-indigo-500': activeSlide == 4, 'bg-gray-100': activeSlide != 4 }"></button>
              </div>
            </div>
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="mb-8 whitespace-nowrap transition-transform duration-500 ease-in-out">
                    <div class="inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Event for your team members</h3>
                        <p class="text-sm text-gray-500">You have been invited to join this event. It is only for team members.</p>
                    </div>
                    <div class="visibility-item inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Exclusive Team Building Experience</h3>
                        <p class="text-sm text-gray-500">An Invitation Reserved for Our Valued Team Members</p>
                    </div>
                    <div class="visibility-item inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Team Appreciation Gathering</h3>
                        <p class="text-sm text-gray-500">Join Us for an Exclusive Event Tailored for Our Team Members</p>
                    </div>
                    <div class="visibility-item inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Collaborative Team Celebration</h3>
                        <p class="text-sm text-gray-500">You're Invited to an Event Exclusively for Our Team Members</p>
                    </div>
                </div>
            </div>
          </div>
          <div class="p-6 flex items-center justify-between bg-lightGray-50">
            <div>
              <p class="mb-2 text-xs text-gray-500 font-medium">Final Date</p>
              <span class="inline-block py-1 px-2 rounded-full bg-orange-50 text-xs text-red-500">20 September 2021</span>
            </div>
            <a class="py-2 px-3 bg-indigo-500 hover:bg-indigo-600 rounded text-xs text-white" href="#">View Details</a>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 p-4">
        <div class="p-6 h-full bg-white shadow rounded text-center overflow-hidden">
          <img class="mb-6 mx-auto h-24" src="artemis-assets/images/friends.png" alt="">
          <h3 class="mb-2 text-xl font-bold">Invite Member</h3>
          <p class="mb-6 text-gray-500">Event for your team members</p>
          <a class="py-2 px-3 bg-indigo-500 hover:bg-indigo-600 rounded text-xs text-white" href="#">Send invitation</a>
        </div>
      </div>
    </div>
  </div>
</section>