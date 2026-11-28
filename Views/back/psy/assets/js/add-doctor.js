 // Load data from localStorage first
        utils.loadData();

        // Check authentication
       // if (!utils.requireAuth('admin')) {
      //      window.location.href = 'index.php?page=login';
       // }

        // Password validation function
        function validatePassword(password) {
            const errors = [];

            if (password.length < 7) {
                errors.push('at least 7 characters');
            }
            if (!/[A-Z]/.test(password)) {
                errors.push('one uppercase letter');
            }
            if (!/[a-z]/.test(password)) {
                errors.push('one lowercase letter');
            }
            if (!/[0-9]/.test(password)) {
                errors.push('one number');
            }
            if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) {
                errors.push('one special character (!@#$%^&*...)');
            }

            return errors;
        }

        document.getElementById('addDoctorForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const password = document.getElementById('password').value;

            // Validate password strength
            const passwordErrors = validatePassword(password);
            if (passwordErrors.length > 0) {
                showToast('Password must contain: ' + passwordErrors.join(', '), 'error');
                return;
            }

            const doctorData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                password: password,
                specialty: document.getElementById('specialty').value,
                phone: document.getElementById('phone').value,
                bio: document.getElementById('bio').value
            };

            // Check if email already exists
            const exists = mockData.doctors.find(d => d.email === doctorData.email);
            if (exists) {
                showToast('A doctor with this email already exists!', 'error');
                return;
            }

            utils.addDoctor(doctorData);
            showToast('Doctor added successfully!', 'success');
            setTimeout(() => {
                window.location.href = 'index.php?page=manage-doctors';
            }, 1500);
        });

        document.getElementById('logoutBtn').addEventListener('click', (e) => {
            e.preventDefault();
            utils.logout();
        });