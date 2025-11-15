<template>
  <div>
    <h2>Attendance</h2>
    <label>Date: <input type="date" v-model="selectedDate" /></label>
    <label>Class: <input v-model="filterClass" /></label>
    <label>Section: <input v-model="filterSection" /></label>
    <button @click="loadStudents">Load Students</button>

    <div v-if="students.length">
      <table>
        <thead>
          <tr>
            <th>Student</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="student in students" :key="student.id">
            <td>{{ student.name }}</td>
            <td>
              <select v-model="attendance[student.id]">
                <option>Present</option>
                <option>Absent</option>
                <option>Late</option>
              </select>
            </td>
          </tr>
        </tbody>
      </table>

      <p>Attendance Percentage: {{ attendancePercentage }}%</p>
      <button @click="submitAttendance">Submit Attendance</button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import axios from '../bootstrap';

const students = ref([]);
const attendance = ref({});
const selectedDate = ref(new Date().toISOString().substr(0, 10));
const filterClass = ref('');
const filterSection = ref('');

const attendancePercentage = computed(() => {
    if (!students.value.length) return 0;
    const presentCount = Object.values(attendance.value).filter(s => s === 'Present').length;
    return ((presentCount / students.value.length) * 100).toFixed(1);
});

async function loadStudents() {
    const { data } = await axios.get('/students', { params: { class: filterClass.value } });
    students.value = data.data.filter(s => s.section === filterSection.value);
    students.value.forEach(s => attendance.value[s.id] = 'Present');
}

async function submitAttendance() {
    const payload = {
        date: selectedDate.value,
        attendances: students.value.map(s => ({
            student_id: s.id,
            status: attendance.value[s.id],
        })),
    };
    await axios.post('/attendance/bulk', payload);
    alert('Attendance recorded!');
}
</script>
