<section class="relative" x-data="{ mobileNavOpen: false, nav: '' }" x-init="nav = $refs.nav1.textContent">
  <nav class="flex xl:hidden items-center justify-between py-3.5 px-7 bg-neutral-50">
    <div class="w-full xl:w-auto px-2 xl:mr-10">
      <div class="flex items-center justify-between">
        <a class="inline-flex items-center h-7" href="#">
          <img src="dashy-assets/logos/dashy-circle2-logo.svg" alt="">
        </a>
        <div class="xl:hidden">
          <button x-on:click="mobileNavOpen = !mobileNavOpen" class="text-gray-400 hover:text-gray-300 focus:outline-none">
            <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1 2H19C19.2652 2 19.5196 1.89464 19.7071 1.70711C19.8946 1.51957 20 1.26522 20 1C20 0.734784 19.8946 0.48043 19.7071 0.292893C19.5196 0.105357 19.2652 0 19 0H1C0.734784 0 0.48043 0.105357 0.292893 0.292893C0.105357 0.48043 0 0.734784 0 1C0 1.26522 0.105357 1.51957 0.292893 1.70711C0.48043 1.89464 0.734784 2 1 2ZM19 10H1C0.734784 10 0.48043 10.1054 0.292893 10.2929C0.105357 10.4804 0 10.7348 0 11C0 11.2652 0.105357 11.5196 0.292893 11.7071C0.48043 11.8946 0.734784 12 1 12H19C19.2652 12 19.5196 11.8946 19.7071 11.7071C19.8946 11.5196 20 11.2652 20 11C20 10.7348 19.8946 10.4804 19.7071 10.2929C19.5196 10.1054 19.2652 10 19 10ZM19 5H1C0.734784 5 0.48043 5.10536 0.292893 5.29289C0.105357 5.48043 0 5.73478 0 6C0 6.26522 0.105357 6.51957 0.292893 6.70711C0.48043 6.89464 0.734784 7 1 7H19C19.2652 7 19.5196 6.89464 19.7071 6.70711C19.8946 6.51957 20 6.26522 20 6C20 5.73478 19.8946 5.48043 19.7071 5.29289C19.5196 5.10536 19.2652 5 19 5Z" fill="currentColor"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </nav>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="relative z-50 hidden xl:flex xl:flex-col">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed xl:hidden inset-0 bg-gray-800 opacity-10"></div>
    <div class="fixed inset-0 max-w-xs3 bg-white">
      <div class="relative z-10 flex justify-center py-5 bg-white border-b">
        <a class="inline-block" href="#">
          <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.6665 4.75C3.25229 4.75 2.9165 5.08579 2.9165 5.5C2.9165 5.91421 3.25229 6.25 3.6665 6.25V4.75ZM18.3332 6.25C18.7474 6.25 19.0832 5.91421 19.0832 5.5C19.0832 5.08579 18.7474 4.75 18.3332 4.75V6.25ZM3.6665 10.25C3.25229 10.25 2.9165 10.5858 2.9165 11C2.9165 11.4142 3.25229 11.75 3.6665 11.75V10.25ZM18.3332 11.75C18.7474 11.75 19.0832 11.4142 19.0832 11C19.0832 10.5858 18.7474 10.25 18.3332 10.25V11.75ZM3.6665 15.75C3.25229 15.75 2.9165 16.0858 2.9165 16.5C2.9165 16.9142 3.25229 17.25 3.6665 17.25V15.75ZM18.3332 17.25C18.7474 17.25 19.0832 16.9142 19.0832 16.5C19.0832 16.0858 18.7474 15.75 18.3332 15.75V17.25ZM3.6665 6.25H18.3332V4.75H3.6665V6.25ZM3.6665 11.75H18.3332V10.25H3.6665V11.75ZM3.6665 17.25H18.3332V15.75H3.6665V17.25Z" fill="#7F8995"></path>
          </svg>
        </a>
      </div>
      <div class="flex-1 flex flex-col py-7 -m-4 overflow-x-hidden overflow-y-auto">
        <div class="w-full p-4">
          <a x-ref="nav1" x-on:click.prevent="nav = $refs.nav1.textContent" class="flex flex-col items-center text-center" href="#">
            <img class="mb-3" src="dashy-assets/images/picture.svg" alt="">
            <p class="text-sm hover:text-neutral-700 font-medium">Photos</p>
          </a>
        </div>
        <div class="w-full p-4">
          <a x-ref="nav2" x-on:click.prevent="nav = $refs.nav2.textContent" class="flex flex-col items-center text-center" href="#">
            <img class="mb-3" src="dashy-assets/images/pencil-alt.svg" alt="">
            <p class="text-sm hover:text-neutral-700 font-medium">Illustrations</p>
          </a>
        </div>
        <div class="w-full p-4">
          <a x-ref="nav3" x-on:click.prevent="nav = $refs.nav3.textContent" class="flex flex-col items-center text-center" href="#">
            <img class="mb-3" src="dashy-assets/images/view-grid.svg" alt="">
            <p class="text-sm hover:text-neutral-700 font-medium">Icons</p>
          </a>
        </div>
        <div class="w-full p-4">
          <a x-ref="nav4" x-on:click.prevent="nav = $refs.nav4.textContent" class="flex flex-col items-center text-center" href="#">
            <img class="mb-3" src="dashy-assets/images/inbox.svg" alt="">
            <p class="text-sm hover:text-neutral-700 font-medium">Backgrounds</p>
          </a>
        </div>
        <div class="w-full p-4">
          <a x-ref="nav5" x-on:click.prevent="nav = $refs.nav5.textContent" class="flex flex-col items-center text-center" href="#">
            <img class="mb-3" src="dashy-assets/images/translate.svg" alt="">
            <p class="text-sm hover:text-neutral-700 font-medium">Texts</p>
          </a>
        </div>
        <div class="w-full p-4">
          <a x-ref="nav6" x-on:click.prevent="nav = $refs.nav6.textContent" class="flex flex-col items-center text-center" href="#">
            <img class="mb-3" src="dashy-assets/images/plus-circle.svg" alt="">
            <p class="text-sm hover:text-neutral-700 font-medium">Uploads</p>
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="mx-auto xl:ml-xs3 xl:pl-4"></div>
</section>