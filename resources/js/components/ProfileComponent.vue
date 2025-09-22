<template>
  <div class="page">
    <!-- Animated Stars Background -->
    <div class="stars-container">
      <div class="star" v-for="n in 200" :key="n" :style="getStarStyle(n)"></div>
    </div>

    <div class="profile-container">
      <!-- Header Section -->
      <div class="header-section">
        <div class="header-content">
          <div class="title-section">
            <div class="brand-icon">
              <div class="icon-grid">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
              </div>
            </div>
            <h1 class="page-title">Profile Settings</h1>
            <p class="page-subtitle">Manage your account information and preferences</p>
          </div>
        </div>
      </div>

      <!-- Profile Card -->
      <div class="profile-card">
        <!-- User Info Section -->
        <div class="user-info-section">
          <div class="user-avatar">
            <div class="avatar-circle">
              <div class="avatar-ring"></div>
              <div class="avatar-content">
                <svg class="avatar-icon" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
              </div>
              <div class="status-indicator"></div>
            </div>
          </div>
          
          <div class="user-details">
            <h2 class="user-name">{{ user?.name || 'User' }}</h2>
            <div class="user-meta">
              <div class="meta-item">
                <div class="meta-icon">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                </div>
                <div class="meta-content">
                  <span class="meta-label">ID</span>
                  <span class="meta-value">{{ user?.id }}</span>
                </div>
              </div>
              <div class="meta-item">
                <div class="meta-icon">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                  </svg>
                </div>
                <div class="meta-content">
                  <span class="meta-label">Role</span>
                  <span class="meta-badge" :class="getRoleBadgeClass(user?.role)">{{ user?.role }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
          <h3 class="section-title">
            <svg class="section-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Account Information
          </h3>
          
          <!-- Name Field (Read Only) -->
          <div class="field-group">
            <div class="field-header">
              <label class="field-label">
                <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Full Name
              </label>
            </div>
            <div class="field-content">
              <div class="field-display read-only">
                <span class="display-text">{{ user?.name || 'Not set' }}</span>
                <div class="display-accent"></div>
              </div>
            </div>
          </div>

          <!-- Email Field -->
          <div class="field-group">
            <div class="field-header">
              <label class="field-label">
                <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Email Address
              </label>
              <button class="field-action" @click="editing.email = !editing.email">
                <svg v-if="editing.email" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <svg v-else fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                {{ editing.email ? 'Save' : 'Edit' }}
              </button>
            </div>
            <div class="field-content">
              <div v-if="!editing.email" class="field-display">
                <span class="display-text">{{ form.email }}</span>
                <div class="display-accent"></div>
              </div>
              <div v-else class="field-input-container">
                <input 
                  v-model="form.email" 
                  type="email" 
                  class="field-input"
                  placeholder="Enter your email address"
                  @keyup.enter="editing.email = false"
                />
                <div class="input-focus-ring"></div>
              </div>
            </div>
          </div>

          <!-- Password Field -->
          <div class="field-group">
            <div class="field-header">
              <label class="field-label">
                <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Password
              </label>
              <button class="field-action" @click="editing.password = !editing.password">
                <svg v-if="editing.password" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <svg v-else fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                </svg>
                {{ editing.password ? 'Save' : 'Change' }}
              </button>
            </div>
            <div class="field-content">
              <div v-if="!editing.password" class="field-display">
                <div class="password-display">
                  <div class="password-dots">
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                  </div>
                  <span class="password-text">Password protected</span>
                </div>
                <div class="display-accent"></div>
              </div>
              <div v-else class="password-inputs">
                <div class="field-input-container">
                  <input 
                    v-model="form.password" 
                    type="password" 
                    placeholder="New password" 
                    class="field-input"
                    @keyup.enter="$event.target.nextElementSibling?.focus()"
                  />
                  <div class="input-focus-ring"></div>
                </div>
                <div class="field-input-container">
                  <input 
                    v-model="form.password_confirmation" 
                    type="password" 
                    placeholder="Confirm new password" 
                    class="field-input"
                    @keyup.enter="editing.password = false"
                  />
                  <div class="input-focus-ring"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Section -->
        <div class="action-section">
          <div class="action-buttons">
            <button class="btn btn-primary" :disabled="saving" @click="save">
              <div v-if="saving" class="btn-loading">
                <div class="spinner"></div>
                <span>Saving...</span>
              </div>
              <div v-else class="btn-content">
                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Save Changes</span>
              </div>
            </button>
            <button class="btn btn-secondary" @click="goBack">
              <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
              </svg>
              <span>Back to Homepage</span>
            </button>
          </div>
        </div>

        <!-- Status Messages -->
        <div class="status-section">
          <div v-if="error" class="status-message error-message">
            <div class="status-icon">
              <svg fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
              </svg>
            </div>
            <div class="status-content">
              <span class="status-title">Error</span>
              <span class="status-text">{{ error }}</span>
            </div>
          </div>
          
          <div v-if="success" class="status-message success-message">
            <div class="status-icon">
              <svg fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
              </svg>
            </div>
            <div class="status-content">
              <span class="status-title">Success</span>
              <span class="status-text">{{ success }}</span>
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
  name: 'ProfileComponent',
  data() {
    return {
      user: { id: '', name: '', email: '', role: '' },
      form: { email: '', password: '', password_confirmation: '' },
      editing: { email: false, password: false },
      saving: false,
      error: '',
      success: ''
    };
  },
  methods: {
    async loadMe() {
      try {
        const { data } = await axios.get('/api/me');
        this.user = data;
        this.form.email = data.email;
      } catch (err) {
        this.error = 'Failed to load profile.';
      }
    },
    async save() {
      this.error = '';
      this.success = '';
      this.saving = true;

      try {
        const payload = {
          name: this.user.name, // Include name to avoid validation errors
          email: this.form.email,
        };

        if (this.editing.password && this.form.password) {
          payload.password = this.form.password;
          payload.password_confirmation = this.form.password_confirmation;
        }

        const { data } = await axios.post('/profile/update', payload);

        if (data.success) {
          this.success = data.message || 'Profile updated successfully.';
          this.user.email = data.email || this.user.email;
          this.form.password = '';
          this.form.password_confirmation = '';
          this.editing.password = false;
          this.editing.email = false;
        } else {
          this.error = data.message || 'Update failed.';
        }
      } catch (err) {
        if (err.response?.data?.errors) {
          const first = Object.values(err.response.data.errors)[0];
          this.error = Array.isArray(first) ? first[0] : (first || 'Validation error.');
        } else if (err.response?.data?.message) {
          this.error = err.response.data.message;
        } else {
          this.error = 'Something went wrong.';
        }
      } finally {
        this.saving = false;
      }
    },
    goBack() {
      window.location.href = '/homepage';
    },
    getRoleBadgeClass(role) {
      const classes = {
        'Admin': 'badge-admin',
        'Employee': 'badge-employee',
        'Guest': 'badge-guest'
      };
      return classes[role] || 'badge-default';
    },
    getStarStyle(index) {
      const size = Math.random() * 3 + 1;
      const animationDelay = Math.random() * 5;
      const animationDuration = Math.random() * 3 + 4;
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
    this.loadMe(); 
  }
};
</script>

<style scoped>
* { box-sizing: border-box; }

.page {
  min-height: 100vh;
  background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
  position: relative;
  padding: 2rem 1rem;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  overflow-x: hidden;
}

/* Animated Stars Background */
.stars-container {
  position: fixed;
  inset: 0;
  z-index: 1;
  overflow: hidden;
}

.star {
  position: absolute;
  background: rgba(255, 255, 255, 0.8);
  border-radius: 50%;
  animation: starFlow linear infinite, twinkle ease-in-out infinite;
}

@keyframes starFlow {
  0% { 
    transform: translateY(110vh) rotate(0deg);
  }
  100% { 
    transform: translateY(-10vh) rotate(360deg);
  }
}

@keyframes twinkle {
  0%, 100% { opacity: 0.3; }
  50% { opacity: 1; }
}

.profile-container {
  max-width: 700px;
  margin: 0 auto;
  position: relative;
  z-index: 10;
}

.header-section {
  margin-bottom: 2rem;
  text-align: center;
  animation: slideDown 0.8s ease-out;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-40px); }
  to { opacity: 1; transform: translateY(0); }
}

.header-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.title-section {
  color: white;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.brand-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(45deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.1));
  border-radius: 16px;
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
  top: -2px;
  left: -2px;
  right: -2px;
  bottom: -2px;
  background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #667eea);
  border-radius: 18px;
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

.icon-grid .dot {
  width: 8px;
  height: 8px;
  background: white;
  border-radius: 50%;
  opacity: 0.9;
  animation: pulse 2s ease-in-out infinite;
}

.icon-grid .dot:nth-child(1) { animation-delay: 0s; }
.icon-grid .dot:nth-child(2) { animation-delay: 0.5s; }
.icon-grid .dot:nth-child(3) { animation-delay: 1s; }
.icon-grid .dot:nth-child(4) { animation-delay: 1.5s; }

@keyframes pulse {
  0%, 100% { opacity: 0.6; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.2); }
}

.page-title {
  font-size: 3rem;
  font-weight: 900;
  margin: 0;
  background: linear-gradient(135deg, #fff 0%, rgba(255,255,255,0.8) 50%, rgba(255,255,255,0.9) 100%);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
  letter-spacing: -2px;
}

.page-subtitle {
  font-size: 1.2rem;
  margin: 0;
  opacity: 0.95;
  font-weight: 300;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.profile-card {
  background: rgba(30, 41, 59, 0.95);
  backdrop-filter: blur(20px);
  border-radius: 28px;
  box-shadow: 
    0 40px 80px rgba(0, 0, 0, 0.3),
    0 16px 40px rgba(0, 0, 0, 0.2),
    inset 0 2px 0 rgba(255, 255, 255, 0.1);
  overflow: hidden;
  position: relative;
  border: 2px solid rgba(255, 255, 255, 0.1);
  animation: slideUp 0.8s ease-out;
}

@keyframes slideUp {
  from { opacity: 0; transform: translateY(50px); }
  to { opacity: 1; transform: translateY(0); }
}

.profile-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 6px;
  background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #667eea);
  background-size: 400% 100%;
  animation: gradientShift 6s ease-in-out infinite;
}

@keyframes gradientShift {
  0%, 100% { background-position: 0% 50%; }
  25% { background-position: 100% 50%; }
  50% { background-position: 200% 50%; }
  75% { background-position: 300% 50%; }
}

.user-info-section {
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(240, 147, 251, 0.1) 100%);
  padding: 2.5rem;
  display: flex;
  align-items: center;
  gap: 2rem;
  border-bottom: 2px solid rgba(102, 126, 234, 0.2);
  position: relative;
}

.user-info-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: 
    radial-gradient(circle at 20% 20%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
    radial-gradient(circle at 80% 80%, rgba(240, 147, 251, 0.1) 0%, transparent 50%);
  pointer-events: none;
}

.user-avatar {
  position: relative;
  z-index: 2;
}

.avatar-circle {
  width: 100px;
  height: 100px;
  position: relative;
  animation: floatAvatar 6s ease-in-out infinite;
}

@keyframes floatAvatar {
  0%, 100% { transform: translateY(0px) rotate(0deg); }
  50% { transform: translateY(-8px) rotate(2deg); }
}

.avatar-ring {
  position: absolute;
  inset: -4px;
  border-radius: 50%;
  background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #667eea);
  animation: rotate 4s linear infinite;
  padding: 4px;
}

.avatar-content {
  position: absolute;
  inset: 4px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 
    inset 0 4px 8px rgba(255, 255, 255, 0.2),
    0 8px 32px rgba(102, 126, 234, 0.3);
}

.avatar-icon {
  width: 50px;
  height: 50px;
  color: white;
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
}

.status-indicator {
  position: absolute;
  bottom: 8px;
  right: 8px;
  width: 16px;
  height: 16px;
  background: #10b981;
  border: 3px solid white;
  border-radius: 50%;
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
  animation: statusPulse 2s ease-in-out infinite;
}

@keyframes statusPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

.user-details {
  flex: 1;
  min-width: 0;
  z-index: 2;
}

.user-name {
  font-size: 2rem;
  font-weight: 800;
  margin: 0 0 1.2rem 0;
  color: #e2e8f0;
  background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 50%, #94a3b8 100%);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: -1px;
}

.user-meta {
  display: flex;
  gap: 2rem;
  flex-wrap: wrap;
}

.meta-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem 1.25rem;
  background: rgba(51, 65, 85, 0.6);
  border-radius: 16px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.meta-item::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
  transition: left 0.5s;
}

.meta-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px rgba(102, 126, 234, 0.3);
}

.meta-item:hover::before {
  left: 100%;
}

.meta-icon {
  width: 20px;
  height: 20px;
  color: #667eea;
  flex-shrink: 0;
}

.meta-content {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.meta-label {
 font-size: 0.75rem;
 color: #94a3b8;
 font-weight: 500;
 text-transform: uppercase;
 letter-spacing: 0.5px;
}

.meta-value {
 font-size: 0.875rem;
 color: #e2e8f0;
 font-weight: 700;
 font-family: 'SF Mono', Monaco, monospace;
}

.meta-badge {
 font-size: 0.75rem;
 font-weight: 700;
 padding: 0.4rem 0.8rem;
 border-radius: 16px;
 text-transform: uppercase;
 letter-spacing: 0.1em;
 transition: all 0.3s ease;
 box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.badge-admin { 
 background: linear-gradient(135deg, #ef4444, #dc2626); 
 color: white; 
}
.badge-employee { 
 background: linear-gradient(135deg, #10b981, #059669); 
 color: white; 
}
.badge-guest { 
 background: linear-gradient(135deg, #8b5cf6, #7c3aed); 
 color: white; 
}
.badge-default { 
 background: linear-gradient(135deg, #6b7280, #4b5563); 
 color: white; 
}

.form-section {
 padding: 2.5rem;
}

.section-title {
 font-size: 1.5rem;
 font-weight: 800;
 color: #e2e8f0;
 margin: 0 0 2rem 0;
 padding-bottom: 1rem;
 border-bottom: 3px solid transparent;
 background: linear-gradient(90deg, rgba(102, 126, 234, 0.3), rgba(240, 147, 251, 0.1)) bottom;
 background-size: 100% 3px;
 background-repeat: no-repeat;
 display: flex;
 align-items: center;
 gap: 1rem;
 position: relative;
}

.section-title::after {
 content: '';
 position: absolute;
 bottom: -3px;
 left: 0;
 width: 60px;
 height: 3px;
 background: linear-gradient(90deg, #667eea, #f093fb);
 border-radius: 2px;
}

.section-icon {
 width: 24px;
 height: 24px;
 color: #667eea;
 filter: drop-shadow(0 2px 4px rgba(102, 126, 234, 0.2));
}

.field-group {
 margin-bottom: 2rem;
 opacity: 0;
 animation: fadeInUp 0.6s ease forwards;
}

.field-group:nth-child(2) { animation-delay: 0.1s; }
.field-group:nth-child(3) { animation-delay: 0.2s; }
.field-group:nth-child(4) { animation-delay: 0.3s; }

@keyframes fadeInUp {
 from { opacity: 0; transform: translateY(30px); }
 to { opacity: 1; transform: translateY(0); }
}

.field-header {
 display: flex;
 align-items: center;
 justify-content: space-between;
 margin-bottom: 1.25rem;
}

.field-label {
 display: flex;
 align-items: center;
 gap: 0.75rem;
 font-size: 1rem;
 font-weight: 700;
 color: #cbd5e1;
}

.field-icon {
 width: 18px;
 height: 18px;
 color: #94a3b8;
}

.field-action {
 background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
 border: none;
 color: white;
 font-size: 0.75rem;
 font-weight: 600;
 cursor: pointer;
 padding: 0.6rem 1.2rem;
 border-radius: 20px;
 transition: all 0.3s ease;
 box-shadow: 0 6px 16px rgba(102, 126, 234, 0.3);
 display: flex;
 align-items: center;
 gap: 0.5rem;
 position: relative;
 overflow: hidden;
}

.field-action::before {
 content: '';
 position: absolute;
 top: 0;
 left: -100%;
 width: 100%;
 height: 100%;
 background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
 transition: left 0.5s;
}

.field-action:hover {
 transform: translateY(-2px);
 box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
}

.field-action:hover::before {
 left: 100%;
}

.field-action svg {
 width: 14px;
 height: 14px;
}

.field-content {
 position: relative;
}

.field-display {
 background: rgba(51, 65, 85, 0.4);
 border: 2px solid rgba(102, 126, 234, 0.2);
 border-radius: 16px;
 padding: 1.25rem;
 min-height: 3.5rem;
 display: flex;
 align-items: center;
 transition: all 0.3s ease;
 position: relative;
 overflow: hidden;
 backdrop-filter: blur(10px);
}

.field-display.read-only {
 border-color: rgba(107, 114, 128, 0.3);
 background: rgba(51, 65, 85, 0.3);
}

.field-display:hover {
 transform: translateY(-2px);
 box-shadow: 0 12px 24px rgba(102, 126, 234, 0.2);
 border-color: rgba(102, 126, 234, 0.3);
}

.display-text {
 font-size: 1rem;
 font-weight: 600;
 color: #e2e8f0;
 flex: 1;
}

.display-accent {
 position: absolute;
 top: 0;
 right: 0;
 bottom: 0;
 width: 4px;
 background: linear-gradient(135deg, #667eea, #f093fb);
 border-radius: 0 14px 14px 0;
}

.password-display {
 display: flex;
 align-items: center;
 gap: 1rem;
 width: 100%;
}

.password-dots {
 display: flex;
 gap: 0.5rem;
}

.password-dots .dot {
 width: 6px;
 height: 6px;
 background: #667eea;
 border-radius: 50%;
 animation: dotPulse 1.5s ease-in-out infinite;
}

.password-dots .dot:nth-child(1) { animation-delay: 0s; }
.password-dots .dot:nth-child(2) { animation-delay: 0.2s; }
.password-dots .dot:nth-child(3) { animation-delay: 0.4s; }
.password-dots .dot:nth-child(4) { animation-delay: 0.6s; }
.password-dots .dot:nth-child(5) { animation-delay: 0.8s; }
.password-dots .dot:nth-child(6) { animation-delay: 1s; }
.password-dots .dot:nth-child(7) { animation-delay: 1.2s; }
.password-dots .dot:nth-child(8) { animation-delay: 1.4s; }

@keyframes dotPulse {
 0%, 100% { opacity: 0.4; transform: scale(1); }
 50% { opacity: 1; transform: scale(1.2); }
}

.password-text {
 font-size: 0.875rem;
 color: #94a3b8;
 font-style: italic;
}

.field-input-container {
 position: relative;
}

.field-input {
 width: 100%;
 padding: 1.25rem;
 border: 2px solid rgba(102, 126, 234, 0.3);
 border-radius: 16px;
 font-size: 1rem;
 background: rgba(51, 65, 85, 0.5);
 backdrop-filter: blur(10px);
 transition: all 0.3s ease;
 outline: none;
 font-weight: 500;
 color: #e2e8f0;
}

.field-input::placeholder {
 color: #64748b;
 font-style: italic;
}

.field-input:focus {
 border-color: #667eea;
 background: rgba(51, 65, 85, 0.7);
 transform: translateY(-2px);
 box-shadow: 0 12px 24px rgba(102, 126, 234, 0.2);
}

.input-focus-ring {
 position: absolute;
 inset: -2px;
 border-radius: 18px;
 background: linear-gradient(135deg, #667eea, #f093fb);
 opacity: 0;
 transition: opacity 0.3s ease;
 z-index: -1;
 padding: 2px;
}

.field-input:focus + .input-focus-ring {
 opacity: 0.6;
}

.password-inputs {
 display: grid;
 gap: 1.25rem;
}

.action-section {
 background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(240, 147, 251, 0.1) 100%);
 padding: 2.5rem;
 border-top: 2px solid rgba(102, 126, 234, 0.2);
 position: relative;
}

.action-section::before {
 content: '';
 position: absolute;
 top: 0;
 left: 0;
 right: 0;
 bottom: 0;
 background: 
   radial-gradient(circle at 10% 10%, rgba(102, 126, 234, 0.05) 0%, transparent 50%),
   radial-gradient(circle at 90% 90%, rgba(240, 147, 251, 0.05) 0%, transparent 50%);
 pointer-events: none;
}

.action-buttons {
 display: flex;
 gap: 1.25rem;
 justify-content: center;
 position: relative;
 z-index: 2;
}

.btn {
 display: inline-flex;
 align-items: center;
 gap: 0.75rem;
 padding: 1rem 2rem;
 border-radius: 18px;
 font-size: 1rem;
 font-weight: 700;
 text-decoration: none;
 transition: all 0.3s ease;
 cursor: pointer;
 border: none;
 min-height: 3.5rem;
 position: relative;
 overflow: hidden;
 box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.btn::before {
 content: '';
 position: absolute;
 top: 0;
 left: -100%;
 width: 100%;
 height: 100%;
 background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
 transition: left 0.6s;
}

.btn:hover::before {
 left: 100%;
}

.btn:disabled {
 opacity: 0.7;
 cursor: not-allowed;
 transform: none !important;
}

.btn-primary {
 background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
 color: white;
 box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

.btn-primary:hover:not(:disabled) {
 transform: translateY(-4px);
 box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
}

.btn-secondary {
 background: linear-gradient(135deg, #f093fb 0%, #f5759e 100%);
 color: white;
 box-shadow: 0 10px 30px rgba(240, 147, 251, 0.4);
}

.btn-secondary:hover {
 transform: translateY(-4px);
 box-shadow: 0 15px 40px rgba(240, 147, 251, 0.5);
}

.btn-icon {
 width: 18px;
 height: 18px;
}

.btn-loading {
 display: flex;
 align-items: center;
 gap: 0.75rem;
}

.spinner {
 width: 18px;
 height: 18px;
 border: 2px solid rgba(255, 255, 255, 0.3);
 border-top: 2px solid white;
 border-radius: 50%;
 animation: spin 1s linear infinite;
}

@keyframes spin {
 to { transform: rotate(360deg); }
}

.status-section {
 padding: 0 2.5rem 2.5rem;
}

.status-message {
 display: flex;
 align-items: flex-start;
 gap: 1.25rem;
 padding: 1.25rem 1.75rem;
 border-radius: 16px;
 margin: 1.25rem 0 0 0;
 animation: slideIn 0.5s ease-out;
 box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
 backdrop-filter: blur(10px);
 border: 2px solid;
}

@keyframes slideIn {
 from { opacity: 0; transform: translateX(-30px); }
 to { opacity: 1; transform: translateX(0); }
}

.status-icon {
 width: 24px;
 height: 24px;
 flex-shrink: 0;
 border-radius: 50%;
 display: flex;
 align-items: center;
 justify-content: center;
 box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.status-icon svg {
 width: 16px;
 height: 16px;
}

.status-content {
 display: flex;
 flex-direction: column;
 gap: 0.25rem;
 flex: 1;
}

.status-title {
 font-weight: 700;
 font-size: 0.875rem;
}

.status-text {
 font-size: 0.875rem;
 line-height: 1.5;
}

.error-message {
 background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(220, 38, 38, 0.1) 100%);
 color: #f87171;
 border-color: #ef4444;
}

.error-message .status-icon {
 background: #ef4444;
 color: white;
}

.success-message {
 background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%);
 color: #34d399;
 border-color: #10b981;
}

.success-message .status-icon {
 background: #10b981;
 color: white;
}

/* Responsive Design */
@media (max-width: 768px) {
 .page { 
   padding: 1rem; 
 }
 
 .page-title { 
   font-size: 2.25rem; 
 }
 
 .user-info-section { 
   flex-direction: column; 
   text-align: center; 
   padding: 2rem; 
 }
 
 .form-section, 
 .action-section { 
   padding: 2rem; 
 }
 
 .action-buttons { 
   flex-direction: column; 
 }
 
 .user-meta { 
   justify-content: center; 
   flex-direction: column;
   gap: 1rem;
 }

 .meta-item {
   width: 100%;
 }

 .field-header {
   flex-direction: column;
   align-items: flex-start;
   gap: 1rem;
 }

 .brand-icon {
   width: 50px;
   height: 50px;
 }

 .icon-grid .dot {
   width: 6px;
   height: 6px;
 }

 .profile-container {
   max-width: 100%;
 }
}

@media (max-width: 480px) {
 .page-title { 
   font-size: 1.875rem; 
 }
 
 .user-name {
   font-size: 1.75rem;
 }
 
 .btn { 
   padding: 0.875rem 1.75rem; 
   font-size: 0.875rem; 
 }

 .field-display,
 .field-input {
   padding: 1rem;
 }

 .avatar-circle {
   width: 80px;
   height: 80px;
 }

 .avatar-icon {
   width: 40px;
   height: 40px;
 }
}

/* Performance optimizations */
.field-group,
.btn,
.meta-item {
 will-change: transform;
}

/* Accessibility improvements */
.btn:focus,
.field-input:focus,
.field-action:focus {
 outline: 3px solid rgba(102, 126, 234, 0.5);
 outline-offset: 2px;
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
 * {
   animation-duration: 0.01ms !important;
   animation-iteration-count: 1 !important;
   transition-duration: 0.01ms !important;
 }
 
 .star {
   animation: none;
 }
 
 .avatar-circle {
   animation: none;
 }
 
 .brand-icon::before {
   animation: none;
 }
}
</style>