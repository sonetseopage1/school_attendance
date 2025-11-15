<template>
  <div>
    <h2>Dashboard</h2>
    <p>Today's Attendance Summary</p>
    <ul>
      <li>Present: {{ stats.present }}</li>
      <li>Absent: {{ stats.absent }}</li>
      <li>Late: {{ stats.late }}</li>
    </ul>
    <canvas id="monthlyChart"></canvas>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import axios from '../bootstrap';
import { Chart, BarElement, CategoryScale, LinearScale } from 'chart.js';

Chart.register(BarElement, CategoryScale, LinearScale);

const stats = ref({ present: 0, absent: 0, late: 0 });

onMounted(async () => {
    const date = new Date().toISOString().substr(0, 10);
    const { data } = await axios.get(`/attendance/stats/${date}`);
    stats.value = data;

    // Monthly Chart
    const { data: monthly } = await axios.get(`/attendance/report/${new Date().getMonth() + 1}/Class1`);
    const labels = Object.keys(monthly);
    const presentCounts = labels.map(id => monthly[id].filter(a => a.status === 'Present').length);
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Monthly Attendance',
                data: presentCounts,
                backgroundColor: 'green'
            }]
        },
    });
});
</script>
