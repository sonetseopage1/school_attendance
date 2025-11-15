import axios from 'axios';

// Set Laravel API base URL
axios.defaults.baseURL = 'http://localhost:8000/api';

// Important for Sanctum cookie-based auth
axios.defaults.withCredentials = true;

export default axios;
