// Load data from localStorage first
        utils.loadData();

        // Check authentication
        //if (!utils.requireAuth('admin')) {
       //     window.location.href = 'index.php?page=login';
       // }

        // Populate doctor dropdowns
        mockData.doctors.forEach(doctor => {
            const option1 = document.createElement('option');
            option1.value = doctor.id;
            option1.textContent = `${doctor.name} (${doctor.specialty})`;
            document.getElementById('selectDoctor').appendChild(option1);

            const option2 = document.createElement('option');
            option2.value = doctor.id;
            option2.textContent = `${doctor.name} (${doctor.specialty})`;
            document.getElementById('viewDoctor').appendChild(option2);
        });

        // Set minimum date to today
        document.getElementById('slotDate').min = new Date().toISOString().split('T')[0];

        // Handle add slot form
        document.getElementById('addSlotForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const doctorId = document.getElementById('selectDoctor').value;
            const date = document.getElementById('slotDate').value;
            const time = document.getElementById('slotTime').value;

            if (utils.addTimeSlot(doctorId, date, time)) {
                showToast('Time slot added successfully!', 'success');
                document.getElementById('addSlotForm').reset();

                // Refresh schedule display if same doctor is selected
                const viewDoctorId = document.getElementById('viewDoctor').value;
                if (viewDoctorId === doctorId) {
                    displaySchedule(doctorId);
                }
            } else {
                showToast('This time slot already exists!', 'error');
            }
        });

        // Handle view doctor selection
        document.getElementById('viewDoctor').addEventListener('change', function(e) {
            const doctorId = e.target.value;
            if (doctorId) {
                displaySchedule(doctorId);
            } else {
                document.getElementById('scheduleDisplay').innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">📅</div>
                        <div class="empty-state-text">Select a doctor to view schedule</div>
                    </div>
                `;
            }
        });

        function displaySchedule(doctorId) {
            const doctor = utils.getDoctorById(doctorId);
            const container = document.getElementById('scheduleDisplay');

            if (!doctor.availability || doctor.availability.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">📅</div>
                        <div class="empty-state-text">No availability set for this doctor</div>
                    </div>
                `;
                return;
            }

            container.innerHTML = '';

            doctor.availability.sort((a, b) => new Date(a.date) - new Date(b.date))
                .forEach(dateSlot => {
                    const dateCard = document.createElement('div');
                    dateCard.style.marginBottom = '20px';
                    dateCard.style.padding = '16px';
                    dateCard.style.border = '1px solid var(--border-color)';
                    dateCard.style.borderRadius = '6px';

                    const slotsHTML = dateSlot.slots.map(time => {
                        const isBooked = mockData.appointments.some(apt =>
                            apt.doctorId === doctor.id &&
                            apt.date === dateSlot.date &&
                            apt.time === time &&
                            apt.status !== 'cancelled'
                        );

                        return `
                            <div class="time-slot ${isBooked ? 'disabled' : ''}" style="display: inline-block; margin: 4px;">
                                ${time}
                                ${!isBooked ? `<button onclick="removeSlot(${doctor.id}, '${dateSlot.date}', '${time}')" style="margin-left: 8px; background: var(--danger-color); color: white; border: none; border-radius: 4px; padding: 2px 8px; cursor: pointer;">×</button>` : ''}
                                ${isBooked ? '<span style="color: var(--text-light); font-size: 12px;">(Booked)</span>' : ''}
                            </div>
                        `;
                    }).join('');

                    dateCard.innerHTML = `
                        <h3 style="margin-bottom: 12px;">${utils.formatDate(dateSlot.date)}</h3>
                        <div>${slotsHTML}</div>
                    `;

                    container.appendChild(dateCard);
                });
        }

        function removeSlot(doctorId, date, time) {
            showConfirmModal('Remove this time slot?', function() {
                if (utils.removeTimeSlot(doctorId, date, time)) {
                    showToast('Time slot removed successfully!', 'success');
                    displaySchedule(doctorId);
                }
            });
        }

        document.getElementById('logoutBtn').addEventListener('click', (e) => {
            e.preventDefault();
            utils.logout();
        });