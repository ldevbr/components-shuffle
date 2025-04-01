<section class="fixed inset-0 z-50 flex items-center justify-center flex-wrap bg-neutral-500 bg-opacity-80 overflow-y-auto" :class="{'hidden': !open}" x-data="{ open: true, date: '' }" x-init="date = $refs.date1.textContent">
  <div class="ml-auto w-full min-h-full max-w-sm bg-white">
    <div class="p-6 border-b">
      <div class="flex flex-wrap justify-between -m-2">
        <div class="w-auto p-2">
          <div class="flex flex-wrap -m-2">
            <div class="w-auto p-2">
              <img src="dashy-assets/images/avatar29.png" alt="">
            </div>
            <div class="w-auto p-2">
              <h3 class="font-heading mb-1 font-semibold">Darlene Robertson</h3>
              <p class="text-xs text-neutral-500">Head of Customer Relation</p>
            </div>
          </div>
        </div>
        <div class="w-auto p-2">
          <button x-on:click="open = false" class="relative top-1 text-neutral-300 hover:text-neutral-400">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.96967 12.9697C3.67678 13.2626 3.67678 13.7374 3.96967 14.0303C4.26256 14.3232 4.73744 14.3232 5.03033 14.0303L3.96967 12.9697ZM14.0303 5.03033C14.3232 4.73744 14.3232 4.26256 14.0303 3.96967C13.7374 3.67678 13.2626 3.67678 12.9697 3.96967L14.0303 5.03033ZM5.03033 3.96967C4.73744 3.67678 4.26256 3.67678 3.96967 3.96967C3.67678 4.26256 3.67678 4.73744 3.96967 5.03033L5.03033 3.96967ZM12.9697 14.0303C13.2626 14.3232 13.7374 14.3232 14.0303 14.0303C14.3232 13.7374 14.3232 13.2626 14.0303 12.9697L12.9697 14.0303ZM5.03033 14.0303L14.0303 5.03033L12.9697 3.96967L3.96967 12.9697L5.03033 14.0303ZM3.96967 5.03033L12.9697 14.0303L14.0303 12.9697L5.03033 3.96967L3.96967 5.03033Z" fill="currentColor"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div class="p-6 border-b">
      <h3 class="font-heading mb-6 text-lg text-neutral-600 font-semibold">Profile Info</h3>
      <div class="w-full overflow-x-auto">
        <table class="w-full min-w-max">
          <tbody>
            <tr>
              <td class="py-2">
                <div class="flex flex-wrap items-center">
                  <svg class="mr-3" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.66603 5.37596C2.32138 5.1462 1.85573 5.23933 1.62596 5.58397C1.3962 5.92862 1.48933 6.39427 1.83397 6.62404L2.66603 5.37596ZM8.16795 9.9453L7.75192 10.5693V10.5693L8.16795 9.9453ZM9.83205 9.9453L9.41603 9.32126L9.83205 9.9453ZM16.166 6.62404C16.5107 6.39427 16.6038 5.92862 16.374 5.58397C16.1443 5.23933 15.6786 5.1462 15.334 5.37596L16.166 6.62404ZM3.75 4.5H14.25V3H3.75V4.5ZM15 5.25V12.75H16.5V5.25H15ZM14.25 13.5H3.75V15H14.25V13.5ZM3 12.75V5.25H1.5V12.75H3ZM3.75 13.5C3.33579 13.5 3 13.1642 3 12.75H1.5C1.5 13.9926 2.50736 15 3.75 15V13.5ZM15 12.75C15 13.1642 14.6642 13.5 14.25 13.5V15C15.4926 15 16.5 13.9926 16.5 12.75H15ZM14.25 4.5C14.6642 4.5 15 4.83579 15 5.25H16.5C16.5 4.00736 15.4926 3 14.25 3V4.5ZM3.75 3C2.50736 3 1.5 4.00736 1.5 5.25H3C3 4.83579 3.33579 4.5 3.75 4.5V3ZM1.83397 6.62404L7.75192 10.5693L8.58397 9.32126L2.66603 5.37596L1.83397 6.62404ZM10.2481 10.5693L16.166 6.62404L15.334 5.37596L9.41603 9.32126L10.2481 10.5693ZM7.75192 10.5693C8.5077 11.0732 9.4923 11.0732 10.2481 10.5693L9.41603 9.32126C9.1641 9.48921 8.8359 9.48921 8.58397 9.32126L7.75192 10.5693Z" fill="#7F8995"></path>
                  </svg>
                  <span class="font-medium">darlene@gmail.com</span>
                </div>
              </td>
            </tr>
            <tr>
              <td class="py-2">
                <div class="flex flex-wrap items-center">
                  <svg class="mr-3" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.66603 5.37596C2.32138 5.1462 1.85573 5.23933 1.62596 5.58397C1.3962 5.92862 1.48933 6.39427 1.83397 6.62404L2.66603 5.37596ZM8.16795 9.9453L7.75192 10.5693V10.5693L8.16795 9.9453ZM9.83205 9.9453L9.41603 9.32126L9.83205 9.9453ZM16.166 6.62404C16.5107 6.39427 16.6038 5.92862 16.374 5.58397C16.1443 5.23933 15.6786 5.1462 15.334 5.37596L16.166 6.62404ZM3.75 4.5H14.25V3H3.75V4.5ZM15 5.25V12.75H16.5V5.25H15ZM14.25 13.5H3.75V15H14.25V13.5ZM3 12.75V5.25H1.5V12.75H3ZM3.75 13.5C3.33579 13.5 3 13.1642 3 12.75H1.5C1.5 13.9926 2.50736 15 3.75 15V13.5ZM15 12.75C15 13.1642 14.6642 13.5 14.25 13.5V15C15.4926 15 16.5 13.9926 16.5 12.75H15ZM14.25 4.5C14.6642 4.5 15 4.83579 15 5.25H16.5C16.5 4.00736 15.4926 3 14.25 3V4.5ZM3.75 3C2.50736 3 1.5 4.00736 1.5 5.25H3C3 4.83579 3.33579 4.5 3.75 4.5V3ZM1.83397 6.62404L7.75192 10.5693L8.58397 9.32126L2.66603 5.37596L1.83397 6.62404ZM10.2481 10.5693L16.166 6.62404L15.334 5.37596L9.41603 9.32126L10.2481 10.5693ZM7.75192 10.5693C8.5077 11.0732 9.4923 11.0732 10.2481 10.5693L9.41603 9.32126C9.1641 9.48921 8.8359 9.48921 8.58397 9.32126L7.75192 10.5693Z" fill="#7F8995"></path>
                  </svg>
                  <span class="font-medium">+1-394-596-3550</span>
                </div>
              </td>
            </tr>
            <tr>
              <td class="py-2">
                <div class="flex flex-wrap">
                  <svg class="mr-3 mt-0.5" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.75 7.5V2.25L3 10.5H8.25L8.25 15.75L15 7.5L9.75 7.5Z" stroke="#7F8995" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  <div class="flex flex-col flex-wrap">
                    <span class="mb-1 text-neutral-500 font-medium">Las Login</span>
                    <span class="text-neutral-600 font-medium">3:07 am, 20 Mar 2022</span>
                  </div>
                </div>
              </td>
            </tr>
            <tr>
              <td class="py-2">
                <div class="flex flex-wrap">
                  <svg class="mr-3 mt-0.5" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.75 6C9.75 5.58579 9.41421 5.25 9 5.25C8.58579 5.25 8.25 5.58579 8.25 6H9.75ZM9 9H8.25C8.25 9.19891 8.32902 9.38968 8.46967 9.53033L9 9ZM10.7197 11.7803C11.0126 12.0732 11.4874 12.0732 11.7803 11.7803C12.0732 11.4874 12.0732 11.0126 11.7803 10.7197L10.7197 11.7803ZM15 9C15 12.3137 12.3137 15 9 15V16.5C13.1421 16.5 16.5 13.1421 16.5 9H15ZM9 15C5.68629 15 3 12.3137 3 9H1.5C1.5 13.1421 4.85786 16.5 9 16.5V15ZM3 9C3 5.68629 5.68629 3 9 3V1.5C4.85786 1.5 1.5 4.85786 1.5 9H3ZM9 3C12.3137 3 15 5.68629 15 9H16.5C16.5 4.85786 13.1421 1.5 9 1.5V3ZM8.25 6V9H9.75V6H8.25ZM8.46967 9.53033L10.7197 11.7803L11.7803 10.7197L9.53033 8.46967L8.46967 9.53033Z" fill="#7F8995"></path>
                  </svg>
                  <div class="flex flex-col flex-wrap">
                    <span class="mb-1 text-neutral-500 font-medium">Registered At</span>
                    <span class="text-neutral-600 font-medium">10:49 am, 14 Mar 2022</span>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="p-6 border-b">
      <h3 class="font-heading mb-7 text-lg font-semibold">Expenses Statistics</h3>
      <div class="flex flex-wrap -m-2">
        <div class="w-auto p-2"><a x-ref="date1" x-on:click.prevent="date = $refs.date1.textContent" class="px-3 py-2 text-sm font-medium bg-light text-neutral-600 rounded-full" :class="{'text-neutral-600 bg-light': date == $refs.date1.textContent, 'bg-transparent text-neutral-400': date != $refs.date1.textContent }" href="#">Day</a></div>
        <div class="w-auto p-2"><a x-ref="date2" x-on:click.prevent="date = $refs.date2.textContent" class="px-3 py-2 text-sm font-medium bg-transparent text-neutral-400 rounded-full" :class="{'text-neutral-600 bg-light': date == $refs.date2.textContent, 'bg-transparent text-neutral-400': date != $refs.date2.textContent }" href="#">Week</a></div>
        <div class="w-auto p-2"><a x-ref="date3" x-on:click.prevent="date = $refs.date3.textContent" class="px-3 py-2 text-sm font-medium bg-transparent text-neutral-400 rounded-full" :class="{'text-neutral-600 bg-light': date == $refs.date3.textContent, 'bg-transparent text-neutral-400': date != $refs.date3.textContent }" href="#">This week</a></div>
      </div>
      <div class="chart" data-type="area-graph6"></div>
    </div>
    <div class="p-6">
      <div class="flex flex-wrap justify-between mb-5 -m-2">
        <div class="w-auto p-2">
          <h3 class="font-heading mb-1 text-lg text-neutral-600 font-semibold">Tasks</h3>
          <p class="text-sm text-neutral-400 font-medium">4 to 8 remaining</p>
        </div>
        <div class="w-auto p-2">
          <svg class="relative top-1 text-neutral-300" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.00033 3.33341C9.00033 2.78113 8.55261 2.33341 8.00033 2.33341C7.44804 2.33341 7.00033 2.78113 7.00033 3.33341L9.00033 3.33341ZM7.00033 3.34008C7.00033 3.89237 7.44804 4.34008 8.00033 4.34008C8.55261 4.34008 9.00033 3.89237 9.00033 3.34008L7.00033 3.34008ZM9.00033 8.00008C9.00033 7.4478 8.55261 7.00008 8.00033 7.00008C7.44804 7.00008 7.00033 7.4478 7.00033 8.00008L9.00033 8.00008ZM7.00033 8.00675C7.00033 8.55903 7.44804 9.00675 8.00033 9.00675C8.55261 9.00675 9.00033 8.55903 9.00033 8.00675L7.00033 8.00675ZM9.00033 12.6667C9.00033 12.1145 8.55261 11.6667 8.00033 11.6667C7.44804 11.6667 7.00033 12.1145 7.00033 12.6667L9.00033 12.6667ZM7.00033 12.6734C7.00032 13.2257 7.44804 13.6734 8.00032 13.6734C8.55261 13.6734 9.00032 13.2257 9.00033 12.6734L7.00033 12.6734ZM8.00033 3.00008C8.18442 3.00008 8.33366 3.14932 8.33366 3.33341L6.33366 3.33341C6.33366 4.25389 7.07985 5.00008 8.00033 5.00008L8.00033 3.00008ZM8.33366 3.33341C8.33366 3.51751 8.18442 3.66675 8.00033 3.66675L8.00033 1.66675C7.07985 1.66675 6.33366 2.41294 6.33366 3.33341L8.33366 3.33341ZM8.00033 3.66675C7.81623 3.66675 7.66699 3.51751 7.66699 3.33341L9.66699 3.33341C9.66699 2.41294 8.9208 1.66675 8.00033 1.66675L8.00033 3.66675ZM7.66699 3.33341C7.66699 3.14932 7.81623 3.00008 8.00033 3.00008L8.00033 5.00008C8.9208 5.00008 9.66699 4.25389 9.66699 3.33341L7.66699 3.33341ZM8.00033 7.66675C8.18442 7.66675 8.33366 7.81599 8.33366 8.00008L6.33366 8.00008C6.33366 8.92056 7.07985 9.66675 8.00033 9.66675L8.00033 7.66675ZM8.33366 8.00008C8.33366 8.18418 8.18442 8.33341 8.00033 8.33341L8.00033 6.33341C7.07985 6.33341 6.33366 7.07961 6.33366 8.00008L8.33366 8.00008ZM8.00033 8.33341C7.81623 8.33341 7.66699 8.18418 7.66699 8.00008L9.66699 8.00008C9.66699 7.07961 8.9208 6.33341 8.00033 6.33341L8.00033 8.33341ZM7.66699 8.00008C7.66699 7.81599 7.81623 7.66675 8.00033 7.66675L8.00033 9.66675C8.9208 9.66675 9.66699 8.92056 9.66699 8.00008L7.66699 8.00008ZM8.00033 12.3334C8.18442 12.3334 8.33366 12.4827 8.33366 12.6667L6.33366 12.6667C6.33366 13.5872 7.07985 14.3334 8.00032 14.3334L8.00033 12.3334ZM8.33366 12.6667C8.33366 12.8508 8.18442 13.0001 8.00032 13.0001L8.00033 11.0001C7.07985 11.0001 6.33366 11.7463 6.33366 12.6667L8.33366 12.6667ZM8.00032 13.0001C7.81623 13.0001 7.66699 12.8508 7.66699 12.6667L9.66699 12.6667C9.66699 11.7463 8.9208 11.0001 8.00033 11.0001L8.00032 13.0001ZM7.66699 12.6667C7.66699 12.4827 7.81623 12.3334 8.00033 12.3334L8.00032 14.3334C8.9208 14.3334 9.66699 13.5872 9.66699 12.6667L7.66699 12.6667ZM7.00033 3.33341L7.00033 3.34008L9.00033 3.34008L9.00033 3.33341L7.00033 3.33341ZM7.00033 8.00008L7.00033 8.00675L9.00033 8.00675L9.00033 8.00008L7.00033 8.00008ZM7.00033 12.6667L7.00033 12.6734L9.00033 12.6734L9.00033 12.6667L7.00033 12.6667Z" fill="currentColor"></path>
          </svg>
        </div>
      </div>
      <div class="pb-3.5 w-full overflow-x-auto">
        <table class="w-full min-w-max">
          <tbody>
            <tr>
              <td class="py-2.5">
                <div class="flex items-center">
                  <input class="opacity-0 absolute h-5 w-5" id="modalCheckbox6-1" type="checkbox">
                  <div class="flex flex-shrink-0 justify-center items-center w-5 h-5 mr-3 bg-white border-2 border-neutral-200 rounded">
                    <svg width="12" height="10" viewBox="0 0 12 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.33301 5.66675L3.99967 8.33341L10.6663 1.66675" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <label class="font-medium" for="modalCheckbox6-1">Project planning</label>
                </div>
              </td>
            </tr>
            <tr>
              <td class="py-2.5">
                <div class="flex items-center">
                  <input class="opacity-0 absolute h-5 w-5" id="modalCheckbox6-2" checked="" type="checkbox">
                  <div class="flex flex-shrink-0 justify-center items-center w-5 h-5 mr-3 bg-white border-2 border-neutral-200 rounded">
                    <svg width="12" height="10" viewBox="0 0 12 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.33301 5.66675L3.99967 8.33341L10.6663 1.66675" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <label class="font-medium" for="modalCheckbox6-2">Company organizing</label>
                </div>
              </td>
            </tr>
            <tr>
              <td class="py-2.5">
                <div class="flex items-center">
                  <input class="opacity-0 absolute h-5 w-5" id="modalCheckbox6-3" type="checkbox">
                  <div class="flex flex-shrink-0 justify-center items-center w-5 h-5 mr-3 bg-white border-2 border-neutral-200 rounded">
                    <svg width="12" height="10" viewBox="0 0 12 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.33301 5.66675L3.99967 8.33341L10.6663 1.66675" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <label class="font-medium" for="modalCheckbox6-3">HR management</label>
                </div>
              </td>
            </tr>
            <tr>
              <td class="py-2.5">
                <div class="flex items-center">
                  <input class="opacity-0 absolute h-5 w-5" id="modalCheckbox6-4" checked="" type="checkbox">
                  <div class="flex flex-shrink-0 justify-center items-center w-5 h-5 mr-3 bg-white border-2 border-neutral-200 rounded">
                    <svg width="12" height="10" viewBox="0 0 12 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.33301 5.66675L3.99967 8.33341L10.6663 1.66675" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                  <label class="font-medium" for="modalCheckbox6-4">Proper directing</label>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>