<template>
  <div class="profile-admin-section p-4 max-w-2xl mx-auto">
    <h2 class="text-xl font-bold mb-4">Edit User Profile</h2>

    <div v-if="loading" class="text-center py-4">Loading user...</div>
    <div v-else>
      <form @submit.prevent="updateUser" class="flex flex-col gap-4">
        <div>
          <label class="block mb-1 font-semibold">Name</label>
          <input
            v-model="user.name"
            type="text"
            class="border rounded p-2 w-full"
            required
          />
        </div>

        <div>
          <label class="block mb-1 font-semibold">Email</label>
          <input
            v-model="user.email"
            type="email"
            class="border rounded p-2 w-full"
            required
          />
        </div>

        <div>
          <label class="block mb-1 font-semibold">Role</label>
          <select v-model="user.role" class="border rounded p-2 w-full" required>
            <option value="Admin">Admin</option>
            <option value="Employee">Employee</option>
            <option value="Guest">Guest</option>
          </select>
        </div>

        <div class="flex gap-2">
          <button
            type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
          >
            Save Changes
          </button>
          <button
            type="button"
            @click="cancelEdit"
            class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500"
          >
            Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

export default {
  name: "ProfileComponentAdmin",
  props: {
    id: String, // from router
  },
  setup(props) {
    const user = ref({ name: "", email: "", role: "Employee" });
    const loading = ref(true);
    const route = useRoute();
    const router = useRouter();

    const fetchUser = async () => {
      try {
        const userId = props.id || route.params.id;
        const { data } = await axios.get(`/api/user/${userId}`);
        user.value = data;
        loading.value = false;
      } catch (error) {
        console.error("Error fetching user:", error);
        loading.value = false;
      }
    };

    const updateUser = async () => {
      try {
        const userId = props.id || route.params.id;
        await axios.put(`/api/user/update/${userId}`, user.value);
        alert("User updated successfully!");
        router.push("/users"); // back to users page
      } catch (error) {
        console.error("Error updating user:", error);
        alert("Failed to update user.");
      }
    };

    const cancelEdit = () => {
      router.push("/users"); // back to users page
    };

    onMounted(fetchUser);

    return { user, loading, updateUser, cancelEdit };
  },
};
</script>

<style scoped>
.profile-admin-section { max-width: 600px; margin: auto; }
</style>
