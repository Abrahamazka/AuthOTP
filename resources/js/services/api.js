import router from '../router';
const BASE_URL = '/api';

async function request(endpoint, options = {}) {
    const token = localStorage.getItem('JWT_T');

    const headers = {
        'Accept': 'application/json',
        ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
        ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
        ...options.headers,
    };

    const config = {
        ...options,
        headers,
    };
    if (config.body && !(config.body instanceof FormData) && typeof config.body === 'object') {
        config.body = JSON.stringify(config.body);
    }
    try {
        const res = await fetch(`${BASE_URL}${endpoint}`, config);

        if (res.status === 401) {
            localStorage.removeItem('JWT_T');
            localStorage.removeItem('USER_ROLE');
            router.replace('/login');
            return { ok: false, status: 401, data: { message: 'Sesi berakhir, silakan login kembali.' } };
        }

        const data = await res.json().catch(() => ({}));
        return { ok: res.ok, status: res.status, data };
    } catch (e) {
        return { ok: false, status: 500, data: { message: 'Gagal terhubung ke server.' } };
    }
}

export const api = {
    get: (endpoint, headers) => request(endpoint, { method: 'GET', headers }),
    post: (endpoint, body, headers) => request(endpoint, { method: 'POST', body, headers }),
    put: (endpoint, body, headers) => request(endpoint, { method: 'PUT', body, headers }),
    delete: (endpoint, headers) => request(endpoint, {method: 'DELETE', headers}),
};