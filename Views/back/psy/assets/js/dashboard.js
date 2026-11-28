// Check authentication
       // if (!utils.requireAuth('admin')) {
      //      window.location.href = 'index.php?page=login';
       // }

        // Load statistics
        const stats = utils.getStatistics();
        document.getElementById('totalDoctors').textContent = stats.totalDoctors;
        document.getElementById('totalPatients').textContent = stats.totalPatients;
        document.getElementById('totalAppointments').textContent = stats.totalAppointments;
        document.getElementById('todayAppointments').textContent = stats.todayAppointments;

        // Display recent doctors
        const recentDoctorsContainer = document.getElementById('recentDoctors');
        const recentDoctors = mockData.doctors.slice(-3).reverse();

        recentDoctors.forEach(doctor => {
            const doctorItem = document.createElement('div');
            doctorItem.style.padding = '12px 0';
            doctorItem.style.borderBottom = '1px solid var(--border-color)';
            doctorItem.innerHTML = `
                <div style="font-weight: 600;">${doctor.name}</div>
                <div style="color: var(--text-light); font-size: 14px;">${doctor.specialty}</div>
            `;
            recentDoctorsContainer.appendChild(doctorItem);
        });

        // Display today's appointments
        const today = new Date().toISOString().split('T')[0];
        const todayAppointments = mockData.appointments.filter(apt => apt.date === today)
            .sort((a, b) => a.time.localeCompare(b.time));

        const todayContainer = document.getElementById('todayAppointmentsList');

        if (todayAppointments.length > 0) {
            todayContainer.innerHTML = '';

            todayAppointments.forEach(apt => {
                const doctor = utils.getDoctorById(apt.doctorId);
                const patient = utils.getPatientById(apt.patientId);

                const appointmentCard = document.createElement('div');
                appointmentCard.className = 'appointment-card';

                let statusBadgeClass = 'badge-info';
                if (apt.status === 'done') statusBadgeClass = 'badge-success';
                else if (apt.status === 'cancelled') statusBadgeClass = 'badge-danger';

                appointmentCard.innerHTML = `
                    <div class="appointment-header">
                        <div class="appointment-title">${patient.name} → ${doctor.name}</div>
                        <span class="badge ${statusBadgeClass}">${apt.status}</span>
                    </div>
                    <div class="appointment-info">
                        <strong>Time:</strong> ${apt.time}<br>
                        <strong>Doctor:</strong> ${doctor.name} (${doctor.specialty})<br>
                        <strong>Patient Phone:</strong> ${patient.phone}
                    </div>
                `;
                todayContainer.appendChild(appointmentCard);
            });
        }

        document.getElementById('logoutBtn').addEventListener('click', (e) => {
            e.preventDefault();
            utils.logout();
        });