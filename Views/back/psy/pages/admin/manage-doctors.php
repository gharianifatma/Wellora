<div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Manage Doctors</h1>
            <p class="dashboard-subtitle">View, add, edit, and remove doctors</p>
        </div>

        <div class="card mb-3">
            <div class="card-body flex-between">
                <input type="text" id="searchDoctor" class="form-control" placeholder="Search doctors..." style="max-width: 400px;">
                

<a href="index.php?page=add-doctor"
   class="btn btn-primary">


            </div>
        </div>

        <div class="card table-card">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 18%;">Name</th>
                        <th style="width: 22%;">Email</th>
                        <th style="width: 15%;">Specialty</th>
                        <th style="width: 15%;">Phone</th>
                        <th style="width: 10%;">Rating</th>
                        <th style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody id="doctorsTable">
                    <!-- Doctors will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>