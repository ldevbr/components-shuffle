<section class="py-8 bg-blueGray-50" x-data="{ tab: '', showContent: false }" x-init="tab = $refs.tab1.textContent">
  <div class="container px-4 mx-auto">
    <div class="p-7 pt-12 pb-12 2xl:h-full bg-white rounded-5xl">
      <div class="flex flex-wrap px-9 mb-8">
        <div class="w-full md:w-1/2 mb-6 md:mb-0">
          <h2 class="mb-3 text-3xl font-heading font-medium">Recent Transactions</h2>
          <p class="text-darkBlueGray-400 font-heading font-normal">List of recent contracts and freelancers.</p>
        </div>
        <div class="w-full md:w-1/2 max-w-max md:ml-auto"><a class="block py-4 px-7 w-full leading-3 text-white font-semibold tracking-tighter font-heading text-center bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 rounded-xl" href="#">Export file</a></div>
      </div>
      <div class="px-9 mb-4">
        <div class="border-b border-gray-100">
          <a x-ref="tab1" class="inline-block py-4 pr-16 mr-9 font-heading font-medium border-b-2 border-blue-500 text-blue-500 hover:text-blue-600" :class="{'border-b-2 border-blue-500 text-blue-500 hover:text-blue-600': $refs.tab1.textContent == tab, 'text-gray-300 hover:text-gray-400': $refs.tab1.textContent != tab}" x-on:click.prevent="tab = $refs.tab1.textContent" href="#">Progress</a>
          <a x-ref="tab2" class="inline-block py-4 pr-16 mr-9 font-heading font-medium text-gray-300 hover:text-gray-400" :class="{'border-b-2 border-blue-500 text-blue-500 hover:text-blue-600': $refs.tab2.textContent == tab, 'text-gray-300 hover:text-gray-400': $refs.tab2.textContent != tab}" x-on:click.prevent="tab = $refs.tab2.textContent" href="#">Completed</a>
          <a x-ref="tab3" class="inline-block py-4 pr-16 mr-9 font-heading font-medium text-gray-300 hover:text-gray-400" :class="{'border-b-2 border-blue-500 text-blue-500 hover:text-blue-600': $refs.tab3.textContent == tab, 'text-gray-300 hover:text-gray-400': $refs.tab3.textContent != tab}" x-on:click.prevent="tab = $refs.tab3.textContent" href="#">Invoices</a>
        </div>
      </div>
      <div class="overflow-x-auto">
        <div class="inline-block min-w-full overflow-hidden">
          <table class="table-auto w-full mb-8">
            <thead>
              <tr>
                <th class="flex items-center pl-9 h-24 bg-white text-left">
                  <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                  <span class="text-sm text-body text-opacity-40 font-heading font-semibold uppercase">User id</span>
                </th>
                <th class="p-5 h-24 text-left bg-white">
                  <span class="text-sm text-body text-opacity-40 font-heading font-semibold uppercase">Project name</span>
                </th>
                <th class="p-5 h-24 bg-white text-left">
                  <span class="text-sm text-body text-opacity-40 font-heading font-semibold uppercase">Progress</span>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-blueGray-50 min-w-max border-l border-t border-b border-gray-100 rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av1.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Reta Havertz</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">reta@shuffle.dev</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-blueGray-50 border-t border-b border-gray-100">
                    <span class="font-heading font-medium">Example of project</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web development</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center w-full p-5 pr-12 h-20 min-w-max bg-blueGray-50 border-t border-b border-r border-gray-100 rounded-br-5xl rounded-tr-5xl">
                    <div class="flex-1 pr-20">
                      <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                        <div class="absolute top-0 left-0 w-1/2 h-full bg-blue-500 rounded-sm"></div>
                      </div>
                      <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">48%</span>
                    </div>
                    <a class="inline-block" href="#">
                      <svg width="13" height="3" viewBox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="#326BFF"></circle></svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-white min-w-max rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av2.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Ainsley Stones</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">ainsley@shuffle.dev</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-white">
                    <span class="font-heading font-medium">Example of project two</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center w-full p-5 pr-12 h-20 min-w-max bg-white rounded-br-5xl rounded-tr-5xl">
                    <div class="flex-1 pr-20">
                      <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                        <div class="absolute top-0 left-0 w-1/3 h-full bg-orange-500 rounded-sm"></div>
                      </div>
                      <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">33%</span>
                    </div>
                    <a class="inline-block" href="#">
                      <svg width="13" height="3" viewBox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="#326BFF"></circle></svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-blueGray-50 min-w-max border-l border-t border-b border-gray-100 rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av3.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Faustina H. Fawn</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">fhf@shuffle.dev</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-blueGray-50 border-t border-b border-gray-100">
                    <span class="font-heading font-medium">Example of project</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">UX design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center w-full p-5 pr-12 h-20 min-w-max bg-blueGray-50 border-t border-b border-r border-gray-100 rounded-br-5xl rounded-tr-5xl">
                    <div class="flex-1 pr-20">
                      <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                        <div class="absolute top-0 left-0 w-1/12 h-full bg-orange-500 rounded-sm"></div>
                      </div>
                      <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">9%</span>
                    </div>
                    <a class="inline-block" href="#">
                      <svg width="13" height="3" viewBox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="#326BFF"></circle></svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-white min-w-max rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av1.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Kara Saamers</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">kar@shuffle.dev</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-white">
                    <span class="font-heading font-medium">Example of project</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web development</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center w-full p-5 pr-12 h-20 min-w-max bg-white rounded-br-5xl rounded-tr-5xl">
                    <div class="flex-1 pr-20">
                      <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                        <div class="absolute top-0 left-0 w-1/12 h-full bg-orange-500 rounded-sm"></div>
                      </div>
                      <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">6%</span>
                    </div>
                    <a class="inline-block" href="#">
                      <svg width="13" height="3" viewBox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="#326BFF"></circle></svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-blueGray-50 min-w-max border-l border-t border-b border-gray-100 rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av2.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Teresa Olivia Mader</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">ainsley@shuffle.dev</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-blueGray-50 border-t border-b border-gray-100">
                    <span class="font-heading font-medium">Example of project five</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center w-full p-5 pr-12 h-20 min-w-max bg-blueGray-50 border-t border-b border-r border-gray-100 rounded-br-5xl rounded-tr-5xl">
                    <div class="flex-1 pr-20">
                      <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                        <div class="absolute top-0 left-0 w-11/12 h-full bg-green-500 rounded-sm"></div>
                      </div>
                      <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">92%</span>
                    </div>
                    <a class="inline-block" href="#">
                      <svg width="13" height="3" viewBox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="#326BFF"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="#326BFF"></circle></svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{'hidden': !showContent }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-white min-w-max rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av1.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Emily Nguyen</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">emily@stellarstudios.com</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-white">
                    <span class="font-heading font-medium">Example of project six</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 pr-12 h-20 text-left min-w-max bg-white rounded-br-5xl rounded-tr-5xl">
                    <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                      <div class="absolute top-0 left-0 w-1/12 h-full bg-orange-500 rounded-sm"></div>
                    </div>
                    <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">6%</span>
                  </div>
                </td>
              </tr>
              <tr :class="{'hidden': !showContent }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-blueGray-50 min-w-max border-l border-t border-b border-gray-100 rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av2.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Carlos Martinez</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">carlos@zenithdesigns.co</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-blueGray-50 border-t border-b border-gray-100">
                    <span class="font-heading font-medium">Example of project</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web development</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 pr-12 h-20 text-left min-w-max bg-blueGray-50 border-t border-b border-r border-gray-100 rounded-br-5xl rounded-tr-5xl">
                    <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                      <div class="absolute top-0 left-0 w-9/12 h-full bg-green-500 rounded-sm"></div>
                    </div>
                    <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">92%</span>
                  </div>
                </td>
              </tr>
              <tr :class="{'hidden': !showContent }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center pl-9 p-5 h-20 bg-white min-w-max rounded-tl-5xl rounded-bl-5xl">
                    <input class="appearance-none w-6 h-6 mr-9 bg-white border-2 border-darkbluegray-50 rounded-md" type="checkbox">
                    <div class="flex items-center justify-start">
                      <img class="mr-5" src="uinel-assets/images/dashboard-tables/av1.png" alt="">
                      <div>
                        <div class="font-heading font-medium">Sophie Johnson</div>
                        <div class="text-sm text-darkBlueGray-400 font-heading">sophie@sparklecreatives.net</div>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 h-20 text-center min-w-max bg-white">
                    <span class="font-heading font-medium">Example of project seven</span>
                    <span class="text-sm text-darkBlueGray-400 font-heading">Web design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex flex-col items-start justify-center p-5 pr-12 h-20 text-left min-w-max bg-white rounded-br-5xl rounded-tr-5xl">
                    <div class="relative w-full h-1 bg-indigo-100 rounded-sm">
                      <div class="absolute top-0 left-0 w-1/12 h-full bg-orange-500 rounded-sm"></div>
                    </div>
                    <span class="block mt-2 text-sm text-darkBlueGray-400 font-heading">6%</span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="mx-auto max-w-max"><a x-on:click.prevent="showContent = true" x-show="!showContent" class="block py-4 px-7 w-full leading-3 text-white font-semibold tracking-tighter font-heading text-center bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 rounded-xl" href="#">Show more</a></div>
    </div>
  </div>
</section>