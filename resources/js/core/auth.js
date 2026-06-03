/**
 * auth.js - Module xác thực tập trung
 * 
 * Quản lý fetch interceptor để tự động gửi HttpOnly Cookie và refresh token.
 */

/**
 * Refresh token qua API bằng Cookie
 */
export async function refreshToken() {
    try {
        const response = await fetch('/api/auth/refresh', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
            },
        });

        if (response.ok) {
            return true;
        }

        if (response.status === 401) {
            window.location.href = '/login';
        }
    } catch (error) {
        console.error('Refresh token thất bại:', error);
    }
    return false;
}

/**
 * Đăng xuất: gọi API logout + redirect
 */
export function logout() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (csrfToken) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);
        
        document.body.appendChild(form);
        form.submit();
        return;
    }

    fetch('/api/auth/logout', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
        },
    }).catch(() => {})
      .finally(() => {
          window.location.href = '/';
      });
}

/**
 * Ghi đè window.fetch để tự động gửi HttpOnly Cookie + refresh khi 401.
 */
export function setupFetchInterceptor() {
    const originalFetch = window.fetch;

    window.fetch = async function(...args) {
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...(args[1]?.headers || {}),
        };

        const config = {
            ...(args[1] || {}),
            headers,
            credentials: 'same-origin',
        };

        let response = await originalFetch(args[0], config);

        if (response.status === 401) {
            const refreshed = await refreshToken();
            if (refreshed) {
                response = await originalFetch(args[0], config);
            } else {
                window.location.href = '/login';
                throw new Error('Phiên đăng nhập đã hết hạn');
            }
        }

        return response;
    };
}

// Tự động setup khi import
setupFetchInterceptor();

// Gắn logout vào window cho inline onclick
window.logout = logout;