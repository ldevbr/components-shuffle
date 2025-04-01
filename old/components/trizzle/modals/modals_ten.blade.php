<div x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-50 fixed top-0 left-0 right-0 bottom-0 flex items-center w-full h-full p-4 bg-gray-800 bg-opacity-80 overflow-y-auto">
  <div class="max-w-xl w-full mx-auto p-6 bg-gray-500 rounded-xl">
    <div class="flex items-center justify-between pb-6 mb-6 border-b border-gray-600">
      <div class="flex flex-wrap items-center">
        <div class="flex items-center justify-center h-14 w-14 mb-4 sm:mb-0 bg-gray-600 rounded-xl mr-4">
          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19.707 8.29291L11.707 0.292914C11.5672 0.153061 11.389 0.0578154 11.195 0.019223C11.0011 -0.0193694 10.8 0.000424638 10.6173 0.076102C10.4346 0.151779 10.2784 0.279941 10.1685 0.444379C10.0586 0.608817 10 0.802145 10 0.999914V4.54483C7.2683 4.79768 4.72926 6.06078 2.87973 8.08695C1.0302 10.1131 0.0033085 12.7565 2.93403e-09 15.4999V16.9999C-1.59013e-05 17.2076 0.0646263 17.4101 0.184952 17.5794C0.305279 17.7486 0.475319 17.8763 0.671467 17.9445C0.867616 18.0127 1.08014 18.0182 1.27954 17.9601C1.47893 17.9021 1.65531 17.7834 1.78418 17.6205C2.76383 16.4555 3.96583 15.4973 5.31997 14.802C6.6741 14.1068 8.15322 13.6884 9.6709 13.5712C9.7207 13.5649 9.8457 13.5551 10 13.5453V16.9999C10 17.1977 10.0586 17.391 10.1685 17.5555C10.2784 17.7199 10.4346 17.848 10.6173 17.9237C10.8 17.9994 11.0011 18.0192 11.195 17.9806C11.389 17.942 11.5672 17.8468 11.707 17.7069L19.707 9.70691C19.7999 9.61408 19.8735 9.50387 19.9238 9.38256C19.9741 9.26125 19.9999 9.13122 19.9999 8.99991C19.9999 8.8686 19.9741 8.73858 19.9238 8.61727C19.8735 8.49596 19.7999 8.38574 19.707 8.29291ZM12 14.5859V12.4999C12 12.3686 11.9742 12.2385 11.9239 12.1172C11.8737 11.9958 11.8 11.8856 11.7072 11.7927C11.6143 11.6999 11.5041 11.6262 11.3827 11.576C11.2614 11.5257 11.1313 11.4999 11 11.4999C10.7451 11.4999 9.7041 11.5492 9.43848 11.5849C6.74307 11.8332 4.17736 12.8572 2.05176 14.5331C2.29289 12.3274 3.33918 10.2882 4.99026 8.80598C6.64135 7.32373 8.78119 6.50263 11 6.49991C11.1313 6.49995 11.2614 6.47411 11.3827 6.42386C11.5041 6.37362 11.6143 6.29996 11.7072 6.2071C11.8 6.11423 11.8737 6.00398 11.9239 5.88264C11.9742 5.7613 12 5.63125 12 5.49991V3.41397L17.5859 8.99991L12 14.5859Z" fill="#194BFB"></path>
          </svg>
        </div>
        <div class="w-full sm:w-auto">
          <h4 class="text-xl text-gray-100 leading-6 font-semibold">Share to web</h4>
          <span class="text-xs text-gray-300 font-semibold">Publish and share link with anyone</span>
        </div>
      </div>
      <button class="flex items-center justify-center h-6 w-11 bg-blue-500 rounded-full" x-data="{ toggle: true }" x-on:click="toggle=!toggle">
        <div :class="{'bg-transparent': toggle, 'bg-white': !toggle }" class="h-5 w-5 rounded-full"></div>
        <div :class="{'bg-transparent': !toggle, 'bg-white': toggle }" class="h-5 w-5 rounded-full bg-white"></div>
      </button>
    </div>
    <div class="pb-6 mb-6 border-b border-gray-600">
      <div class="flex flex-wrap items-center justify-between mb-6">
        <h5 class="text-sm text-gray-300">
          <span>Anyone with link</span>
          <span class="font-semibold">can view</span>
        </h5>
        <a class="inline-block text-sm font-semibold text-blue-500 hover:text-blue-600" href="#">Settings</a>
      </div>
      <div class="relative flex items-center px-6 py-4 border border-gray-400 rounded-lg">
        <input x-ref="link" class="block w-full text-gray-100 placeholder-gray-100 bg-transparent outline-none" id="modalInput5-1" type="text" value="https://shuffle.dev/trizzle-ui/random-link">
        <button x-on:click="navigator.clipboard.writeText($refs.link.value)" class="inline-block ml-4 text-gray-200 hover:text-gray-300">
          <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 6.94C17.9896 6.84813 17.9695 6.75763 17.94 6.67V6.58C17.8919 6.47718 17.8278 6.38267 17.75 6.3L11.75 0.3C11.6673 0.222216 11.5728 0.158081 11.47 0.11C11.4402 0.10576 11.4099 0.10576 11.38 0.11C11.2784 0.0517412 11.1662 0.0143442 11.05 0H7C6.20435 0 5.44129 0.316071 4.87868 0.87868C4.31607 1.44129 4 2.20435 4 3V4H3C2.20435 4 1.44129 4.31607 0.87868 4.87868C0.316071 5.44129 0 6.20435 0 7V17C0 17.7956 0.316071 18.5587 0.87868 19.1213C1.44129 19.6839 2.20435 20 3 20H11C11.7956 20 12.5587 19.6839 13.1213 19.1213C13.6839 18.5587 14 17.7956 14 17V16H15C15.7956 16 16.5587 15.6839 17.1213 15.1213C17.6839 14.5587 18 13.7956 18 13V7C18 7 18 7 18 6.94ZM12 3.41L14.59 6H13C12.7348 6 12.4804 5.89464 12.2929 5.70711C12.1054 5.51957 12 5.26522 12 5V3.41ZM12 17C12 17.2652 11.8946 17.5196 11.7071 17.7071C11.5196 17.8946 11.2652 18 11 18H3C2.73478 18 2.48043 17.8946 2.29289 17.7071C2.10536 17.5196 2 17.2652 2 17V7C2 6.73478 2.10536 6.48043 2.29289 6.29289C2.48043 6.10536 2.73478 6 3 6H4V13C4 13.7956 4.31607 14.5587 4.87868 15.1213C5.44129 15.6839 6.20435 16 7 16H12V17ZM16 13C16 13.2652 15.8946 13.5196 15.7071 13.7071C15.5196 13.8946 15.2652 14 15 14H7C6.73478 14 6.48043 13.8946 6.29289 13.7071C6.10536 13.5196 6 13.2652 6 13V3C6 2.73478 6.10536 2.48043 6.29289 2.29289C6.48043 2.10536 6.73478 2 7 2H10V5C10 5.79565 10.3161 6.55871 10.8787 7.12132C11.4413 7.68393 12.2044 8 13 8H16V13Z" fill="currentColor"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="flex flex-wrap items-center justify-between">
      <a class="inline-flex items-center text-sm font-semibold text-blue-500 hover:text-blue-600" href="#">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M21 8.94C20.9896 8.84813 20.9695 8.75763 20.94 8.67V8.58C20.8919 8.47718 20.8278 8.38267 20.75 8.3L14.75 2.3C14.6673 2.22222 14.5728 2.15808 14.47 2.11C14.4402 2.10576 14.4099 2.10576 14.38 2.11C14.2784 2.05174 14.1662 2.01434 14.05 2H10C9.20435 2 8.44129 2.31607 7.87868 2.87868C7.31607 3.44129 7 4.20435 7 5V6H6C5.20435 6 4.44129 6.31607 3.87868 6.87868C3.31607 7.44129 3 8.20435 3 9V19C3 19.7956 3.31607 20.5587 3.87868 21.1213C4.44129 21.6839 5.20435 22 6 22H14C14.7956 22 15.5587 21.6839 16.1213 21.1213C16.6839 20.5587 17 19.7956 17 19V18H18C18.7956 18 19.5587 17.6839 20.1213 17.1213C20.6839 16.5587 21 15.7956 21 15V9C21 9 21 9 21 8.94ZM15 5.41L17.59 8H16C15.7348 8 15.4804 7.89464 15.2929 7.70711C15.1054 7.51957 15 7.26522 15 7V5.41ZM15 19C15 19.2652 14.8946 19.5196 14.7071 19.7071C14.5196 19.8946 14.2652 20 14 20H6C5.73478 20 5.48043 19.8946 5.29289 19.7071C5.10536 19.5196 5 19.2652 5 19V9C5 8.73478 5.10536 8.48043 5.29289 8.29289C5.48043 8.10536 5.73478 8 6 8H7V15C7 15.7956 7.31607 16.5587 7.87868 17.1213C8.44129 17.6839 9.20435 18 10 18H15V19ZM19 15C19 15.2652 18.8946 15.5196 18.7071 15.7071C18.5196 15.8946 18.2652 16 18 16H10C9.73478 16 9.48043 15.8946 9.29289 15.7071C9.10536 15.5196 9 15.2652 9 15V5C9 4.73478 9.10536 4.48043 9.29289 4.29289C9.48043 4.10536 9.73478 4 10 4H13V7C13 7.79565 13.3161 8.55871 13.8787 9.12132C14.4413 9.68393 15.2044 10 16 10H19V15Z" fill="currentColor"></path>
        </svg>
        <span class="ml-2">Copy link</span>
      </a>
      <div class="w-full sm:w-auto mt-6 sm:mt-0 -mb-2">
        <a x-on:click.prevent="modal = false" class="inline-block w-full sm:w-auto py-3 px-5 mb-2 mr-6 text-center font-semibold leading-6 text-gray-200 bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Close</a><a class="inline-block w-full sm:w-auto py-3 px-5 mb-2 text-center font-semibold leading-6 text-blue-50 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Share file</a>
      </div>
    </div>
  </div>
</div>