<template>
  <div v-if="activeCategory === 'rooms'" class="rooms-container">
    <!-- Header Section -->
    <div class="header-section">
      <div class="header-content">
        <h2 class="page-title">
          <svg class="title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
          Room Management
        </h2>
        <div class="room-stats">
          <span class="stat-badge">{{ filteredRooms.length }} Rooms</span>
        </div>
      </div>
      
      <!-- Create Room Button (Admin only) -->
      <div v-if="loggedInRole === 'Admin' && !showForm">
        <button @click="startCreate" class="btn-primary">
          <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          Add New Room
        </button>
      </div>
    </div>

    <!-- Create / Edit Room Form -->
    <div v-if="showForm" class="form-container">
      <div class="form-header">
        <h3 class="form-title">
          <svg class="form-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  :d="editMode ? 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z' 
                               : 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'" />
          </svg>
          {{ editMode ? "Edit Room" : "Create New Room" }}
        </h3>
      </div>
      
      <form @submit.prevent="submitForm" class="room-form">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Room Name *</label>
            <input
              v-model="formData.RoomName"
              type="text"
              placeholder="Enter room name"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">Location *</label>
            <input
              v-model="formData.Location"
              type="text"
              placeholder="Enter location"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">Capacity *</label>
            <input
              v-model="formData.Capacity"
              type="number"
              placeholder="Enter capacity"
              class="form-input"
              required
              min="1"
            />
          </div>
          
          <div class="form-group full-width">
            <label class="form-label">Features</label>
            <textarea
              v-model="formData.Features"
              placeholder="Enter room features (e.g., Projector, Whiteboard, Video Conference)"
              class="form-textarea"
              rows="3"
            ></textarea>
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
            {{ editMode ? "Update Room" : "Create Room" }}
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
            placeholder="Search rooms by name or location..."
            class="search-input"
          />
        </div>
        
        <select v-model="capacityFilter" class="filter-select">
          <option value="">All Capacities</option>
          <option value="small">Small (1-10)</option>
          <option value="medium">Medium (11-25)</option>
          <option value="large">Large (26+)</option>
        </select>
      </div>
    </div>

    <!-- Rooms Table -->
    <div class="table-container">
      <div class="table-wrapper">
        <table class="rooms-table">
          <thead>
            <tr class="table-header">
              <th>ID</th>
              <th>Room</th>
              <th>Location</th>
              <th>Capacity</th>
              <th>Features</th>
              <th v-if="loggedInRole === 'Admin'">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="room in filteredRooms" :key="room.RoomID" class="table-row">
              <td class="room-id">{{ room.RoomID }}</td>
              <td class="room-info">
                <div class="room-image">
                  <img :src="getRoomImage(room.RoomID)" :alt="room.RoomName" />
                </div>
                <div class="room-details">
                  <span class="room-name">{{ room.RoomName }}</span>
                  <span class="room-type">Meeting Room</span>
                </div>
              </td>
              <td class="room-location">
                <div class="location-wrapper">
                  <svg class="location-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  {{ room.Location }}
                </div>
              </td>
              <td class="room-capacity">
                <span :class="getCapacityBadgeClass(room.Capacity)" class="capacity-badge">
                  <svg class="capacity-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                  {{ room.Capacity }}
                </span>
              </td>
              <td class="room-features">
                <div class="features-list">
                  {{ room.Features || 'No features listed' }}
                </div>
              </td>
              <td v-if="loggedInRole === 'Admin'" class="actions-cell">
                <div class="action-buttons">
                  <button @click="startEdit(room)" class="btn-edit" title="Edit Room">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button @click="confirmDeleteRoom(room)" class="btn-delete" title="Delete Room">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="filteredRooms.length === 0">
              <td :colspan="loggedInRole === 'Admin' ? 6 : 5" class="empty-state">
                <div class="empty-content">
                  <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                  <p>No rooms found matching your criteria</p>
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
          <h3>Delete Room</h3>
          <p>Are you sure you want to delete <strong>{{ roomToDelete?.RoomName }}</strong>?</p>
          <p class="warning-text">This action cannot be undone and will affect any existing bookings.</p>
        </div>
        <div class="delete-modal-actions">
          <button @click="cancelDelete" class="btn-cancel">Cancel</button>
          <button @click="executeDelete" class="btn-confirm-delete">Delete Room</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { ref, computed, onMounted } from "vue";

export default {
  name: "RoomsComponent",
  props: {
    activeCategory: String,
    loggedInRole: String,
  },
  setup(props) {
    const rooms = ref([]);
    const searchQuery = ref("");
    const capacityFilter = ref("");
    const showForm = ref(false);
    const editMode = ref(false);
    const formData = ref({ RoomID: null, RoomName: "", Features: "", Location: "", Capacity: "" });
    const showDeleteModal = ref(false);
    const roomToDelete = ref(null);

    const fetchRooms = async () => {
      try {
        const { data } = await axios.get("/api/rooms");
        rooms.value = data.sort((a, b) => a.RoomID - b.RoomID);
      } catch (error) {
        console.error("Error fetching rooms:", error);
      }
    };

    const filteredRooms = computed(() => {
      return rooms.value.filter((r) => {
        const matchesSearch = (r.RoomName + r.Location).toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesCapacity = capacityFilter.value ? 
          (capacityFilter.value === 'small' && r.Capacity <= 10) ||
          (capacityFilter.value === 'medium' && r.Capacity >= 11 && r.Capacity <= 25) ||
          (capacityFilter.value === 'large' && r.Capacity >= 26) : true;
        return matchesSearch && matchesCapacity;
      }).sort((a, b) => a.RoomID - b.RoomID);
    });

    const isFormValid = computed(() => {
      return formData.value.RoomName.trim() && 
             formData.value.Location.trim() && 
             formData.value.Capacity > 0;
    });

    const startCreate = () => {
      editMode.value = false;
      formData.value = { RoomID: null, RoomName: "", Features: "", Location: "", Capacity: "" };
      showForm.value = true;
    };

    const startEdit = (room) => {
      editMode.value = true;
      formData.value = { ...room };
      showForm.value = true;
    };

    const cancelForm = () => {
      showForm.value = false;
      formData.value = { RoomID: null, RoomName: "", Features: "", Location: "", Capacity: "" };
    };

    const submitForm = async () => {
      if (!isFormValid.value) return;
      
      try {
        if (editMode.value) {
          const { data } = await axios.put(`/api/room/update/${formData.value.RoomID}`, formData.value);
          const index = rooms.value.findIndex((r) => r.RoomID === formData.value.RoomID);
          if (index !== -1) rooms.value[index] = { ...rooms.value[index], ...formData.value };
        } else {
          const { data } = await axios.post("/api/room/new", formData.value);
          rooms.value.push(data);
        }
        cancelForm();
      } catch (error) {
        console.error("Error saving room:", error);
        if (error.response && error.response.data && error.response.data.message) {
          alert("Error: " + error.response.data.message);
        } else {
          alert("Error saving room. Please try again.");
        }
      }
    };

    const confirmDeleteRoom = (room) => {
      roomToDelete.value = room;
      showDeleteModal.value = true;
    };

    const cancelDelete = () => {
      showDeleteModal.value = false;
      roomToDelete.value = null;
    };

    const executeDelete = async () => {
      if (!roomToDelete.value) return;
      
      try {
        await axios.delete(`/api/room/delete/${roomToDelete.value.RoomID}`);
        rooms.value = rooms.value.filter((r) => r.RoomID !== roomToDelete.value.RoomID);
        cancelDelete();
      } catch (error) {
        console.error("Error deleting room:", error);
        alert("Error deleting room. Please try again.");
      }
    };

    const getRoomImage = (roomId) => {
      const images = [
        'https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1556761175-4b46a572b786?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1553895501-af9e282e7fc1?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1515169067868-5387ec128ae3?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1582653291997-079a1c04e5a1?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1497366412874-3415097a27e7?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1431540015161-0bf868a2d407?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1571624436279-b272aff752b5?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1541746972996-4e0b0f93e586?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1568992687947-868a62a9f521?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1535924812005-6799770ca2da?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1562813733-b31f71025d54?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1577412647305-991150c7d163?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1553164499-3cb5e8b4db1f?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1551135049-8a33b5883817?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1549618336-a8977ebb8c88?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1517502884422-41eaead166d4?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1606857521015-7f9fcf423740?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1560472354-a33786877d65?w=400&h=300&fit=crop',
        'https://images.unsplash.com/photo-1497215728101-856f4ea42174?w=400&h=300&fit=crop'
      ];
      return images[roomId % images.length];
    };

    const getCapacityBadgeClass = (capacity) => {
      if (capacity <= 10) return 'capacity-small';
      if (capacity <= 25) return 'capacity-medium';
      return 'capacity-large';
    };

    onMounted(fetchRooms);

    return {
      rooms, searchQuery, capacityFilter, filteredRooms, showForm, editMode, formData,
      isFormValid, startCreate, startEdit, cancelForm, submitForm,
      showDeleteModal, roomToDelete, confirmDeleteRoom, cancelDelete, executeDelete,
      getRoomImage, getCapacityBadgeClass
    };
  },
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
.rooms-container {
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
  background: #22c55e;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(34, 197, 94, 0.22);
  border: 1px solid rgba(34, 197, 94, 0.25);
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

.room-stats .stat-badge {
  background: linear-gradient(135deg, #16a34a, #15803d);
  color: #FFFFFF;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
  border: 1px solid rgba(34, 197, 94, 0.4);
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
  background: linear-gradient(135deg, #16a34a, #15803d);
  color: white;
  box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
}

.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(34, 197, 94, 0.5);
}

.btn-success {
  background: linear-gradient(135deg, #22c55e, #16a34a);
  color: white;
  box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
}

.btn-success:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(34, 197, 94, 0.5);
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
  box-shadow: 0 8px 32px rgba(34, 197, 94, 0.22);
  border: 1px solid rgba(34, 197, 94, 0.25);
  margin-bottom: 2rem;
  overflow: hidden;
}

.form-header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: #22c55e;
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

.room-form {
  padding: 1.5rem;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.full-width {
  grid-column: 1 / -1;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  font-weight: 500;
  color: #86efac;
  margin-bottom: 0.5rem;
}

.form-input, .form-textarea {
  padding: 0.75rem;
  border: 1px solid rgba(34, 197, 94, 0.35);
  border-radius: 6px;
  font-size: 0.875rem;
  transition: all 0.2s;
  background: #1f2937;
  color: #e5e7eb;
  resize: vertical;
}

.form-input::placeholder,
.form-textarea::placeholder {
  color: #9ca3af;
}

.form-input:focus,
.form-textarea:focus {
  outline: none;
  border-color: #4ade80;
  box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
  background: rgba(0, 0, 0, 0.8);
}

.form-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
  padding-top: 1rem;
  border-top: 1px solid rgba(34, 197, 94, 0.3);
}

/* Filters */
.filters-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 8px 32px rgba(34, 197, 94, 0.22);
  border: 1px solid rgba(34, 197, 94, 0.25);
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
  color: #4ade80;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 3rem;
  border: 1px solid rgba(34, 197, 94, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  background: #1f2937;
  color: #e5e7eb;
}

.search-input::placeholder {
  color: #9ca3af;
}

.search-input:focus,
.filter-select:focus {
  outline: none;
  border-color: #4ade80;
  box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.22);
  background: #111827;
}

.filter-select {
  padding: 0.75rem;
  border: 1px solid rgba(34, 197, 94, 0.35);
  border-radius: 8px;
  min-width: 180px;
  max-width: 200px;
  background: #1f2937;
  color: #e5e7eb;
}

.filter-select option {
  background: #111827;
  color: #e5e7eb;
}

/* Table */
.table-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(34, 197, 94, 0.22);
  border: 1px solid rgba(34, 197, 94, 0.25);
}

.table-wrapper {
  overflow-x: auto;
}

.rooms-table {
  width: 100%;
  border-collapse: collapse;
}

.table-header {
  background: #22c55e;
}

.rooms-table th {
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
  background: rgba(34, 197, 94, 0.08);
}

.rooms-table td {
  padding: 1rem;
  vertical-align: middle;
  color: #d1d5db;
}

.room-id {
  font-family: 'Monaco', monospace;
  color: #4ade80;
  font-size: 0.875rem;
  font-weight: 600;
}

.room-info {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.room-image {
  width: 60px;
  height: 45px;
  border-radius: 8px;
  overflow: hidden;
  flex-shrink: 0;
  border: 2px solid rgba(34, 197, 94, 0.3);
}

.room-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.room-details {
  display: flex;
  flex-direction: column;
}

.room-name {
  font-weight: 500;
  color: #e5e7eb;
}

.room-type {
  font-size: 0.75rem;
  color: #9ca3af;
}

.location-wrapper {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #9ca3af;
  font-size: 0.875rem;
}

.location-icon {
  width: 16px;
  height: 16px;
  color: #4ade80;
}

.capacity-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 500;
}

.capacity-icon {
  width: 14px;
  height: 14px;
}

.capacity-small {
  background: rgba(34, 197, 94, 0.2);
  color: #86efac;
  border: 1px solid rgba(34, 197, 94, 0.4);
}

.capacity-medium {
  background: rgba(16, 185, 129, 0.2);
  color: #6ee7b7;
  border: 1px solid rgba(16, 185, 129, 0.4);
}

.capacity-large {
  background: rgba(5, 150, 105, 0.2);
  color: #a7f3d0;
  border: 1px solid rgba(5, 150, 105, 0.4);
}

.room-features {
  color: #9ca3af;
  font-size: 0.875rem;
  max-width: 200px;
}

.features-list {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.actions-cell {
  width: 120px;
}

.action-buttons {
  display: flex;
  gap: 0.5rem;
}

.btn-edit, .btn-delete {
  padding: 0.5rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-edit {
  background: rgba(34, 197, 94, 0.2);
  color: #4ade80;
  border: 1px solid rgba(34, 197, 94, 0.4);
}

.btn-edit:hover {
  background: rgba(34, 197, 94, 0.3);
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

.btn-edit svg, .btn-delete svg {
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
  border: 1px solid rgba(34, 197, 94, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(34, 197, 94, 0.5);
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
  color: #4ade80;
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
  .rooms-container {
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
  
  .form-actions {
    flex-direction: column-reverse;
  }
  
  .delete-modal {
    margin: 1rem;
  }
  
  .delete-modal-actions {
    flex-direction: column;
  }
  
  .room-info {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>