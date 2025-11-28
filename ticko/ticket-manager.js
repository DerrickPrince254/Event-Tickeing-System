// Ticket Management JavaScript for Tickify
class TicketManager {
    constructor() {
        this.apiBase = 'api'; // Relative path to PHP API
        this.init();
    }

    init() {
        this.loadUserTickets();
        this.setupEventListeners();
    }

    setupEventListeners() {
        // Add event listeners for ticket interactions
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('resend-email-btn')) {
                const ticketId = e.target.dataset.ticketId;
                this.resendTicketEmail(ticketId);
            }
            
            if (e.target.classList.contains('view-ticket-btn')) {
                const ticketId = e.target.dataset.ticketId;
                this.viewTicketDetails(ticketId);
            }
        });
    }

    async loadUserTickets() {
        try {
            // Check local storage for UI update purposes, but rely on session for API
            const userInfo = JSON.parse(localStorage.getItem('userLoggedIn') === 'true' ? localStorage.getItem('userInfo') : '{}');
            
            if (!userInfo || !userInfo.id) {
                // If not logged in on client side, show error (though API would also reject)
                this.showTicketsError('Please login to view your tickets');
                return;
            }

            // Update user profile info
            const userNameEl = document.getElementById('user-name');
            const userEmailEl = document.getElementById('user-email');
            if (userNameEl) userNameEl.textContent = userInfo.name || 'User';
            if (userEmailEl) userEmailEl.textContent = userInfo.email || 'user@example.com';

            const response = await fetch(`${this.apiBase}/tickets.php`);
            const data = await response.json();

            if (data.success) {
                this.renderTickets(data.tickets);
            } else {
                if (data.message === 'User not logged in') {
                     this.showTicketsError('Session expired. Please login again.');
                     // Optionally clear local storage if session is dead
                     // localStorage.removeItem('userLoggedIn');
                } else {
                    this.showTicketsError(data.message || 'Failed to load tickets');
                }
            }

        } catch (error) {
            console.error('Error loading tickets:', error);
            this.showTicketsError('Failed to load tickets. Please try again.');
        }
    }

    renderTickets(tickets) {
        const container = document.getElementById('tickets-container');
        
        if (!tickets || tickets.length === 0) {
            container.innerHTML = `
                <div class="text-center py-8 text-gray-400">
                    <div class="text-4xl mb-4">🎫</div>
                    <p>No tickets yet. Book your first event to see tickets here!</p>
                    <a href="events.html" class="inline-block mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-150">
                        Browse Events
                    </a>
                </div>
            `;
            return;
        }

        const ticketsHTML = tickets.map(ticket => this.createTicketCard(ticket)).join('');
        container.innerHTML = ticketsHTML;
    }

    createTicketCard(ticket) {
        const eventDate = new Date(ticket.eventDate);
        const formattedDate = eventDate.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const formattedTime = eventDate.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const statusColor = this.getStatusColor(ticket.status);
        const statusBadge = this.getStatusBadge(ticket.status);

        return `
            <div class="ticket-card bg-gray-800 rounded-xl p-6 shadow-lg border border-gray-700 hover:border-indigo-500 transition duration-300">
                <div class="flex flex-col sm:flex-row items-start sm:items-center">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-indigo-400">${ticket.eventTitle}</h3>
                            <span class="${statusBadge} text-xs font-semibold px-2 py-1 rounded-full">
                                ${ticket.status.charAt(0).toUpperCase() + ticket.status.slice(1)}
                            </span>
                        </div>
                        
                        <div class="space-y-2 text-sm text-gray-300 mb-4">
                            <div class="flex items-center">
                                <span class="mr-2">📅</span>
                                <span>${formattedDate} • ${formattedTime}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="mr-2">📍</span>
                                <span>${ticket.venue}</span>
                            </div>
                            ${ticket.seatLabel ? `
                            <div class="flex items-center">
                                <span class="mr-2">🪑</span>
                                <span>Seat: ${ticket.seatLabel}</span>
                            </div>
                            ` : ''}
                            <div class="flex items-center">
                                <span class="mr-2">🎫</span>
                                <span class="font-mono text-indigo-300">${ticket.ticketCode}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="text-lg font-bold text-white">
                                $${ticket.ticketPrice}
                            </div>
                            <div class="flex space-x-2">
                                ${ticket.pdfUrl ? `
                                    <a href="${ticket.pdfUrl}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm font-semibold transition duration-150">
                                        📄 View PDF
                                    </a>
                                ` : ''}
                                <button class="resend-email-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-semibold transition duration-150" 
                                        data-ticket-id="${ticket.id}">
                                    📧 Resend Email
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getStatusColor(status) {
        switch (status) {
            case 'active': return 'text-green-400';
            case 'used': return 'text-yellow-400';
            case 'cancelled': return 'text-red-400';
            default: return 'text-gray-400';
        }
    }

    getStatusBadge(status) {
        switch (status) {
            case 'active': return 'bg-green-500/20 text-green-400 border border-green-500/30';
            case 'used': return 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30';
            case 'cancelled': return 'bg-red-500/20 text-red-400 border border-red-500/30';
            default: return 'bg-gray-500/20 text-gray-400 border border-gray-500/30';
        }
    }

    async resendTicketEmail(ticketId) {
        try {
            const userInfo = JSON.parse(localStorage.getItem('userLoggedIn') || '{}');
            const userId = userInfo.id;

            if (!userId) {
                alert('Please login to resend ticket emails');
                return;
            }

            const button = document.querySelector(`[data-ticket-id="${ticketId}"]`);
            const originalText = button.textContent;
            button.textContent = 'Sending...';
            button.disabled = true;

            const response = await fetch(`${this.apiBase}/resend_email.php`, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer user_${userId}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ ticket_id: ticketId })
            });

            const data = await response.json();

            if (data.success) {
                this.showSuccessMessage('Ticket email has been queued for delivery');
            } else {
                this.showErrorMessage(data.message || 'Failed to resend email');
            }

        } catch (error) {
            console.error('Error resending ticket email:', error);
            this.showErrorMessage('Failed to resend email. Please try again.');
        } finally {
            // Reset button state
            setTimeout(() => {
                const button = document.querySelector(`[data-ticket-id="${ticketId}"]`);
                button.textContent = originalText;
                button.disabled = false;
            }, 2000);
        }
    }

    showTicketsError(message) {
        const container = document.getElementById('tickets-container');
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <div class="text-4xl mb-4">❌</div>
                <p>${message}</p>
            </div>
        `;
    }

    showSuccessMessage(message) {
        // Create and show success message
        const messageDiv = document.createElement('div');
        messageDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        messageDiv.textContent = message;
        document.body.appendChild(messageDiv);

        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    showErrorMessage(message) {
        // Create and show error message
        const messageDiv = document.createElement('div');
        messageDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        messageDiv.textContent = message;
        document.body.appendChild(messageDiv);

        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }

    async viewTicketDetails(ticketId) {
        // This would open a modal or redirect to ticket details page
        // For now, just show a message
        this.showSuccessMessage('Ticket details feature coming soon!');
    }
}

// Global function for the refresh button
function loadUserTickets() {
    if (window.ticketManager) {
        window.ticketManager.loadUserTickets();
    }
}

// Initialize ticket manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.ticketManager = new TicketManager();
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = TicketManager;
}
