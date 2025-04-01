<section class="py-20 overflow-x-hidden" x-data="{ showContent: false }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-8">
      <div class="w-full lg:w-1/2 px-8 mb-12 lg:mb-0">
        <h2 class="pb-10 text-5xl font-bold font-heading">General question</h2>
        <div class="mb-20 py-px w-64 bg-blue-300"></div>
        <ul>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Sed eget accumsan ipsum &amp; praesent dignissim?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Curabitur ante dui, viverra quis blandit?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Sed eget accumsan ipsum &amp; praesent dignissim?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Sed eget accumsan ipsum &amp; praesent dignissim?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }" :class="{'hidden': !showContent}" class="hidden">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Praesent dignissim sed eget accumsan ipsum &amp; ?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="w-full lg:w-1/2 px-8">
        <h2 class="pb-10 text-5xl font-bold font-heading">Orders &amp; returns</h2>
        <div class="mb-20 py-px w-64 bg-blue-300"></div>
        <ul>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Sed eget accumsan ipsum &amp; praesent dignissim?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Curabitur ante dui, viverra quis blandit?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Sed eget accumsan ipsum &amp; praesent dignissim?</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Praesent accumsan, nisl molestie luctus faucibus, ipsum ex fermentum.</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">After curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est. Suspendisse lorem sit amet vehicula.</p>
              </div>
            </div>
          </li>
          <li x-data="{ accordion: false }" :class="{'hidden': !showContent}" class="hidden">
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading">Accumsan, ipsum ex fermentum nisl molestie luctus faucibus.</h3>
                <a x-on:click.prevent="accordion = !accordion" class="p-4 inline-block border rounded-md hover:border-gray-500" href="#">
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg width="12" height="12" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="#161616"></rect></svg>
                    </div>
                    <div :class="{ 'hidden': accordion }">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
                    </div>
                </a>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-gray-500 pt-10 pr-20">Suspendisse lorem sit amet vehicula. Curabitur non tortor quis mauris vestibulum imperdiet pellentesque et est.</p>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
    <div class="mt-20 text-center"><a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" class="inline-block bg-blue-300 hover:bg-blue-400 text-white font-bold font-heading py-5 px-8 rounded-md uppercase" href="#">More</a></div>
  </div>
</section>