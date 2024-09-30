<div id="{{ $modalId }}" class="fixed m-1 inset-0 flex items-center justify-end z-50 hidden" aria-hidden="true">
    <!-- Backdrop with no animation (constant opacity) -->
    <div class="fixed inset-0 bg-black opacity-50" onclick="closeModal('{{ $modalId }}')"></div>

    <!-- Modal content with transition applied for slide-in effect -->
    <div class="bg-white bg-opacity-30 backdrop-blur-lg rounded-l-lg shadow-lg w-1/2 h-full p-6 transform translate-x-full transition-transform duration-300 ease-in-out">
        <h2 class="text-xl font-bold mb-4 text-white">{{ $title }}</h2>
        <div id="modal-body-{{ $modalId }}">
            <!-- Dynamic content goes here -->
        </div>
        <!-- Animated Cross in the Top Right Corner -->
        <button onclick="closeModal('{{ $modalId }}')" class="absolute top-4 right-4 flex items-center justify-center w-8 h-8 rounded-full bg-gray-700 hover:bg-red-800 transition duration-150 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white transform transition-transform duration-200 ease-in-out hover:scale-125" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>

<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        const modalContent = modal.querySelector('.transform');

        modal.classList.remove('hidden'); // Make modal visible

        setTimeout(() => {
            modalContent.classList.remove('translate-x-full'); // Slide in the modal
        }, 10); // Ensure the transition applies after making it visible

        modal.setAttribute('aria-hidden', 'false'); // Update accessibility
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        const modalContent = modal.querySelector('.transform');

        modalContent.classList.add('translate-x-full'); // Slide out the modal

        setTimeout(() => {
            modal.classList.add('hidden'); // Hide modal after the transition completes
            modal.setAttribute('aria-hidden', 'true');
        }, 300); // Match the duration of the transition (300ms)
    }

    // Close modal on Escape key
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal('{{ $modalId }}');
        }
    });
</script>
