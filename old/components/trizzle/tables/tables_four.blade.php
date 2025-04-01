<section x-data="{ inc: 10, show: 10, min: 10, max: 20 }" class="py-3">
  <div class="container px-4 mx-auto">
    <div class="pt-6 pb-8 bg-gray-500 rounded-xl">
      <div class="px-6">
        <h4 class="text-lg text-gray-100 font-semibold mb-6">Projects</h4>
        <div class="w-full mt-6 pb-6 overflow-x-auto">
          <table class="w-full min-w-max">
            <thead>
              <tr class="text-left">
                <th class="p-0">
                  <div class="py-3 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">PROJECT</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">STAGE</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">AMOUNT</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">CONTACT</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="py-3 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">LAST CONTACT</span>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6 bg-gray-600">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Banner design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">Content design</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="inline-block px-2 py-1 text-xs text-blue-100 font-medium bg-blue-500 rounded-full">KICKOFF</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$16,000</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <img class="w-8 h-8 mr-3 rounded-full object-cover" src="trizzle-assets/images/avatar-men-circle-border.png" alt="">
                      <span class="text-sm font-medium text-gray-100">John Doe</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">June 06, 2022</span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="flex flex-wrap items-center justify-between px-6 pt-8 border-t border-gray-400">
        <div class="w-full sm:w-auto mb-6 sm:mb-0">
          <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-400">
              <span>Showing</span>
              <span x-text="inc > show ? inc - show : 1" class="px-px text-gray-200">1</span>
              <span>to</span>
              <span x-text="inc" class="px-px text-gray-200">10</span>
              <span x-text="'of ' + max + ' results'">of 20 results</span>
            </p>
          </div>
        </div>
        <div class="w-full sm:w-auto mb-6 sm:mb-0">
          <div class="flex flex-wrap items-center -m-1.5">
            <div class="w-auto p-1.5"><a x-on:click.prevent="inc > min ? inc -= show : min" class="inline-flex items-center h-9 py-1 px-4 text-xs text-gray-400 font-semibold bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Previous</a></div>
            <div class="w-auto p-1.5"><a x-on:click.prevent="inc < max ? inc += show : max" class="inline-flex items-center h-9 py-1 px-4 text-xs text-blue-50 font-semibold bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Next</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>