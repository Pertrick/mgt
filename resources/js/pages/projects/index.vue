<template>
  <div class="project-list">
    <h1>Projects</h1>
    <button class="btn-create" @click="goToCreate">Create New Project</button>
    <table v-if="projects.length" class="project-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(project, index) in projects" :key="project.id">
          <td>{{ index + 1 }}</td>
          <td>{{ project.name }}</td>
          <td>{{ project.description }}</td>
          <td>
            <button class="btn-edit" @click="editProject(project.id)">Edit</button>
            <button class="btn-delete" @click="deleteProject(project.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
    <p v-else>No projects found. Start by creating one!</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";

const projects = ref([]);

// Fetch projects from the backend
const fetchProjects = async () => {
  try {
    const response = await axios.get(route("projects.index"));
    projects.value = response.data;
  } catch (error) {
    console.error("Error fetching projects:", error);
  }
};

// Navigate to the create project page
const goToCreate = () => {
  Inertia.visit(route("projects.create"));
};

// Navigate to the edit project page
const editProject = (id) => {
  Inertia.visit(route("projects.edit", { id }));
};

// Delete a project
const deleteProject = async (id) => {
  if (confirm("Are you sure you want to delete this project?")) {
    try {
      await axios.delete(route("projects.destroy", { id }));
      projects.value = projects.value.filter((project) => project.id !== id);
      alert("Project deleted successfully!");
    } catch (error) {
      console.error("Error deleting project:", error);
      alert("Failed to delete the project.");
    }
  }
};

// Fetch projects on component mount
onMounted(fetchProjects);
</script>

<style scoped>
.project-list {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background-color: #f9f9f9;
}

h1 {
  text-align: center;
  margin-bottom: 20px;
}

.btn-create {
  display: block;
  margin: 0 auto 20px;
  padding: 10px 20px;
  background-color: #007bff;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  cursor: pointer;
}

.btn-create:hover {
  background-color: #0056b3;
}

.project-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

.project-table th,
.project-table td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: left;
}

.project-table th {
  background-color: #f2f2f2;
  font-weight: bold;
}

.btn-edit,
.btn-delete {
  padding: 5px 10px;
  font-size: 14px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn-edit {
  background-color: #ffc107;
  color: #fff;
  margin-right: 5px;
}

.btn-edit:hover {
  background-color: #e0a800;
}

.btn-delete {
  background-color: #dc3545;
  color: #fff;
}

.btn-delete:hover {
  background-color: #c82333;
}

p {
  text-align: center;
  font-size: 16px;
  color: #666;
}
</style>