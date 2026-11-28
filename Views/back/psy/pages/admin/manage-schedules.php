<div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Manage Doctor Schedules</h1>
            <p class="dashboard-subtitle">Add or remove availability for doctors</p>
        </div>

        <div class="grid grid-2">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Add Time Slot</h2>
                </div>
                <div class="card-body">
                    <form id="addSlotForm">
                        <div class="form-group">
                            <label class="form-label" for="selectDoctor">Select Doctor</label>
                            <select id="selectDoctor" class="form-select" required>
                                <option value="">Choose doctor...</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="slotDate">Date</label>
                            <input type="date" id="slotDate" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="slotTime">Time</label>
                            <select id="slotTime" class="form-select" required>
                                <option value="">Select time...</option>
                                <option value="09:00">09:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="13:00">01:00 PM</option>
                                <option value="14:00">02:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="16:00">04:00 PM</option>
                                <option value="17:00">05:00 PM</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Add Slot</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">View Schedule</h2>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label" for="viewDoctor">Select Doctor to View</label>
                        <select id="viewDoctor" class="form-select">
                            <option value="">Choose doctor...</option>
                        </select>
                    </div>

                    <div id="scheduleDisplay" style="margin-top: 20px;">
                        <div class="empty-state">
                            <div class="empty-state-icon">📅</div>
                            <div class="empty-state-text">Select a doctor to view schedule</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>