/**
 * Toast Notification System
 * Provides feedback for user actions like add to cart, wishlist, etc.
 */
class ToastNotification {
    constructor() {
        this.toastContainer = null;
        this.initializeContainer();
    }

    initializeContainer() {
        // Create toast container if it doesn't exist
        if (!document.getElementById('toast-container')) {
            this.toastContainer = document.createElement('div');
            this.toastContainer.id = 'toast-container';
            this.toastContainer.className = 'toast-container position-fixed';
            document.body.appendChild(this.toastContainer);
            this.addStyles();
        } else {
            this.toastContainer = document.getElementById('toast-container');
        }
    }

    addStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .toast-container {
                top: 20px;
                right: 20px;
                z-index: 1100;
                max-width: 350px;
            }
            
            .toast {
                background: rgba(255, 255, 255, 0.95);
                border: none;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                overflow: hidden;
                margin-bottom: 15px;
                transition: all 0.3s ease;
                opacity: 0;
                transform: translateX(100%);
            }
            
            .toast.show {
                opacity: 1;
                transform: translateX(0);
            }
            
            .toast-header {
                border: none;
                padding: 12px 16px;
                font-weight: 600;
                color: white;
            }
            
            .toast-body {
                padding: 16px;
                color: #333;
            }
            
            .toast-success .toast-header {
                background-color: #28a745;
            }
            
            .toast-error .toast-header {
                background-color: #dc3545;
            }
            
            .toast-info .toast-header {
                background-color: #17a2b8;
            }
            
            .toast-warning .toast-header {
                background-color: #ffc107;
                color: #212529;
            }
            
            .btn-close {
                filter: brightness(0) invert(1);
                opacity: 0.8;
            }
            
            .btn-close:hover {
                opacity: 1;
            }
        `;
        document.head.appendChild(style);
    }

    show(options) {
        const { title, message, type = 'info', duration = 5000 } = options;
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast show ${type ? `toast-${type}` : ''}`;
        toast.role = 'alert';
        toast.ariaLive = 'assertive';
        toast.ariaAtomic = 'true';
        
        // Create toast header
        const toastHeader = document.createElement('div');
        toastHeader.className = 'toast-header';
        
        const toastTitle = document.createElement('strong');
        toastTitle.className = 'me-auto';
        toastTitle.textContent = title;
        
        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'btn-close';
        closeButton.setAttribute('data-bs-dismiss', 'toast');
        closeButton.ariaLabel = 'Fermer';
        
        // Create toast body
        const toastBody = document.createElement('div');
        toastBody.className = 'toast-body';
        toastBody.textContent = message;
        
        // Assemble toast
        toastHeader.appendChild(toastTitle);
        toastHeader.appendChild(closeButton);
        
        toast.appendChild(toastHeader);
        toast.appendChild(toastBody);
        
        // Add to container
        this.toastContainer.appendChild(toast);
        
        // Trigger reflow
        void toast.offsetWidth;
        
        // Auto dismiss
        const dismiss = () => {
            toast.classList.remove('show');
            setTimeout(() => {
                if (toast.parentNode === this.toastContainer) {
                    this.toastContainer.removeChild(toast);
                }
            }, 300);
        };
        
        // Close button event
        closeButton.addEventListener('click', dismiss);
        
        // Auto dismiss after duration
        if (duration > 0) {
            setTimeout(dismiss, duration);
        }
        
        return {
            dismiss,
            element: toast
        };
    }
}

// Initialize toast notification system
const Toast = new ToastNotification();

// Helper functions for common notifications
const ToastService = {
    success: (message, title = 'Succès', duration = 5000) => {
        return Toast.show({
            title,
            message,
            type: 'success',
            duration
        });
    },
    
    error: (message, title = 'Erreur', duration = 5000) => {
        return Toast.show({
            title,
            message,
            type: 'error',
            duration
        });
    },
    
    info: (message, title = 'Information', duration = 5000) => {
        return Toast.show({
            title,
            message,
            type: 'info',
            duration
        });
    },
    
    warning: (message, title = 'Avertissement', duration = 5000) => {
        return Toast.show({
            title,
            message,
            type: 'warning',
            duration
        });
    }
};

export default ToastService;
