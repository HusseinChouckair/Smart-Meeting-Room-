<template>
  <div class="inbox-container">
    <!-- Header Section -->
    <div class="header-section">
      <div class="header-content">
        <h2 class="page-title">
          <svg class="title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          Inbox
          <span v-if="unviewedCount > 0" class="notification-dot">{{ unviewedCount }}</span>
        </h2>
        <div class="announcement-stats">
          <span class="stat-badge">{{ announcements.length }} Messages</span>
          <span v-if="unviewedCount > 0" class="stat-badge unread-badge">{{ unviewedCount }} New</span>
        </div>
      </div>
      
      <div v-if="user && user.role === 'Admin'" class="admin-controls">
        <button @click="showCreateForm = !showCreateForm" class="btn-create">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          {{ showCreateForm ? 'Cancel' : 'New Message' }}
        </button>
      </div>
    </div>

    <!-- Create Form -->
    <div v-if="showCreateForm && user && user.role === 'Admin'" class="create-form-card">
      <div class="form-header">
        <h3>Create New Announcement</h3>
      </div>
      <form @submit.prevent="createAnnouncement" class="create-form">
        <div class="form-row">
          <div class="form-group">
            <label>Title</label>
            <input v-model="newAnnouncement.title" type="text" required class="form-input">
          </div>
          <div class="form-group">
            <label>Target Audience</label>
            <select v-model="newAnnouncement.target_audience" required class="form-select">
              <option value="All">All Roles</option>
              <option value="Admin">Admin Only</option>
              <option value="Employee">Employee Only</option>
              <option value="Guest">Guest Only</option>
              <option value="Admin+Employee">Admin & Employee</option>
              <option value="Admin+Guest">Admin & Guest</option>
              <option value="Employee+Guest">Employee & Guest</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Content</label>
          <textarea v-model="newAnnouncement.content" required class="form-textarea" rows="3"></textarea>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-primary">Create Message</button>
          <button type="button" @click="showCreateForm = false" class="btn-secondary">Cancel</button>
        </div>
      </form>
    </div>

    <!-- Filters -->
    <div class="filters-container">
      <div class="filter-group">
        <div class="search-wrapper">
          <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input v-model="searchQuery" @input="handleSearch" type="text" placeholder="Search messages..." class="search-input">
        </div>
        <div class="filter-controls">
          <select v-model="audienceFilter" @change="loadAnnouncements" class="filter-select">
            <option value="">All Audiences</option>
            <option value="All">All Roles</option>
            <option value="Admin">Admin</option>
            <option value="Employee">Employee</option>
            <option value="Guest">Guest</option>
            <option value="Admin+Employee">Admin & Employee</option>
            <option value="Admin+Guest">Admin & Guest</option>
            <option value="Employee+Guest">Employee & Guest</option>
          </select>
          <select v-model="viewedFilter" @change="loadAnnouncements" class="filter-select">
            <option value="">All Messages</option>
            <option value="viewed">Read</option>
            <option value="unviewed">Unread</option>
          </select>
          <button @click="markAllAsViewed" class="btn-mark-all">Mark All Read</button>
        </div>
      </div>
    </div>

    <!-- Messages Grid -->
    <div class="messages-container">
      <div v-if="loading" class="loading-state">
        <svg class="loading-icon" fill="none" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.25"/>
          <path fill="currentColor" opacity="0.75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
        </svg>
        Loading messages...
      </div>
      
      <div v-else-if="announcements.length === 0" class="empty-state">
        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>
        </svg>
        <p>No messages found</p>
      </div>

      <div v-else class="messages-grid">
        <div v-for="announcement in announcements" :key="announcement.id" 
             class="message-card" :class="{ 'unread': !announcement.user_viewed }">
          
          <!-- Card Header -->
          <div class="card-header">
            <div class="message-meta">
              <span class="message-title">{{ announcement.title }}</span>
              <div class="meta-info">
                <span class="creator">{{ announcement.creator?.name || 'Unknown' }}</span>
                <span class="date">{{ formatDate(announcement.created_at) }}</span>
              </div>
            </div>
            <div class="header-actions">
              <span class="audience-badge">{{ announcement.target_audience }}</span>
              <div v-if="announcement.creator?.id === user.id" class="admin-actions">
                <button @click="showViewers(announcement.id)" class="btn-icon" title="View Readers">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Card Content -->
          <div class="card-content">
            <p class="message-text">{{ announcement.content }}</p>
          </div>

          <!-- Card Footer -->
          <div class="card-footer">
            <div class="reactions">
              <button v-for="(emoji, reactionType) in reactionTypes" :key="reactionType"
                @click="handleReaction(announcement.id, reactionType)"
                @mousedown="startLongPress(announcement.id, reactionType)"
                @mouseup="endLongPress"
                @mouseleave="endLongPress"
                class="reaction-btn"
                :class="{ 'active': announcement.user_reaction === reactionType }"
              >
                {{ emoji }} {{ getReactionCount(announcement, reactionType) }}
              </button>
            </div>
            <div class="status-actions">
              <button v-if="!announcement.user_viewed" @click="markAsViewed(announcement.id)" class="btn-read">
                Mark Read
              </button>
              <span v-else class="read-indicator">Read</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modals -->
    <div v-if="showViewersModal" class="modal-overlay" @click="closeViewersModal">
      <div class="modal-card" @click.stop>
        <div class="modal-header">
          <h3>Message Readers</h3>
          <button @click="closeViewersModal" class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
          <div class="viewers-stats">
            <div class="stat-item">
              <span class="stat-number">{{ viewersData.total_viewed }}</span>
              <span class="stat-label">Read</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">{{ viewersData.non_viewers?.length || 0 }}</span>
              <span class="stat-label">Unread</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">{{ viewersData.total_target_users }}</span>
              <span class="stat-label">Total</span>
            </div>
          </div>
          <div class="viewers-sections">
            <div v-if="viewersData.viewers?.length > 0" class="viewers-section">
              <h4>Read by:</h4>
              <div class="user-list">
                <div v-for="user in viewersData.viewers" :key="user.id" class="user-item read">
                  <div class="user-avatar">
                    {{ getInitials(user.name) }}
                  </div>
                  <div class="user-details">
                    <span class="user-name">{{ user.name }}</span>
                    <span class="user-role">{{ user.role }}</span>
                  </div>
                </div>
              </div>
            </div>
            <div v-if="viewersData.non_viewers?.length > 0" class="viewers-section">
              <h4>Not read by:</h4>
              <div class="user-list">
                <div v-for="user in viewersData.non_viewers" :key="user.id" class="user-item unread">
                  <div class="user-avatar">
                    {{ getInitials(user.name) }}
                  </div>
                  <div class="user-details">
                    <span class="user-name">{{ user.name }}</span>
                    <span class="user-role">{{ user.role }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="showUsersModal" class="modal-overlay" @click="closeUsersModal">
      <div class="modal-card" @click.stop>
        <div class="modal-header">
          <h3>Users who reacted with {{ reactionTypes[selectedReaction] }}</h3>
          <button @click="closeUsersModal" class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
          <div v-if="reactionUsers.length === 0" class="empty-reactions">No users found</div>
          <div v-else class="reaction-users-list">
            <div v-for="user in reactionUsers" :key="user.user_id" class="reaction-user-item">
              <div class="user-avatar">
                {{ getInitials(user.name) }}
              </div>
              <div class="user-details">
                <span class="user-name">{{ user.name }}</span>
                <span class="user-role">{{ user.role || 'User' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'InboxComponent',
  props: {
    user: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      announcements: [],
      loading: false,
      searchQuery: '',
      audienceFilter: '',
      viewedFilter: '',
      unviewedCount: 0,
      showCreateForm: false,
      newAnnouncement: {
        title: '',
        content: '',
        target_audience: 'All'
      },
      reactionTypes: {
        like: '👍',
        dislike: '👎',
        love: '❤️',
        haha: '😂',
        wow: '😮',
        sad: '😢',
        angry: '😡'
      },
      showUsersModal: false,
      selectedReaction: '',
      selectedAnnouncementId: null,
      reactionUsers: [],
      showViewersModal: false,
      viewersData: {},
      longPressTimer: null,
      searchTimer: null
    }
  },
  watch: {
    user: {
      handler(newUser) {
        if (newUser && newUser.id) {
          this.loadAnnouncements();
          this.loadUnviewedCount();
        }
      },
      immediate: true,
      deep: true
    },
    unviewedCount(newCount) {
      this.$emit('unviewed-change', newCount > 0);
    }
  },
  mounted() {
    if (this.user && this.user.id) {
      this.loadAnnouncements();
      this.loadUnviewedCount();
    }
  },
  methods: {
    async loadAnnouncements() {
      if (!this.user || !this.user.id) return;
      this.loading = true;
      try {
        const params = { role: this.user.role, user_id: this.user.id };
        if (this.searchQuery.trim()) params.search = this.searchQuery.trim();
        if (this.audienceFilter) params.audience = this.audienceFilter;
        if (this.viewedFilter) params.viewed = this.viewedFilter;
        const response = await axios.get('/api/announcements', { params });
        this.announcements = response.data || [];
        this.loadUnviewedCount();
      } catch (error) {
        console.error('Error loading announcements:', error);
        this.announcements = [];
      } finally {
        this.loading = false;
      }
    },
    async loadUnviewedCount() {
      if (!this.user || !this.user.id) return;
      try {
        const params = { role: this.user.role, user_id: this.user.id };
        const response = await axios.get('/api/announcements/unviewed-count', { params });
        this.unviewedCount = response.data.unviewed_count || 0;
      } catch (error) {
        console.error('Error loading unviewed count:', error);
        this.unviewedCount = 0;
      }
    },
    async createAnnouncement() {
      if (!this.user || !this.user.id) {
        alert('User information not available');
        return;
      }
      try {
        const data = {
          title: this.newAnnouncement.title,
          content: this.newAnnouncement.content,
          target_audience: this.newAnnouncement.target_audience,
          created_by: this.user.id
        };
        const response = await axios.post('/api/announcements', data);
        if (response.status === 200 || response.status === 201) {
          this.showCreateForm = false;
          this.newAnnouncement = { title: '', content: '', target_audience: 'All' };
          await this.loadAnnouncements();
        }
      } catch (error) {
        console.error('Error creating announcement:', error);
        alert('Error creating announcement: ' + (error.response?.data?.message || error.message));
      }
    },
    async handleReaction(announcementId, reactionType) {
      if (!this.user || !this.user.id || !announcementId) return;
      try {
        const data = {
          announcement_id: parseInt(announcementId),
          user_id: parseInt(this.user.id),
          reaction_type: reactionType
        };
        await axios.post('/api/announcements/react', data);
        await this.loadAnnouncements();
      } catch (error) {
        console.error('Error handling reaction:', error);
        alert('Error with reaction: ' + (error.response?.data?.message || error.message));
      }
    },
    async markAsViewed(announcementId) {
      if (!this.user || !this.user.id) return;
      try {
        const data = {
          announcement_id: parseInt(announcementId),
          user_id: parseInt(this.user.id)
        };
        const response = await axios.post('/api/announcements/view', data);
        if (response.status === 200) {
          await this.loadAnnouncements();
          await this.loadUnviewedCount();
        }
      } catch (error) {
        console.error('Error marking as viewed:', error);
      }
    },
    async markAllAsViewed() {
      if (!this.user || !this.user.id) return;
      try {
        const data = {
          user_id: parseInt(this.user.id),
          role: this.user.role
        };
        const response = await axios.post('/api/announcements/view-all', data);
        if (response.status === 200) {
          await this.loadAnnouncements();
          await this.loadUnviewedCount();
        }
      } catch (error) {
        console.error('Error marking all as viewed:', error);
      }
    },
    async showViewers(announcementId) {
      try {
        const response = await axios.get(`/api/announcements/${announcementId}/viewers`);
        this.viewersData = response.data;
        this.showViewersModal = true;
      } catch (error) {
        console.error('Error loading viewers:', error);
      }
    },
    closeViewersModal() {
      this.showViewersModal = false;
      this.viewersData = {};
    },
    startLongPress(announcementId, reactionType) {
      this.longPressTimer = setTimeout(() => {
        this.showReactionUsers(announcementId, reactionType);
      }, 500);
    },
    endLongPress() {
      if (this.longPressTimer) {
        clearTimeout(this.longPressTimer);
        this.longPressTimer = null;
      }
    },
    async showReactionUsers(announcementId, reactionType) {
      try {
        const response = await axios.get(`/api/announcements/${announcementId}/reaction-users/${reactionType}`);
        this.reactionUsers = response.data || [];
        this.selectedReaction = reactionType;
        this.selectedAnnouncementId = announcementId;
        this.showUsersModal = true;
      } catch (error) {
        console.error('Error loading reaction users:', error);
        this.reactionUsers = [];
      }
    },
    closeUsersModal() {
      this.showUsersModal = false;
      this.selectedReaction = '';
      this.selectedAnnouncementId = null;
      this.reactionUsers = [];
    },
    handleSearch() {
      clearTimeout(this.searchTimer);
      this.searchTimer = setTimeout(() => {
        this.loadAnnouncements();
      }, 500);
    },
    getReactionCount(announcement, reactionType) {
      if (!announcement.reaction_counts) return 0;
      return announcement.reaction_counts[reactionType] || 0;
    },
    getInitials(name) {
      if (!name) return '';
      return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    },
    formatDate(dateString) {
      if (!dateString) return '';
      const date = new Date(dateString);
      return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
    }
  }
}
</script>

<style>
/* Global reset to remove white borders/strips and enforce page background */
html, body, #app, #root, .app {
  height: 100%;
  min-height: 100vh;
  margin: 0 !important;
  padding: 0 !important;
  background: rgba(31, 41, 55, 0.95) !important;
  background-color: rgba(31, 41, 55, 0.95) !important;
  color-scheme: dark;
}

/* Make sure all elements obey consistent box-sizing */
*, *::before, *::after {
  box-sizing: border-box;
}
</style>

<style scoped>
.inbox-container {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 2rem;
  background: rgba(31, 41, 55, 0.95);
  min-height: 100vh;
  color: #e5e7eb;
}

/* Header */
.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  padding: 1.5rem;
  background: #be185d;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(190, 24, 93, 0.22);
  border: 1px solid rgba(190, 24, 93, 0.25);
}

.header-content {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.page-title {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1.5rem;
  font-weight: 700;
  color: #FFFFFF;
  margin: 0;
  position: relative;
}

.title-icon {
  width: 24px;
  height: 24px;
  color: #FFFFFF;
}

.notification-dot {
  background: #FFFFFF;
  color: #be185d;
  border-radius: 50%;
  padding: 2px 6px;
  font-size: 12px;
  margin-left: 10px;
  animation: pulse 2s infinite;
  font-weight: 600;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.7; }
}

.announcement-stats {
  display: flex;
  gap: 0.5rem;
}

.stat-badge {
  background: linear-gradient(135deg, #a21658, #be185d);
  color: #FFFFFF;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
  border: 1px solid rgba(190, 24, 93, 0.4);
}

.unread-badge {
  background: #FFFFFF;
  color: #be185d;
  font-weight: 600;
}

.admin-controls {
  display: flex;
  align-items: center;
}

.btn-create {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: linear-gradient(135deg, #a21658, #be185d);
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 4px 15px rgba(190, 24, 93, 0.4);
}

.btn-create:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(190, 24, 93, 0.5);
}

.btn-create svg {
  width: 16px;
  height: 16px;
}

.create-form-card {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(190, 24, 93, 0.22);
  border: 1px solid rgba(190, 24, 93, 0.25);
  margin-bottom: 2rem;
  overflow: hidden;
}

.form-header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: #be185d;
}

.form-header h3 {
  margin: 0;
  color: #ffffff;
  font-weight: 600;
}

.create-form {
  padding: 1.5rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  color: #f472b6;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.form-input, .form-textarea, .form-select {
  padding: 0.75rem;
  border: 1px solid rgba(190, 24, 93, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  transition: all 0.2s;
  background: #1f2937;
  color: #e5e7eb;
}

.form-input::placeholder {
  color: #9ca3af;
}

.form-input:focus, .form-textarea:focus, .form-select:focus {
  outline: none;
  border-color: #f472b6;
  box-shadow: 0 0 0 3px rgba(190, 24, 93, 0.2);
  background: #111827;
}

.form-select option {
  background: #111827;
  color: #e5e7eb;
}

.form-actions {
  display: flex;
  gap: 0.75rem;
  margin-top: 1.5rem;
  padding-top: 1rem;
  border-top: 1px solid rgba(190, 24, 93, 0.3);
}

.btn-primary {
  padding: 0.75rem 1.5rem;
  background: linear-gradient(135deg, #a21658, #be185d);
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 4px 15px rgba(190, 24, 93, 0.4);
}

.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(190, 24, 93, 0.5);
}

.btn-secondary {
  padding: 0.75rem 1.5rem;
  background: rgba(75, 85, 99, 0.6);
  color: #d1d5db;
  border: 1px solid rgba(75, 85, 99, 0.8);
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  backdrop-filter: blur(10px);
}

.btn-secondary:hover {
  background: rgba(75, 85, 99, 0.8);
  color: #f3f4f6;
}

.filters-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 8px 32px rgba(190, 24, 93, 0.22);
  border: 1px solid rgba(190, 24, 93, 0.25);
}

.filter-group {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.search-wrapper {
  position: relative;
  flex: 1;
  max-width: 400px;
}

.search-icon {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  width: 18px;
  height: 18px;
  color: #f472b6;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 3rem;
  border: 1px solid rgba(190, 24, 93, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  transition: all 0.2s;
  background: #1f2937;
  color: #e5e7eb;
}

.search-input::placeholder {
  color: #9ca3af;
}

.search-input:focus {
  outline: none;
  border-color: #f472b6;
  box-shadow: 0 0 0 3px rgba(190, 24, 93, 0.2);
  background: #111827;
}

.filter-controls {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.filter-select {
  padding: 0.75rem;
  border: 1px solid rgba(190, 24, 93, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  color: #e5e7eb;
  background: #1f2937;
  cursor: pointer;
  transition: all 0.2s;
}

.filter-select:focus {
  outline: none;
  border-color: #f472b6;
  box-shadow: 0 0 0 3px rgba(190, 24, 93, 0.2);
  background: #111827;
}

.filter-select option {
  background: #111827;
  color: #e5e7eb;
}

.btn-mark-all {
  padding: 0.75rem 1rem;
  background: rgba(190, 24, 93, 0.2);
  color: #f472b6;
  border: 1px solid rgba(190, 24, 93, 0.4);
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-mark-all:hover {
  background: rgba(190, 24, 93, 0.3);
  border-color: #be185d;
}

.messages-container {
  min-height: 400px;
}

.loading-state, .empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 3rem;
  color: #9ca3af;
  background: #111827;
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(190, 24, 93, 0.22);
  border: 1px solid rgba(190, 24, 93, 0.25);
}

.loading-icon, .empty-icon {
  width: 48px;
  height: 48px;
  margin-bottom: 1rem;
  color: #be185d;
}

.loading-icon {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.messages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 1.5rem;
}

.message-card {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 8px 32px rgba(190, 24, 93, 0.22);
  border: 1px solid rgba(190, 24, 93, 0.25);
  transition: all 0.2s;
  display: flex;
  flex-direction: column;
  min-height: 200px;
}

.message-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 40px rgba(190, 24, 93, 0.3);
}

.message-card.unread {
  border-left: 4px solid #be185d;
  background: linear-gradient(135deg, rgba(190, 24, 93, 0.1), #111827);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 1rem;
  border-bottom: 1px solid rgba(190, 24, 93, 0.3);
  padding-bottom: 1rem;
}

.message-meta {
  flex: 1;
}

.message-title {
  font-weight: 600;
  color: #e5e7eb;
  font-size: 1rem;
  display: block;
  margin-bottom: 0.5rem;
  line-height: 1.4;
}

.meta-info {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.creator {
  color: #f472b6;
  font-size: 0.875rem;
  font-weight: 500;
}

.date {
  color: #9ca3af;
  font-size: 0.75rem;
}

.header-actions {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.5rem;
}

.audience-badge {
  background: rgba(190, 24, 93, 0.2);
  color: #f472b6;
  padding: 0.25rem 0.75rem;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 500;
  border: 1px solid rgba(190, 24, 93, 0.4);
}

.admin-actions {
  display: flex;
}

.btn-icon {
  padding: 0.5rem;
  background: rgba(190, 24, 93, 0.2);
  border: 1px solid rgba(190, 24, 93, 0.4);
  color: #f472b6;
  cursor: pointer;
  border-radius: 6px;
  transition: all 0.2s;
}

.btn-icon:hover {
  background: rgba(190, 24, 93, 0.3);
  color: #be185d;
  transform: scale(1.05);
}

.btn-icon svg {
  width: 16px;
  height: 16px;
}

.card-content {
  flex: 1;
  margin-bottom: 1rem;
}

.message-text {
  color: #d1d5db;
  line-height: 1.5;
  font-size: 0.875rem;
  margin: 0;
  display: -webkit-box;
  -webkit-line-clamp: 4;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

.card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-top: 1px solid rgba(190, 24, 93, 0.3);
  padding-top: 1rem;
  gap: 1rem;
}

.reactions {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
  flex: 1;
}

.reaction-btn {
  background: rgba(31, 41, 55, 0.8);
  border: 1px solid rgba(190, 24, 93, 0.3);
  border-radius: 16px;
  padding: 0.25rem 0.75rem;
  font-size: 0.75rem;
  cursor: pointer;
  transition: all 0.2s;
  user-select: none;
  color: #d1d5db;
  backdrop-filter: blur(10px);
}

.reaction-btn:hover {
  background: rgba(190, 24, 93, 0.2);
  border-color: rgba(190, 24, 93, 0.5);
  color: #f472b6;
}

.reaction-btn.active {
  background: linear-gradient(135deg, #a21658, #be185d);
  color: white;
  border-color: #be185d;
  transform: scale(1.05);
  box-shadow: 0 4px 15px rgba(190, 24, 93, 0.4);
}

.status-actions {
  display: flex;
  align-items: center;
}

.btn-read {
  padding: 0.375rem 0.75rem;
  background: rgba(190, 24, 93, 0.2);
  color: #f472b6;
  border: 1px solid rgba(190, 24, 93, 0.4);
  border-radius: 6px;
  font-size: 0.75rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-read:hover {
  background: rgba(190, 24, 93, 0.3);
  border-color: #be185d;
}

.read-indicator {
  color: #10b981;
  font-size: 0.75rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 0.25rem;
}

.read-indicator::before {
  content: "✓";
  color: #10b981;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.9);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 2rem;
}

.modal-card {
  background: rgba(17, 24, 39, 0.95);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(190, 24, 93, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(190, 24, 93, 0.5);
  max-width: 500px;
  width: 100%;
  max-height: 80vh;
  overflow: hidden;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(190, 24, 93, 0.3);
  background: #be185d;
}

.modal-header h3 {
  margin: 0;
  color: #ffffff;
  font-weight: 600;
}

.modal-close {
  background: none;
  border: none;
  font-size: 24px;
  color: #ffffff;
  cursor: pointer;
  padding: 0.25rem;
  border-radius: 4px;
  transition: all 0.2s;
}

.modal-close:hover {
  background: rgba(255, 255, 255, 0.2);
}

.modal-body {
  padding: 1.5rem;
  max-height: 60vh;
  overflow-y: auto;
}

.viewers-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.stat-item {
  text-align: center;
  padding: 1rem;
  background: rgba(190, 24, 93, 0.1);
  border-radius: 8px;
  border: 1px solid rgba(190, 24, 93, 0.3);
}

.stat-number {
  display: block;
  font-size: 1.5rem;
  font-weight: 700;
  color: #f472b6;
  margin-bottom: 0.25rem;
}

.stat-label {
  font-size: 0.875rem;
  color: #d1d5db;
  font-weight: 500;
}

.viewers-sections {
  margin-top: 1rem;
}

.viewers-section {
  margin-bottom: 1.5rem;
}

.viewers-section h4 {
  margin: 0 0 0.75rem 0;
  color: #e5e7eb;
  font-weight: 600;
  font-size: 1rem;
}

.user-list {
  max-height: 200px;
  overflow-y: auto;
  border: 1px solid rgba(190, 24, 93, 0.3);
  border-radius: 8px;
}

.user-item {
  padding: 0.75rem;
  border-bottom: 1px solid rgba(190, 24, 93, 0.2);
  font-size: 0.875rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.user-item:last-child {
  border-bottom: none;
}

.user-item.read {
  background: rgba(16, 185, 129, 0.1);
  border-bottom-color: rgba(16, 185, 129, 0.2);
}

.user-item.unread {
  background: rgba(239, 68, 68, 0.1);
  border-bottom-color: rgba(239, 68, 68, 0.2);
}

.user-avatar {
  width: 32px;
  height: 32px;
  background: linear-gradient(135deg, #a21658, #be185d);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 0.75rem;
  flex-shrink: 0;
}

.user-details {
  display: flex;
  flex-direction: column;
  min-width: 0;
  flex: 1;
}

.user-name {
  font-weight: 500;
  color: #e5e7eb;
  font-size: 0.875rem;
}

.user-role {
  color: #9ca3af;
  font-size: 0.75rem;
}

.user-item.read .user-name {
  color: #10b981;
}

.user-item.unread .user-name {
  color: #ef4444;
}

.empty-reactions {
  text-align: center;
  color: #9ca3af;
  padding: 2rem;
  font-style: italic;
}

.reaction-users-list {
  max-height: 300px;
  overflow-y: auto;
  border: 1px solid rgba(190, 24, 93, 0.3);
  border-radius: 8px;
}

.reaction-user-item {
  padding: 0.75rem;
  border-bottom: 1px solid rgba(190, 24, 93, 0.2);
  display: flex;
  align-items: center;
  gap: 0.75rem;
  transition: all 0.2s;
}

.reaction-user-item:last-child {
  border-bottom: none;
}

.reaction-user-item:hover {
  background: rgba(190, 24, 93, 0.1);
}

@media (max-width: 768px) {
  .inbox-container {
    padding: 1rem;
  }
  
  .header-section {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .filter-group {
    flex-direction: column;
    align-items: stretch;
    gap: 1rem;
  }
  
  .filter-controls {
    flex-wrap: wrap;
  }
  
  .form-row {
    grid-template-columns: 1fr;
  }
  
  .messages-grid {
    grid-template-columns: 1fr;
  }
  
  .card-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.75rem;
  }
  
  .header-actions {
    flex-direction: row;
    align-items: center;
    align-self: stretch;
    justify-content: space-between;
  }
  
  .card-footer {
    flex-direction: column;
    align-items: stretch;
    gap: 0.75rem;
  }
  
  .reactions {
    justify-content: center;
  }
  
  .viewers-stats {
    grid-template-columns: 1fr;
  }
  
  .modal-overlay {
    padding: 1rem;
  }
}
</style>