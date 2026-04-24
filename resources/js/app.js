import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Store global pour le modal de login
Alpine.store('loginModal', {
    open: false,
    activeTab: 'login',
    
    openModal() {
        this.open = true;
    },
    
    closeModal() {
        this.open = false;
    },
    
    setActiveTab(tab) {
        this.activeTab = tab;
    }
});

Alpine.start();
