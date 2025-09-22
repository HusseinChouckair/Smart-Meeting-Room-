<template>
  <div class="meetings-container">
    <!-- Header Section -->
    <div class="header-section">
      <div class="header-content">
        <h2 class="page-title">
          <svg class="title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 12l6-6m0 0l-6-6m6 6H6" />
          </svg>
          Meeting Management
        </h2>
        <div class="meeting-stats">
          <span class="stat-badge">{{ filteredMeetings.length }} Meetings</span>
          <span v-if="showPastMeetings" class="stat-badge past-badge">Past</span>
          <span v-else class="stat-badge current-badge">Current</span>
        </div>
      </div>
      
      <!-- Admin Controls -->
      <div v-if="isAdmin" class="admin-controls">
        <div class="view-toggle">
          <button @click="showCurrentMeetings" :class="['toggle-btn', { active: !showPastMeetings }]">
            Current
          </button>
          <button @click="showPastMeetingsView" :class="['toggle-btn', { active: showPastMeetings }]">
            Past
          </button>
        </div>
      </div>
    </div>

    <!-- Filters Section -->
    <div class="filters-container">
      <div class="filter-group">
        <div class="search-wrapper">
          <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input type="text" v-model="searchQuery" placeholder="Search meetings by title or organizer..." class="search-input" />
        </div>
        
        <div class="date-filter-group">
          <input type="date" v-model="dateFilter" class="date-filter" title="Filter by date" />
          <button v-if="dateFilter" @click="clearDateFilter" class="clear-filter-btn" title="Clear date filter">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Booking Info Overlay -->
    <div v-if="selectedBooking" class="booking-overlay">
      <div class="booking-info-card">
        <div class="booking-info-header">
          <h3 class="booking-info-title">
            <svg class="booking-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Booking Information
          </h3>
          <button @click="selectedBooking = null" class="btn-close">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="booking-info-content">
          <div class="info-grid">
            <div class="info-item">
              <span class="info-label">Booking ID</span>
              <span class="info-value">{{ selectedBooking.BookingID }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Meeting ID</span>
              <span class="info-value">{{ selectedBooking.MeetingID }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Room ID</span>
              <span class="info-value">{{ selectedBooking.RoomID }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">User ID</span>
              <span class="info-value">{{ selectedBooking.UserID }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Meetings Table -->
    <div class="table-container">
      <div class="table-wrapper">
        <table class="meetings-table">
          <thead>
            <tr class="table-header">
              <th>ID</th>
              <th>Meeting</th>
              <th>Schedule</th>
              <th>Organizer</th>
              <th>Attendees</th>
              <th v-if="isAdmin">Info</th>
              <th v-if="isAdmin && !showPastMeetings">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="meeting in filteredMeetings" :key="meeting.MeetingID" class="table-row">
              <td class="meeting-id">{{ meeting.MeetingID }}</td>
              <td class="meeting-info">
                <div class="meeting-details">
                  <div class="meeting-avatar">{{ getMeetingInitials(meeting.Title) }}</div>
                  <div class="meeting-content">
                    <span class="meeting-title">{{ meeting.Title }}</span>
                    <span class="meeting-agenda">{{ meeting.Agenda }}</span>
                  </div>
                </div>
              </td>
              <td class="meeting-schedule">
                <div class="schedule-info">
                  <div class="schedule-date">{{ formatDate(meeting.StartTime) }}</div>
                  <div class="schedule-time">{{ formatTime(meeting.StartTime) }} - {{ formatTime(meeting.EndTime) }}</div>
                </div>
              </td>
              <td class="meeting-organizer">
                <span class="organizer-name">{{ meeting.Organizer }}</span>
              </td>
              <td class="attendees-cell">
                <button @click="viewAttendees(meeting)" class="btn-view-attendees">
                  <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  View
                </button>
              </td>
              <td v-if="isAdmin" class="info-cell">
                <button @click="showBookingInfo(meeting)" class="btn-info" title="View Booking Info">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </button>
              </td>
              <td v-if="isAdmin && !showPastMeetings" class="actions-cell">
                <button @click="confirmCancelMeeting(meeting)" class="btn-cancel" title="Cancel Meeting" :disabled="cancelling === meeting.MeetingID">
                  <svg v-if="cancelling === meeting.MeetingID" class="loading-spinner" fill="none" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.25"/>
                    <path fill="currentColor" opacity="0.75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                  </svg>
                  <svg v-else fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </td>
            </tr>
            <tr v-if="filteredMeetings.length === 0">
              <td :colspan="getColspan()" class="empty-state">
                <div class="empty-content">
                  <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 12l6-6m0 0l-6-6m6 6H6" />
                  </svg>
                  <p>{{ getEmptyMessage() }}</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Attendee Viewer Modal -->
    <div v-if="showAttendeeViewerModal" class="attendee-modal-overlay">
      <div class="attendee-modal">
        <div class="attendee-modal-header">
          <h3 class="modal-title">
            <svg class="modal-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Meeting Attendees - {{ viewingMeeting?.Title || 'Meeting' }}
          </h3>
        </div>
        
        <div class="attendee-modal-content">
          <div v-if="loadingAttendees" class="loading-state">
            <div class="spinner-large"></div>
            <p>Loading attendees...</p>
          </div>
          
          <div v-else-if="viewingAttendees.length > 0" class="attendee-viewer-content">
            <div class="attendee-count">
              <span class="attendee-count-badge">{{ viewingAttendees.length }} Attendee{{ viewingAttendees.length !== 1 ? 's' : '' }}</span>
            </div>
            
            <div class="attendee-table-wrapper">
              <table class="attendee-table">
                <thead>
                  <tr class="attendee-table-header">
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="attendee in viewingAttendees" :key="attendee.id" class="attendee-table-row">
                    <td class="modal-user-info">
                      <div class="modal-user-avatar">{{ getInitials(attendee.name) }}</div>
                      <div class="modal-user-details">
                        <span class="modal-user-name">
                          {{ attendee.name }}
                          <span v-if="isOrganizer(attendee)" class="organizer-badge">(Organizer)</span>
                        </span>
                      </div>
                    </td>
                    <td class="modal-user-email">{{ attendee.email }}</td>
                    <td>
                      <span :class="getRoleBadgeClass(attendee.role)" class="modal-role-badge">
                        {{ attendee.role }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          
          <div v-else class="modal-empty-state">
            <div class="modal-empty-content">
              <p>No attendees found for this meeting</p>
            </div>
          </div>
        </div>
        
        <div class="attendee-modal-actions">
          <button @click="closeAttendeeViewer" class="btn-modal-cancel">Close</button>
        </div>
      </div>
    </div>

    <!-- Cancel Confirmation Modal -->
    <div v-if="showCancelModal" class="cancel-modal-overlay">
      <div class="cancel-modal">
        <div class="cancel-modal-header">
          <div class="cancel-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </div>
        </div>
        <div class="cancel-modal-content">
          <h3>Cancel Meeting</h3>
          <p>Are you sure you want to cancel the meeting <strong>"{{ meetingToCancel?.Title }}"</strong>?</p>
          <p class="warning-text">This action cannot be undone and all attendees will be notified.</p>
        </div>
        <div class="cancel-modal-actions">
          <button @click="cancelCancelOperation" class="btn-secondary">Cancel</button>
          <button @click="executeCancel" class="btn-confirm-cancel" :disabled="cancelling">
            <svg v-if="cancelling" class="loading-spinner" fill="none" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.25"/>
              <path fill="currentColor" opacity="0.75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            <span v-else>Cancel Meeting</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  props: ['loggedInRole'],
  data() {
    return {
      meetings: [],
      selectedBooking: null,
      showPastMeetings: false,
      cancelling: null,
      searchQuery: '',
      dateFilter: '',
      showCancelModal: false,
      meetingToCancel: null,
      // Attendee viewer properties
      showAttendeeViewerModal: false,
      viewingMeeting: null,
      viewingAttendees: [],
      loadingAttendees: false
    };
  },
  computed: {
    isAdmin() {
      return this.loggedInRole === 'Admin';
    },
    filteredMeetings() {
      return this.meetings.filter(meeting => {
        const matchesSearch = meeting.Title.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
          meeting.Organizer.toLowerCase().includes(this.searchQuery.toLowerCase());
        const matchesDate = this.dateFilter ? meeting.StartTime.startsWith(this.dateFilter) : true;
        return matchesSearch && matchesDate;
      });
    }
  },
  methods: {
    async fetchMeetings() {
      try {
        const { data } = await axios.get('/api/meetings');
        this.meetings = data;
      } catch (err) {
        console.error(err);
      }
    },
    async fetchPastMeetings() {
      try {
        const { data } = await axios.get('/api/meetings/past');
        this.meetings = data;
      } catch (err) {
        console.error(err);
      }
    },
    async showCurrentMeetings() {
      this.showPastMeetings = false;
      await this.fetchMeetings();
      this.selectedBooking = null;
      this.searchQuery = '';
      this.dateFilter = '';
    },
    async showPastMeetingsView() {
      this.showPastMeetings = true;
      await this.fetchPastMeetings();
      this.selectedBooking = null;
      this.searchQuery = '';
      this.dateFilter = '';
    },
    async showBookingInfo(meeting) {
      try {
        const { data } = await axios.get(`/api/booking/${meeting.BookingID}`);
        this.selectedBooking = {
          BookingID: data.BookingID,
          MeetingID: meeting.MeetingID,
          RoomID: data.RoomID,
          UserID: data.UserID
        };
      } catch (err) {
        console.error(err);
      }
    },
    async viewAttendees(meeting) {
      this.viewingMeeting = meeting;
      this.viewingAttendees = [];
      this.loadingAttendees = true;
      this.showAttendeeViewerModal = true;
      
      try {
        const response = await axios.get(`/api/booking/${meeting.BookingID}/attendees`);
        this.viewingAttendees = response.data;
      } catch (error) {
        console.error('Failed to fetch attendees:', error);
        this.viewingAttendees = [];
      } finally {
        this.loadingAttendees = false;
      }
    },
    closeAttendeeViewer() {
      this.showAttendeeViewerModal = false;
      this.viewingMeeting = null;
      this.viewingAttendees = [];
      this.loadingAttendees = false;
    },
    isOrganizer(attendee) {
      return this.viewingMeeting && attendee.name === this.viewingMeeting.Organizer;
    },
    getInitials(name) {
      return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    },
    getRoleBadgeClass(role) {
      const classes = {
        'Admin': 'role-admin',
        'Employee': 'role-employee',
        'Guest': 'role-guest'
      };
      return classes[role] || 'role-default';
    },
    confirmCancelMeeting(meeting) {
      this.meetingToCancel = meeting;
      this.showCancelModal = true;
    },
    cancelCancelOperation() {
      this.showCancelModal = false;
      this.meetingToCancel = null;
    },
    async executeCancel() {
      if (!this.meetingToCancel) return;
      
      this.cancelling = this.meetingToCancel.MeetingID;
      try {
        await axios.post(`/api/meeting/cancel/${this.meetingToCancel.MeetingID}`);
        await this.fetchMeetings();
        if (this.selectedBooking && this.selectedBooking.MeetingID === this.meetingToCancel.MeetingID) {
          this.selectedBooking = null;
        }
        this.cancelCancelOperation();
        // Success handled by UI feedback instead of alert
      } catch (err) {
        console.error(err);
        alert('Error cancelling meeting. Please try again.');
      } finally {
        this.cancelling = null;
      }
    },
    clearDateFilter() { this.dateFilter = ''; },
    getMeetingInitials(title) {
      return title.split(' ').map(word => word[0]).join('').toUpperCase().slice(0, 2);
    },
    formatDate(dateTime) {
      return new Date(dateTime).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    },
    formatTime(dateTime) {
      return new Date(dateTime).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    },
    getColspan() { 
      // Base columns: ID, Meeting, Schedule, Organizer, Attendees = 5
      // + Info column if admin = 6
      // + Actions column if admin and not past meetings = 7
      let cols = 5;
      if (this.isAdmin) cols++;
      if (this.isAdmin && !this.showPastMeetings) cols++;
      return cols;
    },
    getEmptyMessage() {
      const type = this.showPastMeetings ? 'past' : 'current';
      return `No ${type} confirmed meetings found matching your criteria`;
    }
  },
  mounted() { this.fetchMeetings(); }
};
</script>

<!-- GLOBAL RESET: paste this once, BEFORE your <style scoped> -->
<style>
/* Global reset to remove white borders/strips and enforce page background */
html, body, #app, #root, .app {
  height: 100%;
  min-height: 100vh;
  margin: 0 !important;
  padding: 0 !important;
  background: #1f2937 !important;
  background-color: #1f2937 !important;
  color-scheme: dark;
}

/* Make sure all elements obey consistent box-sizing */
*, *::before, *::after {
  box-sizing: border-box;
}
</style>

<style scoped>
.meetings-container {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 2rem;
  background: rgba(31, 41, 55, 0.95);
  min-height: 100vh;
  color: #e5e7eb;
  position: relative;
}

/* Spinner */
.spinner-large {
  width: 32px;
  height: 32px;
  border: 3px solid rgba(251, 124, 29, 0.3);
  border-top: 3px solid #fb7c1d;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}

/* Loading State */
.loading-state {
  text-align: center;
  padding: 2rem;
  color: #9ca3af;
}

/* Attendee Count */
.attendee-count {
  margin-bottom: 1.5rem;
  text-align: center;
}

.attendee-count-badge {
  background: linear-gradient(135deg, #fb7c1d, #ea580c);
  color: #ffffff;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
  border: 1px solid rgba(251, 124, 29, 0.4);
}

/* Organizer Badge */
.organizer-badge {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
  padding: 0.125rem 0.375rem;
  border-radius: 12px;
  font-size: 0.6rem;
  font-weight: 600;
  margin-left: 0.5rem;
}

/* Modal User Details */
.modal-user-details {
  display: flex;
  flex-direction: column;
  gap: 0.125rem;
}

/* View Attendees Button */
.btn-view-attendees {
  background: rgba(251, 124, 29, 0.1);
  color: #fb9560;
  border: 1px solid rgba(251, 124, 29, 0.35);
  padding: 0.375rem 0.5rem;
  border-radius: 4px;
  font-size: 0.75rem;
  font-weight: 500;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.25rem;
  transition: all 0.2s;
}

.btn-view-attendees:hover {
  background: rgba(251, 124, 29, 0.15);
  border-color: #fb9560;
  transform: translateY(-1px);
}

.btn-icon {
  width: 14px;
  height: 14px;
}

/* Header */
.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  padding: 1.5rem;
  background: #fb7c1d;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(251, 124, 29, 0.22);
  border: 1px solid rgba(251, 124, 29, 0.25);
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
}

.title-icon {
  width: 24px;
  height: 24px;
  color: #FFFFFF;
}

.meeting-stats {
  display: flex;
  gap: 0.5rem;
}

.stat-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
}

.stat-badge:first-child {
  background: linear-gradient(135deg, #ea580c, #dc2626);
  color: #FFFFFF;
  border: 1px solid rgba(251, 124, 29, 0.4);
}

.current-badge {
  background: linear-gradient(135deg, #ea580c, #dc2626);
  color: #FFFFFF;
  border: 1px solid rgba(251, 124, 29, 0.4);
}

.past-badge {
  background: rgba(75, 85, 99, 0.6);
  color: #d1d5db;
  border: 1px solid rgba(75, 85, 99, 0.8);
}

.admin-controls {
  display: flex;
  align-items: center;
}

.view-toggle {
  display: flex;
  background: rgba(0, 0, 0, 0.2);
  border-radius: 8px;
  padding: 2px;
  backdrop-filter: blur(10px);
}

.toggle-btn {
  padding: 0.5rem 1rem;
  border: none;
  background: transparent;
  color: #e5e7eb;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.2s;
  font-size: 0.875rem;
}

.toggle-btn.active {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.toggle-btn:hover:not(.active) {
  background: rgba(255, 255, 255, 0.1);
  color: #f3f4f6;
}

/* Filters */
.filters-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 8px 32px rgba(251, 124, 29, 0.22);
  border: 1px solid rgba(251, 124, 29, 0.25);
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
  width: 20px;
  height: 20px;
  color: #fb9560;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 3rem;
  border: 1px solid rgba(251, 124, 29, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  background: #1f2937;
  color: #e5e7eb;
  transition: all 0.2s;
}

.search-input::placeholder {
  color: #9ca3af;
}

.search-input:focus {
  outline: none;
  border-color: #fb9560;
  box-shadow: 0 0 0 3px rgba(251, 124, 29, 0.22);
  background: #111827;
}

.date-filter-group {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.date-filter {
  padding: 0.75rem;
  border: 1px solid rgba(251, 124, 29, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  min-width: 160px;
  background: #1f2937;
  color: #e5e7eb;
  transition: all 0.2s;
}

.date-filter:focus {
  outline: none;
  border-color: #fb9560;
  box-shadow: 0 0 0 3px rgba(251, 124, 29, 0.22);
  background: #111827;
}

.clear-filter-btn {
  padding: 0.75rem;
  border: none;
  background: rgba(239, 68, 68, 0.2);
  color: #fca5a5;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
  border: 1px solid rgba(239, 68, 68, 0.4);
}

.clear-filter-btn:hover {
  background: rgba(239, 68, 68, 0.3);
  transform: scale(1.05);
}

.clear-filter-btn svg {
  width: 16px;
  height: 16px;
}

/* Booking Overlay */
.booking-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.9);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: flex-start;
  justify-content: center;
  padding-top: 10vh;
  z-index: 1000;
}

.booking-info-card {
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(251, 124, 29, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(251, 124, 29, 0.5);
  max-width: 600px;
  width: 90%;
  max-height: 80vh;
  overflow: hidden;
}

.booking-info-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: #fb7c1d;
}

.booking-info-title {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1.25rem;
  font-weight: 600;
  color: #ffffff;
  margin: 0;
}

.booking-icon {
  width: 20px;
  height: 20px;
  color: #ffffff;
}

.btn-close {
  padding: 0.5rem;
  border: none;
  background: none;
  color: #ffffff;
  cursor: pointer;
  border-radius: 6px;
  transition: all 0.2s;
}

.btn-close:hover {
  background: rgba(255, 255, 255, 0.1);
  color: #ffffff;
}

.btn-close svg {
  width: 20px;
  height: 20px;
}

.booking-info-content {
  padding: 1.5rem;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
}

.info-item {
  display: flex;
  flex-direction: column;
}

.info-label {
  color: #fb9560;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.info-value {
  color: #e5e7eb;
  font-weight: 600;
  padding: 0.5rem;
  background: #1f2937;
  border-radius: 6px;
  border: 1px solid rgba(251, 124, 29, 0.35);
}

/* Table */
.table-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(251, 124, 29, 0.22);
  border: 1px solid rgba(251, 124, 29, 0.25);
}

.table-wrapper {
  overflow-x: auto;
  overscroll-behavior: contain;
  max-height: 600px;
  overflow-y: auto;
}

.meetings-table {
  width: 100%;
  border-collapse: collapse;
}

.table-header {
  background: #fb7c1d;
}

.meetings-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 700;
  color: #ffffff;
  border-bottom: none;
}

.table-row {
  transition: background-color 0.2s;
  border-bottom: 1px solid rgba(0, 0, 0, 0.5);
}

.table-row:hover {
  background: rgba(251, 124, 29, 0.08);
}

.meetings-table td {
  padding: 1rem;
  vertical-align: middle;
  color: #d1d5db;
}

.meeting-id {
  font-family: 'Monaco', monospace;
  color: #fb9560;
  font-size: 0.875rem;
  font-weight: 600;
}

.meeting-info {
  min-width: 300px;
}

.meeting-details {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.meeting-avatar {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #fb7c1d, #ea580c);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 0.875rem;
}

.meeting-content {
  display: flex;
  flex-direction: column;
}

.meeting-title {
  font-weight: 500;
  color: #e5e7eb;
  font-size: 0.925rem;
}

.meeting-agenda {
  color: #9ca3af;
  font-size: 0.825rem;
  margin-top: 2px;
}

.meeting-schedule {
  min-width: 140px;
}

.schedule-info {
  display: flex;
  flex-direction: column;
}

.schedule-date {
  font-weight: 500;
  color: #e5e7eb;
  font-size: 0.875rem;
}

.schedule-time {
  color: #9ca3af;
  font-size: 0.8rem;
  margin-top: 2px;
}

.organizer-name {
  color: #d1d5db;
  font-weight: 500;
}

.attendees-cell, .info-cell, .actions-cell {
  width: 60px;
}

.btn-info, .btn-cancel {
  padding: 0.5rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-info {
  background: rgba(251, 124, 29, 0.2);
  color: #fb9560;
  border: 1px solid rgba(251, 124, 29, 0.4);
}

.btn-info:hover {
  background: rgba(251, 124, 29, 0.3);
  transform: scale(1.05);
}

.btn-cancel {
  background: rgba(239, 68, 68, 0.2);
  color: #fca5a5;
  border: 1px solid rgba(239, 68, 68, 0.4);
}

.btn-cancel:hover:not(:disabled) {
 background: rgba(239, 68, 68, 0.3);
 transform: scale(1.05);
}

.btn-cancel:disabled {
 opacity: 0.6;
 cursor: not-allowed;
}

.btn-info svg, .btn-cancel svg {
 width: 16px;
 height: 16px;
}

.loading-spinner {
 animation: spin 1s linear infinite;
}

@keyframes spin {
 from { transform: rotate(0deg); }
 to { transform: rotate(360deg); }
}

.empty-state {
 padding: 3rem;
 text-align: center;
}

.empty-content {
 display: flex;
 flex-direction: column;
 align-items: center;
 gap: 1rem;
 color: #9ca3af;
}

.empty-icon {
 width: 48px;
 height: 48px;
}

/* Attendee Modal */
.attendee-modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.9);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.attendee-modal {
  background: rgba(17, 24, 39, 0.95);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(251, 124, 29, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(251, 124, 29, 0.5);
  width: 100%;
  max-width: 800px;
  max-height: 80vh;
  margin: 2rem;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.attendee-modal-header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: #fb7c1d;
}

.modal-title {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 1.25rem;
  font-weight: 600;
  color: #ffffff;
  margin: 0;
}

.modal-icon {
  width: 20px;
  height: 20px;
  color: #ffffff;
}

.attendee-modal-content {
  padding: 1.5rem;
  flex: 1;
  overflow-y: auto;
}

.attendee-table-wrapper {
  border: 1px solid rgba(251, 124, 29, 0.25);
  border-radius: 8px;
  overflow: hidden;
  max-height: 400px;
  overflow-y: auto;
}

.attendee-table {
  width: 100%;
  border-collapse: collapse;
}

.attendee-table-header {
  background: #fb9560;
}

.attendee-table th {
  padding: 1rem 0.75rem;
  text-align: left;
  font-weight: 700;
  color: #ffffff;
  border-bottom: none;
  font-size: 0.875rem;
}

.attendee-table-row {
  transition: background-color 0.3s ease;
  border-bottom: 1px solid rgba(0, 0, 0, 0.3);
}

.attendee-table-row:hover {
  background: rgba(251, 124, 29, 0.08);
}

.attendee-table td {
  padding: 0.75rem;
  vertical-align: middle;
  color: #d1d5db;
  font-size: 0.875rem;
}

.modal-user-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.modal-user-avatar {
  width: 32px;
  height: 32px;
  background: linear-gradient(135deg, #fb7c1d, #ea580c);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 0.75rem;
}

.modal-user-name {
  font-weight: 500;
  color: #e5e7eb;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.modal-user-email {
  color: #9ca3af;
  font-size: 0.875rem;
}

.modal-role-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 12px;
  font-size: 0.7rem;
  font-weight: 500;
}

.role-admin {
  background: rgba(239, 68, 68, 0.2);
  color: #fca5a5;
  border: 1px solid rgba(239, 68, 68, 0.4);
}

.role-employee {
  background: rgba(16, 185, 129, 0.2);
  color: #86efac;
  border: 1px solid rgba(16, 185, 129, 0.4);
}

.role-guest {
  background: rgba(107, 114, 128, 0.3);
  color: #d1d5db;
  border: 1px solid rgba(107, 114, 128, 0.4);
}

.modal-empty-state {
  padding: 2rem;
  text-align: center;
}

.modal-empty-content p {
  color: #9ca3af;
  font-style: italic;
  margin: 0;
}

.attendee-modal-actions {
  display: flex;
  gap: 1rem;
  padding: 1.5rem;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  justify-content: flex-end;
}

.btn-modal-cancel {
  padding: 0.75rem 1.5rem;
  background: rgba(75, 85, 99, 0.6);
  color: #d1d5db;
  border: 1px solid rgba(75, 85, 99, 0.8);
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-modal-cancel:hover {
  background: rgba(75, 85, 99, 0.8);
  color: #f3f4f6;
  transform: translateY(-1px);
}

/* Cancel Confirmation Modal */
.cancel-modal-overlay {
 position: fixed;
 inset: 0;
 background: rgba(0, 0, 0, 0.9);
 backdrop-filter: blur(8px);
 display: flex;
 align-items: center;
 justify-content: center;
 z-index: 1000;
}

.cancel-modal {
 background: rgba(0, 0, 0, 0.95);
 backdrop-filter: blur(20px);
 border: 1px solid rgba(251, 124, 29, 0.4);
 border-radius: 16px;
 box-shadow: 0 20px 60px rgba(251, 124, 29, 0.5);
 width: 100%;
 max-width: 420px;
 margin: 2rem;
 overflow: hidden;
}

.cancel-modal-header {
 display: flex;
 justify-content: center;
 align-items: center;
 padding: 2rem 2rem 0;
}

.cancel-icon {
 width: 64px;
 height: 64px;
 background: rgba(239, 68, 68, 0.2);
 border: 2px solid rgba(239, 68, 68, 0.4);
 border-radius: 50%;
 display: flex;
 align-items: center;
 justify-content: center;
 color: #fca5a5;
}

.cancel-icon svg {
 width: 28px;
 height: 28px;
}

.cancel-modal-content {
 padding: 1.5rem 2rem;
 text-align: center;
}

.cancel-modal-content h3 {
 margin: 0 0 1rem 0;
 font-size: 1.25rem;
 font-weight: 600;
 color: #fb9560;
}

.cancel-modal-content p {
 margin: 0 0 0.5rem 0;
 color: #d1d5db;
 line-height: 1.5;
}

.warning-text {
 color: #fca5a5;
 font-weight: 500;
 font-size: 0.9rem;
}

.cancel-modal-actions {
 display: flex;
 gap: 1rem;
 padding: 0 2rem 2rem;
}

.btn-secondary {
 flex: 1;
 padding: 0.75rem 1.5rem;
 background: rgba(75, 85, 99, 0.6);
 color: #d1d5db;
 border: 1px solid rgba(75, 85, 99, 0.8);
 border-radius: 8px;
 font-weight: 500;
 cursor: pointer;
 transition: all 0.2s;
}

.btn-secondary:hover {
 background: rgba(75, 85, 99, 0.8);
 color: #f3f4f6;
 transform: translateY(-1px);
}

.btn-confirm-cancel {
 flex: 1;
 padding: 0.75rem 1.5rem;
 background: linear-gradient(135deg, #ef4444, #dc2626);
 color: white;
 border: none;
 border-radius: 8px;
 font-weight: 500;
 cursor: pointer;
 transition: all 0.2s;
 box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
 display: flex;
 align-items: center;
 justify-content: center;
 gap: 0.5rem;
}

.btn-confirm-cancel:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
}

.btn-confirm-cancel:disabled {
 opacity: 0.7;
 cursor: not-allowed;
 transform: none;
}

.btn-confirm-cancel .loading-spinner {
 width: 16px;
 height: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
 .meetings-container {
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
 }
 
 .date-filter-group {
   justify-content: flex-end;
 }
 
 .info-grid {
   grid-template-columns: 1fr;
 }
 
 .booking-overlay {
   padding-top: 5vh;
 }
 
 .cancel-modal {
   margin: 1rem;
 }
 
 .cancel-modal-actions {
   flex-direction: column;
 }
 
 .view-toggle {
   width: 100%;
   justify-content: center;
 }
}
</style>