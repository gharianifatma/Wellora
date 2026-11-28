<div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">All Appointments</h1>
            <p class="dashboard-subtitle">View and filter all appointments in the system</p>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="grid grid-2 gap-2">
                    <div>
                        <select id="filterDoctor" class="form-select">
                            <option value="">All Doctors</option>
                        </select>
                    </div>
                    <div>
                        <select id="filterStatus" class="form-select">
                            <option value="">All Status</option>
                            <option value="booked">Booked</option>
                            <option value="done">Done</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card table-card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody id="appointmentsTable">
                    <!-- Appointments will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>