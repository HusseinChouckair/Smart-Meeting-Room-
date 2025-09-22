<template>
  <div v-if="activeCategory === 'users'" class="users-container">
    <!-- Header Section -->
    <div class="header-section">
      <div class="header-content">
        <h2 class="page-title">
          <svg class="title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          User Management
        </h2>
        <div class="user-stats">
          <span class="stat-badge">{{ filteredUsers.length }} Users</span>
        </div>
      </div>
      
      <!-- Create User Button (Admin only) -->
      <div v-if="loggedInRole === 'Admin' && !showForm">
        <button @click="startCreate" class="btn-primary">
          <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          Add New User
        </button>
      </div>
    </div>

    <!-- Create / Edit User Form -->
    <div v-if="showForm" class="form-container">
      <div class="form-header">
        <h3 class="form-title">
          <svg class="form-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  :d="editMode ? 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z' 
                               : 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'" />
          </svg>
          {{ editMode ? "Edit User" : "Create New User" }}
        </h3>
      </div>
      
      <form @submit.prevent="submitForm" class="user-form">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input
              v-model="formData.name"
              type="text"
              placeholder="Enter full name"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input
              v-model="formData.email"
              type="email"
              placeholder="Enter email address"
              class="form-input"
              required
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">
              Password {{ editMode ? "(Leave blank to keep current)" : "*" }}
            </label>
            <input
              v-model="formData.password"
              type="password"
              placeholder="Enter password"
              class="form-input"
              :required="!editMode"
            />
          </div>
          
          <div class="form-group">
            <label class="form-label">User Role *</label>
            <select v-model="formData.role" class="form-select" required>
              <option value="">Select a role</option>
              <option value="Admin">Administrator</option>
              <option value="Employee">Employee</option>
              <option value="Guest">Guest</option>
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
            {{ editMode ? "Update User" : "Create User" }}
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
            placeholder="Search users by name or email..."
            class="search-input"
          />
        </div>
        
        <select v-model="roleFilter" class="filter-select">
          <option value="">All Roles</option>
          <option value="Admin">Administrator</option>
          <option value="Employee">Employee</option>
          <option value="Guest">Guest</option>
        </select>
      </div>
    </div>

    <!-- Users Table -->
    <div class="table-container">
      <div class="table-wrapper">
        <table class="users-table">
          <thead>
            <tr class="table-header">
              <th>ID</th>
              <th>User</th>
              <th>Email</th>
              <th>Role</th>
              <th v-if="loggedInRole === 'Admin'">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="user in filteredUsers" :key="user.id" class="table-row">
              <td class="user-id">{{ user.id }}</td>
              <td class="user-info">
                <div class="user-avatar">
                  {{ getInitials(user.name) }}
                </div>
                <span class="user-name">{{ user.name }}</span>
              </td>
              <td class="user-email">{{ user.email }}</td>
              <td>
                <span :class="getRoleBadgeClass(user.role)" class="role-badge">
                  {{ user.role }}
                </span>
              </td>
              <td v-if="loggedInRole === 'Admin'" class="actions-cell">
                <div class="action-buttons">
                  <button @click="startEdit(user)" class="btn-edit" title="Edit User">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button @click="confirmDeleteUser(user)" class="btn-delete" title="Delete User">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="filteredUsers.length === 0">
              <td :colspan="loggedInRole === 'Admin' ? 5 : 4" class="empty-state">
                <div class="empty-content">
                  <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  <p>No users found matching your criteria</p>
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
          <h3>Delete User</h3>
          <p>Are you sure you want to delete <strong>{{ userToDelete?.name }}</strong>?</p>
          <p class="warning-text">This action cannot be undone.</p>
        </div>
        <div class="delete-modal-actions">
          <button @click="cancelDelete" class="btn-cancel">Cancel</button>
          <button @click="executeDelete" class="btn-confirm-delete">Delete User</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { ref, computed, onMounted } from "vue";

export default {
  name: "UsersComponent",
  props: {
    activeCategory: String,
    loggedInRole: String,
  },
  setup(props) {
    const users = ref([]);
    const searchQuery = ref("");
    const roleFilter = ref("");
    const showForm = ref(false);
    const editMode = ref(false);
    const formData = ref({ id: null, name: "", email: "", password: "", role: "" });
    const showDeleteModal = ref(false);
    const userToDelete = ref(null);

    const fetchUsers = async () => {
      try {
        const { data } = await axios.get("/api/users");
        users.value = data.sort((a, b) => a.id - b.id); // Sort by ID in ascending order
      } catch (error) {
        console.error("Error fetching users:", error);
      }
    };

    const filteredUsers = computed(() => {
      return users.value.filter((u) => {
        const matchesSearch =
          u.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
          u.email.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesRole = roleFilter.value ? u.role === roleFilter.value : true;
        return matchesSearch && matchesRole;
      }).sort((a, b) => a.id - b.id); // Ensure filtered results are also sorted by ID
    });

    const isFormValid = computed(() => {
      return formData.value.name.trim() && 
             formData.value.email.trim() && 
             formData.value.role &&
             (editMode.value || formData.value.password.trim());
    });

    const startCreate = () => {
      editMode.value = false;
      formData.value = { id: null, name: "", email: "", password: "", role: "" };
      showForm.value = true;
    };

    const startEdit = (user) => {
      editMode.value = true;
      formData.value = { ...user, password: "" };
      showForm.value = true;
    };

    const cancelForm = () => {
      showForm.value = false;
      formData.value = { id: null, name: "", email: "", password: "", role: "" };
    };

    const submitForm = async () => {
      if (!isFormValid.value) return;
      
      try {
        if (editMode.value) {
          const payload = { ...formData.value };
          if (!payload.password) delete payload.password;
          const { data } = await axios.put(`/api/user/update/${formData.value.id}`, payload);
          const index = users.value.findIndex((u) => u.id === formData.value.id);
          if (index !== -1) users.value[index] = { ...users.value[index], ...payload };
        } else {
          const { data } = await axios.post("/api/user/new", formData.value);
          users.value.push(data.user); // Laravel returns { message, user }
        }
        cancelForm();
      } catch (error) {
        console.error("Error saving user:", error);
        if (error.response && error.response.data && error.response.data.message) {
          alert("Error: " + error.response.data.message);
        } else {
          alert("Error saving user. Please try again.");
        }
      }
    };

    const confirmDeleteUser = (user) => {
      userToDelete.value = user;
      showDeleteModal.value = true;
    };

    const cancelDelete = () => {
      showDeleteModal.value = false;
      userToDelete.value = null;
    };

    const executeDelete = async () => {
      if (!userToDelete.value) return;
      
      try {
        await axios.delete(`/api/user/delete/${userToDelete.value.id}`);
        users.value = users.value.filter((u) => u.id !== userToDelete.value.id);
        cancelDelete();
      } catch (error) {
        console.error("Error deleting user:", error);
        alert("Error deleting user. Please try again.");
      }
    };

    const getInitials = (name) => {
      return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    };

    const getRoleBadgeClass = (role) => {
      const classes = {
        'Admin': 'role-admin',
        'Employee': 'role-employee',
        'Guest': 'role-guest'
      };
      return classes[role] || 'role-default';
    };

    onMounted(fetchUsers);

    return {
      users, searchQuery, roleFilter, filteredUsers, showForm, editMode, formData,
      isFormValid, startCreate, startEdit, cancelForm, submitForm, 
      showDeleteModal, userToDelete, confirmDeleteUser, cancelDelete, executeDelete,
      getInitials, getRoleBadgeClass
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
.users-container {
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
  background: #2563eb; 
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(59, 130, 246, 0.22);
  border: 1px solid rgba(59, 130, 246, 0.25);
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

.user-stats .stat-badge {
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: #FFFFFF;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
  border: 1px solid rgba(59, 130, 246, 0.4);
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
  background: linear-gradient(135deg, #1e3a8a, #1e40af);
  color: white;
  box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
}

.btn-success {
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
  box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.btn-success:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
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
  box-shadow: 0 8px 32px rgba(59, 130, 246, 0.22);
  border: 1px solid rgba(59, 130, 246, 0.25);
  margin-bottom: 2rem;
  overflow: hidden;
}




.form-header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  background: #2563eb; /* blue-800 for a slightly darker header than form body */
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

.user-form {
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
  color: #93c5fd;
  margin-bottom: 0.5rem;
}

.form-input, .form-select {
  padding: 0.75rem;
  border: 1px solid rgba(59, 130, 246, 0.35);
  border-radius: 6px;
  font-size: 0.875rem;
  transition: all 0.2s;
  background: #1f2937; /* lighter dark input surface */
  color: #e5e7eb;
}

.form-input::placeholder {
  color: #9ca3af;
}

.form-input:focus, .form-select:focus {
  outline: none;
  border-color: #60a5fa;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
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
  border-top: 1px solid rgba(59, 130, 246, 0.3);
}

/* Filters */
.filters-container {
  background: #111827;
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 8px 32px rgba(59, 130, 246, 0.22);
  border: 1px solid rgba(59, 130, 246, 0.25);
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
  color: #60a5fa;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem 0.75rem 3rem;
  border: 1px solid rgba(59, 130, 246, 0.35);
  border-radius: 8px;
  font-size: 0.875rem;
  background: #1f2937;
  color: #e5e7eb;
}

.search-input::placeholder {
  color: #9ca3af;
}

.search-input:focus,
.filter-select:focus,
.form-input:focus,
.form-select:focus {
  outline: none;
  border-color: #60a5fa;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.22);
  background: #111827;
}


.filter-select {
  padding: 0.75rem;
  border: 1px solid rgba(59, 130, 246, 0.35);
  border-radius: 8px;
  min-width: 180px;
  max-width: 200px;
  background: #1f2937;
  color: #e5e7eb;
}

.filter-select:focus {
  outline: none;
  border-color: #60a5fa;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
  background: #111827;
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
  box-shadow: 0 8px 32px rgba(59, 130, 246, 0.22);
  border: 1px solid rgba(59, 130, 246, 0.25);
}


.table-wrapper {
  overflow-x: auto;
}

.users-table {
  width: 100%;
  border-collapse: collapse;
}

.table-header {
  background: #2563eb; /* blue-600 header bar */
}

.users-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 700;
  color: #ffffff;          /* white titles */
  border-bottom: none;
}


.table-row {
  transition: background-color 0.3s ease;
  border-bottom: 1px solid rgba(0, 0, 0, 0.5);
}

.table-row:hover {
  background: rgba(37, 99, 235, 0.08);
}

.users-table td {
  padding: 1rem;
  vertical-align: middle;
  color: #d1d5db;
}

.user-id {
  font-family: 'Monaco', monospace;
  color: #60a5fa;
  font-size: 0.875rem;
  font-weight: 600;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.user-avatar {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  font-size: 0.875rem;
}

.user-name {
  font-weight: 500;
  color: #e5e7eb;
}

.user-email {
  color: #9ca3af;
  font-size: 0.875rem;
}

.role-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.75rem;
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
  background: rgba(59, 130, 246, 0.2);
  color: #60a5fa;
  border: 1px solid rgba(59, 130, 246, 0.4);
}

.btn-edit:hover {
  background: rgba(59, 130, 246, 0.3);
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
  border: 1px solid rgba(59, 130, 246, 0.4);
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(59, 130, 246, 0.5);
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
  color: #60a5fa;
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
  .users-container {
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
}
</style>