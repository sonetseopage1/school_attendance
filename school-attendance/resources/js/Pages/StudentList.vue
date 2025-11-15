<template>
  <div>
    <h2>Students</h2>
    <input v-model="filterClass" placeholder="Filter by class" @input="fetchStudents" />
    <ul>
      <li v-for="student in students" :key="student.id">
        {{ student.name }} - {{ student.class }} / {{ student.section }}
      </li>
    </ul>
    <button v-if="pagination.next_page_url" @click="nextPage">Next</button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from '../bootstrap';

const students = ref([]);
const filterClass = ref('');
const pagination = ref({});

async function fetchStudents(page = 1) {
    const { data } = await axios.get('/students', {
        params: { class: filterClass.value, page }
    });
    students.value = data.data;
    pagination.value = { next_page_url: data.next_page_url };
}

function nextPage() {
    fetchStudents(pagination.value.next_page_url.split('page=')[1]);
}

fetchStudents();
</script>
