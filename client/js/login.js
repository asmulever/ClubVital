const loginApp = Vue.createApp({
    data() {
        return {
            loginForm: { email: '', password: '' },
            loginLoading: false,
            feedback: {
                message: null,
                variant: 'info'
            }
        };
    },
    methods: {
        async login() {
            this.loginLoading = true;
            try {
                const result = await clubVitalApi.postJson('/auth/login', this.loginForm);
                clubVitalApi.sessionStore.set({
                    token: result.token,
                    role: result.role,
                    emailVerified: !!result.email_verified,
                    email: this.loginForm.email
                });
                this.notify('Inicio de sesión exitoso. Redirigiendo...', 'success');
                setTimeout(() => {
                    window.location.href = '/client/dashboard.html';
                }, 800);
            } catch (error) {
                this.notify(error.message || 'Credenciales inválidas', 'error');
            } finally {
                this.loginLoading = false;
            }
        },
        redirectGoogle() {
            clubVitalApi.redirectGoogle();
        },
        notify(message, variant) {
            this.feedback.message = message;
            this.feedback.variant = variant;
            setTimeout(() => {
                this.feedback.message = null;
            }, 4000);
        }
    }
});

loginApp.mount('#app');
