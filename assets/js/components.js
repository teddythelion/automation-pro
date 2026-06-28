/**
 * UI Components JavaScript
 * Handles modals, dropdowns, chatbot demo interface
 */

(function() {
    'use strict';
    
    // ======================
    // MODAL COMPONENT
    // ======================
    
    class Modal {
        constructor(options = {}) {
            this.title = options.title || '';
            this.content = options.content || '';
            this.onClose = options.onClose || null;
            this.modal = null;
        }
        
        open() {
            // Create modal HTML
            const modalHTML = `
                <div class="modal-overlay" id="modal-overlay">
                    <div class="modal-content" role="dialog" aria-modal="true">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-ai-gray-800">
                            <h3 class="text-2xl font-bold text-ai-gray-50">${this.title}</h3>
                            <button class="modal-close p-2 hover:bg-ai-gray-800 rounded-lg transition-colors">
                                <svg class="w-5 h-5 text-ai-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="modal-body">
                            ${this.content}
                        </div>
                    </div>
                </div>
            `;
            
            // Add to DOM
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            this.modal = document.getElementById('modal-overlay');
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
            
            // Close handlers
            const closeBtn = this.modal.querySelector('.modal-close');
            closeBtn.addEventListener('click', () => this.close());
            
            // Close on overlay click
            this.modal.addEventListener('click', (e) => {
                if (e.target === this.modal) {
                    this.close();
                }
            });
            
            // Close on Escape key
            document.addEventListener('keydown', this.escapeHandler);
        }
        
        close() {
            if (this.modal) {
                this.modal.remove();
                document.body.style.overflow = '';
                document.removeEventListener('keydown', this.escapeHandler);
                
                if (this.onClose) {
                    this.onClose();
                }
            }
        }
        
        escapeHandler = (e) => {
            if (e.key === 'Escape') {
                this.close();
            }
        }
    }
    
    // Expose Modal globally
    window.AIModal = Modal;
    
    
    // ======================
    // DROPDOWN COMPONENT
    // ======================
    
    class Dropdown {
        constructor(triggerElement, options = {}) {
            this.trigger = triggerElement;
            this.items = options.items || [];
            this.onSelect = options.onSelect || null;
            this.dropdown = null;
            this.isOpen = false;
            
            this.init();
        }
        
        init() {
            this.trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                this.toggle();
            });
            
            // Close on outside click
            document.addEventListener('click', () => {
                if (this.isOpen) {
                    this.close();
                }
            });
        }
        
        toggle() {
            if (this.isOpen) {
                this.close();
            } else {
                this.open();
            }
        }
        
        open() {
            const rect = this.trigger.getBoundingClientRect();
            
            const dropdownHTML = `
                <div class="dropdown-menu" style="top: ${rect.bottom + window.scrollY + 8}px; left: ${rect.left}px; min-width: ${rect.width}px;">
                    ${this.items.map((item, index) => `
                        <div class="dropdown-item" data-index="${index}">
                            ${item.icon ? `<span class="mr-2">${item.icon}</span>` : ''}
                            ${item.label}
                        </div>
                    `).join('')}
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', dropdownHTML);
            this.dropdown = document.querySelector('.dropdown-menu');
            this.isOpen = true;
            
            // Click handlers
            this.dropdown.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', (e) => {
                    const index = parseInt(e.currentTarget.dataset.index);
                    if (this.onSelect) {
                        this.onSelect(this.items[index], index);
                    }
                    this.close();
                });
            });
        }
        
        close() {
            if (this.dropdown) {
                this.dropdown.remove();
                this.dropdown = null;
                this.isOpen = false;
            }
        }
    }
    
    // Expose Dropdown globally
    window.AIDropdown = Dropdown;
    
    
    // ======================
    // CHATBOT DEMO
    // ======================
    
    const chatInput = document.getElementById('chat-input');
    const sendButton = document.getElementById('send-message');
    const chatMessages = document.getElementById('chat-messages');
    
    if (chatInput && sendButton && chatMessages) {
        // Quick action buttons
        const quickButtons = chatMessages.querySelectorAll('.chat-message-assistant button');
        quickButtons.forEach(button => {
            button.addEventListener('click', function() {
                const question = this.textContent.trim();
                sendDemoMessage(question);
            });
        });
        
        // Send button
        sendButton.addEventListener('click', sendMessage);
        
        // Enter key (Shift+Enter for new line)
        chatInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        function sendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;
            
            sendDemoMessage(message);
            chatInput.value = '';
        }
        
        function sendDemoMessage(message) {
            // Show example messages
            const exampleUser = chatMessages.querySelector('[data-example="user"]');
            const exampleAssistant = chatMessages.querySelector('[data-example="assistant"]');
            
            if (exampleUser && exampleAssistant) {
                // Update user message
                exampleUser.querySelector('p').textContent = message;
                exampleUser.classList.remove('hidden');
                
                // Show assistant response after delay
                setTimeout(() => {
                    exampleAssistant.classList.remove('hidden');
                    
                    // Scroll to bottom
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                    
                    // Show modal with more info
                    setTimeout(() => {
                        showDemoModal();
                    }, 1000);
                }, 500);
                
                // Scroll to user message
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }
        
        function showDemoModal() {
            const modal = new Modal({
                title: '🚀 Ready for the Full Experience?',
                content: `
                    <div class="space-y-4">
                        <p class="text-ai-gray-300 text-lg">
                            This is just a demo of the interface. The real platform includes:
                        </p>
                        <ul class="space-y-3 text-ai-gray-400">
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-ai-blue flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span>Real-time multi-model orchestration across 5-6 specialized AIs</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-ai-blue flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span>Image generation pipeline (CREATE → REFINE → ANIMATE)</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-ai-blue flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span>Workflow automation customized for your business</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-ai-blue flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span>Expert consultation on model selection and implementation</span>
                            </li>
                        </ul>
                        <div class="pt-4 flex space-x-4">
                            <a href="#contact" class="btn-primary flex-1 text-center">
                                Schedule Consultation
                            </a>
                            <button class="btn-secondary flex-1 modal-close-btn">
                                Continue Demo
                            </button>
                        </div>
                    </div>
                `,
                onClose: () => {
                    // Reset demo
                    setTimeout(() => {
                        exampleUser.classList.add('hidden');
                        exampleAssistant.classList.add('hidden');
                    }, 300);
                }
            });
            
            modal.open();
            
            // Close button handler
            const closeBtn = document.querySelector('.modal-close-btn');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => modal.close());
            }
        }
    }
    
    
    // ======================
    // UTILITY: COPY TO CLIPBOARD
    // ======================
    
    window.copyToClipboard = function(text, button) {
        navigator.clipboard.writeText(text).then(() => {
            const originalText = button.textContent;
            button.textContent = 'Copied!';
            button.classList.add('bg-ai-success');
            
            setTimeout(() => {
                button.textContent = originalText;
                button.classList.remove('bg-ai-success');
            }, 2000);
        });
    };
    
})();
