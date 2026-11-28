
    

    <div class="container dashboard">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Welcome, <span id="doctorName"></span></h1>
            <p class="dashboard-subtitle">Manage your appointments and schedule</p>
        </div>

        <div class="grid grid-3 mb-3">
            <div class="stats-card">
                <div class="stats-number" id="todayCount">0</div>
                <div class="stats-label">Today's Appointments</div>
            </div>
            <div class="stats-card secondary">
                <div class="stats-number" id="upcomingCount">0</div>
                <div class="stats-label">Upcoming Appointments</div>
            </div>
            <div class="stats-card warning">
                <div class="stats-number" id="completedCount">0</div>
                <div class="stats-label">Completed This Month</div>
            </div>
        </div>

        <div class="grid grid-2">
            <div>
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Today's Schedule</h2>
                    </div>
                    <div class="card-body" id="todayAppointments">
                        <div class="empty-state">
                            <div class="empty-state-icon">📅</div>
                            <div class="empty-state-text">No appointments today</div>
                        </div>
                    </div>
                    <div style="padding: 0 24px 24px;">
                        <span class="btn btn-primary btn-block" title="Page absente du projet source (non disponible)">View Full Schedule — indisponible</span>
                    </div>
                </div>
            </div>

            <div>
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Quick Actions</h2>
                    </div>
                    <div class="card-body">
                        <span class="btn btn-primary btn-block mb-2" title="Page absente du projet source (non disponible)">View Today's Schedule — indisponible</span>
                        <span class="btn btn-secondary btn-block mb-2" title="Page absente du projet source (non disponible)">Manage Availability — indisponible</span>
                        <span class="btn btn-outline btn-block" title="Page absente du projet source (non disponible)">View All Appointments — indisponible</span>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h2 class="card-title">Notifications</h2>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Welcome!</strong> You have <span id="notificationCount">0</span> appointments scheduled for today.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script>
        // Check authentication
        if (!utils.requireAuth('doctor')) {
            window.location.href = 'index.php?page=login';
        }

        const currentUser = utils.getCurrentUser();
        document.getElementById('doctorName').textContent = currentUser.name;

        // Load statistics
        const allAppointments = utils.getDoctorAppointments(currentUser.id);
        const todayAppointments = utils.getTodayAppointments(currentUser.id);
        const upcomingAppointments = allAppointments.filter(apt =>
            apt.status === 'booked' && new Date(apt.date) > new Date()
        );

        const currentMonth = new Date().getMonth();
        const completedThisMonth = allAppointments.filter(apt =>
            apt.status === 'done' && new Date(apt.date).getMonth() === currentMonth
        );

        document.getElementById('todayCount').textContent = todayAppointments.length;
        document.getElementById('upcomingCount').textContent = upcomingAppointments.length;
        document.getElementById('completedCount').textContent = completedThisMonth.length;
        document.getElementById('notificationCount').textContent = todayAppointments.length;

        // Display today's appointments
        const todayContainer = document.getElementById('todayAppointments');
        if (todayAppointments.length > 0) {
            todayContainer.innerHTML = '';
            todayAppointments.slice(0, 3).forEach(apt => {
                const patient = utils.getPatientById(apt.patientId);
                const appointmentCard = document.createElement('div');
                appointmentCard.className = 'appointment-card';
                appointmentCard.innerHTML = `
                    <div class="appointment-header">
                        <div class="appointment-title">${patient.name}</div>
                        <span class="badge badge-info">${apt.status}</span>
                    </div>
                    <div class="appointment-info">
                        <strong>Time:</strong> ${apt.time}<br>
                        <strong>Phone:</strong> ${patient.phone}
                    </div>
                `;
                todayContainer.appendChild(appointmentCard);
            });
        }

        document.getElementById('logoutBtn').addEventListener('click', (e) => {
            e.preventDefault();
            utils.logout();
        });
    </script>


