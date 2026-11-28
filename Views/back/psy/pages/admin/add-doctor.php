<div class="container-small">
        
<a href="index.php?page=manage-doctors"
   class="btn btn-outline">
    ← Back to Doctors
</a>

        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Add New Doctor</h1>
            </div>
            <div class="card-body">
                <form id="addDoctorForm">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" class="form-control" required minlength="7">
                        <small class="form-hint">Min 7 characters, must include uppercase, lowercase, number, and special character</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="specialty">Specialty</label>
                        <select id="specialty" class="form-select" required>
                            <option value="">Select specialty...</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Orthopedics">Orthopedics</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Psychiatry">Psychiatry</option>
                            <option value="General Practice">General Practice</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="bio">Bio (Optional)</label>
                        <textarea id="bio" class="form-control" rows="4" placeholder="Brief description about the doctor..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Add Doctor</button>
                    <a href="index.php?page=manage-doctors" class="btn btn-outline btn-block mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
