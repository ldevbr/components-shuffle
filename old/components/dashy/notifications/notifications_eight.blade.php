<section class="fixed inset-0 z-50 p-7 flex items-end bg-neutral-500 bg-opacity-80" x-data="{ open: true }" :class="{'hidden': !open}">
  <div class="relative p-3 max-w-sm ml-auto w-full overflow-hidden bg-white rounded-xl shadow-6xl">
    <div class="flex flex-wrap justify-between items-center -m-2">
      <div class="flex-1 p-2">
        <div class="flex flex-wrap -m-1">
          <div class="w-auto p-1">
            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M14.2803 12.447C14.5732 12.1541 14.5732 11.6792 14.2803 11.3863C13.9874 11.0934 13.5126 11.0934 13.2197 11.3863L14.2803 12.447ZM11 14.6667L10.4697 15.197C10.7626 15.4899 11.2374 15.4899 11.5303 15.197L11 14.6667ZM8.78033 11.3863C8.48744 11.0934 8.01256 11.0934 7.71967 11.3863C7.42678 11.6792 7.42678 12.1541 7.71967 12.447L8.78033 11.3863ZM11.75 7.33333C11.75 6.91912 11.4142 6.58333 11 6.58333C10.5858 6.58333 10.25 6.91912 10.25 7.33333H11.75ZM13.2197 11.3863L10.4697 14.1363L11.5303 15.197L14.2803 12.447L13.2197 11.3863ZM11.5303 14.1363L8.78033 11.3863L7.71967 12.447L10.4697 15.197L11.5303 14.1363ZM11.75 14.6667L11.75 7.33333H10.25L10.25 14.6667H11.75ZM11 18.5C6.85786 18.5 3.5 15.1421 3.5 11H2C2 15.9706 6.02944 20 11 20V18.5ZM3.5 11C3.5 6.85786 6.85786 3.5 11 3.5V2C6.02944 2 2 6.02944 2 11H3.5ZM11 3.5C15.1421 3.5 18.5 6.85786 18.5 11H20C20 6.02944 15.9706 2 11 2V3.5ZM18.5 11C18.5 15.1421 15.1421 18.5 11 18.5V20C15.9706 20 20 15.9706 20 11H18.5Z" fill="#7F8995"></path>
            </svg>
          </div>
          <div class="flex-1 p-1">
            <h3 class="font-heading text-sm">Download is preparing...</h3>
          </div>
        </div>
      </div>
      <div class="w-auto p-2">
        <button x-on:click="open = false" class="text-neutral-300 hover:text-neutral-400">
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.5 13.5L13.5 4.5M4.5 4.5L13.5 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="absolute -bottom-px left-0 h-1 w-3/4 bg-gradient-purple-left"></div>
  </div>
</section>