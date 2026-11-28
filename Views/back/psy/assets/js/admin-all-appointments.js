// Check authentication
       // if (!utils.requireAuth('admin')) {
       //     window.location.href = 'index.php?page=login';
       // }

        // Populate doctor filter
        const filterDoctor = document.getElementById('filterDoctor');
        mockData.doctors.forEach(doctor => {
            const option = document.createElement('option');
            option.value = doctor.id;
            option.textContent = doctor.name;
            filterDoctor.appendChild(option);
        });

        function displayAppointments(appointments) {
            const tbody = document.getElementById('appointmentsTable');
            tbody.innerHTML = '';

            if (appointments.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No appointments found</td></tr>';
                return;
            }

            appointments.forEach(apt => {
                const doctor = utils.getDoctorById(apt.doctorId);
                const patient = utils.getPatientById(apt.patientId);

                let statusBadgeClass = 'badge-info';
                if (apt.status === 'done') statusBadgeClass = 'badge-success';
                else if (apt.status === 'cancelled') statusBadgeClass = 'badge-danger';

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${patient.name}</td>
                    <td>${doctor.name}<br><small style="color: var(--text-light);">${doctor.specialty}</small></td>
                    <td>${utils.formatDate(apt.date)}</td>
                    <td>${apt.time}</td>
                    <td><span class="badge ${statusBadgeClass}">${apt.status}</span></td>
                    <td>${apt.paymentMethod === 'visa' ? 'Paid Online' : 'Cash'}</td>
                `;
                tbody.appendChild(row);
            });
        }

        function filterAppointments() {
            const doctorFilter = document.getElementById('filterDoctor').value;
            const statusFilter = document.getElementById('filterStatus').value;

            let filtered = mockData.appointments;

            if (doctorFilter) {
                filtered = filtered.filter(apt => apt.doctorId === parseInt(doctorFilter));
            }

            if (statusFilter) {
                filtered = filtered.filter(apt => apt.status === statusFilter);
            }

            // Sort by date
            filtered.sort((a, b) => new Date(b.date) - new Date(a.date) || b.time.localeCompare(a.time));

            displayAppointments(filtered);
        }

        // Event listeners
        document.getElementById('filterDoctor').addEventListener('change', filterAppointments);
        document.getElementById('filterStatus').addEventListener('change', filterAppointments);

        // Initial display
        filterAppointments();

        document.getElementById('logoutBtn').addEventListener('click', (e) => {
            e.preventDefault();
            utils.logout();
        });