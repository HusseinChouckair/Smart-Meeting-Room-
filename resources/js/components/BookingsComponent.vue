<template>
  <div v-if="user && !isGuest" class="bookings-container">
    <div class="header-section">
      <div class="header-content">
        <h2 class="page-title">
          <svg class="title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
          Room Bookings
        </h2>
        <div class="booking-stats">
          <span class="stat-badge">{{ confirmedBookings.length }} Confirmed</span>
          <span class="stat-badge">{{ pendingBookings.length }} Pending</span>
        </div>
      </div>
    </div>

    <div class="form-card">
      <div class="form-header">
        <h3 class="form-title">
          <svg class="form-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          Create New Booking
        </h3>
      </div>
      
      <div class="form-content">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Search Room</label>
            <input v-model="roomSearch" @input="searchRooms" placeholder="Type room name or ID..." class="form-input" />
          </div>
          
          <div class="form-group">
            <label class="form-label">Meeting Title *</label>
            <input v-model="form.Title" placeholder="Enter meeting title" class="form-input" />
          </div>
          
          <div class="form-group">
            <label class="form-label">Agenda</label>
            <input v-model="form.Agenda" placeholder="Meeting agenda (optional)" class="form-input" />
          </div>
        </div>

        <div class="room-section">
          <div class="room-grid" v-if="displayedRooms.length">
            <div v-for="r in displayedRooms" :key="r.RoomID" 
                 class="room-card" 
                 :class="{ selected: form.RoomID === r.RoomID }"
                 @click="selectRoom(r)">
              <div class="room-id">{{ r.RoomID }}</div>
              <div class="room-name">{{ r.RoomName || r.Name || 'No Name' }}</div>
            </div>
          </div>
          <div v-if="filteredRooms.length > 6" class="room-controls">
            <button @click="showAllRooms = !showAllRooms" class="toggle-btn">
              {{ showAllRooms ? 'Show Less' : `Show All ${filteredRooms.length} Rooms` }}
            </button>
          </div>
        </div>

        <div class="attendees-section">
          <div class="form-group">
            <label class="form-label">Select Attendees *</label>
            <button @click="openAttendeeModal" class="attendee-select-btn">
              <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              Choose Attendees {{ selectedAttendees.length > 0 ? `(${selectedAttendees.length})` : '' }}
            </button>

            <div v-if="selectedAttendees.length" class="selected-attendees">
              <div class="attendee-pills">
                <div v-for="attendee in selectedAttendees" :key="attendee.id" class="attendee-pill">
                  <div class="pill-avatar">{{ getInitials(attendee.name) }}</div>
                  <span class="pill-name">{{ attendee.name }}</span>
                  <button v-if="attendee.id !== user.id" @click="removeAttendee(attendee.id)" class="pill-remove">×</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="time-grid">
          <div class="form-group">
            <label class="form-label">Start Time *</label>
            <input type="datetime-local" v-model="form.StartTime" class="form-input" />
          </div>
          <div class="form-group">
            <label class="form-label">End Time *</label>
            <input type="datetime-local" v-model="form.EndTime" class="form-input" />
          </div>
        </div>
        
        <button @click="createBooking" class="btn-primary" :disabled="!isFormValid || isCreatingBooking">
          <svg v-if="!isCreatingBooking" class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          <div v-else class="spinner"></div>
          {{ isCreatingBooking ? 'Creating...' : 'Create Booking' }}
        </button>
        
        <div v-if="message" :class="['message', messageType]">{{ message }}</div>
        
        <div v-if="conflicts.length" class="conflicts">
          <h4>Time Conflicts:</h4>
          <div v-for="c in conflicts" :key="c.BookingID" class="conflict-item">
            #{{ c.BookingID }}: {{ c.Title || c.MeetingTitle }} ({{ formatTime(c.StartTime) }} - {{ formatTime(c.EndTime) }})
          </div>
        </div>
      </div>
    </div>

    <div class="tables-grid">
      <div class="table-card">
        <div class="table-header">
          <h3>Confirmed Meetings</h3>
          <span class="count-badge">{{ confirmedBookings.length }}</span>
        </div>
        <div class="table-wrapper">
          <table v-if="confirmedBookings.length">
            <thead>
              <tr class="table-header-row">
                <th>Title</th>
                <th>Agenda</th>
                <th>Room</th>
                <th>Start</th>
                <th>End</th>
                <th>Organizer</th>
                <th>Attendees</th>
                <th v-if="isAdmin">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="b in confirmedBookings" :key="b.BookingID" class="table-row">
                <td class="title-cell">{{ b.Title || 'No Title' }}</td>
                <td>{{ b.Agenda || 'No Agenda' }}</td>
                <td class="room-cell">{{ b.RoomID }}</td>
                <td>{{ formatTime(b.StartTime) }}</td>
                <td>{{ formatTime(b.EndTime) }}</td>
                <td>{{ b.Organizer }}</td>
                <td>
                  <button @click="viewAttendees(b)" class="btn-view-attendees">
                    <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    View
                  </button>
                </td>
                <td v-if="isAdmin">
                  <button 
                    @click="cancelBookingAction(b)" 
                    class="btn-cancel"
                    :disabled="processingBookingId === b.BookingID"
                  >
                    {{ processingBookingId === b.BookingID ? 'Canceling...' : 'Cancel' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          <div v-else class="empty-state">No confirmed meetings</div>
        </div>
      </div>

      <div class="table-card">
        <div class="table-header">
          <h3>Pending Meetings</h3>
          <span class="count-badge">{{ pendingBookings.length }}</span>
        </div>
        <div class="table-wrapper">
          <table v-if="pendingBookings.length">
            <thead>
              <tr class="table-header-row">
                <th>Title</th>
                <th>Agenda</th>
                <th>Room</th>
                <th>Start</th>
                <th>End</th>
                <th>Organizer</th>
                <th>Attendees</th>
                <th v-if="isAdmin">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="b in pendingBookings" :key="b.BookingID" class="table-row">
                <td class="title-cell">{{ b.Title || 'No Title' }}</td>
                <td>{{ b.Agenda || 'No Agenda' }}</td>
                <td class="room-cell">{{ b.RoomID }}</td>
                <td>{{ formatTime(b.StartTime) }}</td>
                <td>{{ formatTime(b.EndTime) }}</td>
                <td>{{ b.Organizer }}</td>
                <td>
                  <button @click="viewAttendees(b)" class="btn-view-attendees">
                    <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    View
                  </button>
                </td>
                <td v-if="isAdmin">
                  <button 
                    @click="confirmBookingAction(b)" 
                    class="btn-confirm"
                    :disabled="processingBookingId === b.BookingID"
                  >
                    {{ processingBookingId === b.BookingID ? 'Confirming...' : 'Confirm' }}
                  </button>
                  <button 
                    @click="cancelBookingAction(b)" 
                    class="btn-cancel"
                    :disabled="processingBookingId === b.BookingID"
                  >
                    {{ processingBookingId === b.BookingID ? 'Canceling...' : 'Cancel' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          <div v-else class="empty-state">No pending meetings</div>
        </div>
      </div>
    </div>

    <!-- Attendee Selection Modal -->
    <div v-if="showAttendeeModal" class="attendee-modal-overlay">
      <div class="attendee-modal">
        <div class="attendee-modal-header">
          <h3 class="modal-title">
            <svg class="modal-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Select Meeting Attendees
          </h3>
        </div>
        
        <div class="attendee-modal-content">
          <div class="modal-filters">
            <div class="modal-search-wrapper">
              <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <input
                type="text"
                v-model="attendeeModalSearch"
                placeholder="Search users by name or email..."
                class="modal-search-input"
              />
            </div>
            
            <select v-model="attendeeRoleFilter" class="modal-filter-select">
              <option value="">All Roles</option>
              <option value="Admin">Administrator</option>
              <option value="Employee">Employee</option>
              <option value="Guest">Guest</option>
            </select>
          </div>

          <div class="attendee-table-wrapper">
            <table class="attendee-table">
              <thead>
                <tr class="attendee-table-header">
                  <th width="50">
                    <input 
                      type="checkbox" 
                      @change="toggleAllUsers" 
                      :checked="selectedAttendeeIds.length === filteredModalUsers.length && filteredModalUsers.length > 0"
                      :indeterminate="selectedAttendeeIds.length > 0 && selectedAttendeeIds.length < filteredModalUsers.length"
                      class="attendee-checkbox"
                    />
                  </th>
                  <th>User</th>
                  <th>Email</th>
                  <th>Role</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="user in filteredModalUsers" :key="user.id" class="attendee-table-row">
                  <td>
                    <input 
                      type="checkbox" 
                      :checked="selectedAttendeeIds.includes(user.id)"
                      :disabled="user.id === this.user.id"
                      @change="toggleUser(user.id)"
                      class="attendee-checkbox"
                    />
                  </td>
                  <td class="modal-user-info">
                    <div class="modal-user-avatar">{{ getInitials(user.name) }}</div>
                    <div class="modal-user-details">
                      <span class="modal-user-name">
                        {{ user.name }}
                        <span v-if="user.id === this.user.id" class="organizer-badge">(You)</span>
                      </span>
                    </div>
                  </td>
                  <td class="modal-user-email">{{ user.email }}</td>
                  <td>
                    <span :class="getRoleBadgeClass(user.role)" class="modal-role-badge">
                      {{ user.role }}
                    </span>
                  </td>
                </tr>
                <tr v-if="filteredModalUsers.length === 0">
                  <td colspan="4" class="modal-empty-state">
                    <div class="modal-empty-content">
                      <p>No users found matching your criteria</p>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        
        <div class="attendee-modal-actions">
          <button @click="cancelAttendeeSelection" class="btn-modal-cancel">Cancel</button>
          <button @click="confirmAttendeeSelection" class="btn-modal-confirm" :disabled="selectedAttendeeIds.length === 0">
            Confirm Selection ({{ selectedAttendeeIds.length }})
          </button>
        </div>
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
            Meeting Attendees - {{ viewingBooking?.Title || 'Meeting' }}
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
                          <span v-if="attendee.id === viewingBooking?.UserID" class="organizer-badge">(Organizer)</span>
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

    <!-- Confirm Booking Modal -->
    <div v-if="showConfirmModal" class="confirm-modal-overlay">
      <div class="confirm-modal">
        <div class="confirm-modal-header">
          <div class="confirm-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <div class="confirm-modal-content">
          <h3>Confirm Booking</h3>
          <p>Are you sure you want to confirm booking <strong>{{ bookingToConfirm?.Title }}</strong>?</p>
        </div>
        <div class="confirm-modal-actions">
          <button @click="cancelConfirm" class="btn-cancel" :disabled="isConfirming">Cancel</button>
          <button @click="executeConfirm" class="btn-confirm-action" :disabled="isConfirming">
            {{ isConfirming ? 'Confirming...' : 'Confirm Booking' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Cancel Booking Modal -->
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
          <h3>Cancel Booking</h3>
          <p>Are you sure you want to cancel <strong>{{ bookingToCancel?.Title }}</strong>?</p>
          <p class="warning-text">This action cannot be undone.</p>
        </div>
        <div class="cancel-modal-actions">
          <button @click="cancelCancel" class="btn-cancel" :disabled="isCanceling">Cancel</button>
          <button @click="executeCancel" class="btn-confirm-cancel" :disabled="isCanceling">
            {{ isCanceling ? 'Canceling...' : 'Cancel Booking' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      user: null,
      bookings: [],
      rooms: [],
      allRooms: [],
      allUsers: [],
      selectedAttendees: [],
      selectedAttendeeIds: [],
      roomSearch: '',
      attendeeModalSearch: '',
      attendeeRoleFilter: '',
      showAllRooms: false,
      showAttendeeModal: false,
      showAttendeeViewerModal: false,
      showConfirmModal: false,
      showCancelModal: false,
      bookingToConfirm: null,
      bookingToCancel: null,
      viewingBooking: null,
      viewingAttendees: [],
      loadingAttendees: false,
      message: '',
      messageType: '',
      conflicts: [],
      // Loading states
      isCreatingBooking: false,
      isConfirming: false,
      isCanceling: false,
      processingBookingId: null,
      form: { 
        RoomID: null, 
        Title: '', 
        Agenda: '', 
        StartTime: '', 
        EndTime: '',
        AttendeeIDs: []
      }
    };
  },
  computed: {
    isAdmin() { return this.user?.role === 'Admin'; },
    isGuest() { return this.user?.role === 'Guest'; },
    confirmedBookings() {
      return this.bookings.filter(b => b.Status === 'confirmed' && new Date(b.StartTime) >= new Date());
    },
    pendingBookings() {
      return this.bookings.filter(b => b.Status === 'pending' && new Date(b.StartTime) >= new Date());
    },
    filteredRooms() {
      if (!this.roomSearch.trim()) return this.allRooms;
      return this.allRooms.filter(r => 
        r.RoomID.toString().includes(this.roomSearch) || 
        (r.RoomName || r.Name || '').toLowerCase().includes(this.roomSearch.toLowerCase())
      );
    },
    displayedRooms() {
      return this.showAllRooms ? this.filteredRooms : this.filteredRooms.slice(0, 6);
    },
    filteredUsers() {
      if (!this.attendeeModalSearch.trim() && !this.attendeeRoleFilter) return this.allUsers;
      return this.allUsers.filter(u => {
        const matchesSearch = !this.attendeeModalSearch.trim() || 
          u.name.toLowerCase().includes(this.attendeeModalSearch.toLowerCase()) ||
          u.email.toLowerCase().includes(this.attendeeModalSearch.toLowerCase());
        const matchesRole = !this.attendeeRoleFilter || u.role === this.attendeeRoleFilter;
        return matchesSearch && matchesRole;
      });
    },
    filteredModalUsers() {
      return this.filteredUsers;
    },
    isFormValid() {
      return this.form.RoomID && this.form.Title && this.form.StartTime && this.form.EndTime && this.selectedAttendees.length > 0;
    }
  },
  methods: {
    async fetchMe() {
      try {
        const { data } = await axios.get('/api/me');
        this.user = data;
      } catch (error) {
        console.error('Failed to fetch user:', error);
        this.showError('Failed to load user information');
      }
    },
    
    async fetchBookings() {
      try {
        const response = await axios.get('/api/bookings');
        this.bookings = response.data;
      } catch (error) {
        console.error('Failed to fetch bookings:', error);
        this.showError('Failed to load bookings');
      }
    },
    
    async fetchAllRooms() {
      try {
        const response = await axios.get('/api/rooms');
        this.allRooms = response.data;
      } catch (error) {
        console.error('Failed to fetch rooms:', error);
        this.showError('Failed to load rooms');
      }
    },
    
    async fetchAllUsers() {
      try {
        const response = await axios.get('/api/users');
        this.allUsers = response.data;
      } catch (error) {
        console.error('Failed to fetch users:', error);
        this.showError('Failed to load users');
      }
    },
    
   async searchRooms() {
     if (!this.roomSearch.trim()) return;
     try {
       const response = await axios.get('/api/rooms', { params: { search: this.roomSearch.trim() } });
       this.rooms = response.data;
     } catch (error) {
       console.error('Room search failed:', error);
     }
   },
   
   selectRoom(room) {
     this.form.RoomID = room.RoomID;
     this.clearMessage();
   },
   
   openAttendeeModal() {
     // Auto-check the current user when opening the modal
     if (this.user && !this.selectedAttendeeIds.includes(this.user.id)) {
       this.selectedAttendeeIds.push(this.user.id);
       const currentUser = this.allUsers.find(u => u.id === this.user.id);
       if (currentUser && !this.selectedAttendees.find(a => a.id === this.user.id)) {
         this.selectedAttendees.push(currentUser);
       }
     }
     this.showAttendeeModal = true;
   },
   
   async viewAttendees(booking) {
     this.viewingBooking = booking;
     this.viewingAttendees = [];
     this.loadingAttendees = true;
     this.showAttendeeViewerModal = true;
     
     try {
       const response = await axios.get(`/api/booking/${booking.BookingID}/attendees`);
       this.viewingAttendees = response.data;
     } catch (error) {
       console.error('Failed to fetch attendees:', error);
       this.showError('Failed to load attendees');
       this.viewingAttendees = [];
     } finally {
       this.loadingAttendees = false;
     }
   },
   
   closeAttendeeViewer() {
     this.showAttendeeViewerModal = false;
     this.viewingBooking = null;
     this.viewingAttendees = [];
     this.loadingAttendees = false;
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
   
   toggleAllUsers() {
     if (this.selectedAttendeeIds.length === this.filteredModalUsers.length) {
       // Keep only the current user checked
       this.selectedAttendeeIds = [this.user.id];
     } else {
       // Select all users
       this.selectedAttendeeIds = [...this.filteredModalUsers.map(u => u.id)];
     }
   },
   
   toggleUser(userId) {
     // Prevent unchecking the current user
     if (userId === this.user.id) return;
     
     const index = this.selectedAttendeeIds.indexOf(userId);
     if (index > -1) {
       this.selectedAttendeeIds.splice(index, 1);
     } else {
       this.selectedAttendeeIds.push(userId);
     }
   },
   
   cancelAttendeeSelection() {
     this.showAttendeeModal = false;
     this.selectedAttendeeIds = this.selectedAttendees.map(a => a.id);
     this.attendeeModalSearch = '';
     this.attendeeRoleFilter = '';
   },
   
   confirmAttendeeSelection() {
     this.selectedAttendees = this.allUsers.filter(u => this.selectedAttendeeIds.includes(u.id));
     this.form.AttendeeIDs = this.selectedAttendeeIds;
     this.showAttendeeModal = false;
     this.attendeeModalSearch = '';
     this.attendeeRoleFilter = '';
   },
   
   removeAttendee(userId) {
     // Prevent removing the current user
     if (userId === this.user.id) return;
     
     this.selectedAttendees = this.selectedAttendees.filter(a => a.id !== userId);
     this.selectedAttendeeIds = this.selectedAttendeeIds.filter(id => id !== userId);
     this.form.AttendeeIDs = this.selectedAttendees.map(a => a.id);
   },
   
   async createBooking() {
     this.clearMessage();
     this.conflicts = [];

     if (!this.isFormValid) {
       this.showError('Please fill all required fields and select at least one attendee');
       return;
     }

     const startTime = new Date(this.form.StartTime);
     const endTime = new Date(this.form.EndTime);

     if (endTime <= startTime) {
       this.showError('End time must be after start time');
       return;
     }
     
     if (startTime <= new Date()) {
       this.showError('Start time must be in the future');
       return;
     }

     this.isCreatingBooking = true;

     try {
       const response = await axios.post('/api/booking/new', {
         RoomID: this.form.RoomID,
         StartTime: this.form.StartTime,
         EndTime: this.form.EndTime,
         Title: this.form.Title,
         Agenda: this.form.Agenda || null,
         UserID: this.user.id,
         Role: this.user.role,
         AttendeeIDs: this.form.AttendeeIDs || []
       });
       
       this.showSuccess(response.data.message);
       await this.fetchBookings();
       this.resetForm();
       
     } catch (error) {
       console.error('Booking creation error:', error);
       if (error.response?.status === 409) {
         this.showError(error.response.data.message);
         this.conflicts = error.response.data.conflicts || [];
       } else {
         this.showError(error.response?.data?.message || 'Error creating booking');
       }
     } finally {
       this.isCreatingBooking = false;
     }
   },
   
   confirmBookingAction(booking) {
     this.bookingToConfirm = booking;
     this.showConfirmModal = true;
   },
   
   cancelBookingAction(booking) {
     this.bookingToCancel = booking;
     this.showCancelModal = true;
   },
   
   cancelConfirm() {
     this.showConfirmModal = false;
     this.bookingToConfirm = null;
   },
   
   cancelCancel() {
     this.showCancelModal = false;
     this.bookingToCancel = null;
   },
   
   async executeConfirm() {
     if (!this.bookingToConfirm) return;
     
     this.isConfirming = true;
     this.processingBookingId = this.bookingToConfirm.BookingID;
     this.clearMessage();
     
     try {
       const response = await axios.post(`/api/booking/confirm/${this.bookingToConfirm.BookingID}`);
       
       const bookingIndex = this.bookings.findIndex(b => b.BookingID === this.bookingToConfirm.BookingID);
       if (bookingIndex !== -1) {
         this.bookings[bookingIndex].Status = 'confirmed';
       }
       
       this.showSuccess(response.data.message);
       this.cancelConfirm();
       await this.fetchBookings();
       
     } catch (error) {
       console.error('Booking confirmation error:', error);
       this.showError(error.response?.data?.message || 'Failed to confirm booking');
       this.conflicts = error.response?.data?.conflicts || [];
       this.cancelConfirm();
     } finally {
       this.isConfirming = false;
       this.processingBookingId = null;
     }
   },
   
   async executeCancel() {
     if (!this.bookingToCancel) return;
     
     this.isCanceling = true;
     this.processingBookingId = this.bookingToCancel.BookingID;
     this.clearMessage();
     
     try {
       const response = await axios.post(`/api/booking/cancel/${this.bookingToCancel.BookingID}`);
       
       this.bookings = this.bookings.filter(b => b.BookingID !== this.bookingToCancel.BookingID);
       
       this.showSuccess(response.data.message);
       this.cancelCancel();
       await this.fetchBookings();
       
     } catch (error) {
       console.error('Booking cancellation error:', error);
       this.showError(error.response?.data?.message || 'Failed to cancel booking');
       this.cancelCancel();
     } finally {
       this.isCanceling = false;
       this.processingBookingId = null;
     }
   },
   
   showSuccess(message) {
     this.message = message;
     this.messageType = 'success';
     setTimeout(() => this.clearMessage(), 5000);
   },
   
   showError(message) {
     this.message = message;
     this.messageType = 'error';
     setTimeout(() => this.clearMessage(), 10000);
   },
   
   clearMessage() {
     this.message = '';
     this.messageType = '';
     this.conflicts = [];
   },
   
   resetForm() {
     this.form = { 
       RoomID: null, 
       Title: '', 
       Agenda: '', 
       StartTime: '', 
       EndTime: '',
       AttendeeIDs: []
     };
     this.selectedAttendees = [];
     this.selectedAttendeeIds = [];
   },
   
   formatTime(dateTime) {
     return dateTime ? new Date(dateTime).toLocaleString() : '';
   }
 },
 
 async mounted() {
   await this.fetchMe();
   if (!this.isGuest) {
     this.fetchBookings();
     this.fetchAllRooms();
     this.fetchAllUsers();
   }
 }
};
</script>

<!-- Global reset -->
<style>
html, body, #app, #root, .app {
 height: 100%;
 min-height: 100vh;
 margin: 0 !important;
 padding: 0 !important;
 background: rgba(31, 41, 55, 0.95) !important;
 background-color: rgba(31, 41, 55, 0.95) !important;
 color-scheme: dark;
}

*, *::before, *::after {
 box-sizing: border-box;
}
</style>

<style scoped>
.bookings-container {
 max-width: 1200px;
 width: 100%;
 margin: 0 auto;
 padding: 2rem;
 background: rgba(31, 41, 55, 0.95);
 min-height: 100vh;
 color: #e5e7eb;
}

/* Spinner */
.spinner {
 width: 16px;
 height: 16px;
 border: 2px solid rgba(255, 255, 255, 0.3);
 border-top: 2px solid white;
 border-radius: 50%;
 animation: spin 1s linear infinite;
}

.spinner-large {
 width: 32px;
 height: 32px;
 border: 3px solid rgba(124, 58, 237, 0.3);
 border-top: 3px solid #7c3aed;
 border-radius: 50%;
 animation: spin 1s linear infinite;
 margin: 0 auto 1rem;
}

@keyframes spin {
 0% { transform: rotate(0deg); }
 100% { transform: rotate(360deg); }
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
 background: linear-gradient(135deg, #7c3aed, #6d28d9);
 color: #ffffff;
 padding: 0.5rem 1rem;
 border-radius: 20px;
 font-size: 0.875rem;
 font-weight: 500;
 border: 1px solid rgba(124, 58, 237, 0.4);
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
 background: rgba(124, 58, 237, 0.1);
 color: #c4b5fd;
 border: 1px solid rgba(124, 58, 237, 0.35);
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
 background: rgba(124, 58, 237, 0.15);
 border-color: #a855f7;
 transform: translateY(-1px);
}

/* Header */
.header-section {
 display: flex;
 justify-content: space-between;
 align-items: center;
 margin-bottom: 2rem;
 padding: 1.5rem;
 background: #7c3aed;
 backdrop-filter: blur(10px);
 border-radius: 12px;
 box-shadow: 0 8px 32px rgba(124, 58, 237, 0.22);
 border: 1px solid rgba(124, 58, 237, 0.25);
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

.booking-stats {
 display: flex;
 gap: 0.5rem;
}

.stat-badge {
 background: linear-gradient(135deg, #581c87, #6d28d9);
 color: #FFFFFF;
 padding: 0.25rem 0.75rem;
 border-radius: 20px;
 font-size: 0.875rem;
 font-weight: 500;
 border: 1px solid rgba(124, 58, 237, 0.4);
}

/* Form Card */
.form-card {
 background: #111827;
 backdrop-filter: blur(10px);
 border-radius: 12px;
 box-shadow: 0 8px 32px rgba(124, 58, 237, 0.22);
 border: 1px solid rgba(124, 58, 237, 0.25);
 margin-bottom: 2rem;
 overflow: hidden;
}

.form-header {
 display: flex;
 justify-content: flex-start;
 align-items: center;
 padding: 1.5rem;
 border-bottom: 1px solid rgba(255, 255, 255, 0.2);
 background: #7c3aed;
}

.form-title {
 display: flex;
 align-items: center;
 gap: 0.5rem;
 font-size: 1.25rem;
 font-weight: 600;
 color: #ffffff;
 margin: 0;
}

.form-icon {
 width: 20px;
 height: 20px;
 color: #ffffff;
}

.form-content {
 padding: 1.5rem;
}

.form-grid {
 display: grid;
 grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
 gap: 1.5rem;
 margin-bottom: 1.5rem;
}

.form-group {
 display: flex;
 flex-direction: column;
}

.form-label {
 font-weight: 500;
 color: #c4b5fd;
 margin-bottom: 0.5rem;
 font-size: 0.875rem;
}

.form-input {
 padding: 0.75rem;
 border: 1px solid rgba(124, 58, 237, 0.35);
 border-radius: 6px;
 font-size: 0.875rem;
 transition: all 0.2s;
 background: #1f2937;
 color: #e5e7eb;
}

.form-input::placeholder {
 color: #9ca3af;
}

.form-input:focus {
 outline: none;
 border-color: #a855f7;
 box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
 background: #111827;
}

/* Room Section */
.room-section {
 margin: 1.5rem 0;
}

.room-grid {
 display: grid;
 grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
 gap: 0.75rem;
 margin-bottom: 1rem;
}

.room-card {
 background: rgba(124, 58, 237, 0.1);
 border: 1px solid rgba(124, 58, 237, 0.35);
 border-radius: 8px;
 padding: 0.75rem;
 cursor: pointer;
 transition: all 0.2s;
 text-align: center;
 min-height: 60px;
 display: flex;
 flex-direction: column;
 justify-content: center;
}

.room-card:hover {
 border-color: #a855f7;
 transform: translateY(-1px);
 box-shadow: 0 2px 8px rgba(124, 58, 237, 0.25);
 background: rgba(124, 58, 237, 0.15);
}

.room-card.selected {
 background: linear-gradient(135deg, #7c3aed, #6d28d9);
 border-color: #8b5cf6;
 color: white;
 box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
}

.room-id {
 font-weight: 600;
 font-size: 1rem;
 margin: 0;
 padding: 0;
 line-height: 1.1;
}

.room-name {
 font-size: 0.75rem;
 opacity: 0.8;
 margin: 0;
 padding: 0;
 line-height: 1.1;
 margin-top: 0.25rem;
}

.room-controls {
 text-align: center;
}

.toggle-btn {
 background: rgba(75, 85, 99, 0.6);
 color: #d1d5db;
 border: 1px solid rgba(75, 85, 99, 0.8);
 padding: 0.5rem 1rem;
 border-radius: 6px;
 cursor: pointer;
 font-size: 0.75rem;
 transition: all 0.2s;
 backdrop-filter: blur(10px);
}

.toggle-btn:hover {
 background: rgba(75, 85, 99, 0.8);
 color: #f3f4f6;
}

/* Attendee Selection */
.attendee-select-btn {
 display: flex;
 align-items: center;
 gap: 0.5rem;
 padding: 0.75rem 1rem;
 background: rgba(124, 58, 237, 0.1);
 color: #c4b5fd;
 border: 1px solid rgba(124, 58, 237, 0.35);
 border-radius: 6px;
 cursor: pointer;
 font-size: 0.875rem;
 transition: all 0.2s;
 width: 100%;
 justify-content: flex-start;
}

.attendee-select-btn:hover {
 background: rgba(124, 58, 237, 0.15);
 border-color: #a855f7;
}

.selected-attendees {
 margin-top: 1rem;
}

.attendee-pills {
 display: flex;
 flex-wrap: wrap;
 gap: 0.5rem;
}

.attendee-pill {
 display: flex;
 align-items: center;
 background: linear-gradient(135deg, #7c3aed, #6d28d9);
 color: white;
 padding: 0.375rem 0.75rem;
 border-radius: 20px;
 font-size: 0.75rem;
 gap: 0.5rem;
 box-shadow: 0 2px 8px rgba(124, 58, 237, 0.25);
}

.pill-avatar {
 width: 20px;
 height: 20px;
 background: rgba(255, 255, 255, 0.2);
 border-radius: 50%;
 display: flex;
 align-items: center;
 justify-content: center;
 font-size: 0.6rem;
 font-weight: 600;
}

.pill-name {
 font-weight: 500;
}

.pill-remove {
 background: none;
 border: none;
 color: white;
 cursor: pointer;
 font-size: 1rem;
 line-height: 1;
 padding: 0;
 width: 16px;
 height: 16px;
 display: flex;
 align-items: center;
 justify-content: center;
 border-radius: 50%;
 transition: background 0.2s;
}

.pill-remove:hover {
 background: rgba(255, 255, 255, 0.2);
}

.time-grid {
 display: grid;
 grid-template-columns: 1fr 1fr;
 gap: 1.5rem;
 margin-bottom: 1.5rem;
}

/* Buttons */
.btn-primary {
 background: linear-gradient(135deg, #7c3aed, #6d28d9);
 color: white;
 border: none;
 padding: 0.75rem 1.5rem;
 border-radius: 6px;
 font-weight: 500;
 cursor: pointer;
 display: flex;
 align-items: center;
 gap: 0.5rem;
 transition: all 0.2s;
 margin-bottom: 1rem;
 box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
}

.btn-primary:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5);
}

.btn-primary:disabled {
 background: #4b5563;
 cursor: not-allowed;
 box-shadow: none;
}

.btn-icon {
 width: 16px;
 height: 16px;
}

.btn-confirm {
 background: linear-gradient(135deg, #10b981, #059669);
 color: white;
 border: none;
 padding: 0.375rem 0.75rem;
 border-radius: 4px;
 font-size: 0.75rem;
 font-weight: 500;
 cursor: pointer;
 margin-right: 0.25rem;
 transition: all 0.2s;
 box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
}

.btn-confirm:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
}

.btn-confirm:disabled {
 background: #4b5563;
 cursor: not-allowed;
 box-shadow: none;
}

.btn-cancel {
 background: linear-gradient(135deg, #ef4444, #dc2626);
 color: white;
 border: none;
 padding: 0.375rem 0.75rem;
 border-radius: 4px;
 font-size: 0.75rem;
 font-weight: 500;
 cursor: pointer;
 margin-right: 0.25rem;
 transition: all 0.2s;
 box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
}

.btn-cancel:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
}

.btn-cancel:disabled {
 background: #4b5563;
 cursor: not-allowed;
 box-shadow: none;
}

/* Messages */
.message {
 padding: 0.75rem;
 border-radius: 6px;
 margin-top: 1rem;
 font-size: 0.875rem;
 backdrop-filter: blur(10px);
}

.success {
 background: rgba(16, 185, 129, 0.2);
 color: #86efac;
 border: 1px solid rgba(16, 185, 129, 0.4);
}

.error {
 background: rgba(239, 68, 68, 0.2);
 color: #fca5a5;
 border: 1px solid rgba(239, 68, 68, 0.4);
}

.conflicts {
 background: rgba(124, 58, 237, 0.15);
 border: 1px solid rgba(124, 58, 237, 0.4);
 border-radius: 8px;
 padding: 1rem;
 margin-top: 1rem;
 backdrop-filter: blur(10px);
}

.conflicts h4 {
 color: #c4b5fd;
 margin-bottom: 0.5rem;
 font-size: 0.875rem;
}

.conflict-item {
 background: rgba(124, 58, 237, 0.1);
 padding: 0.5rem;
 border-radius: 4px;
 margin-bottom: 0.25rem;
 border-left: 3px solid #7c3aed;
 font-size: 0.875rem;
 color: #e5e7eb;
}

/* Tables */
.tables-grid {
 display: grid;
 gap: 2rem;
}

.table-card {
 background: #111827;
 backdrop-filter: blur(10px);
 border-radius: 12px;
 box-shadow: 0 8px 32px rgba(124, 58, 237, 0.22);
 border: 1px solid rgba(124, 58, 237, 0.25);
 overflow: hidden;
}

.table-header {
 padding: 1.5rem;
 display: flex;
 justify-content: space-between;
 align-items: center;
 background: #7c3aed;
 border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.table-header h3 {
 margin: 0;
 font-size: 1.125rem;
 font-weight: 600;
 color: #ffffff;
}

.count-badge {
 background: linear-gradient(135deg, #581c87, #6d28d9);
 color: white;
 padding: 0.25rem 0.75rem;
 border-radius: 20px;
 font-size: 0.75rem;
 font-weight: 500;
 border: 1px solid rgba(124, 58, 237, 0.4);
}

.table-wrapper {
 overflow-x: auto;
 overscroll-behavior: contain;
 max-height: 400px;
 overflow-y: auto;
}

table {
 width: 100%;
 border-collapse: collapse;
}

.table-header-row {
 background: #8b5cf6;
}

th {
 background: #8b5cf6;
 padding: 0.75rem;
 text-align: left;
 font-weight: 700;
 color: #ffffff;
 border-bottom: none;
 font-size: 0.875rem;
}

.table-row {
 transition: background-color 0.3s ease;
 border-bottom: 1px solid rgba(0, 0, 0, 0.3);
}

.table-row:hover {
 background: rgba(124, 58, 237, 0.08);
}

td {
 padding: 0.75rem;
 border-bottom: 1px solid rgba(75, 85, 99, 0.3);
 font-size: 0.875rem;
 vertical-align: middle;
 color: #d1d5db;
}

.title-cell {
 font-weight: 500;
 color: #e5e7eb;
}

.room-cell {
 font-weight: 500;
 color: #a855f7;
 font-family: 'Monaco', monospace;
}

.empty-state {
 padding: 2rem;
 text-align: center;
 color: #9ca3af;
 font-style: italic;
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
 border: 1px solid rgba(124, 58, 237, 0.4);
 border-radius: 16px;
 box-shadow: 0 20px 60px rgba(124, 58, 237, 0.5);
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
 background: #7c3aed;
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

.modal-filters {
 display: flex;
 gap: 1rem;
 margin-bottom: 1.5rem;
 align-items: center;
}

.modal-search-wrapper {
 position: relative;
 flex: 1;
}

.search-icon {
 position: absolute;
 left: 1rem;
 top: 50%;
 transform: translateY(-50%);
 width: 16px;
 height: 16px;
 color: #a855f7;
}

.modal-search-input {
 width: 100%;
 padding: 0.75rem 1rem 0.75rem 2.5rem;
 border: 1px solid rgba(124, 58, 237, 0.35);
 border-radius: 6px;
 font-size: 0.875rem;
 background: #1f2937;
 color: #e5e7eb;
}

.modal-search-input::placeholder {
 color: #9ca3af;
}

.modal-search-input:focus {
 outline: none;
 border-color: #a855f7;
 box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
 background: #111827;
}

.modal-filter-select {
 padding: 0.75rem;
 border: 1px solid rgba(124, 58, 237, 0.35);
 border-radius: 6px;
 min-width: 160px;
 background: #1f2937;
 color: #e5e7eb;
}

.modal-filter-select:focus {
 outline: none;
 border-color: #a855f7;
 box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2);
 background: #111827;
}

.modal-filter-select option {
 background: #111827;
 color: #e5e7eb;
}

.attendee-table-wrapper {
 border: 1px solid rgba(124, 58, 237, 0.25);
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
 background: #8b5cf6;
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
 background: rgba(124, 58, 237, 0.08);
}

.attendee-table td {
 padding: 0.75rem;
 vertical-align: middle;
 color: #d1d5db;
 font-size: 0.875rem;
}

.attendee-checkbox {
 width: 16px;
 height: 16px;
 accent-color: #7c3aed;
 cursor: pointer;
}

.attendee-checkbox:disabled {
 opacity: 0.6;
 cursor: not-allowed;
}

.modal-user-info {
 display: flex;
 align-items: center;
 gap: 0.75rem;
}

.modal-user-avatar {
 width: 32px;
 height: 32px;
 background: linear-gradient(135deg, #7c3aed, #6d28d9);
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

.btn-modal-confirm {
 padding: 0.75rem 1.5rem;
 background: linear-gradient(135deg, #7c3aed, #6d28d9);
 color: white;
 border: none;
 border-radius: 8px;
 font-weight: 500;
 cursor: pointer;
 transition: all 0.2s;
 box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
}

.btn-modal-confirm:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5);
}

.btn-modal-confirm:disabled {
 background: #4b5563;
 cursor: not-allowed;
 box-shadow: none;
}

/* Attendee Viewer Content */
.attendee-viewer-content {
 /* Inherit styles from attendee-modal-content */
}

/* Confirmation Modals */
.confirm-modal-overlay, .cancel-modal-overlay {
 position: fixed;
 inset: 0;
 background: rgba(0, 0, 0, 0.9);
 backdrop-filter: blur(8px);
 display: flex;
 align-items: center;
 justify-content: center;
 z-index: 1000;
}

.confirm-modal, .cancel-modal {
 background: rgba(0, 0, 0, 0.95);
 backdrop-filter: blur(20px);
 border: 1px solid rgba(124, 58, 237, 0.4);
 border-radius: 16px;
 box-shadow: 0 20px 60px rgba(124, 58, 237, 0.5);
 width: 100%;
 max-width: 420px;
 margin: 2rem;
 overflow: hidden;
}

.confirm-modal-header, .cancel-modal-header {
 display: flex;
 justify-content: center;
 align-items: center;
 padding: 2rem 2rem 0;
}

.confirm-icon, .cancel-icon {
 width: 64px;
 height: 64px;
 border-radius: 50%;
 display: flex;
 align-items: center;
 justify-content: center;
}

.confirm-icon {
 background: rgba(16, 185, 129, 0.2);
 border: 2px solid rgba(16, 185, 129, 0.4);
 color: #86efac;
}

.cancel-icon {
 background: rgba(239, 68, 68, 0.2);
 border: 2px solid rgba(239, 68, 68, 0.4);
 color: #fca5a5;
}

.confirm-icon svg, .cancel-icon svg {
 width: 28px;
 height: 28px;
}

.confirm-modal-content, .cancel-modal-content {
 padding: 1.5rem 2rem;
 text-align: center;
}

.confirm-modal-content h3, .cancel-modal-content h3 {
 margin: 0 0 1rem 0;
 font-size: 1.25rem;
 font-weight: 600;
 color: #c4b5fd;
}

.confirm-modal-content p, .cancel-modal-content p {
 margin: 0 0 0.5rem 0;
 color: #d1d5db;
 line-height: 1.5;
}

.warning-text {
 color: #fca5a5;
 font-weight: 500;
 font-size: 0.9rem;
}

.confirm-modal-actions, .cancel-modal-actions {
 display: flex;
 gap: 1rem;
 padding: 0 2rem 2rem;
}

.btn-confirm-action {
 flex: 1;
 padding: 0.75rem 1.5rem;
 background: linear-gradient(135deg, #10b981, #059669);
 color: white;
 border: none;
 border-radius: 8px;
 font-weight: 500;
 cursor: pointer;
 transition: all 0.2s;
 box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
}

.btn-confirm-action:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
}

.btn-confirm-action:disabled {
 background: #4b5563;
 cursor: not-allowed;
 box-shadow: none;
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
}

.btn-confirm-cancel:hover:not(:disabled) {
 transform: translateY(-1px);
 box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
}

.btn-confirm-cancel:disabled {
 background: #4b5563;
 cursor: not-allowed;
 box-shadow: none;
}

@media (max-width: 768px) {
 .bookings-container { 
   padding: 1rem; 
 }
 
 .header-section {
   flex-direction: column;
   gap: 1rem;
   align-items: stretch;
 }
 
 .header-content {
   flex-direction: column;
   align-items: flex-start;
   gap: 0.5rem;
 }
 
 .booking-stats {
   align-self: flex-start;
 }
 
 .form-grid { 
   grid-template-columns: 1fr; 
 }
 
 .time-grid { 
   grid-template-columns: 1fr; 
 }
 
 .room-grid { 
   grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); 
 }
 
 .attendee-pills { 
   flex-direction: column; 
   align-items: flex-start; 
 }
}
</style>
