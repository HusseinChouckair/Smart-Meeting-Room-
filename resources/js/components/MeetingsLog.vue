<template>
  <div class="meetings-container">
    <!-- Header Section -->
    <div class="header-section">
      <div class="header-content">
        <h2 class="page-title">
          <svg class="title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          Meetings Log
        </h2>
        <div class="meeting-stats">
          <span class="stat-badge">{{ filteredMeetings.length }} Meetings</span>
        </div>
      </div>
      
      <!-- Create Meeting Button (Admin only) -->
      <div v-if="loggedInRole === 'Admin' && !showForm">
        <button @click="startCreate" class="btn-primary">
          <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          Add New Meeting
        </button>
      </div>
    </div>

    <!-- Create / Edit Meeting Form -->
    <div v-if="showForm" class="form-container">
      <div class="form-header">
        <h3 class="form-title">
          <svg class="form-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  :d="editMode ? 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z' 
                               : 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'" />
          </svg>
          {{ editMode ? "Edit Meeting" : "Create New Meeting" }}
        </h3>
      </div>
      
      <form @submit.prevent="submitForm" class="meeting-form">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Meeting Title *</label>
            <input
              v-model="formData.title"
              type="text"
              placeholder="Enter meeting title"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">Organizer Name *</label>
            <input
              v-model="formData.organizerName"
              type="text"
              placeholder="Enter organizer name"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">Start Time *</label>
            <input
              v-model="formData.startTime"
              type="datetime-local"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">End Time *</label>
            <input
              v-model="formData.endTime"
              type="datetime-local"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">Status *</label>
            <select v-model="formData.status" class="form-select" required>
              <option value="">Select status</option>
              <option value="Confirmed">Confirmed</option>
              <option value="Pending">Pending</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
          <button type="button" @click="cancelForm" class="btn-secondary">
            Cancel
          </button>
          <button type="submit" class="btn-success" :disabled="!isFormValid">
            <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    :d="editMode ? 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12' 
                                 : 'M12 6v6m0 0v6m0-6h6m-6 0H6'" />
            </svg>
            {{ editMode ? "Update Meeting" : "Create Meeting" }}
          </button>
        </div>
      </form>
    </div>

    <!-- Filters Section -->
    <div class="filters-container">
      <div class="filter-group">
        <div class="search-wrapper">
          <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            type="text"
            v-model="searchQuery"
            placeholder="Search by ID or Title..."
            class="search-input"
          />
        </div>
        
        <select v-model="statusFilter" class="filter-select">
          <option value="">All Status</option>
          <option value="Confirmed">Confirmed</option>
          <option value="Cancelled">Cancelled</option>
          <option value="Pending">Pending</option>
        </select>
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
      <div class="table-header">
        <h3>Meeting History</h3>
        <span class="count-badge">{{ filteredMeetings.length }}</span>
      </div>
      <div class="table-wrapper">
        <table class="meetings-table">
          <thead>
            <tr class="table-header-row">
              <th>Meeting ID</th>
              <th>Name</th>
              <th>Schedule</th>
              <th>Organizer</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="meeting in filteredMeetings" :key="meeting.MeetingID" class="table-row">
              <td class="meeting-id">{{ meeting.MeetingID }}</td>
              <td class="meeting-title">{{ meeting.Title }}</td>
              <td class="meeting-schedule">{{ formatSchedule(meeting) }}</td>
              <td class="meeting-organizer">{{ meeting.OrganizerName }}</td>
              <td class="meeting-status">
                <span :class="getStatusClass(meeting.Status)">{{ meeting.Status }}</span>
              </td>
              <td class="actions-cell">
                <div class="action-buttons">
                  <button @click="getBookingInfo(meeting.MeetingID)" class="btn-info" title="View Booking Info">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </button>
                  <button v-if="loggedInRole === 'Admin'" @click="startEdit(meeting)" class="btn-edit" title="Edit Meeting">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button v-if="loggedInRole === 'Admin'" @click="confirmDeleteMeeting(meeting)" class="btn-delete" title="Delete Meeting">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="filteredMeetings.length === 0">
              <td colspan="6" class="empty-state">
                <div class="empty-content">
                  <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                  </svg>
                  <p>No meetings found matching your criteria</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="delete-modal-overlay">
      <div class="delete-modal">
        <div class="delete-modal-header">
          <div class="delete-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </div>
        </div>
        <div class="delete-modal-content">
          <h3>Delete Meeting</h3>
          <p>Are you sure you want to delete <strong>"{{ meetingToDelete?.Title }}"</strong>?</p>
          <p class="warning-text">This action cannot be undone and will remove all associated bookings.</p>
        </div>
        <div class="delete-modal-actions">
          <button @click="cancelDelete" class="btn-cancel">Cancel</button>
          <button @click="executeDelete" class="btn-confirm-delete">Delete Meeting</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { ref, computed, onMounted } from "vue";

export default {
  name: "MeetingsLog",
  props: {
    loggedInRole: String,
  },
  setup(props) {
    const allMeetings = ref([]);
    const selectedBooking = ref(null);
    const searchQuery = ref("");
    const statusFilter = ref("");
    const showForm = ref(false);
    const editMode = ref(false);
    const formData = ref({
      MeetingID: null,
      title: "",
      organizerName: "",
      startTime: "",
      endTime: "",
      status: ""
    });
    const showDeleteModal = ref(false);
    const meetingToDelete = ref(null);

    const fetchMeetings = async () => {
      try {
        const { data } = await axios.get("/api/meetings-log");
        allMeetings.value = data.sort((a, b) => a.MeetingID - b.MeetingID);
      } catch (error) {
        console.error("Error fetching meetings:", error);
      }
    };

    const filteredMeetings = computed(() => {
      return allMeetings.value.filter(meeting => {
        const matchesSearch = !searchQuery.value.trim() || 
          meeting.MeetingID.toString().includes(searchQuery.value.trim()) ||
          (meeting.Title || '').toLowerCase().includes(searchQuery.value.toLowerCase());
        
        const matchesStatus = !statusFilter.value || meeting.Status === statusFilter.value;
        
        return matchesSearch && matchesStatus;
      }).sort((a, b) => a.MeetingID - b.MeetingID);
    });

    const isFormValid = computed(() => {
      return formData.value.title.trim() && 
             formData.value.organizerName.trim() && 
             formData.value.startTime && 
             formData.value.endTime &&
             formData.value.status &&
             new Date(formData.value.startTime) < new Date(formData.value.endTime);
    });

    const startCreate = () => {
      editMode.value = false;
      formData.value = {
        MeetingID: null,
        title: "",
        organizerName: "",
        startTime: "",
        endTime: "",
        status: ""
      };
      showForm.value = true;
    };

    const startEdit = (meeting) => {
      editMode.value = true;
      formData.value = {
        MeetingID: meeting.MeetingID,
        title: meeting.Title,
        organizerName: meeting.OrganizerName,
        startTime: formatDateTimeForInput(meeting.StartTime),
        endTime: formatDateTimeForInput(meeting.EndTime),
        status: meeting.Status
      };
      showForm.value = true;
    };

    const cancelForm = () => {
      showForm.value = false;
      formData.value = {
        MeetingID: null,
        title: "",
        organizerName: "",
        startTime: "",
        endTime: "",
        status: ""
      };
    };

    const submitForm = async () => {
      if (!isFormValid.value) return;
      
      try {
        const payload = {
          Title: formData.value.title,
          OrganizerName: formData.value.organizerName,
          StartTime: formData.value.startTime,
          EndTime: formData.value.endTime,
          Status: formData.value.status
        };

        if (editMode.value) {
          await axios.put(`/api/meetings-log/${formData.value.MeetingID}`, payload);
          const index = allMeetings.value.findIndex(m => m.MeetingID === formData.value.MeetingID);
          if (index !== -1) {
            allMeetings.value[index] = { ...allMeetings.value[index], ...payload };
          }
        } else {
          const { data } = await axios.post("/api/meetings-log", payload);
          allMeetings.value.push(data.meeting);
        }
        cancelForm();
      } catch (error) {
        console.error("Error saving meeting:", error);
        if (error.response && error.response.data && error.response.data.message) {
          alert("Error: " + error.response.data.message);
        } else {
          alert("Error saving meeting. Please try again.");
        }
      }
    };

    const getBookingInfo = async (meetingId) => {
      try {
        const { data } = await axios.get(`/api/meetings-log/${meetingId}/booking`);
        selectedBooking.value = data;
      } catch (error) {
        console.error("Error fetching booking info:", error);
        selectedBooking.value = null;
        alert("Unable to fetch booking information for this meeting.");
      }
    };

    const confirmDeleteMeeting = (meeting) => {
      meetingToDelete.value = meeting;
      showDeleteModal.value = true;
    };

    const cancelDelete = () => {
      showDeleteModal.value = false;
      meetingToDelete.value = null;
    };

    const executeDelete = async () => {
      if (!meetingToDelete.value) return;
      
      try {
        await axios.delete(`/api/meetings-log/${meetingToDelete.value.MeetingID}`);
        allMeetings.value = allMeetings.value.filter(m => m.MeetingID !== meetingToDelete.value.MeetingID);
        cancelDelete();
      } catch (error) {
        console.error("Error deleting meeting:", error);
        alert("Error deleting meeting. Please try again.");
      }
    };

    const formatSchedule = (meeting) => {
      if (meeting.StartTime && meeting.EndTime) {
        const start = new Date(meeting.StartTime);
        const end = new Date(meeting.EndTime);
        const date = start.toLocaleDateString();
        const startTime = start.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        const endTime = end.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        return `${date} ${startTime} - ${endTime}`;
      }
      return 'N/A';
    };

    const formatDateTimeForInput = (dateString) => {
      if (!dateString) return '';
      const date = new Date(dateString);
      return date.toISOString().slice(0, 16);
    };

    const getStatusClass = (status) => {
      const baseClass = 'status-badge';
      switch(status) {
        case 'Confirmed': return `${baseClass} status-confirmed`;
        case 'Cancelled': return `${baseClass} status-cancelled`;
        case 'Pending': return `${baseClass} status-pending`;
        default: return baseClass;
      }
    };

    onMounted(fetchMeetings);

    return {
      allMeetings, filteredMeetings, selectedBooking, searchQuery, statusFilter,
      showForm, editMode, formData, isFormValid, showDeleteModal, meetingToDelete,
      startCreate, startEdit, cancelForm, submitForm, getBookingInfo,
      confirmDeleteMeeting, cancelDelete, executeDelete, formatSchedule, getStatusClass
    };
  }
};
</script>

<!-- GLOBAL RESET -->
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
.meetings-container {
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
  background: #dc2626; 
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(220, 38, 38, 0.22);
  border: 1px solid rgba(220, 38, 38, 0.25);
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

.meeting-stats .stat-badge {
  background: linear-gradient(135deg, #991b1b, #b91c1c);
  color: #FFFFFF;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
  border: 1px solid rgba(220, 38, 38, 0.4);
}

/* Buttons */
.btn-primary, .btn-success, .btn-secondary {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  font-weight: 500;
  transition: all 0.2s;
  border: none;
  cursor: pointer;
}

.btn-primary {
  background: linear-gradient(135deg, #991b1b, #b91c1c);
  color: white;
  box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
}

.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(220, 38, 38, 0.5);
}

.btn-success {
  background: linear-gradient(135deg, #dc2626, #b91c1c);
  color: white;
  box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4);
}

.btn-success:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(220, 38, 38, 0.5);
}

.btn-success:disabled {
  background: #4b5563;
  cursor: not-allowed;
  box-shadow: none;
}

.btn-secondary {
  background: rgba(75, 85, 99, 0.6);
  color: #d1d5db;
  border: 1px solid rgba(75, 85, 99, 0.8);
  backdrop-filter: blur(10px);
}

.btn-secondary:hover {
  background: rgba(75, 85, 99, 0.8);
  color: #f3f4f6;
}

.btn-icon {
  width: 16px;
  height: 16px;
}

/* Form */
.form-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(220, 38, 38, 0.22);
  border: 1px solid rgba(220, 38, 38, 0.25);
  margin-bottom: 2rem;
  overflow: hidden;
}

.form-header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: #dc2626;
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

.meeting-form {
  padding: 1.5rem;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  font-weight: 500;
  color: #fca5a5;
  margin-bottom: 0.5rem;
}

.form-input, .form-select {
  padding: 0.75rem;
  border: 1px solid rgba(220, 38, 38, 0.35);
  border-radius: 6px;
  font-size: 0.875rem;
  transition: all 0.2s;
  background: #1f2937;
  color: #e5e7eb;
}

.form-input::placeholder {
  color: #9ca3af;
}

.form-input:focus, .form-select:focus {
  outline: none;
  border-color: #f87171;
  box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
  background: rgba(0, 0, 0, 0.8);
}

.form-select option {
  background: #111827;
  color: #e5e7eb;
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  padding-top: 1rem;
  border-top: 1px solid rgba(220, 38, 38, 0.3);
}

/* Filters */
.filters-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 8px 32px rgba(220, 38, 38, 0.22);
  border: 1px solid rgba(220, 38, 38, 0.25);
}

.filter-group {
  display: flex;
  gap: 2rem;
  align-items: center;
  justify-content: space-between;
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
  color: #f87171;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 3rem;
  border: 1px solid rgba(220, 38, 38, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  background: #1f2937;
  color : #e5e7eb;
}
.search-input::placeholder {
  color: #9ca3af;
}

.search-input:focus,
.filter-select:focus,
.form-input:focus,
.form-select:focus {
  outline: none;
  border-color: #f87171;
  box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.22);
  background: #111827;
}

.filter-select {
  padding: 0.75rem;
  border: 1px solid rgba(220, 38, 38, 0.35);
  border-radius: 8px;
  min-width: 180px;
  max-width: 200px;
  background: #1f2937;
  color: #e5e7eb;
}

.filter-select:focus {
  outline: none;
  border-color: #f87171;
  box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
  background: #111827;
}

.filter-select option {
  background: #111827;
  color: #e5e7eb;
}

/* Booking Info Overlay */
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
  border: 1px solid rgba(220, 38, 38, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(220, 38, 38, 0.5);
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
  border-bottom: 1px solid rgba(220, 38, 38, 0.3);
  background: #dc2626;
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
  background: rgba(255, 255, 255, 0.1);
  color: #ffffff;
  cursor: pointer;
  border-radius: 6px;
  transition: all 0.2s;
}

.btn-close:hover {
  background: rgba(255, 255, 255, 0.2);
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
  color: #fca5a5;
  font-size: 0.875rem;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.info-value {
  color: #e5e7eb;
  font-weight: 600;
  padding: 0.5rem;
  background: rgba(31, 41, 55, 0.8);
  border-radius: 6px;
  border: 1px solid rgba(220, 38, 38, 0.3);
}

/* Table */
.table-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(220, 38, 38, 0.22);
  border: 1px solid rgba(220, 38, 38, 0.25);
}

.table-header {
  padding: 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #dc2626;
  border-bottom: none;
}

.table-header h3 {
  margin: 0;
  font-size: 1.125rem;
  font-weight: 600;
  color: #ffffff;
}

.count-badge {
  background: linear-gradient(135deg, #991b1b, #b91c1c);
  color: white;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 500;
  border: 1px solid rgba(220, 38, 38, 0.4);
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

.table-header-row {
  background: #991b1b;
}

.meetings-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 700;
  color: #ffffff;
  border-bottom: none;
}

.table-row {
  transition: background-color 0.3s ease;
  border-bottom: 1px solid rgba(0, 0, 0, 0.5);
}

.table-row:hover {
  background: rgba(220, 38, 38, 0.08);
}

.meetings-table td {
  padding: 1rem;
  vertical-align: middle;
  color: #d1d5db;
  font-size: 0.875rem;
}

.meeting-id {
  font-family: 'Monaco', monospace;
  color: #f87171;
  font-size: 0.875rem;
  font-weight: 600;
}

.meeting-title {
  font-weight: 500;
  color: #e5e7eb;
}

.meeting-schedule {
  color: #d1d5db;
  font-size: 0.875rem;
}

.meeting-organizer {
  color: #d1d5db;
  font-weight: 500;
}

.meeting-status {
  text-align: center;
}

.status-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 500;
}

.status-confirmed {
  background: rgba(16, 185, 129, 0.2);
  color: #86efac;
  border: 1px solid rgba(16, 185, 129, 0.4);
}

.status-cancelled {
  background: rgba(239, 68, 68, 0.2);
  color: #fca5a5;
  border: 1px solid rgba(239, 68, 68, 0.4);
}

.status-pending {
  background: rgba(245, 158, 11, 0.2);
  color: #fbbf24;
  border: 1px solid rgba(245, 158, 11, 0.4);
}

.actions-cell {
  width: 120px;
}

.action-buttons {
  display: flex;
  gap: 0.5rem;
}

.btn-info, .btn-edit, .btn-delete {
  padding: 0.5rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-info {
  background: rgba(220, 38, 38, 0.2);
  color: #f87171;
  border: 1px solid rgba(220, 38, 38, 0.4);
}

.btn-info:hover {
  background: rgba(220, 38, 38, 0.3);
  transform: scale(1.05);
}

.btn-edit {
  background: rgba(220, 38, 38, 0.2);
  color: #f87171;
  border: 1px solid rgba(220, 38, 38, 0.4);
}

.btn-edit:hover {
  background: rgba(220, 38, 38, 0.3);
  transform: scale(1.05);
}

.btn-delete {
  background: rgba(239, 68, 68, 0.2);
  color: #fca5a5;
  border: 1px solid rgba(239, 68, 68, 0.4);
}

.btn-delete:hover {
  background: rgba(239, 68, 68, 0.3);
  transform: scale(1.05);
}

.btn-info svg, .btn-edit svg, .btn-delete svg {
  width: 16px;
  height: 16px;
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

/* Delete Confirmation Modal */
.delete-modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.9);
  backdrop-filter: blur(8px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.delete-modal {
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(220, 38, 38, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(220, 38, 38, 0.5);
  width: 100%;
  max-width: 420px;
  margin: 2rem;
  overflow: hidden;
}

.delete-modal-header {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 2rem 2rem 0;
}

.delete-icon {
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

.delete-icon svg {
  width: 28px;
  height: 28px;
}

.delete-modal-content {
  padding: 1.5rem 2rem;
  text-align: center;
}

.delete-modal-content h3 {
  margin: 0 0 1rem 0;
  font-size: 1.25rem;
  font-weight: 600;
  color: #f87171;
}

.delete-modal-content p {
  margin: 0 0 0.5rem 0;
  color: #d1d5db;
  line-height: 1.5;
}

.warning-text {
  color: #fca5a5;
  font-weight: 500;
  font-size: 0.9rem;
}

.delete-modal-actions {
  display: flex;
  gap: 1rem;
  padding: 0 2rem 2rem;
}

.btn-cancel {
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

.btn-cancel:hover {
  background: rgba(75, 85, 99, 0.8);
  color: #f3f4f6;
  transform: translateY(-1px);
}

.btn-confirm-delete {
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

.btn-confirm-delete:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
}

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
  
  .info-grid {
    grid-template-columns: 1fr;
  }
  
  .booking-overlay {
    padding-top: 5vh;
  }
  
  .form-actions {
    flex-direction: column-reverse;
  }
  
  .delete-modal {
    margin: 1rem;
  }
  
  .delete-modal-actions {
    flex-direction: column;
  }
}
</style>