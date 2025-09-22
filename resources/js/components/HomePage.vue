<template>
  <div class="wrap">
    <!-- Top Navigation -->
    <div class="topbar">
      <div class="brand">
        <div class="brand-icon">
          <div class="icon-grid">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
          </div>
        </div>
        <h1>Integrated Digital Systems</h1>
      </div>

      <div class="top-actions">
        <div class="profile-container">
          <div class="profile" @click="goProfile" title="Manage Profile">
            <div class="avatar-ring"></div>
            <div class="avatar-content">
              <div class="avatar-fallback">{{ initials }}</div>
            </div>
            <div class="profile-status"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Enhanced Sidebar -->
      <div class="sidebar">
        <div class="sidebar-header">
          <h3>Navigation</h3>
          <div class="role-badge" :class="roleClass">{{ user?.role || 'User' }}</div>
        </div>
        
        <nav class="navigation">
          <div
            v-if="user"
            class="nav-item"
            :class="{ active: currentCategory === 'users' }"
            @click="setCategory('users')"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Users</span>
          </div>

          <div
            v-if="user"
            class="nav-item"
            :class="{ active: currentCategory === 'rooms' }"
            @click="setCategory('rooms')"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M3 21V8l9-4 9 4v13" stroke="currentColor" stroke-width="2"/>
                <path d="M9 21v-7a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v7" stroke="currentColor" stroke-width="2"/>
                <path d="M6 12h3M15 12h3M6 16h3M15 16h3" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Rooms</span>
          </div>

          <div
            v-if="user"
            class="nav-item"
            :class="{ active: currentCategory === 'meetings' }"
            @click="setCategory('meetings')"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" stroke="currentColor" stroke-width="2"/>
                <line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Meetings</span>
          </div>

          <div
            v-if="user && user.role !== 'Guest'"
            class="nav-item"
            :class="{ active: currentCategory === 'bookings' }"
            @click="setCategory('bookings')"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M2 6s1.5-2 5-2 5 2 5 2v14s-1.5-1-5-1-5 1-5 1V6z" stroke="currentColor" stroke-width="2"/>
                <path d="M12 6s1.5-2 5-2 5 2 5 2v14s-1.5-1-5-1-5 1-5 1V6z" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Bookings</span>
          </div>

          <div
            v-if="user && user.role === 'Admin'"
            class="nav-item"
            :class="{ active: currentCategory === 'meetingslog' }"
            @click="setCategory('meetingslog')"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" stroke-width="2"/>
                <polyline points="14,2 14,8 20,8" stroke="currentColor" stroke-width="2"/>
                <line x1="16" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="2"/>
                <line x1="16" y1="17" x2="8" y2="17" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Meetings Log</span>
          </div>

          <div
            v-if="user"
            class="nav-item"
            :class="{ active: currentCategory === 'inbox' }"
            @click="setCategory('inbox')"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2"/>
                <polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Inbox</span>
            <div v-if="hasUnviewed" class="notification-dot"></div>
          </div>
        </nav>

        <div class="sidebar-footer">
          <div
            class="nav-item logout-item"
            @click="showLogoutModal = true"
          >
            <div class="nav-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2"/>
                <polyline points="16,17 21,12 16,7" stroke="currentColor" stroke-width="2"/>
                <line x1="21" y1="12" x2="9" y2="12" stroke="currentColor" stroke-width="2"/>
              </svg>
            </div>
            <span class="nav-label">Logout</span>
          </div>
        </div>
      </div>

      <!-- Content Area -->
      <div class="content-area">
        <div class="content-container" :class="{ 'has-content': !!currentCategory }">
          <!-- Welcome Screen with Animated Background -->
          <div v-if="!currentCategory" class="welcome-screen">
            <div class="stars-container">
              <div class="star" v-for="n in 150" :key="n" :style="getStarStyle(n)"></div>
            </div>
            <div class="welcome-content">
              <div class="welcome-avatar">
                <div class="avatar-glow"></div>
                <div class="welcome-initials">{{ initials }}</div>
              </div>
              <h1 class="welcome-title">Welcome back, <span class="user-name">{{ user?.name || 'User' }}</span></h1>
              <p class="welcome-subtitle">Ready to manage your workspace</p>
            </div>
          </div>

          <!-- Component Content -->
          <div v-if="currentCategory" class="component-content">
            <UsersComponent
              :activeCategory="currentCategory"
              v-if="user && currentCategory === 'users'"
              :loggedInRole="user.role"
            />

            <RoomsComponent
              :activeCategory="currentCategory"
              v-if="user && currentCategory === 'rooms'"
              :loggedInRole="user.role"
            />

            <MeetingsComponent
              v-if="user && currentCategory === 'meetings'"
              :loggedInRole="user.role"
            />

            <BookingsComponent
              v-if="user && user.role !== 'Guest' && currentCategory === 'bookings'"
            />

            <MeetingsLog
              v-if="user && user.role === 'Admin' && currentCategory === 'meetingslog'"
            />

            <InboxComponent
              v-if="user && currentCategory === 'inbox'"
              :user="user"
              @unviewed-change="updateUnviewed"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Enhanced Logout Modal -->
    <div v-if="showLogoutModal" class="modal-overlay">
      <div class="modal-backdrop" @click="showLogoutModal = false"></div>
      <div class="modal-box">
        <div class="modal-icon">
          <svg viewBox="0 0 24 24" fill="none">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2"/>
            <polyline points="16,17 21,12 16,7" stroke="currentColor" stroke-width="2"/>
            <line x1="21" y1="12" x2="9" y2="12" stroke="currentColor" stroke-width="2"/>
          </svg>
        </div>
        <h2>Confirm Logout</h2>
        <p>Are you sure you want to log out of your account?</p>
        <div class="modal-actions">
          <button class="btn btn-secondary" @click="showLogoutModal = false">Cancel</button>
          <button class="btn btn-danger" @click="confirmLogout">Logout</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import UsersComponent from './UsersComponent.vue';
import RoomsComponent from './RoomsComponent.vue';
import MeetingsComponent from './MeetingsComponent.vue';
import BookingsComponent from './BookingsComponent.vue';
import MeetingsLog from './MeetingsLog.vue';
import InboxComponent from './InboxComponent.vue';

export default {
  name: 'HomepageComponent',
  components: { 
    UsersComponent, 
    RoomsComponent, 
    MeetingsComponent, 
    BookingsComponent, 
    MeetingsLog, 
    InboxComponent 
  },
  data() {
    return {
      user: null,
      currentCategory: "",
      hasUnviewed: false,
      showLogoutModal: false
    };
  },
  computed: {
    initials() {
      if (!this.user?.name) return 'U';
      return this.user.name
        .split(' ')
        .map((p) => p[0])
        .join('')
        .slice(0, 2)
        .toUpperCase();
    },
    roleClass() {
      const role = this.user?.role?.toLowerCase();
      return {
        'role-admin': role === 'admin',
        'role-user': role === 'user' || role === 'employee',
        'role-guest': role === 'guest'
      };
    }
  },
  methods: {
    async fetchMe() {
      try {
        const { data } = await axios.get('/api/me');
        this.user = data;
        this.checkUnviewedAnnouncements();
      } catch (err) {
        console.error('Failed to fetch user', err);
      }
    },
    async checkUnviewedAnnouncements() {
      if (!this.user) return;
      try {
        const params = new URLSearchParams({
          role: this.user.role,
          user_id: this.user.id
        });
        const response = await axios.get(`/api/announcements/unviewed-count?${params}`);
        this.hasUnviewed = response.data.unviewed_count > 0;
      } catch (err) {
        console.error('Failed to check unviewed announcements', err);
      }
    },
    goProfile() {
      window.location.href = '/profile';
    },
    setCategory(category) {
      this.currentCategory = category;
      if (category === 'inbox') {
        this.checkUnviewedAnnouncements();
      }
    },
    updateUnviewed(status) {
      this.hasUnviewed = status;
    },
    confirmLogout() {
      this.showLogoutModal = false;
      window.location.href = '/login';
    },
    getStarStyle(index) {
      const size = Math.random() * 3 + 1;
      const animationDelay = Math.random() * 3;
      const animationDuration = Math.random() * 2 + 2;
      return {
        left: Math.random() * 100 + '%',
        top: Math.random() * 100 + '%',
        width: size + 'px',
        height: size + 'px',
        animationDelay: animationDelay + 's',
        animationDuration: animationDuration + 's'
      };
    }
  },
  mounted() {
    this.fetchMe();
    setInterval(() => {
      if (this.user) {
        this.checkUnviewedAnnouncements();
      }
    }, 30000);
  },
};
</script>

<style scoped>
/* Base Styles */
* {
  box-sizing: border-box;
}

.wrap {
  height: 100vh;
  overflow: hidden;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  flex-direction: column;
}

/* Top Navigation */
.topbar {
  height: 70px;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 2rem;
  position: relative;
  z-index: 100;
}

.brand {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.brand-icon {
  width: 40px;
  height: 40px;
  background: linear-gradient(45deg, #667eea, #764ba2);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.brand-icon::before {
  content: '';
  position: absolute;
  top: -3px;
  left: -3px;
  right: -3px;
  bottom: -3px;
  background: linear-gradient(45deg, #667eea, #764ba2, #667eea);
  border-radius: 12px;
  z-index: -1;
  animation: rotate 4s linear infinite;
}

@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}


.icon-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 3px;
}

.dot {
  width: 5.5px;
  height: 5.5px;
  background: white;
  border-radius: 50%;
  opacity: 0.9;
  animation: pulse 2s ease-in-out infinite;
}
.dot:nth-child(1) { animation-delay: 0s; }
.dot:nth-child(2) { animation-delay: 0.5s; }
.dot:nth-child(3) { animation-delay: 1s; }
.dot:nth-child(4) { animation-delay: 1.5s; }

@keyframes pulse {
  0%, 100% { opacity: 0.6; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.2); }
}

.brand h1 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 700;
  background: linear-gradient(45deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.top-actions {
  display: flex;
  align-items: center;
  gap: 1.5rem;
}

.notification-bell {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.notification-bell:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: translateY(-1px);
}

.notification-bell svg {
  width: 20px;
  height: 20px;
  color: #374151;
}

.profile-container {
  position: relative;
}

.profile {
  width: 50px;
  height: 50px;
  position: relative;
  cursor: pointer;
  transition: all 0.3s ease;
}

.profile:hover {
  transform: scale(1.05);
}

.avatar-ring {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: linear-gradient(45deg, #667eea, #764ba2, #667eea);
  animation: rotate 3s linear infinite;
  padding: 2px;
}

.avatar-content {
  position: absolute;
  inset: 2px;
  border-radius: 50%;
  background: linear-gradient(45deg, #667eea, #764ba2);
  display: flex;
  align-items: center;
  justify-content: center;
}

.avatar-fallback {
  font-weight: 700;
  font-size: 1rem;
  color: white;
}

.profile-status {
  position: absolute;
  bottom: 2px;
  right: 2px;
  width: 14px;
  height: 14px;
  background: #10b981;
  border: 2px solid white;
  border-radius: 50%;
}

/* Main Content */
.main-content {
  display: flex;
  flex: 1;
  overflow: hidden;
}

/* Enhanced Sidebar */
.sidebar {
  width: 280px;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-right: 1px solid rgba(255, 255, 255, 0.2);
  display: flex;
  flex-direction: column;
  overflow-y: auto;
}

.sidebar-header {
  padding: 1.5rem;
  border-bottom: 1px solid rgba(0, 0, 0, 0.1);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.sidebar-header h3 {
  margin: 0;
  font-size: 1.1rem;
  font-weight: 600;
  color: #374151;
}

.role-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.role-badge.role-admin {
  background: linear-gradient(45deg, #ef4444, #dc2626);
  color: white;
}

.role-badge.role-user {
  background: #3b82f6;
  color: white;
}


.role-badge.role-guest {
  background: linear-gradient(45deg, #6b7280, #4b5563);
  color: white;
}

.navigation {
  flex: 1;
  padding: 1rem;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  margin-bottom: 0.5rem;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  user-select: none;
}

.nav-item:hover {
  background: rgba(102, 126, 234, 0.1);
  transform: translateX(5px);
}

.nav-item.active {
  background: linear-gradient(45deg, #667eea, #764ba2);
  color: white;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.nav-item.active::before {
  content: '';
  position: absolute;
  left: -1rem;
  top: 50%;
  transform: translateY(-50%);
  width: 4px;
  height: 60%;
  background: linear-gradient(45deg, #667eea, #764ba2);
  border-radius: 2px;
}

.nav-icon {
  width: 20px;
  height: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.nav-icon svg {
  width: 100%;
  height: 100%;
  color: currentColor;
}

.nav-label {
  font-weight: 500;
  font-size: 0.95rem;
}

.notification-dot {
  width: 8px;
  height: 8px;
  background: #ef4444;
  border-radius: 50%;
  position: absolute;
  top: 50%;
  right: 1rem;
  transform: translateY(-50%);
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.sidebar-footer {
  padding: 1rem;
  border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.logout-item {
  color: #ef4444;
  margin-bottom: 0;
}

.logout-item:hover {
  background: rgba(239, 68, 68, 0.1);
  color: #dc2626;
}

/* Content Area */
.content-area {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.content-container {
  flex: 1;
  position: relative;
  overflow: hidden;
}

.content-container.has-content {
  background: rgba(31, 41, 55, 0.95);
}

/* Welcome Screen */
.welcome-screen {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, #1e3a8a 0%, #312e81 50%, #1e1b4b 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.stars-container {
  position: absolute;
  inset: 0;
  z-index: 1;
}

.star {
  position: absolute;
  background: white;
  border-radius: 50%;
  animation: starFlow linear infinite, twinkle ease-in-out infinite;
}

@keyframes twinkle {
  0%, 100% { opacity: 0.3; }
  50% { opacity: 1; }
}

@keyframes starFlow {
  0% { 
    transform: translateY(110vh);
  }
  100% { 
    transform: translateY(-10vh);
  }
}

.welcome-content {
  text-align: center;
  z-index: 10;
  color: white;
}

.welcome-avatar {
  position: relative;
  margin: 0 auto 2rem;
  width: 100px;
  height: 100px;
}

.avatar-glow {
  position: absolute;
  inset: -10px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
  animation: glow 3s ease-in-out infinite alternate;
}

@keyframes glow {
  0% { transform: scale(1); opacity: 0.5; }
  100% { transform: scale(1.1); opacity: 0.8; }
}

.welcome-initials {
  position: absolute;
  inset: 0;
  background: linear-gradient(45deg, #667eea, #764ba2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  font-weight: 700;
  color: white;
  border: 3px solid rgba(255, 255, 255, 0.3);
}

.welcome-title {
  font-size: 2.5rem;
  font-weight: 700;
  margin: 0 0 0.5rem 0;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.user-name {
  background: linear-gradient(45deg, #60a5fa, #34d399);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.welcome-subtitle {
  font-size: 1.2rem;
  margin: 0 0 2rem 0;
  opacity: 0.9;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.welcome-stats {
  display: flex;
  justify-content: center;
  gap: 2rem;
}

.stat-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 25px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.stat-icon {
  font-size: 1.2rem;
}

.stat-text {
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Component Content */
.component-content {
  position: absolute;
  inset: 0;
  overflow-y: auto;
  padding: 2rem;
}

/* Enhanced Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  backdrop-filter: blur(5px);
}

.modal-backdrop {
  position: absolute;
  inset: 0;
}

.modal-box {
  background: white;
  padding: 2rem;
  border-radius: 15px;
  width: 400px;
  text-align: center;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  position: relative;
  transform: scale(0.9);
  animation: modalIn 0.3s ease forwards;
}

@keyframes modalIn {
  to {
    transform: scale(1);
  }
}

.modal-icon {
  width: 60px;
  height: 60px;
  margin: 0 auto 1rem;
  border-radius: 50%;
  background: rgba(239, 68, 68, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ef4444;
}

.modal-icon svg {
  width: 24px;
  height: 24px;
}

.modal-box h2 {
  margin: 0 0 0.5rem 0;
  font-size: 1.5rem;
  font-weight: 600;
  color: #111827;
}

.modal-box p {
  margin: 0 0 1.5rem 0;
  color: #6b7280;
  font-size: 1rem;
}

.modal-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
}

.btn {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 0.95rem;
  cursor: pointer;
  transition: all 0.3s ease;
  min-width: 120px;
}

.btn-secondary {
  background: #f3f4f6;
  color: #374151;
}

.btn-secondary:hover {
  background: #e5e7eb;
  transform: translateY(-1px);
}

.btn-danger {
  background: linear-gradient(45deg, #ef4444, #dc2626);
  color: white;
  box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.btn-danger:hover {
  background: linear-gradient(45deg, #dc2626, #b91c1c);
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
}

/* Scrollbar Styling */
.sidebar::-webkit-scrollbar,
.component-content::-webkit-scrollbar {
  width: 6px;
}

.sidebar::-webkit-scrollbar-track,
.component-content::-webkit-scrollbar-track {
  background: rgba(0, 0, 0, 0.05);
  border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb,
.component-content::-webkit-scrollbar-thumb {
  background: rgba(0, 0, 0, 0.2);
  border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover,
.component-content::-webkit-scrollbar-thumb:hover {
  background: rgba(0, 0, 0, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
  .sidebar {
    width: 240px;
  }
  
  .topbar {
    padding: 0 1rem;
  }
  
  .welcome-title {
    font-size: 2rem;
  }
  
  .welcome-subtitle {
    font-size: 1rem;
  }
  
  .modal-box {
    width: 90%;
    margin: 0 1rem;
  }
}

@media (max-width: 640px) {
  .main-content {
    flex-direction: column;
  }
  
  .sidebar {
    width: 100%;
    height: auto;
    max-height: 200px;
  }
  
  .navigation {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  
.nav-item {
    flex: 1;
    min-width: 120px;
    justify-content: center;
    margin-bottom: 0;
  }
} /* ← ADD THIS CLOSING BRACE */


.welcome-stats {
 flex-direction: column;
 gap: 1rem;
}

/* Animation Keyframes */
@keyframes fadeInUp {
 from {
   opacity: 0;
   transform: translateY(20px);
 }
 to {
   opacity: 1;
   transform: translateY(0);
 }
}

@keyframes slideInLeft {
 from {
   opacity: 0;
   transform: translateX(-20px);
 }
 to {
   opacity: 1;
   transform: translateX(0);
 }
}

@keyframes float {
 0%, 100% {
   transform: translateY(0);
 }
 50% {
   transform: translateY(-10px);
 }
}

/* Enhanced Animations */
.nav-item {
 animation: slideInLeft 0.3s ease forwards;
}

.nav-item:nth-child(1) { animation-delay: 0.1s; }
.nav-item:nth-child(2) { animation-delay: 0.2s; }
.nav-item:nth-child(3) { animation-delay: 0.3s; }
.nav-item:nth-child(4) { animation-delay: 0.4s; }
.nav-item:nth-child(5) { animation-delay: 0.5s; }
.nav-item:nth-child(6) { animation-delay: 0.6s; }

.welcome-content {
 animation: fadeInUp 1s ease forwards;
}

.welcome-avatar {
 animation: float 6s ease-in-out infinite;
}

/* Loading States */
.nav-item.loading {
 opacity: 0.6;
 pointer-events: none;
}

.nav-item.loading::after {
 content: '';
 position: absolute;
 inset: 0;
 background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
 animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
 0% { transform: translateX(-100%); }
 100% { transform: translateX(100%); }
}

/* Enhanced Focus States for Accessibility */
.nav-item:focus,
.profile:focus,
.btn:focus {
 outline: 2px solid #667eea;
 outline-offset: 2px;
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
 .sidebar {
   background: rgba(31, 41, 55, 0.95);
 }
 
 .sidebar-header h3 {
   color: #f9fafb;
 }
 
 .nav-item {
   color: #e5e7eb;
 }
 
 .nav-item:hover {
   background: rgba(102, 126, 234, 0.2);
 }
 
 .topbar {
   background: rgba(31, 41, 55, 0.95);
 }
 
 .brand h1 {
   color: #f9fafb;
 }
 
 .notification-bell svg {
   color: #e5e7eb;
 }
}

/* Print Styles */
@media print {
 .sidebar,
 .topbar,
 .modal-overlay {
   display: none !important;
 }
 
 .content-area {
   margin: 0;
   padding: 0;
 }
 
 .welcome-screen {
   background: white;
   color: black;
 }
}

/* High Contrast Mode */
@media (prefers-contrast: high) {
 .nav-item.active {
   background: #000;
   color: #fff;
   border: 2px solid #fff;
 }
 
 .btn-danger {
   background: #000;
   border: 2px solid #f00;
 }
 
 .notification-dot {
   background: #f00;
   border: 1px solid #000;
 }
}

/* Reduced Motion */
@media (prefers-reduced-motion: reduce) {
 * {
   animation-duration: 0.01ms !important;
   animation-iteration-count: 1 !important;
   transition-duration: 0.01ms !important;
 }
 
 .star {
   animation: none;
 }
 
 .avatar-glow {
   animation: none;
 }
 
 .brand-icon::before {
   animation: none;
 }
}

/* Custom Properties for Theme Customization */
:root {
 --primary-gradient: linear-gradient(45deg, #667eea, #764ba2);
 --success-color: #10b981;
 --danger-color: #ef4444;
 --warning-color: #f59e0b;
 --info-color: #3b82f6;
 --border-radius: 10px;
 --sidebar-width: 280px;
 --topbar-height: 70px;
 --transition-speed: 0.3s;
}

/* Utility Classes */
.glass-effect {
 background: rgba(255, 255, 255, 0.95);
 backdrop-filter: blur(10px);
 border: 1px solid rgba(255, 255, 255, 0.2);
}

.gradient-text {
 background: var(--primary-gradient);
 -webkit-background-clip: text;
 -webkit-text-fill-color: transparent;
 background-clip: text;
}

.shadow-glow {
 box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.pulse-animation {
 animation: pulse 2s infinite;
}

/* Error States */
.nav-item.error {
 background: rgba(239, 68, 68, 0.1);
 color: #dc2626;
}

.nav-item.error:hover {
 background: rgba(239, 68, 68, 0.2);
}

/* Success States */
.nav-item.success {
 background: rgba(16, 185, 129, 0.1);
 color: #059669;
}

.nav-item.success:hover {
 background: rgba(16, 185, 129, 0.2);
}

/* Loading Spinner for Components */
.spinner {
 width: 40px;
 height: 40px;
 border: 3px solid rgba(102, 126, 234, 0.3);
 border-top: 3px solid #667eea;
 border-radius: 50%;
 animation: spin 1s linear infinite;
 margin: 2rem auto;
}

@keyframes spin {
 0% { transform: rotate(0deg); }
 100% { transform: rotate(360deg); }
}

/* Tooltip Styles */
.tooltip {
 position: relative;
}

.tooltip::after {
 content: attr(data-tooltip);
 position: absolute;
 bottom: 125%;
 left: 50%;
 transform: translateX(-50%);
 background: rgba(0, 0, 0, 0.9);
 color: white;
 padding: 0.5rem 0.75rem;
 border-radius: 6px;
 font-size: 0.875rem;
 white-space: nowrap;
 opacity: 0;
 pointer-events: none;
 transition: opacity var(--transition-speed);
}

.tooltip:hover::after {
 opacity: 1;
}

/* Enhanced Button Variants */
.btn-ghost {
 background: transparent;
 color: var(--info-color);
 border: 1px solid var(--info-color);
}

.btn-ghost:hover {
 background: var(--info-color);
 color: white;
}

.btn-outline {
 background: transparent;
 border: 2px solid var(--primary-gradient);
 background: var(--primary-gradient);
 -webkit-background-clip: text;
 -webkit-text-fill-color: transparent;
 background-clip: text;
}

.btn-outline:hover {
 background: var(--primary-gradient);
 -webkit-text-fill-color: white;
 color: white;
}

/* Status Indicators */
.status-online::before {
 content: '';
 width: 8px;
 height: 8px;
 background: var(--success-color);
 border-radius: 50%;
 display: inline-block;
 margin-right: 0.5rem;
}

.status-offline::before {
 content: '';
 width: 8px;
 height: 8px;
 background: var(--danger-color);
 border-radius: 50%;
 display: inline-block;
 margin-right: 0.5rem;
}

.status-away::before {
 content: '';
 width: 8px;
 height: 8px;
 background: var(--warning-color);
 border-radius: 50%;
 display: inline-block;
 margin-right: 0.5rem;
}

/* Micro-interactions */
.nav-item::before {
 content: '';
 position: absolute;
 left: 0;
 top: 0;
 bottom: 0;
 width: 0;
 background: var(--primary-gradient);
 transition: width var(--transition-speed);
 border-radius: 0 var(--border-radius) var(--border-radius) 0;
}

.nav-item:hover::before {
 width: 3px;
}

.nav-item.active::before {
 width: 4px;
}

/* Breadcrumb Styles */
.breadcrumb {
 display: flex;
 align-items: center;
 gap: 0.5rem;
 margin-bottom: 1.5rem;
 color: #6b7280;
 font-size: 0.875rem;
}

.breadcrumb-item {
 display: flex;
 align-items: center;
 gap: 0.5rem;
}

.breadcrumb-item:not(:last-child)::after {
 content: '›';
 color: #d1d5db;
 font-weight: 600;
}

.breadcrumb-item:last-child {
 color: #374151;
 font-weight: 500;
}

/* Search Bar Styles */
.search-container {
 position: relative;
 margin-bottom: 1rem;
}

.search-input {
 width: 100%;
 padding: 0.75rem 1rem 0.75rem 2.5rem;
 border: 1px solid #e5e7eb;
 border-radius: var(--border-radius);
 background: rgba(255, 255, 255, 0.9);
 font-size: 0.875rem;
 transition: all var(--transition-speed);
}

.search-input:focus {
 outline: none;
 border-color: #667eea;
 box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.search-icon {
 position: absolute;
 left: 0.75rem;
 top: 50%;
 transform: translateY(-50%);
 width: 16px;
 height: 16px;
 color: #6b7280;
}

/* Data Table Styles */
.data-table {
 width: 100%;
 border-collapse: collapse;
 background: white;
 border-radius: var(--border-radius);
 overflow: hidden;
 box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.data-table th,
.data-table td {
 padding: 0.75rem 1rem;
 text-align: left;
 border-bottom: 1px solid #e5e7eb;
}

.data-table th {
 background: #f9fafb;
 font-weight: 600;
 color: #374151;
 font-size: 0.875rem;
}

.data-table tbody tr:hover {
 background: rgba(102, 126, 234, 0.05);
}

.data-table tbody tr:last-child td {
 border-bottom: none;
}

/* Card Components */
.card {
 background: white;
 border-radius: var(--border-radius);
 box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
 overflow: hidden;
 transition: all var(--transition-speed);
}

.card:hover {
 box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
 transform: translateY(-2px);
}

.card-header {
 padding: 1.5rem;
 border-bottom: 1px solid #e5e7eb;
 background: #f9fafb;
}

.card-title {
 margin: 0;
 font-size: 1.125rem;
 font-weight: 600;
 color: #111827;
}

.card-body {
 padding: 1.5rem;
}

.card-footer {
 padding: 1rem 1.5rem;
 background: #f9fafb;
 border-top: 1px solid #e5e7eb;
}

/* Alert Components */
.alert {
 padding: 1rem;
 border-radius: var(--border-radius);
 margin-bottom: 1rem;
 border: 1px solid;
 position: relative;
 display: flex;
 align-items: flex-start;
 gap: 0.75rem;
}

.alert-success {
 background: #ecfdf5;
 border-color: #d1fae5;
 color: #065f46;
}

.alert-warning {
 background: #fffbeb;
 border-color: #fde68a;
 color: #92400e;
}

.alert-error {
 background: #fef2f2;
 border-color: #fecaca;
 color: #991b1b;
}

.alert-info {
 background: #eff6ff;
 border-color: #dbeafe;
 color: #1e40af;
}

.alert-icon {
 width: 20px;
 height: 20px;
 flex-shrink: 0;
}

/* Badge Components */
.badge {
 display: inline-flex;
 align-items: center;
 padding: 0.25rem 0.75rem;
 font-size: 0.75rem;
 font-weight: 500;
 border-radius: 9999px;
 text-transform: uppercase;
 letter-spacing: 0.05em;
}

.badge-primary {
 background: #dbeafe;
 color: #1e40af;
}

.badge-success {
 background: #d1fae5;
 color: #065f46;
}

.badge-warning {
 background: #fde68a;
 color: #92400e;
}

.badge-danger {
 background: #fecaca;
 color: #991b1b;
}

/* Form Components */
.form-group {
 margin-bottom: 1.5rem;
}

.form-label {
 display: block;
 margin-bottom: 0.5rem;
 font-weight: 500;
 color: #374151;
 font-size: 0.875rem;
}

.form-control {
 width: 100%;
 padding: 0.75rem;
 border: 1px solid #d1d5db;
 border-radius: var(--border-radius);
 font-size: 0.875rem;
 transition: all var(--transition-speed);
}

.form-control:focus {
 outline: none;
 border-color: #667eea;
 box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-control:disabled {
 background: #f9fafb;
 color: #6b7280;
 cursor: not-allowed;
}

/* Pagination */
.pagination {
 display: flex;
 align-items: center;
 justify-content: center;
 gap: 0.25rem;
 margin-top: 2rem;
}

.pagination-item {
 padding: 0.5rem 0.75rem;
 border: 1px solid #e5e7eb;
 background: white;
 color: #374151;
 text-decoration: none;
 border-radius: 6px;
 transition: all var(--transition-speed);
 font-size: 0.875rem;
}

.pagination-item:hover {
 background: #f3f4f6;
 border-color: #d1d5db;
}

.pagination-item.active {
 background: var(--primary-gradient);
 border-color: #667eea;
 color: white;
}

.pagination-item:disabled {
 opacity: 0.5;
 cursor: not-allowed;
}

/* Empty States */
.empty-state {
 text-align: center;
 padding: 4rem 2rem;
 color: #6b7280;
}

.empty-state-icon {
 width: 80px;
 height: 80px;
 margin: 0 auto 1.5rem;
 opacity: 0.5;
}

.empty-state h3 {
 margin: 0 0 0.5rem 0;
 font-size: 1.25rem;
 color: #374151;
}

.empty-state p {
 margin: 0 0 1.5rem 0;
 font-size: 0.875rem;
}

/* Loading States */
.loading-overlay {
 position: absolute;
 inset: 0;
 background: rgba(255, 255, 255, 0.8);
 display: flex;
 align-items: center;
 justify-content: center;
 backdrop-filter: blur(2px);
 z-index: 10;
}

.skeleton {
 background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
 background-size: 200% 100%;
 animation: skeleton-loading 1.5s infinite;
 border-radius: 4px;
}

@keyframes skeleton-loading {
 0% { background-position: 200% 0; }
 100% { background-position: -200% 0; }
}

.skeleton-text {
 height: 1rem;
 margin-bottom: 0.5rem;
}

.skeleton-title {
 height: 1.5rem;
 width: 60%;
 margin-bottom: 1rem;
}

/* Final Responsive Adjustments */
@media (max-width: 480px) {
 .topbar {
   padding: 0 0.75rem;
 }
 
 .brand h1 {
   font-size: 1.25rem;
 }
 
 .profile {
   width: 40px;
   height: 40px;
 }
 
 .sidebar {
   padding: 0.5rem;
 }
 
 .navigation {
   padding: 0.5rem;
 }
 
 .nav-item {
   padding: 0.5rem 0.75rem;
   font-size: 0.875rem;
 }
 
 .welcome-title {
   font-size: 1.5rem;
 }
 
 .component-content {
   padding: 1rem;
 }
 
 .modal-box {
   padding: 1.5rem;
   margin: 1rem;
 }
 
 .card {
   margin-bottom: 1rem;
 }
 
 .card-header,
 .card-body {
   padding: 1rem;
 }
}

/* Performance Optimizations */
.nav-item,
.btn,
.card {
 will-change: transform;
}

/* Ensure smooth animations on low-end devices */
@media (max-width: 768px) and (max-resolution: 150dpi) {
 * {
   animation-duration: 0.2s !important;
   transition-duration: 0.2s !important;
 }
}

/* Performance and Memory Optimizations */
.nav-item:not(.active) {
 transform: translateZ(0);
}

.welcome-screen * {
 backface-visibility: hidden;
}

/* Browser-specific Optimizations */
@supports (backdrop-filter: blur(10px)) {
 .glass-effect {
   backdrop-filter: blur(10px);
 }
}

@supports not (backdrop-filter: blur(10px)) {
 .glass-effect {
   background: rgba(255, 255, 255, 0.95);
 }
}

/* Safari-specific fixes */
@media not all and (min-resolution: 0.001dpcm) {
 @supports (-webkit-appearance: none) {
   .sidebar {
     -webkit-backdrop-filter: blur(10px);
   }
   
   .topbar {
     -webkit-backdrop-filter: blur(10px);
   }
 }
}

/* Firefox-specific optimizations */
@-moz-document url-prefix() {
 .nav-item {
   background-clip: padding-box;
 }
 
 .modal-box {
   background-clip: padding-box;
 }
}

/* Edge-specific fixes */
@supports (-ms-ime-align: auto) {
 .sidebar {
   background: rgba(255, 255, 255, 0.95);
 }
 
 .topbar {
   background: rgba(255, 255, 255, 0.95);
 }
}

/* High DPI Display Optimizations */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
 .brand-icon {
   transform: translateZ(0);
 }
 
 .profile {
   transform: translateZ(0);
 }
 
 .star {
   will-change: opacity, transform;
 }
}

/* Prefers Reduced Data */
@media (prefers-reduced-data: reduce) {
 .stars-container {
   display: none;
 }
 
 .avatar-glow {
   animation: none;
 }
 
 .brand-icon::before {
   animation: none;
 }
}

/* Container Queries for Future-proofing */
@container (max-width: 300px) {
 .sidebar-header {
   flex-direction: column;
   align-items: flex-start;
   gap: 0.5rem;
 }
}

/* Final cleanup and completion */
.wrap * {
 box-sizing: border-box;
}

.wrap *::before,
.wrap *::after {
 box-sizing: border-box;
}

/* Ensure proper z-index stacking */
.topbar { z-index: 100; }
.sidebar { z-index: 90; }
.modal-overlay { z-index: 1000; }
.loading-overlay { z-index: 999; }

/* Print media final adjustments */
@media print {
 * {
   color: #000 !important;
   background: #fff !important;
   box-shadow: none !important;
   text-shadow: none !important;
 }
}

/* End of stylesheet */
</style>