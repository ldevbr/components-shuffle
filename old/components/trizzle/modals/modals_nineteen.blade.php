<div x-data="{ activeSlide: 1, slideCount: 12 } " class="z-50 fixed top-0 left-0 right-0 bottom-0 flex items-center w-full h-full p-4 bg-gray-800 bg-opacity-80 overflow-y-auto">
  <div class="max-w-md w-full mx-auto pt-6 px-6 pb-8 bg-gray-500 rounded-xl">
    <div class="mb-6">
      <div class="flex mb-6 items-center justify-between">
        <button class="inline-flex items-center justify-center w-10 h-10 text-gray-400 hover:text-gray-300">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.5 11L1.5 6L6.5 1" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <div class="overflow-hidden">
          <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Jun 2024</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Feb 2024</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Mar 2024</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Apr 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">May 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">June 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">July 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Aug 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Sep 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Oct 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Nov 2022</span>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
              <span class="visibility-item block text-center font-semibold text-gray-200">Dec 2022</span>
            </div>
          </div>
        </div>
        <button x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="inline-flex items-center justify-center w-10 h-10 text-gray-400 hover:text-gray-300">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.5 11L6.5 6L1.5 1" stroke="currentColor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
      <div class="grid grid-cols-7 gap-6 justify-items-center mb-5">
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">Mo</span>
        </div>
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">Tu</span>
        </div>
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">We</span>
        </div>
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">Th</span>
        </div>
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">Fr</span>
        </div>
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">Sat</span>
        </div>
        <div class="flex items-center justify-center w-10 h-10">
          <span class="text-sm font-semibold text-gray-300">Su</span>
        </div>
      </div>
      <div class="grid grid-cols-7 gap-x-6 gap-y-1 justify-items-center">
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="29-06-22">29</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="30-06-22">30</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium bg-gray-600 rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="01-07-22">1</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="02-07-22">2</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="03-07-22">3</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="04-07-22">4</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="05-07-22">5</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="06-07-22">6</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="07-07-22">7</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="08-07-22">8</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="09-07-22">9</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="10-07-22">10</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="11-07-22">11</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="12-07-22">12</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="13-07-22">13</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="14-07-22">14</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="15-07-22">15</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-white font-medium bg-blue-500 rounded-full border border-transparent"><time datatime="16-07-22">16</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="17-07-22">17</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="18-07-22">18</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="19-07-22">19</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="20-07-22">20</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="21-07-22">21</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="22-07-22">22</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="23-07-22">23</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="24-07-22">24</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="25-07-22">25</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="26-07-22">26</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="27-07-22">27</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="28-07-22">28</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="29-07-22">29</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="30-07-22">30</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-200 font-medium rounded-full border-2 border-transparent hover:border-blue-500 focus:bg-blue-500"><time datatime="31-07-22">31</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="01-08-22">1</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="02-08-22">2</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="03-08-22">3</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="04-08-22">4</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="05-08-22">5</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="06-08-22">6</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="07-08-22">7</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="08-08-22">8</time></button>
        <button class="flex items-center justify-center w-10 h-10 text-sm text-gray-400 font-medium rounded-full border-2 border-transparent hover:border-blue-500"><time datatime="09-08-22">9</time></button>
      </div>
    </div>
    <div class="flex flex-wrap -mx-3">
      <div class="w-full sm:w-1/2 px-3 mb-2 sm:mb-0"><a class="inline-block w-full py-3 px-5 text-center font-semibold leading-6 text-gray-200 bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Cancel</a></div>
      <div class="w-full sm:w-1/2 px-3"><a class="inline-block w-full py-3 px-5 text-center font-semibold leading-6 text-blue-50 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Apply</a></div>
    </div>
  </div>
</div>