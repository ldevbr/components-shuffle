<section class="py-4 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="pt-5 pb-2 bg-neutral-50 border border-neutral-100 rounded-xl">
      <div class="px-5">
        <h3 class="font-heading mb-1 text-lg text-neutral-600 font-semibold">Customers</h3>
        <p class="mb-5 text-sm text-neutral-500">Get all your sales performance report</p>
        <div class="w-full overflow-x-auto">
          <table class="w-full min-w-max">
            <tbody>
              <tr :class="{'hidden': visible}" x-data="{ visible: false }">
                <td class="py-3 pr-4">
                  <div class="flex flex-wrap items-center -m-1.5">
                    <div class="w-auto p-1.5">
                      <img class="h-8" src="dashy-assets/images/avatar24.png" alt="">
                    </div>
                    <div class="w-auto p-1.5">
                      <span class="block text-sm font-semibold">Bessie Cooper</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 pl-4">
                  <a x-on:click.prevent="visible = !visible" class="group flex flex-wrap justify-end items-center" href="#">
                    <svg class="mr-3 text-neutral-300 group-hover:text-neutral-400" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.96967 11.4697C3.67678 11.7626 3.67678 12.2374 3.96967 12.5303C4.26256 12.8232 4.73744 12.8232 5.03033 12.5303L3.96967 11.4697ZM13.0303 4.53033C13.3232 4.23744 13.3232 3.76256 13.0303 3.46967C12.7374 3.17678 12.2626 3.17678 11.9697 3.46967L13.0303 4.53033ZM5.03033 3.46967C4.73744 3.17678 4.26256 3.17678 3.96967 3.46967C3.67678 3.76256 3.67678 4.23744 3.96967 4.53033L5.03033 3.46967ZM11.9697 12.5303C12.2626 12.8232 12.7374 12.8232 13.0303 12.5303C13.3232 12.2374 13.3232 11.7626 13.0303 11.4697L11.9697 12.5303ZM5.03033 12.5303L13.0303 4.53033L11.9697 3.46967L3.96967 11.4697L5.03033 12.5303ZM3.96967 4.53033L11.9697 12.5303L13.0303 11.4697L5.03033 3.46967L3.96967 4.53033Z" fill="currentColor"></path>
                    </svg>
                    <span class="text-sm text-neutral-400 group-hover:text-neutral-500 font-medium">Remove</span>
                  </a>
                </td>
              </tr>
              <tr :class="{'hidden': visible}" x-data="{ visible: false }">
                <td class="py-3 pr-4">
                  <div class="flex flex-wrap items-center -m-1.5">
                    <div class="w-auto p-1.5">
                      <img class="h-8" src="dashy-assets/images/avatar25.png" alt="">
                    </div>
                    <div class="w-auto p-1.5">
                      <span class="block text-sm font-semibold">Jane Cooper</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 pl-4">
                  <a x-on:click.prevent="visible = !visible" class="group flex flex-wrap justify-end items-center" href="#">
                    <svg class="mr-3 text-neutral-300 group-hover:text-neutral-400" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.96967 11.4697C3.67678 11.7626 3.67678 12.2374 3.96967 12.5303C4.26256 12.8232 4.73744 12.8232 5.03033 12.5303L3.96967 11.4697ZM13.0303 4.53033C13.3232 4.23744 13.3232 3.76256 13.0303 3.46967C12.7374 3.17678 12.2626 3.17678 11.9697 3.46967L13.0303 4.53033ZM5.03033 3.46967C4.73744 3.17678 4.26256 3.17678 3.96967 3.46967C3.67678 3.76256 3.67678 4.23744 3.96967 4.53033L5.03033 3.46967ZM11.9697 12.5303C12.2626 12.8232 12.7374 12.8232 13.0303 12.5303C13.3232 12.2374 13.3232 11.7626 13.0303 11.4697L11.9697 12.5303ZM5.03033 12.5303L13.0303 4.53033L11.9697 3.46967L3.96967 11.4697L5.03033 12.5303ZM3.96967 4.53033L11.9697 12.5303L13.0303 11.4697L5.03033 3.46967L3.96967 4.53033Z" fill="currentColor"></path>
                    </svg>
                    <span class="text-sm text-neutral-400 group-hover:text-neutral-500 font-medium">Remove</span>
                  </a>
                </td>
              </tr>
              <tr :class="{'hidden': visible}" x-data="{ visible: false }">
                <td class="py-3 pr-4">
                  <div class="flex flex-wrap items-center -m-1.5">
                    <div class="w-auto p-1.5">
                      <img class="h-8" src="dashy-assets/images/avatar26.png" alt="">
                    </div>
                    <div class="w-auto p-1.5">
                      <span class="block text-sm font-semibold">Ralph Edwards</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 pl-4">
                  <a x-on:click.prevent="visible = !visible" class="group flex flex-wrap justify-end items-center" href="#">
                    <svg class="mr-3 text-neutral-300 group-hover:text-neutral-400" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.96967 11.4697C3.67678 11.7626 3.67678 12.2374 3.96967 12.5303C4.26256 12.8232 4.73744 12.8232 5.03033 12.5303L3.96967 11.4697ZM13.0303 4.53033C13.3232 4.23744 13.3232 3.76256 13.0303 3.46967C12.7374 3.17678 12.2626 3.17678 11.9697 3.46967L13.0303 4.53033ZM5.03033 3.46967C4.73744 3.17678 4.26256 3.17678 3.96967 3.46967C3.67678 3.76256 3.67678 4.23744 3.96967 4.53033L5.03033 3.46967ZM11.9697 12.5303C12.2626 12.8232 12.7374 12.8232 13.0303 12.5303C13.3232 12.2374 13.3232 11.7626 13.0303 11.4697L11.9697 12.5303ZM5.03033 12.5303L13.0303 4.53033L11.9697 3.46967L3.96967 11.4697L5.03033 12.5303ZM3.96967 4.53033L11.9697 12.5303L13.0303 11.4697L5.03033 3.46967L3.96967 4.53033Z" fill="currentColor"></path>
                    </svg>
                    <span class="text-sm text-neutral-400 group-hover:text-neutral-500 font-medium">Remove</span>
                  </a>
                </td>
              </tr>
              <tr :class="{'hidden': visible}" x-data="{ visible: false }">
                <td class="py-3 pr-4">
                  <div class="flex flex-wrap items-center -m-1.5">
                    <div class="w-auto p-1.5">
                      <img class="h-8" src="dashy-assets/images/avatar27.png" alt="">
                    </div>
                    <div class="w-auto p-1.5">
                      <span class="block text-sm font-semibold">Albert Floresr</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 pl-4">
                  <a x-on:click.prevent="visible = !visible" class="group flex flex-wrap justify-end items-center" href="#">
                    <svg class="mr-3 text-neutral-300 group-hover:text-neutral-400" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.96967 11.4697C3.67678 11.7626 3.67678 12.2374 3.96967 12.5303C4.26256 12.8232 4.73744 12.8232 5.03033 12.5303L3.96967 11.4697ZM13.0303 4.53033C13.3232 4.23744 13.3232 3.76256 13.0303 3.46967C12.7374 3.17678 12.2626 3.17678 11.9697 3.46967L13.0303 4.53033ZM5.03033 3.46967C4.73744 3.17678 4.26256 3.17678 3.96967 3.46967C3.67678 3.76256 3.67678 4.23744 3.96967 4.53033L5.03033 3.46967ZM11.9697 12.5303C12.2626 12.8232 12.7374 12.8232 13.0303 12.5303C13.3232 12.2374 13.3232 11.7626 13.0303 11.4697L11.9697 12.5303ZM5.03033 12.5303L13.0303 4.53033L11.9697 3.46967L3.96967 11.4697L5.03033 12.5303ZM3.96967 4.53033L11.9697 12.5303L13.0303 11.4697L5.03033 3.46967L3.96967 4.53033Z" fill="currentColor"></path>
                    </svg>
                    <span class="text-sm text-neutral-400 group-hover:text-neutral-500 font-medium">Remove</span>
                  </a>
                </td>
              </tr>
              <tr :class="{'hidden': visible}" x-data="{ visible: false }">
                <td class="py-3 pr-4">
                  <div class="flex flex-wrap items-center -m-1.5">
                    <div class="w-auto p-1.5">
                      <img class="h-8" src="dashy-assets/images/avatar28.png" alt="">
                    </div>
                    <div class="w-auto p-1.5">
                      <span class="block text-sm font-semibold">Devon Lane</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 pl-4">
                  <a x-on:click.prevent="visible = !visible" class="group flex flex-wrap justify-end items-center" href="#">
                    <svg class="mr-3 text-neutral-300 group-hover:text-neutral-400" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.96967 11.4697C3.67678 11.7626 3.67678 12.2374 3.96967 12.5303C4.26256 12.8232 4.73744 12.8232 5.03033 12.5303L3.96967 11.4697ZM13.0303 4.53033C13.3232 4.23744 13.3232 3.76256 13.0303 3.46967C12.7374 3.17678 12.2626 3.17678 11.9697 3.46967L13.0303 4.53033ZM5.03033 3.46967C4.73744 3.17678 4.26256 3.17678 3.96967 3.46967C3.67678 3.76256 3.67678 4.23744 3.96967 4.53033L5.03033 3.46967ZM11.9697 12.5303C12.2626 12.8232 12.7374 12.8232 13.0303 12.5303C13.3232 12.2374 13.3232 11.7626 13.0303 11.4697L11.9697 12.5303ZM5.03033 12.5303L13.0303 4.53033L11.9697 3.46967L3.96967 11.4697L5.03033 12.5303ZM3.96967 4.53033L11.9697 12.5303L13.0303 11.4697L5.03033 3.46967L3.96967 4.53033Z" fill="currentColor"></path>
                    </svg>
                    <span class="text-sm text-neutral-400 group-hover:text-neutral-500 font-medium">Remove</span>
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>