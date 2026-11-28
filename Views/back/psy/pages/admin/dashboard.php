
<div class="container dashboard">
    <div class="dashboard-header">
        <h1 class="dashboard-title">Admin Dashboard</h1>
        <p class="dashboard-subtitle">System Overview and Management</p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-4 mb-3">
        <div class="stats-card">
            <div class="stats-number" id="totalDoctors">0</div>
            <div class="stats-label">Total Doctors</div>
        </div>

        <div class="stats-card secondary">
            <div class="stats-number" id="totalPatients">0</div>
            <div class="stats-label">Total Patients</div>
        </div>

        <div class="stats-card warning">
            <div class="stats-number" id="totalAppointments">0</div>
            <div class="stats-label">Total Appointments</div>
        </div>

        <div class="stats-card danger">
            <div class="stats-number" id="todayAppointments">0</div>
            <div class="stats-label">Today's Appointments</div>
        </div>
    </div>

    <div class="grid grid-2">

        <!-- Quick Actions -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>

                <div class="card-body">
                    <a href="index.php?page=add-doctor"
                       class="btn btn-primary btn-block mb-2">
                        Add New Doctor
                    </a>

                    <a href="index.php?page=manage-doctors"
                       class="btn btn-secondary btn-block mb-2">
                        Manage Doctors
                    </a>

                    <a href="index.php?page=admin-all-appointments"
                       class="btn btn-outline btn-block mb-2">
                        View All Appointments
                    </a>

                    <a href="index.php?page=manage-schedules"
                       class="btn btn-outline btn-block">
                        Manage Schedules
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Doctors -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Doctors</h2>
                </div>

                <div class="card-body" id="recentDoctors">
                    <!-- Recent doctors will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="card mt-3">
        <div class="card-header">
            <h2 class="card-title">Today's Appointments</h2>
        </div>

        <div class="card-body" id="todayAppointmentsList">
            <div class="empty-state">
                <div class="empty-state-icon">📅</div>
                <div class="empty-state-text">
                    No appointments today
                </div>
            </div>
        </div>
    </div>
</div>
