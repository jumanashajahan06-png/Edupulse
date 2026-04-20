/* ============================================================
   js/main.js — EduPulse Client-Side Logic
   - Hamburger nav toggle
   - Form validation (register, login, attendance, study)
   - Live attendance calculator
   - Burnout classifier
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

    /* ─── Hamburger Menu ─────────────────────────────────── */
    const toggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    if (toggle && navLinks) {
        toggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
        // Close when a link is clicked (mobile)
        navLinks.querySelectorAll('a').forEach(a =>
            a.addEventListener('click', () => navLinks.classList.remove('open'))
        );
    }

    /* ─── Helper: show/hide field error ─────────────────── */
    function setError(input, msg) {
        input.classList.add('error');
        const err = input.closest('.form-group')?.querySelector('.form-error');
        if (err) { err.textContent = msg; err.classList.add('show'); }
    }
    function clearError(input) {
        input.classList.remove('error');
        const err = input.closest('.form-group')?.querySelector('.form-error');
        if (err) { err.textContent = ''; err.classList.remove('show'); }
    }
    function clearAllErrors(form) {
        form.querySelectorAll('input, select, textarea').forEach(clearError);
    }

    /* ─── Registration Form Validation ──────────────────── */
    const regForm = document.getElementById('registerForm');
    if (regForm) {
        regForm.addEventListener('submit', e => {
            let valid = true;
            clearAllErrors(regForm);

            const name  = regForm.querySelector('#full_name');
            const email = regForm.querySelector('#email');
            const pass  = regForm.querySelector('#password');
            const conf  = regForm.querySelector('#confirm_password');

            if (!name.value.trim() || name.value.trim().length < 3) {
                setError(name, 'Name must be at least 3 characters.'); valid = false;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                setError(email, 'Enter a valid email address.'); valid = false;
            }
            if (pass.value.length < 8) {
                setError(pass, 'Password must be at least 8 characters.'); valid = false;
            }
            if (pass.value !== conf.value) {
                setError(conf, 'Passwords do not match.'); valid = false;
            }
            if (!valid) e.preventDefault();
        });
    }

    /* ─── Login Form Validation ──────────────────────────── */
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', e => {
            let valid = true;
            clearAllErrors(loginForm);

            const email = loginForm.querySelector('#email');
            const pass  = loginForm.querySelector('#password');

            if (!email.value.trim()) {
                setError(email, 'Email is required.'); valid = false;
            }
            if (!pass.value.trim()) {
                setError(pass, 'Password is required.'); valid = false;
            }
            if (!valid) e.preventDefault();
        });
    }

    /* ─── Live Attendance Calculator ────────────────────── */
    const totalInput    = document.getElementById('total_classes');
    const attendedInput = document.getElementById('attended');
    const calcBox       = document.getElementById('calcResult');

    function updateCalc() {
        const total    = parseInt(totalInput?.value) || 0;
        const attended = parseInt(attendedInput?.value) || 0;
        if (!calcBox) return;

        if (total <= 0 || attended < 0) { calcBox.classList.remove('show'); return; }
        if (attended > total) {
            calcBox.classList.add('show');
            calcBox.innerHTML = `<span style="color:#ff6b6b">⚠ Attended classes cannot exceed total classes.</span>`;
            return;
        }

        const pct = ((attended / total) * 100).toFixed(1);
        const TARGET = 75;
        let skipMsg = '', needMsg = '';

        if (parseFloat(pct) >= TARGET) {
            // How many classes can be skipped while staying ≥ 75%
            // attended - x) / (total + 0) ≥ 0.75  →  x ≤ attended - 0.75*total
            const canSkip = Math.floor(attended - 0.75 * total);
            skipMsg = canSkip > 0
                ? `✅ You can skip up to <strong>${canSkip}</strong> more class(es) and stay above 75%.`
                : `⚠️ You have exactly 75%. Don't skip any more!`;
        } else {
            // Classes needed: (attended + x) / (total + x) = 0.75
            // → x = (0.75*total - attended) / 0.25
            const needed = Math.ceil((0.75 * total - attended) / 0.25);
            needMsg = `🚨 You need to attend <strong>${needed}</strong> consecutive class(es) to reach 75%.`;
        }

        calcBox.classList.add('show');
        calcBox.innerHTML = `
            Attendance: <strong>${attended}/${total}</strong> &nbsp;|&nbsp;
            Percentage: <strong style="color:var(--amber)">${pct}%</strong><br><br>
            ${skipMsg}${needMsg}
        `;
    }

    if (totalInput)    totalInput.addEventListener('input', updateCalc);
    if (attendedInput) attendedInput.addEventListener('input', updateCalc);

    /* ─── Burnout Auto-Classifier (study input page) ─────── */
    const hoursInput   = document.getElementById('hours_studied');
    const burnoutField = document.getElementById('burnout_status');
    const burnoutDisp  = document.getElementById('burnoutDisplay');

    function classifyBurnout(hours) {
        if (hours >= 10)      return 'High Stress';
        if (hours >= 6)       return 'Moderate';
        return 'Normal';
    }

    function burnoutClass(status) {
        return status === 'High Stress' ? 'burnout-high'
             : status === 'Moderate'    ? 'burnout-moderate'
             : 'burnout-normal';
    }

    function updateBurnout() {
        const hrs = parseFloat(hoursInput?.value) || 0;
        const status = classifyBurnout(hrs);
        if (burnoutField) burnoutField.value = status;
        if (burnoutDisp) {
            burnoutDisp.textContent = status;
            burnoutDisp.className = `burnout-badge ${burnoutClass(status)}`;
            burnoutDisp.style.display = 'inline-flex';
        }
    }

    if (hoursInput) hoursInput.addEventListener('input', updateBurnout);

    /* ─── Attendance Input Validation ───────────────────── */
    const attendanceForm = document.getElementById('attendanceForm');
    if (attendanceForm) {
        attendanceForm.addEventListener('submit', e => {
            let valid = true;
            clearAllErrors(attendanceForm);

            const subject = attendanceForm.querySelector('#subject_name');
            const total   = attendanceForm.querySelector('#total_classes');
            const att     = attendanceForm.querySelector('#attended');

            if (!subject.value.trim()) {
                setError(subject, 'Subject name is required.'); valid = false;
            }
            const t = parseInt(total.value), a = parseInt(att.value);
            if (isNaN(t) || t < 1) {
                setError(total, 'Enter a valid number of total classes.'); valid = false;
            }
            if (isNaN(a) || a < 0) {
                setError(att, 'Attended classes cannot be negative.'); valid = false;
            }
            if (!isNaN(a) && !isNaN(t) && a > t) {
                setError(att, 'Cannot attend more than total classes.'); valid = false;
            }
            if (!valid) e.preventDefault();
        });
    }

    /* ─── Study Form Validation ──────────────────────────── */
    const studyForm = document.getElementById('studyForm');
    if (studyForm) {
        studyForm.addEventListener('submit', e => {
            let valid = true;
            clearAllErrors(studyForm);

            const date  = studyForm.querySelector('#study_date');
            const hours = studyForm.querySelector('#hours_studied');

            if (!date.value) {
                setError(date, 'Please select a date.'); valid = false;
            }
            const h = parseFloat(hours.value);
            if (isNaN(h) || h < 0 || h > 24) {
                setError(hours, 'Enter valid hours (0–24).'); valid = false;
            }
            if (!valid) e.preventDefault();
        });
    }

    /* ─── Contact Form Validation ────────────────────────── */
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', e => {
            e.preventDefault(); // Demo: no backend for contact
            let valid = true;
            clearAllErrors(contactForm);

            const name    = contactForm.querySelector('#c_name');
            const email   = contactForm.querySelector('#c_email');
            const message = contactForm.querySelector('#c_message');

            if (!name.value.trim())  { setError(name,  'Name is required.');    valid = false; }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                setError(email, 'Enter a valid email.'); valid = false;
            }
            if (message.value.trim().length < 10) {
                setError(message, 'Message must be at least 10 characters.'); valid = false;
            }

            if (valid) {
                contactForm.innerHTML = `
                    <div class="alert alert-success">
                        ✅ Thank you! Your message has been sent. We'll get back to you shortly.
                    </div>`;
            }
        });
    }

    /* ─── Auto-dismiss PHP alerts ─────────────────────────── */
    const phpAlert = document.querySelector('.php-alert');
    if (phpAlert) {
        setTimeout(() => {
            phpAlert.style.transition = 'opacity .5s';
            phpAlert.style.opacity = '0';
            setTimeout(() => phpAlert.remove(), 500);
        }, 4000);
    }

});
