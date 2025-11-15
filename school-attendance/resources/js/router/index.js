import { createRouter, createWebHistory } from 'vue-router';
import Login from '../Pages/Login.vue';
import StudentList from '../Pages/StudentList.vue';
import Attendance from '../Pages/Attendance.vue';
import Dashboard from '../Pages/Dashboard.vue';

const routes = [
    { path: '/login', component: Login },
    { path: '/students', component: StudentList },
    { path: '/attendance', component: Attendance },
    { path: '/', component: Dashboard },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
