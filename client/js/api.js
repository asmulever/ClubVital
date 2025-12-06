(function () {
    const apiBase = '/api';

    const sessionStore = {
        get() {
            return {
                token: localStorage.getItem('token'),
                role: localStorage.getItem('role'),
                emailVerified: localStorage.getItem('email_verified') === 'true',
                email: localStorage.getItem('user_email') || ''
            };
        },
        set(session) {
            localStorage.setItem('token', session.token || '');
            localStorage.setItem('role', session.role || '');
            localStorage.setItem('email_verified', session.emailVerified ? 'true' : 'false');
            if (session.email !== undefined) {
                localStorage.setItem('user_email', session.email || '');
            }
        },
        clear() {
            localStorage.removeItem('token');
            localStorage.removeItem('role');
            localStorage.removeItem('email_verified');
            localStorage.removeItem('user_email');
        }
    };

    async function postJson(path, payload, withAuth = false) {
        const session = sessionStore.get();
        const response = await fetch(`${apiBase}${path}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                ...(withAuth && session.token ? { 'Authorization': `Bearer ${session.token}` } : {})
            },
            body: JSON.stringify(payload)
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw new Error(data.error || 'Error inesperado');
        }
        return data;
    }

    function redirectGoogle() {
        window.location.href = `${apiBase}/auth/google/redirect`;
    }

    window.clubVitalApi = {
        apiBase,
        sessionStore,
        postJson,
        redirectGoogle,
    };
})();
