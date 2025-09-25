<template>
  <div class="project-details">
    <h1>Project Details</h1>
    <div class="details-card">
      <p><strong>Name:</strong> {{ project.name }}</p>
      <p><strong>Description:</strong> {{ project.description }}</p>
    </div>
    <div class="actions">
      <button class="btn-back" @click="goBack">Back to Projects</button>
      <button class="btn-edit" @click="editProject">Edit Project</button>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      project: {
        id: 1,
        name: "Project Alpha",
        description: "This is a detailed description of Project Alpha.",
      },
    };
  },
  methods: {
    goBack() {
      // Navigate back to the project list
      this.$router.push({ name: "ProjectList" });
    },
    editProject() {
      // Navigate to the edit project page
      this.$router.push({ name: "EditProject", params: { id: this.project.id } });
    },
  },
};
</script>

<style scoped>
.project-details {
  max-width: 600px;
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

.details-card {
  padding: 15px;
  border: 1px solid #ccc;
  border-radius: 4px;
  background-color: #fff;
  margin-bottom: 20px;
}

.details-card p {
  margin: 10px 0;
  font-size: 16px;
}

.actions {
  display: flex;
  justify-content: space-between;
}

.btn-back,
.btn-edit {
  padding: 10px 20px;
  font-size: 14px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn-back {
  background-color: #6c757d;
  color: #fff;
}

.btn-back:hover {
  background-color: #5a6268;
}

.btn-edit {
  background-color: #007bff;
  color: #fff;
}

.btn-edit:hover {
  background-color: #0056b3;
}
</style>