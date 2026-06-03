/**
 * API Client - HTTP client tập trung cho tất cả API calls.
 *
 * Cách dùng:
 *   import api from './core/api-client.js';
 *   const lessons = await api.get('/api/writing/lessons', { topic_id: 1 });
 *   const result = await api.post('/api/writing/submit', { session_id: 1, answers: [] });
 */

const BASE_HEADERS = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
};

class ApiClient {
    /**
     * GET request
     * @param {string} url - API endpoint
     * @param {object} params - Query params (tuỳ chọn)
     * @returns {Promise<object>} - Dữ liệu JSON đã parse
     * @throws {Error} - Nếu request thất bại hoặc data.success === false
     */
    async get(url, params = {}) {
        const fullUrl = this._buildUrl(url, params);
        return this._request(fullUrl, { method: 'GET' });
    }

    /**
     * POST request
     * @param {string} url - API endpoint
     * @param {object} body - Request body
     * @returns {Promise<object>} - Dữ liệu JSON đã parse
     * @throws {Error} - Nếu request thất bại hoặc data.success === false
     */
    async post(url, body = {}) {
        return this._request(url, {
            method: 'POST',
            body: JSON.stringify(body),
        });
    }

    /**
     * PUT request
     * @param {string} url - API endpoint
     * @param {object} body - Request body
     * @returns {Promise<object>} - Dữ liệu JSON đã parse
     * @throws {Error} - Nếu request thất bại hoặc data.success === false
     */
    async put(url, body = {}) {
        return this._request(url, {
            method: 'PUT',
            body: JSON.stringify(body),
        });
    }

    /**
     * DELETE request
     * @param {string} url - API endpoint
     * @returns {Promise<object>} - Dữ liệu JSON đã parse
     * @throws {Error} - Nếu request thất bại
     */
    async delete(url) {
        return this._request(url, { method: 'DELETE' });
    }

    /**
     * Xây dựng URL với query params
     */
    _buildUrl(url, params) {
        if (!params || Object.keys(params).length === 0) {
            return url;
        }

        const searchParams = new URLSearchParams();
        Object.entries(params).forEach(([key, value]) => {
            if (value !== null && value !== undefined && value !== '') {
                searchParams.append(key, String(value));
            }
        });

        const qs = searchParams.toString();
        return qs ? `${url}?${qs}` : url;
    }

    /**
     * Xử lý request chính
     */
    async _request(url, options = {}) {
        const config = {
            headers: { ...BASE_HEADERS },
            credentials: 'same-origin',
            ...options,
        };

        let res;
        try {
            res = await fetch(url, config);
        } catch (networkError) {
            throw new Error('Không thể kết nối đến máy chủ');
        }

        let data;
        try {
            data = await res.json();
        } catch (parseError) {
            throw new Error(`Lỗi dữ liệu từ máy chủ (HTTP ${res.status})`);
        }

        if (!res.ok && !data) {
            throw new Error(`Lỗi máy chủ (HTTP ${res.status})`);
        }

        if (data.success === false) {
            throw new Error(data.message || 'Yêu cầu thất bại');
        }

        return data;
    }
}

const api = new ApiClient();
export default api;