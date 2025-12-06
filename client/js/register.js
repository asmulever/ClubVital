const registerApp = Vue.createApp({
    data() {
        return {
            registerForm: { email: '', password: '' },
            registerLoading: false,
            feedback: {
                message: null,
                variant: 'info'
            }
        };
    },
    methods: {
        async register() {
            this.registerLoading = true;
            try {
                await clubVitalApi.postJson('/auth/register', this.registerForm);
                this.registerForm = { email: '', password: '' };
                this.notify('Cuenta creada, revisa tu correo para verificarla.', 'success');
            } catch (error) {
                this.notify(error.message || 'Error al registrar', 'error');
            } finally {
                this.registerLoading = false;
            }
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

registerApp.mount('#register-app');
