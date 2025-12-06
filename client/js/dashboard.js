const dashboardApp = Vue.createApp({
    data() {
        return {
            session: clubVitalApi.sessionStore.get(),
            resendLoading: false,
            feedback: {
                message: null,
                variant: 'info'
            }
        };
    },
    computed: {
        bannerVisible() {
            return this.session && (!this.session.emailVerified || this.session.role === 'halfuser');
        },
        fullAccess() {
            return this.session && this.session.emailVerified && ['fulluser', 'administrator'].includes(this.session.role);
        }
    },
    mounted() {
        if (!this.session || !this.session.token) {
            window.location.href = '/client/login.html';
        }
    },
    methods: {
        async resendVerification() {
            if (!this.session || !this.session.email || this.session.emailVerified) {
                return;
            }
            this.resendLoading = true;
            try {
                await clubVitalApi.postJson('/auth/resend-verification', { email: this.session.email });
                this.notify('Correo de verificación reenviado.', 'info');
            } catch (error) {
                this.notify(error.message || 'Error reenviando correo', 'error');
            } finally {
                this.resendLoading = false;
            }
        },
        redirectGoogle() {
            clubVitalApi.redirectGoogle();
        },
        logout() {
            clubVitalApi.sessionStore.clear();
            window.location.href = '/client/login.html';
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

dashboardApp.mount('#panel');
