import axios from '../axios';

await axios.get('/sanctum/csrf-cookie'); // Get CSRF cookie first
const { data } = await axios.post('/login', { email, password });
