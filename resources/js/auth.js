const roleConfig = {
    admin: { name: 'Admin', signIn: 'Welcome back, Administrator.', signInText: 'Sign in to manage your cafeteria operations.', signUp: 'Create Administrator Account.', signUpText: 'Create your local prototype administrator account.', loginField: ['Email Address', 'email', 'email'], fields: ['Full Name', 'Email Address', 'Password', 'Confirm Password'], notice: 'Prototype only: this account is stored in this browser and is not secure.' },
    employee: { name: 'Employee', signIn: 'Welcome back.', signInText: 'Access your meals and employee account.', signUp: 'Activate Your Employee Account.', signUpText: 'Register using your organisation’s employee details.', loginField: ['Employee Number or Email Address', 'text', 'username'], fields: ['Employee Number', 'Full Name', 'Work Email Address', 'Password', 'Confirm Password'], notice: 'Employee activation is subject to verification against organisation records.' },
    cafeteria: { name: 'Cafeteria', signIn: 'Cafeteria Staff Access.', signInText: 'Access your cafeteria serving workspace.', signUp: 'Register Cafeteria Staff Account.', signUpText: 'Request access to cafeteria operations.', loginField: ['Staff Email or Username', 'text', 'username'], fields: ['Full Name', 'Staff ID', 'Work Email', 'Password', 'Confirm Password', 'Staff Invitation Code'], notice: 'Cafeteria staff accounts require an authorised invitation.' },
};

(() => {
    let role = 'admin';
    let mode = 'signin';
    let recovery = false;
    const form = document.querySelector('#auth-form');
    const fields = document.querySelector('#form-fields');
    const makeField = (label, id, type = 'text', autocomplete = 'off') => `<div class="field-wrap"><label class="field-label" for="${id}">${label} <span>*</span></label><div class="input-wrap"><input class="auth-input" id="${id}" name="${id}" type="${type}" autocomplete="${autocomplete}" required>${type === 'password' ? `<button class="password-toggle" type="button" aria-label="Show ${label.toLowerCase()}" data-password="${id}">Show</button>` : ''}</div><small class="field-error" aria-live="polite"></small></div>`;
    function render() {
        const config = roleConfig[role];
        document.querySelectorAll('.role-tab').forEach((tab) => { const active = tab.dataset.role === role; tab.classList.toggle('is-active', active); tab.setAttribute('aria-selected', String(active)); });
        document.querySelectorAll('.auth-mode-switch [data-mode]').forEach((button) => button.classList.toggle('is-active', button.dataset.mode === mode));
        document.querySelector('#auth-title').textContent = recovery ? 'Password recovery.' : mode === 'signin' ? config.signIn : config.signUp;
        document.querySelector('#auth-subtitle').textContent = recovery ? 'Enter your email address to preview the reset flow.' : mode === 'signin' ? config.signInText : config.signUpText;
        document.querySelector('#form-title').textContent = recovery ? 'Reset your password' : mode === 'signin' ? config.signIn : config.signUp;
        document.querySelector('#form-description').textContent = recovery ? 'No email will be sent in this frontend preview.' : mode === 'signin' ? config.signInText : config.signUpText;
        document.querySelector('#submit-label').textContent = mode === 'signin' ? `Sign in as ${config.name}` : role === 'employee' ? 'Request account activation' : 'Request account access';
        fields.innerHTML = mode === 'signin'
            ? makeField(config.loginField[0], 'login-identity', config.loginField[1], config.loginField[2]) + makeField('Password', 'login-password', 'password', 'current-password')
            : config.fields.map((label, index) => { const isPassword = /password/i.test(label); const type = /email/i.test(label) ? 'email' : isPassword ? 'password' : 'text'; return makeField(label, `signup-${index}`, type, isPassword ? 'new-password' : type === 'email' ? 'email' : 'off'); }).join('');
        document.querySelector('#form-options').innerHTML = mode === 'signin' ? `<label class="remember-option"><input type="checkbox"><span>${role === 'cafeteria' ? 'Remember this device' : 'Remember me'}</span></label><button class="text-action forgot-action" type="button">Forgot password?</button>` : '';
        const notice = document.querySelector('#form-notice'); notice.hidden = mode !== 'signup'; notice.textContent = config.notice;
        form.hidden = recovery;
        document.querySelector('#recovery-panel').hidden = !recovery;
        document.querySelectorAll('.auth-content > .auth-eyebrow, .auth-content > #auth-title, .auth-content > #auth-subtitle, .role-tabs, .auth-mode-switch').forEach((element) => { element.hidden = recovery; });
        document.querySelector('#form-feedback').textContent = '';
    }
    document.querySelectorAll('.role-tab').forEach((tab) => tab.addEventListener('click', () => { role = tab.dataset.role; recovery = false; render(); }));
    document.querySelectorAll('.auth-mode-switch [data-mode]').forEach((button) => button.addEventListener('click', () => { mode = button.dataset.mode; recovery = false; render(); }));
    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('.password-toggle');
        if (toggle) { const input = document.getElementById(toggle.dataset.password); const show = input.type === 'password'; input.type = show ? 'text' : 'password'; toggle.textContent = show ? 'Hide' : 'Show'; toggle.setAttribute('aria-label', `${show ? 'Hide' : 'Show'} password`); }
        if (event.target.closest('.forgot-action')) { recovery = true; render(); }
        if (event.target.closest('.back-signin')) { recovery = false; mode = 'signin'; render(); }
        if (event.target.closest('.recovery-submit')) { const input = document.querySelector('#recovery-email'); if (!input.checkValidity()) { input.reportValidity(); return; } document.querySelector('#recovery-description').textContent = 'Preview only: no reset email was sent because authentication is not connected.'; }
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        let valid = true;
        form.querySelectorAll('input[required]').forEach((input) => {
            const error = input.closest('.field-wrap').querySelector('.field-error');
            if (!input.value.trim()) { valid = false; error.textContent = 'This field is required.'; input.setAttribute('aria-invalid', 'true'); }
            else if (!input.checkValidity()) { valid = false; error.textContent = 'Enter a valid value.'; input.setAttribute('aria-invalid', 'true'); }
            else { error.textContent = ''; input.removeAttribute('aria-invalid'); }
        });
        const password = form.querySelector('input[type="password"], input[name="signup-2"]');
        const confirm = [...form.querySelectorAll('input')].find((input) => /confirm password/i.test(input.labels?.[0]?.textContent ?? ''));
        if (confirm && password && confirm.value !== password.value) { valid = false; confirm.setAttribute('aria-invalid', 'true'); confirm.closest('.field-wrap').querySelector('.field-error').textContent = 'Passwords do not match.'; }
        if (!valid) { form.querySelector('[aria-invalid="true"]')?.focus(); return; }
        const button = form.querySelector('.auth-submit');
        const label = document.querySelector('#submit-label');
        button.disabled = true;
        label.textContent = mode === 'signin' ? 'Signing in…' : 'Creating account…';
        window.setTimeout(() => {
            button.disabled = false;
            if (role !== 'admin') {
                label.textContent = mode === 'signin' ? `Sign in as ${roleConfig[role].name}` : 'Request account access';
                document.querySelector('#form-feedback').textContent = 'This role is a frontend preview. No account data was sent.';
                return;
            }
            const email = form.querySelector('#login-identity, #signup-1')?.value.trim().toLowerCase();
            const passwordInput = mode === 'signin' ? form.querySelector('#login-password') : form.querySelector('#signup-2');
            const passwordValue = passwordInput?.value ?? '';
            const feedback = document.querySelector('#form-feedback');
            if (mode === 'signup') {
                const name = form.querySelector('#signup-0').value.trim();
                const account = { name, email, password: passwordValue };
                try {
                    localStorage.setItem('scanserve.mock.admin.account', JSON.stringify(account));
                    mode = 'signin';
                    render();
                    document.querySelector('#form-feedback').textContent = 'Prototype administrator account created. You can now sign in.';
                } catch {
                    feedback.textContent = 'This browser could not save the prototype account.';
                }
            } else {
                let account = null;
                try { account = JSON.parse(localStorage.getItem('scanserve.mock.admin.account') ?? 'null'); } catch { account = null; }
                if (!account) { feedback.textContent = 'No prototype administrator account found. Choose Sign up first.'; }
                else if (account.email !== email || account.password !== passwordValue) { feedback.textContent = 'Email or password is incorrect.'; }
                else {
                    localStorage.setItem('scanserve.mock.admin.session', JSON.stringify({ name: account.name, email: account.email, signedInAt: new Date().toISOString() }));
                    window.location.assign('/admin/dashboard');
                }
            }
            label.textContent = mode === 'signin' ? `Sign in as ${roleConfig[role].name}` : role === 'employee' ? 'Request account activation' : 'Request account access';
        }, 450);
    });
    render();
})();
