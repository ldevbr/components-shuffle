<section class="py-8">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-4">
      <div class="w-full lg:w-1/3 p-4">
        <div class="h-full bg-white shadow rounded overflow-hidden">
          <div x-data="{ activeSlide: 1 }" class="pt-6 px-6 mb-8">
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
        <div class="flex flex-col justify-between h-full bg-white shadow rounded overflow-hidden">
          <div x-data="{ activeSlide: 1 }" class="pt-6 px-6 mb-8">
            <div class="flex mb-8 justify-between items-center">
              <p class="text-sm text-gray-500">Weekly schedule</p>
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
                        <h3 class="mb-2 text-xl font-bold">Stand-up meeting</h3>
                        <div class="flex items-center">
                          <span class="mr-2">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6.99992 0.333328C5.68138 0.333328 4.39245 0.724321 3.29612 1.45686C2.19979 2.18941 1.34531 3.2306 0.840725 4.44877C0.336141 5.66695 0.204118 7.00739 0.461353 8.3006C0.718588 9.5938 1.35353 10.7817 2.28588 11.714C3.21823 12.6464 4.40611 13.2813 5.69932 13.5386C6.99253 13.7958 8.33297 13.6638 9.55114 13.1592C10.7693 12.6546 11.8105 11.8001 12.5431 10.7038C13.2756 9.60747 13.6666 8.31854 13.6666 7C13.6646 5.23249 12.9616 3.53794 11.7118 2.28812C10.462 1.0383 8.76743 0.335294 6.99992 0.333328ZM6.99992 12.3333C5.94509 12.3333 4.91394 12.0205 4.03688 11.4345C3.15982 10.8485 2.47623 10.0155 2.07256 9.04097C1.6689 8.06643 1.56328 6.99408 1.76907 5.95951C1.97485 4.92495 2.48281 3.97464 3.22869 3.22876C3.97457 2.48288 4.92487 1.97493 5.95944 1.76914C6.99401 1.56335 8.06636 1.66897 9.0409 2.07264C10.0154 2.47631 10.8484 3.15989 11.4344 4.03695C12.0205 4.91402 12.3333 5.94516 12.3333 7C12.3316 8.41399 11.7692 9.7696 10.7694 10.7694C9.76953 11.7693 8.41391 12.3317 6.99992 12.3333ZM8.39868 5.42252L7.66659 5.84538V3.66666C7.66659 3.48985 7.59635 3.32028 7.47133 3.19526C7.3463 3.07023 7.17673 2.99999 6.99992 2.99999C6.82311 2.99999 6.65354 3.07023 6.52852 3.19526C6.40349 3.32028 6.33325 3.48985 6.33325 3.66666V7C6.33328 7.11701 6.3641 7.23196 6.42262 7.33329C6.48114 7.43463 6.56529 7.51878 6.66662 7.57729C6.76795 7.63581 6.8829 7.66663 6.99991 7.66666C7.11693 7.66669 7.23189 7.63593 7.33325 7.57747L9.06535 6.57747C9.14123 6.53372 9.20775 6.47545 9.2611 6.40598C9.31446 6.33652 9.3536 6.25722 9.3763 6.17262C9.399 6.08802 9.40481 5.99978 9.3934 5.91294C9.38198 5.82609 9.35357 5.74235 9.30978 5.66649C9.266 5.59063 9.20769 5.52414 9.1382 5.47082C9.0687 5.4175 8.98939 5.3784 8.90478 5.35574C8.82017 5.33309 8.73192 5.32732 8.64509 5.33878C8.55825 5.35024 8.47452 5.37869 8.39868 5.42252Z" fill="#67798E"></path>
                            </svg>
                          </span>
                          <p class="text-sm text-gray-500">10:00AM - 10:30AM</p>
                        </div>
                    </div>
                    <div class="visibility-item inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Team Check-in Session</h3>
                        <div class="flex items-center">
                          <span class="mr-2">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6.99992 0.333328C5.68138 0.333328 4.39245 0.724321 3.29612 1.45686C2.19979 2.18941 1.34531 3.2306 0.840725 4.44877C0.336141 5.66695 0.204118 7.00739 0.461353 8.3006C0.718588 9.5938 1.35353 10.7817 2.28588 11.714C3.21823 12.6464 4.40611 13.2813 5.69932 13.5386C6.99253 13.7958 8.33297 13.6638 9.55114 13.1592C10.7693 12.6546 11.8105 11.8001 12.5431 10.7038C13.2756 9.60747 13.6666 8.31854 13.6666 7C13.6646 5.23249 12.9616 3.53794 11.7118 2.28812C10.462 1.0383 8.76743 0.335294 6.99992 0.333328ZM6.99992 12.3333C5.94509 12.3333 4.91394 12.0205 4.03688 11.4345C3.15982 10.8485 2.47623 10.0155 2.07256 9.04097C1.6689 8.06643 1.56328 6.99408 1.76907 5.95951C1.97485 4.92495 2.48281 3.97464 3.22869 3.22876C3.97457 2.48288 4.92487 1.97493 5.95944 1.76914C6.99401 1.56335 8.06636 1.66897 9.0409 2.07264C10.0154 2.47631 10.8484 3.15989 11.4344 4.03695C12.0205 4.91402 12.3333 5.94516 12.3333 7C12.3316 8.41399 11.7692 9.7696 10.7694 10.7694C9.76953 11.7693 8.41391 12.3317 6.99992 12.3333ZM8.39868 5.42252L7.66659 5.84538V3.66666C7.66659 3.48985 7.59635 3.32028 7.47133 3.19526C7.3463 3.07023 7.17673 2.99999 6.99992 2.99999C6.82311 2.99999 6.65354 3.07023 6.52852 3.19526C6.40349 3.32028 6.33325 3.48985 6.33325 3.66666V7C6.33328 7.11701 6.3641 7.23196 6.42262 7.33329C6.48114 7.43463 6.56529 7.51878 6.66662 7.57729C6.76795 7.63581 6.8829 7.66663 6.99991 7.66666C7.11693 7.66669 7.23189 7.63593 7.33325 7.57747L9.06535 6.57747C9.14123 6.53372 9.20775 6.47545 9.2611 6.40598C9.31446 6.33652 9.3536 6.25722 9.3763 6.17262C9.399 6.08802 9.40481 5.99978 9.3934 5.91294C9.38198 5.82609 9.35357 5.74235 9.30978 5.66649C9.266 5.59063 9.20769 5.52414 9.1382 5.47082C9.0687 5.4175 8.98939 5.3784 8.90478 5.35574C8.82017 5.33309 8.73192 5.32732 8.64509 5.33878C8.55825 5.35024 8.47452 5.37869 8.39868 5.42252Z" fill="#67798E"></path>
                            </svg>
                          </span>
                          <p class="text-sm text-gray-500">10:00AM - 15:00AM</p>
                        </div>
                    </div>
                    <div class="visibility-item inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Collaborative Morning Update</h3>
                        <div class="flex items-center">
                          <span class="mr-2">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6.99992 0.333328C5.68138 0.333328 4.39245 0.724321 3.29612 1.45686C2.19979 2.18941 1.34531 3.2306 0.840725 4.44877C0.336141 5.66695 0.204118 7.00739 0.461353 8.3006C0.718588 9.5938 1.35353 10.7817 2.28588 11.714C3.21823 12.6464 4.40611 13.2813 5.69932 13.5386C6.99253 13.7958 8.33297 13.6638 9.55114 13.1592C10.7693 12.6546 11.8105 11.8001 12.5431 10.7038C13.2756 9.60747 13.6666 8.31854 13.6666 7C13.6646 5.23249 12.9616 3.53794 11.7118 2.28812C10.462 1.0383 8.76743 0.335294 6.99992 0.333328ZM6.99992 12.3333C5.94509 12.3333 4.91394 12.0205 4.03688 11.4345C3.15982 10.8485 2.47623 10.0155 2.07256 9.04097C1.6689 8.06643 1.56328 6.99408 1.76907 5.95951C1.97485 4.92495 2.48281 3.97464 3.22869 3.22876C3.97457 2.48288 4.92487 1.97493 5.95944 1.76914C6.99401 1.56335 8.06636 1.66897 9.0409 2.07264C10.0154 2.47631 10.8484 3.15989 11.4344 4.03695C12.0205 4.91402 12.3333 5.94516 12.3333 7C12.3316 8.41399 11.7692 9.7696 10.7694 10.7694C9.76953 11.7693 8.41391 12.3317 6.99992 12.3333ZM8.39868 5.42252L7.66659 5.84538V3.66666C7.66659 3.48985 7.59635 3.32028 7.47133 3.19526C7.3463 3.07023 7.17673 2.99999 6.99992 2.99999C6.82311 2.99999 6.65354 3.07023 6.52852 3.19526C6.40349 3.32028 6.33325 3.48985 6.33325 3.66666V7C6.33328 7.11701 6.3641 7.23196 6.42262 7.33329C6.48114 7.43463 6.56529 7.51878 6.66662 7.57729C6.76795 7.63581 6.8829 7.66663 6.99991 7.66666C7.11693 7.66669 7.23189 7.63593 7.33325 7.57747L9.06535 6.57747C9.14123 6.53372 9.20775 6.47545 9.2611 6.40598C9.31446 6.33652 9.3536 6.25722 9.3763 6.17262C9.399 6.08802 9.40481 5.99978 9.3934 5.91294C9.38198 5.82609 9.35357 5.74235 9.30978 5.66649C9.266 5.59063 9.20769 5.52414 9.1382 5.47082C9.0687 5.4175 8.98939 5.3784 8.90478 5.35574C8.82017 5.33309 8.73192 5.32732 8.64509 5.33878C8.55825 5.35024 8.47452 5.37869 8.39868 5.42252Z" fill="#67798E"></path>
                            </svg>
                          </span>
                          <p class="text-sm text-gray-500">12:00AM - 14:30AM</p>
                        </div>
                    </div>
                    <div class="visibility-item inline-block w-full whitespace-normal">
                        <h3 class="mb-2 text-xl font-bold">Daily Team Sync</h3>
                        <div class="flex items-center">
                          <span class="mr-2">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6.99992 0.333328C5.68138 0.333328 4.39245 0.724321 3.29612 1.45686C2.19979 2.18941 1.34531 3.2306 0.840725 4.44877C0.336141 5.66695 0.204118 7.00739 0.461353 8.3006C0.718588 9.5938 1.35353 10.7817 2.28588 11.714C3.21823 12.6464 4.40611 13.2813 5.69932 13.5386C6.99253 13.7958 8.33297 13.6638 9.55114 13.1592C10.7693 12.6546 11.8105 11.8001 12.5431 10.7038C13.2756 9.60747 13.6666 8.31854 13.6666 7C13.6646 5.23249 12.9616 3.53794 11.7118 2.28812C10.462 1.0383 8.76743 0.335294 6.99992 0.333328ZM6.99992 12.3333C5.94509 12.3333 4.91394 12.0205 4.03688 11.4345C3.15982 10.8485 2.47623 10.0155 2.07256 9.04097C1.6689 8.06643 1.56328 6.99408 1.76907 5.95951C1.97485 4.92495 2.48281 3.97464 3.22869 3.22876C3.97457 2.48288 4.92487 1.97493 5.95944 1.76914C6.99401 1.56335 8.06636 1.66897 9.0409 2.07264C10.0154 2.47631 10.8484 3.15989 11.4344 4.03695C12.0205 4.91402 12.3333 5.94516 12.3333 7C12.3316 8.41399 11.7692 9.7696 10.7694 10.7694C9.76953 11.7693 8.41391 12.3317 6.99992 12.3333ZM8.39868 5.42252L7.66659 5.84538V3.66666C7.66659 3.48985 7.59635 3.32028 7.47133 3.19526C7.3463 3.07023 7.17673 2.99999 6.99992 2.99999C6.82311 2.99999 6.65354 3.07023 6.52852 3.19526C6.40349 3.32028 6.33325 3.48985 6.33325 3.66666V7C6.33328 7.11701 6.3641 7.23196 6.42262 7.33329C6.48114 7.43463 6.56529 7.51878 6.66662 7.57729C6.76795 7.63581 6.8829 7.66663 6.99991 7.66666C7.11693 7.66669 7.23189 7.63593 7.33325 7.57747L9.06535 6.57747C9.14123 6.53372 9.20775 6.47545 9.2611 6.40598C9.31446 6.33652 9.3536 6.25722 9.3763 6.17262C9.399 6.08802 9.40481 5.99978 9.3934 5.91294C9.38198 5.82609 9.35357 5.74235 9.30978 5.66649C9.266 5.59063 9.20769 5.52414 9.1382 5.47082C9.0687 5.4175 8.98939 5.3784 8.90478 5.35574C8.82017 5.33309 8.73192 5.32732 8.64509 5.33878C8.55825 5.35024 8.47452 5.37869 8.39868 5.42252Z" fill="#67798E"></path>
                            </svg>
                          </span>
                          <p class="text-sm text-gray-500">11:00AM - 12:30AM</p>
                        </div>
                    </div>
                </div>
            </div>
          </div>
          <div class="p-6 flex items-center justify-between bg-lightGray-50">
            <div>
              <p class="mb-2 text-xs text-gray-500 font-medium">Place</p>
              <span class="inline-block py-1 px-2 rounded-full bg-blue-50 text-xs text-blue-500">Online Meeting</span>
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