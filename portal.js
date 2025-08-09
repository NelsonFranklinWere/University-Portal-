// portal.js
document.addEventListener('DOMContentLoaded', function() {
    // Check authentication
    checkAuthentication();
    
    // Initialize portal functionality
    initializePortal();
});

// Authentication check
function checkAuthentication() {
    const session = localStorage.getItem('studentSession');
    if (!session) {
        // No session found, redirect to login
        window.location.href = 'login.html';
        return;
    }
    
    try {
        const sessionData = JSON.parse(session);
        if (!sessionData.isLoggedIn) {
            // Session expired or invalid, redirect to login
            window.location.href = 'login.html';
            return;
        }
        
        // Update user info in the portal
        updateUserInfo(sessionData);
        
    } catch (error) {
        console.error('Session parsing error:', error);
        localStorage.removeItem('studentSession');
        window.location.href = 'login.html';
    }
}

// Update user information in the portal
function updateUserInfo(sessionData) {
    // Update user name in header
    const userNameElements = document.querySelectorAll('.user-profile span, .welcome-text h3');
    userNameElements.forEach(element => {
        if (element.textContent.includes('Nelson') || element.textContent.includes('Welcome back')) {
            element.textContent = element.textContent.replace('Nelson', sessionData.fullName || 'Student');
        }
    });
    
    // Update welcome message
    const welcomeText = document.querySelector('.welcome-text h3');
    if (welcomeText) {
        welcomeText.textContent = `Welcome back, ${sessionData.fullName || 'Student'}!`;
    }
}

// Initialize portal functionality
function initializePortal() {
    // Toggle sidebar on mobile
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const portalSidebar = document.querySelector('.portal-sidebar');
    const portalMain = document.querySelector('.portal-main');
    
    if (sidebarToggle && portalSidebar) {
        sidebarToggle.addEventListener('click', function() {
            portalSidebar.classList.toggle('active');
        });
    }
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (!portalSidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                portalSidebar.classList.remove('active');
            }
        }
    });
    
    // Prevent closing when clicking inside sidebar
    portalSidebar.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Simulate loading data
    function simulateLoading() {
        const loadingElements = document.querySelectorAll('.progress-fill');
        
        loadingElements.forEach(element => {
            const targetWidth = element.style.width;
            element.style.width = '0';
            
            setTimeout(() => {
                element.style.width = targetWidth;
            }, 300);
        });
    }
    
    simulateLoading();
    
    // Notification dropdown (would be connected to real data in production)
    const notificationBtn = document.querySelector('.notification-btn');
    if (notificationBtn) {
        notificationBtn.addEventListener('click', function() {
            alert("In a real implementation, this would show a dropdown with notifications");
        });
    }
    
    // User profile dropdown
    const userProfile = document.querySelector('.user-profile');
    if (userProfile) {
        userProfile.addEventListener('click', function() {
            alert("In a real implementation, this would show a dropdown with profile options");
        });
    }
    
    // Active sidebar link
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.sidebar-nav a');
    
    navLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (linkHref === currentPage) {
            link.parentElement.classList.add('active');
        }
        
        link.addEventListener('click', function() {
            navLinks.forEach(l => l.parentElement.classList.remove('active'));
            this.parentElement.classList.add('active');
        });
    });
    
    // Resize observer for sidebar
    function handleResize() {
        if (window.innerWidth > 992) {
            portalSidebar.classList.remove('active');
        }
    }
    
    window.addEventListener('resize', handleResize);
    
    // Simulate data loading for activities and deadlines
    setTimeout(() => {
        const activityList = document.querySelector('.activity-list');
        const deadlineList = document.querySelector('.deadline-list');
        
        if (activityList && deadlineList) {
            // Would be replaced with actual data fetching in production
            console.log("Loading activities and deadlines data...");
        }
    }, 1000);
    
    // Navigation highlighting
    highlightCurrentPage();
    
    // Load dashboard data
    loadDashboardData();
}

// Highlight current page in navigation
function highlightCurrentPage() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.sidebar-nav a');
    
    navLinks.forEach(link => {
        link.parentElement.classList.remove('active');
        if (link.getAttribute('href') === currentPage) {
            link.parentElement.classList.add('active');
        }
    });
}

// Load dashboard data from API
function loadDashboardData() {
    const session = localStorage.getItem('studentSession');
    if (!session) return;
    
    const sessionData = JSON.parse(session);
    
    // Load notifications
    fetch(`backend/api.php?endpoint=notifications`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateNotifications(data.data);
        }
    })
    .catch(error => {
        console.error('Error loading notifications:', error);
    });
    
    // Load recent activities (simulated for now)
    updateRecentActivities();
}

// Update notifications
function updateNotifications(notifications) {
    const notificationCount = document.querySelector('.notification-count');
    if (notificationCount) {
        const totalCount = notifications.reduce((sum, notification) => sum + notification.count, 0);
        notificationCount.textContent = totalCount;
        
        if (totalCount === 0) {
            notificationCount.style.display = 'none';
        }
    }
}

// Update recent activities
function updateRecentActivities() {
    // This would typically load from the API
    // For now, we'll keep the static content
}

// Logout function
function logout() {
    // Call logout API
    fetch('backend/logout.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        // Clear local session regardless of API response
        localStorage.removeItem('studentSession');
        window.location.href = 'login.html';
    })
    .catch(error => {
        console.error('Logout error:', error);
        // Clear local session even if API fails
        localStorage.removeItem('studentSession');
        window.location.href = 'login.html';
    });
}

// Export logout function for use in other pages
window.logout = logout;