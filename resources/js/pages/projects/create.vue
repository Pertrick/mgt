<template>
  <div class="create-project">
    <h1>Create New Project</h1>
    <Form @submit="submitForm" v-slot="{ errors }">
      <div class="form-group">
        <label for="projectName">Project Name</label>
        <Field
          name="name"
          id="projectName"
          as="input"
          type="text"
          placeholder="Enter project name"
          rules="required|min:3"
        />
        <span v-if="errors.name" class="error">{{ errors.name }}</span>
      </div>
      <div class="form-group">
        <label for="projectDescription">Description</label>
        <Field
          name="description"
          id="projectDescription"
          as="textarea"
          placeholder="Enter project description"
          rows="4"
          rules="required|min:10"
        />
        <span v-if="errors.description" class="error">{{ errors.description }}</span>
      </div>
      <button type="submit" class="btn-submit">Create Project</button>
    </Form>
  </div>
</template>

<script setup>
import { Form, Field } from "vee-validate";

const submitForm = (values) => {
  console.log("Project Created:", values);
  alert("Project created successfully!");
};
</script>

<style scoped>
.create-project {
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

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

input,
textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 14px;
}

.error {
  color: red;
  font-size: 12px;
  margin-top: 5px;
  display: block;
}

.btn-submit {
  display: block;
  width: 100%;
  padding: 10px;
  background-color: #007bff;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  cursor: pointer;
}

.btn-submit:hover {
  background-color: #0056b3;
}
</style>