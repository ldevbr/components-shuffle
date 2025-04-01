<section class="relative" x-data="{ mobileNavOpen: false, nav: '' }" x-init="nav = $refs.nav1.textContent">
  <nav class="flex xl:hidden items-center justify-between py-3.5 px-7 bg-black">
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
    <div class="fixed inset-0 max-w-xss bg-black">
      <div class="flex flex-wrap items-center justify-between px-7 py-6 pb-0">
        <div class="w-auto">
          <a class="inline-block" href="#">
            <img src="dashy-assets/logos/dashy-logo-light.svg" alt="">
          </a>
        </div>
      </div>
      <div class="flex-1 flex flex-col justify-between py-7 overflow-x-hidden overflow-y-auto">
        <div class="flex flex-col flex-wrap px-7 mb-8 -m-3">
          <div class="w-auto p-3">
            <a class="flex flex-wrap items-center justify-between py-2.5 px-3 text-neutral-50 hover:text-neutral-100 bg-neutral-500 rounded-lg" href="#">
              <div class="w-auto flex flex-wrap items-center">
                <svg class="mr-3" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect opacity="0.12" x="1.6665" y="1.66669" width="16.6667" height="16.6667" rx="6" fill="white"></rect>
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9.83598 0.916637L9.99986 0.916649L10.1637 0.916637C12.1785 0.916417 13.371 0.916287 14.363 1.22906C16.4633 1.8913 18.1085 3.53653 18.7708 5.63689C19.0836 6.62887 19.0834 7.82134 19.0832 9.83609L19.0832 9.99998L19.0832 10.1639C19.0834 12.1786 19.0836 13.3711 18.7708 14.3631C18.1085 16.4634 16.4633 18.1087 14.363 18.7709C13.371 19.0837 12.1785 19.0835 10.1638 19.0833L9.99986 19.0833L9.83597 19.0833C7.82122 19.0835 6.62875 19.0837 5.63676 18.7709C3.53641 18.1087 1.89118 16.4634 1.22894 14.3631C0.916165 13.3711 0.916295 12.1786 0.916515 10.1639L0.916527 9.99998L0.916515 9.83611C0.916295 7.82134 0.916165 6.62887 1.22894 5.63689C1.89118 3.53653 3.53641 1.8913 5.63676 1.22906C6.62875 0.916287 7.82122 0.916417 9.83598 0.916637ZM9.99986 2.41665C7.77197 2.41665 6.83072 2.4254 6.08782 2.65964C4.45421 3.17471 3.17459 4.45433 2.65951 6.08794C2.42528 6.83085 2.41653 7.77209 2.41653 9.99998C2.41653 12.2279 2.42528 13.1691 2.65951 13.912C3.17459 15.5456 4.45421 16.8253 6.08782 17.3403C6.83072 17.5746 7.77197 17.5833 9.99986 17.5833C12.2278 17.5833 13.169 17.5746 13.9119 17.3403C15.5455 16.8253 16.8251 15.5456 17.3402 13.912C17.5744 13.1691 17.5832 12.2279 17.5832 9.99998C17.5832 7.77209 17.5744 6.83085 17.3402 6.08794C16.8251 4.45433 15.5455 3.17471 13.9119 2.65964C13.169 2.4254 12.2278 2.41665 9.99986 2.41665ZM13.8494 6.15053C14.1344 6.43557 14.1344 6.89773 13.8494 7.18277L12.7792 8.25292C12.4942 8.53797 12.032 8.53797 11.747 8.25292C11.4619 7.96787 11.4619 7.50572 11.747 7.22067L12.8171 6.15053C13.1022 5.86548 13.5643 5.86548 13.8494 6.15053ZM8.25276 11.7472C8.53781 12.0322 8.53781 12.4944 8.25276 12.7794L7.1827 13.8495C6.89765 14.1345 6.4355 14.1345 6.15046 13.8495C5.86541 13.5644 5.86541 13.1023 6.15046 12.8172L7.22052 11.7472C7.50556 11.4621 7.96772 11.4621 8.25276 11.7472ZM7.18268 6.15045C6.89763 5.8654 6.43547 5.8654 6.15042 6.15045C5.86537 6.4355 5.86537 6.89766 6.15042 7.18271L7.22058 8.25288C7.50563 8.53793 7.96779 8.53793 8.25284 8.25288C8.53789 7.96783 8.53789 7.50567 8.25284 7.22062L7.18268 6.15045ZM12.7794 11.7472C12.4943 11.4621 12.0322 11.4621 11.7471 11.7472C11.4621 12.0322 11.4621 12.4944 11.7471 12.7794L12.8172 13.8495C13.1023 14.1346 13.5644 14.1346 13.8495 13.8495C14.1345 13.5645 14.1345 13.1023 13.8495 12.8172L12.7794 11.7472ZM4.22229 9.99997C4.22229 10.4294 4.57044 10.7776 4.9999 10.7776H6.67147C7.10093 10.7776 7.44908 10.4294 7.44908 9.99997C7.44908 9.5705 7.10093 9.22235 6.67147 9.22235L4.9999 9.22235C4.57044 9.22235 4.22229 9.5705 4.22229 9.99997ZM12.5505 9.99997C12.5505 10.4294 12.8987 10.7776 13.3281 10.7776H14.9998C15.4293 10.7776 15.7775 10.4294 15.7775 9.99997C15.7775 9.5705 15.4293 9.22235 14.9998 9.22235H13.3281C12.8987 9.22235 12.5505 9.5705 12.5505 9.99997ZM9.22223 14.9999C9.22223 15.4294 9.57038 15.7775 9.99984 15.7775C10.4293 15.7775 10.7775 15.4294 10.7775 14.9999V13.3284C10.7775 12.8989 10.4293 12.5508 9.99984 12.5508C9.57038 12.5508 9.22223 12.8989 9.22223 13.3284V14.9999ZM9.22223 6.67169C9.22223 7.10115 9.57038 7.4493 9.99984 7.4493C10.4293 7.4493 10.7775 7.10115 10.7775 6.67169V4.99999C10.7775 4.57053 10.4293 4.22238 9.99984 4.22238C9.57038 4.22238 9.22223 4.57053 9.22223 4.99999V6.67169Z" fill="white"></path>
                </svg>
                <p class="text-sm font-semibold">SaaS Workspace</p>
              </div>
              <div class="w-auto">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.6668 1L6.00016 5.66667L1.3335 1" stroke="#B8C1CC" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </a>
          </div>
          <div class="w-auto p-3">
            <a x-ref="nav1" x-on:click.prevent="nav = $refs.nav1.textContent" class="flex flex-wrap items-center px-3 text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
              <img class="mr-3" src="dashy-assets/images/home-3-dark.svg" alt="">
              <p class="font-medium">Home</p>
            </a>
          </div>
          <div class="w-auto p-3">
            <a x-ref="nav2" x-on:click.prevent="nav = $refs.nav2.textContent" class="flex flex-wrap items-center px-3 text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
              <img class="mr-3" src="dashy-assets/images/box-dark.svg" alt="">
              <p class="font-medium">Rooms</p>
            </a>
          </div>
          <div class="w-auto p-3">
            <a x-ref="nav3" x-on:click.prevent="nav = $refs.nav3.textContent" class="flex flex-wrap items-center px-3 text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
              <img class="mr-3" src="dashy-assets/images/folder-open.svg" alt="">
              <p class="font-medium">Library</p>
            </a>
          </div>
          <div class="w-auto p-3">
            <a x-ref="nav4" x-on:click.prevent="nav = $refs.nav4.textContent" class="flex flex-wrap items-center px-3 text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
              <img class="mr-3" src="dashy-assets/images/inbox-filled.svg" alt="">
              <p class="font-medium">Recaps</p>
            </a>
          </div>
          <div class="w-auto p-3">
            <a x-ref="nav5" x-on:click.prevent="nav = $refs.nav5.textContent" class="flex flex-wrap items-center px-3 text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
              <img class="mr-3" src="dashy-assets/images/gear.svg" alt="">
              <p class="font-medium">Settings</p>
            </a>
          </div>
        </div>
        <div class="block px-7">
          <a class="inline-block mb-10" href="#">
            <div class="p-6 bg-neutral-500 bg-opacity-20 rounded-lg">
              <img class="mb-3.5 mx-auto" src="dashy-assets/images/invite-member.svg" alt="">
              <p class="text-sm text-white font-medium">Invite Team Member</p>
            </div>
          </a>
          <div class="flex flex-wrap -m-3">
            <div class="w-auto p-3">
              <div class="flex flex-wrap items-center">
                <a x-ref="nav6" x-on:click.prevent="nav = $refs.nav6.textContent" class="flex flex-wrap items-center text-neutral-50 hover:text-neutral-100 bg-transparent mr-2.5 rounded-lg" href="#">
                  <img class="mr-3" src="dashy-assets/images/bell.svg" alt="">
                  <p class="font-medium">Notifications</p>
                </a>
                <p class="flex items-center justify-center font-semibold text-xs text-white w-4 h-4 bg-red-500 rounded-full">1</p>
              </div>
            </div>
            <div class="w-auto p-3">
              <div class="flex flex-wrap items-center">
                <a x-ref="nav7" x-on:click.prevent="nav = $refs.nav7.textContent" class="flex flex-wrap items-center text-neutral-50 hover:text-neutral-100 mr-2 bg-transparent rounded-lg" href="#">
                  <img class="mr-3" src="dashy-assets/images/list-unordered-4.svg" alt="">
                  <p class="font-medium">Getting started</p>
                </a>
                <div class="relative flex items-center w-9 h-5 px-1 bg-neutral-500 overflow-hidden rounded">
                  <span class="relative z-10 text-xs text-white font-semibold">33%</span>
                  <div class="absolute top-0 left-0 h-full w-1/3 bg-gradient-purple-left"></div>
                </div>
              </div>
            </div>
            <div class="w-auto p-3">
              <a x-ref="nav8" x-on:click.prevent="nav = $refs.nav8.textContent" class="flex flex-wrap items-center text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
                <img class="mr-3" src="dashy-assets/images/question.svg" alt="">
                <p class="font-medium">Help</p>
              </a>
            </div>
            <div class="w-auto p-3">
              <a x-ref="nav9" x-on:click.prevent="nav = $refs.nav9.textContent" class="flex flex-wrap items-center text-neutral-50 hover:text-neutral-100 bg-transparent rounded-lg" href="#">
                <img class="mr-3" src="dashy-assets/images/megaphone.svg" alt="">
                <p class="font-medium">Give feedback</p>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="mx-auto xl:ml-xss xl:pl-4"></div>
</section>