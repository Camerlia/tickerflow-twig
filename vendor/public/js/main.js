// TicketFlow - Main JavaScript File
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Initialize all interactive components
    initMobileMenu();
    initToastSystem();
    initTicketForm();
    initFormValidations();
}

// Mobile Menu Toggle
function initMobileMenu() {
    const mobileMenuButtons = document.querySelectorAll('[data-mobile-menu-toggle]');
    
    mobileMenuButtons.forEach(button => {
        button.addEventListener('click', function() {
            const menuId = this.getAttribute('data-mobile-menu-target');
            const menu = document.getElementById(menuId);
            if (menu) {
                menu.classList.toggle('hidden');
            }
        });
    });
}

// Toast Notification System
function initToastSystem() {
    // Auto-remove toasts after delay
    const autoToasts = document.querySelectorAll('[data-toast-auto-remove]');
    autoToasts.forEach(toast => {
        const delay = toast.getAttribute('data-toast-delay') || 5000;
        setTimeout(() => {
            toast.remove();
        }, parseInt(delay));
    });
}

function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `flex items-center gap-2 px-4 py-3 rounded-lg shadow-lg animate-slide-in ${
        type === 'error' ? 'bg-red-500' : 'bg-yellow-400'
    } text-black mb-2`;
    
    toast.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="${type === 'error' ? 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"' : 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'}"/>
        </svg>
        <span class="font-medium">${message}</span>
        <button onclick="this.parentElement.remove()" class="ml-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 5000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'fixed top-4 right-4 z-50';
    document.body.appendChild(container);
    return container;
}

// Ticket Form Management
function initTicketForm() {
    const ticketForm = document.getElementById('ticketForm');
    if (!ticketForm) return;

    // Form validation
    ticketForm.addEventListener('submit', function(e) {
        const title = document.getElementById('ticketTitle').value.trim();
        const status = document.getElementById('ticketStatus').value;
        
        if (!title) {
            e.preventDefault();
            showToast('Title is required', 'error');
            document.getElementById('ticketTitle').focus();
            return;
        }
        
        if (!['open', 'in_progress', 'closed'].includes(status)) {
            e.preventDefault();
            showToast('Please select a valid status', 'error');
            return;
        }
    });
}

function toggleTicketForm() {
    const form = document.getElementById('ticketForm');
    if (!form) return;
    
    form.classList.toggle('hidden');
    
    if (!form.classList.contains('hidden')) {
        // Scroll to form
        form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        // Reset form if it's not in edit mode
        if (!document.getElementById('ticketId').value) {
            resetTicketForm();
        }
    }
}

function resetTicketForm() {
    document.getElementById('formTitle').textContent = 'Create New Ticket';
    document.getElementById('formAction').value = 'create';
    document.getElementById('ticketId').value = '';
    document.getElementById('ticketTitle').value = '';
    document.getElementById('ticketDescription').value = '';
    document.getElementById('ticketStatus').value = 'open';
    document.getElementById('submitText').textContent = 'Create';
}

function editTicket(ticketData) {
    const form = document.getElementById('ticketForm');
    if (!form) return;
    
    form.classList.remove('hidden');
    
    document.getElementById('formTitle').textContent = 'Edit Ticket';
    document.getElementById('formAction').value = 'update';
    document.getElementById('ticketId').value = ticketData.id;
    document.getElementById('ticketTitle').value = ticketData.title;
    document.getElementById('ticketDescription').value = ticketData.description || '';
    document.getElementById('ticketStatus').value = ticketData.status;
    document.getElementById('submitText').textContent = 'Update';
    
    // Scroll to form
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Form Validations
function initFormValidations() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('border-red-500');
                    
                    // Add error message if not exists
                    if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('error-message')) {
                        const errorMsg = document.createElement('p');
                        errorMsg.className = 'error-message text-red-500 text-sm mt-1';
                        errorMsg.textContent = 'This field is required';
                        input.parentNode.appendChild(errorMsg);
                    }
                } else {
                    input.classList.remove('border-red-500');
                    const errorMsg = input.parentNode.querySelector('.error-message');
                    if (errorMsg) {
                        errorMsg.remove();
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showToast('Please fill in all required fields', 'error');
            }
        });
    });
}

// Confirmation Dialogs
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Status Color Helper
function getStatusColor(status) {
    switch(status) {
        case 'open': return 'bg-green-500';
        case 'in_progress': return 'bg-yellow-400 text-black';
        case 'closed': return 'bg-gray-500';
        default: return 'bg-gray-500';
    }
}

// Export functions for global access (if needed in templates)
window.showToast = showToast;
window.toggleTicketForm = toggleTicketForm;
window.editTicket = editTicket;
window.resetTicketForm = resetTicketForm;
window.confirmAction = confirmAction;
window.getStatusColor = getStatusColor;