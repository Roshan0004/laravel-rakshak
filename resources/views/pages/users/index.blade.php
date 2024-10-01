@extends('layouts.app')

@section('content')
    <div class="glass h-full shadow-md p-4 m-1 rounded-lg">
        <!-- Limit Selector -->
        <div class="mb-4">
            <label for="limit" class="text-white">Show:</label>
            <select id="limit" class="ml-2 px-3 py-2 bg-gray-800 text-white border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                <option value="20">20</option>
                <option value="40">40</option>
                <option value="60">60</option>
                <option value="100">100</option>
            </select>
        </div>

        <!-- Table for list of users -->
        <table class="w-full table-auto border-separate border-spacing-y-0.5">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-white">ID</th>
                    <th class="px-4 py-2 text-white">Name</th>
                    <th class="px-4 py-2 text-white">Email</th>
                    <th class="px-4 py-2 text-white">Actions</th>
                </tr>
            </thead>
            <tbody id="user-list" class="text-center">
                <!-- Users will be dynamically populated here -->
            </tbody>
        </table>
        <!-- Loading State -->
        <div id="loading" class="text-center text-white mt-4">
            Loading users...
        </div>
        <!-- Empty State -->
        <div id="no-users" class="text-center text-white mt-4 hidden">
            No users found.
        </div>
        <!-- Error State -->
        <div id="error" class="text-center text-red-500 mt-4 hidden">
            Unable to fetch users. Please try again later.
        </div>

        <!-- Pagination -->
        <div class="text-right">
            <div id="pagination" class="glass p-4 mt-4 text-right inline-flex justify-end items-center">
                <span id="prev" class="text-blue-500 cursor-pointer mr-2">&laquo; Previous</span>
                <span id="page-info" class="text-white mx-2"></span>
                <span id="next" class="text-blue-500 cursor-pointer ml-2">Next &raquo;</span>
            </div>
        </div>
    </div>

     <!-- Modal Component -->
    @include('components.modal', ['modalId' => 'userModal', 'title' => 'User Details'])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Elements
            let userList = document.getElementById('user-list');
            let loading = document.getElementById('loading');
            let noUsers = document.getElementById('no-users');
            let errorDiv = document.getElementById('error');
            let pagination = document.getElementById('pagination');
            let pageInfo = document.getElementById('page-info');
            let prevBtn = document.getElementById('prev');
            let nextBtn = document.getElementById('next');
            let limitSelect = document.getElementById('limit');

            let currentPage = 1; // To keep track of the current page
            let prevLink = null;  // Store previous page link
            let nextLink = null;  // Store next page link
            let currentLimit = 20; // Default limit

            function fetchUsers(url) {
                loading.classList.remove('hidden'); // Show loading state
                fetch(url)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json(); // Convert response to JSON
                    })
                    .then(data => {
                        loading.classList.add('hidden'); // Hide loading state

                        // Access the 'data' array inside the response object
                        if (!Array.isArray(data.data)) {
                            throw new Error('API response does not contain a valid users array');
                        }

                        // Check if there are any users
                        if (data.data.length === 0) {
                            noUsers.classList.remove('hidden'); // Show empty state
                            pagination.classList.add('hidden'); // Hide pagination
                            return;
                        }

                        // Populate table with users (zebra pattern and tile-like rows)
                        userList.innerHTML = ''; // Clear previous users
                        data.data.forEach((user, index) => {
                            let rowClass = index % 2 === 0 
                                ? 'bg-white bg-opacity-10 hover:bg-opacity-20 transition duration-150 ease' // Light background for even rows
                                : 'bg-white bg-opacity-5 hover:bg-opacity-15'; // Darker background for odd rows
                            
                            let row = `
                                <tr class="${rowClass} my-4 shadow-lg">
                                    <td class="rounded-l-lg px-4 py-2 text-white">${user.id}</td>
                                    <td class="px-4 py-2 text-white">${user.name}</td>
                                    <td class="px-4 py-2 text-white">${user.email}</td>
                                    <td class="rounded-r-lg px-4 py-2">
                                        <a href="javascript:void(0);" onclick="viewUserDetails(${user.id})" class="relative text-pink-200 font-bold transition duration-150 ease-in-out group">
                                            View
                                            <span class="absolute left-0 bottom-0 h-0.5 w-full bg-pink-300 transition-all duration-200 ease-in-out transform scale-x-0 group-hover:scale-x-100"></span>
                                        </a>
                                    </td>
                                </tr>`;
                            userList.innerHTML += row;
                        });

                        // Update pagination info
                        currentPage = data.meta.current_page;
                        prevLink = data.links.prev;  // Get previous link
                        nextLink = data.links.next;  // Get next link

                        pageInfo.textContent = `Page ${currentPage} of ${data.meta.last_page}`;
                        pagination.classList.remove('hidden'); // Show pagination

                        // Show/Hide pagination buttons
                        prevBtn.classList.toggle('hidden', !prevLink); // Hide if no previous link
                        nextBtn.classList.toggle('hidden', !nextLink); // Hide if no next link
                    })
                    .catch(error => {
                        loading.classList.add('hidden'); // Hide loading state
                        errorDiv.classList.remove('hidden'); // Show error state
                        console.error('There was an error fetching the users:', error);
                    });
            }

            // Function to view user details in the modal
            window.viewUserDetails = function(userId) {
                fetch(`/api/v1/users/${userId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json(); // Convert response to JSON
                    })
                    .then(data => {
                        const modalBody = document.getElementById('modal-body-userModal');

                        const rolesArray = data.data.roles?.map(role => role.name) ?? [];
                        let rolesString;

                        if (rolesArray.length === 0) {
                            rolesString = '-';
                        } else if (rolesArray.length === 1) {
                            rolesString = rolesArray[0];
                        } else {
                            rolesString = rolesArray.slice(0, -1).join(', ') + ' and ' + rolesArray[rolesArray.length - 1];
                        }

                        modalBody.innerHTML = `
                            <div class="flex items-center space-x-4 p-4">
                                <div class="mx-4 w-16 h-16 rounded-full overflow-hidden">
                                    <img src="${data.data.profilePhoto || 'assets/images/default-profile.png'}" alt="Profile Photo" class="w-full h-full object-cover">
                                </div>
                                <div class="text-white">
                                    <p class="text-gray-300"><strong>Name:</strong> ${data.data.name ?? '-'}</p>
                                    <p class="text-gray-300"><strong>Email:</strong> ${data.data.email ?? '-' }</p>
                                    <p class="text-gray-300"><strong>Mobile No.:</strong> ${data.data.mobile ?? '-'}</p>
                                    <p class="text-gray-300"><strong>Designation:</strong> ${data.data.designation?.name ?? '-'}</p>
                                    <p class="text-gray-300"><strong>Role:</strong> ${rolesString}</p>
                                </div>
                            </div>
                        `;
                        openModal('userModal'); // Open the modal
                    })
                    .catch(error => {
                        console.error('Error fetching user details:', error);
                    });
            };

            // Event Listeners for Pagination
            prevBtn.addEventListener('click', () => {
                if (prevLink) {
                    fetchUsers(prevLink + `&limit=${currentLimit}`); // Fetch users from previous page with current limit
                }
            });

            nextBtn.addEventListener('click', () => {
                if (nextLink) {
                    fetchUsers(nextLink + `&limit=${currentLimit}`); // Fetch users from next page with current limit
                }
            });

            // Event Listener for Limit Selector
            limitSelect.addEventListener('change', function() {
                currentLimit = this.value; // Update current limit
                fetchUsers(`/api/v1/users?limit=${currentLimit}`); // Fetch users with the selected limit
                currentPage = 1; // Reset to the first page
            });

            // Initial fetch of users
            fetchUsers(`/api/v1/users?limit=${currentLimit}`); // Adjust the limit as necessary
        });
    </script>
@endsection
