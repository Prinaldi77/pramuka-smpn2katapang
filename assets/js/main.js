// Mobile Sidebar Toggle (Admin/Pembina/Siswa)
function toggleSidebar() {
    const sidebar = document.querySelector('.pembina-sidebar') || 
                    document.querySelector('.admin-sidebar') || 
                    document.querySelector('.portal-sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}

// Public Header Menu Toggle
function toggleMenu() {
    const menu = document.getElementById('publicMenu');
    if (menu) {
        menu.classList.toggle('active');
    }
}

// Close menus when clicking outside
document.addEventListener('click', function(event) {
    // Sidebar logic
    const sidebar = document.querySelector('.pembina-sidebar.active') || 
                    document.querySelector('.admin-sidebar.active') || 
                    document.querySelector('.portal-sidebar.active');
    const toggleSidebarBtn = document.querySelector('.mobile-toggle');
    
    if (sidebar && !sidebar.contains(event.target) && toggleSidebarBtn && !toggleSidebarBtn.contains(event.target)) {
        sidebar.classList.remove('active');
    }

    // Public Menu logic
    const publicMenu = document.getElementById('publicMenu');
    if (publicMenu && publicMenu.classList.contains('active')) {
        const publicToggle = document.querySelector('.navbar .mobile-toggle');
        if (!publicMenu.contains(event.target) && !publicToggle.contains(event.target)) {
            publicMenu.classList.remove('active');
        }
    }
});

// Table responsivity auto-wrap
document.addEventListener('DOMContentLoaded', function() {
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        if (!table.parentElement.classList.contains('card-body') && !table.parentElement.classList.contains('table-responsive')) {
            const wrapper = document.createElement('div');
            wrapper.style.overflowX = 'auto';
            wrapper.style.webkitOverflowScrolling = 'touch';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        }
    });
});
