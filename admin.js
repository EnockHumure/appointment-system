// Check if admin is logged in
function checkAuth() {
    fetch('check_auth.php')
    .then(response => response.json())
    .then(data => {
        if (!data.authenticated) {
            window.location.href = 'admin.php';
        } else {
            document.getElementById('adminUsername').textContent = `Welcome, ${data.username}`;
        }
    })
    .catch(error => {
        console.error('Auth check error:', error);
        window.location.href = 'admin.php';
    });
}

// Load dashboard data
function loadDashboard() {
    loadStats();
    loadAppointments();
}

// Load statistics
function loadStats() {
    fetch('get_stats.php')
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            console.error('Stats error:', data.error);
            return;
        }
        document.getElementById('totalAppointments').textContent = data.total || 0;
        document.getElementById('pendingAppointments').textContent = data.pending || 0;
        document.getElementById('todayApproved').textContent = data.today_approved || 0;
    })
    .catch(error => {
        console.error('Stats load error:', error);
    });
}

// Load appointments
function loadAppointments() {
    const statusFilter = document.getElementById('statusFilter')?.value || '';
    const leaderFilter = document.getElementById('leaderFilter')?.value || '';
    
    const params = new URLSearchParams();
    if (statusFilter) params.append('status', statusFilter);
    if (leaderFilter) params.append('leader', leaderFilter);
    
    fetch(`get_appointments.php?${params}`)
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            console.error('Appointments error:', data.error);
            return;
        }
        displayAppointments(data.appointments || []);
    })
    .catch(error => {
        console.error('Appointments load error:', error);
    });
}

// Display appointments in table
function displayAppointments(appointments) {
    const tbody = document.getElementById('appointmentsBody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    appointments.forEach(appointment => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${appointment.client_name}</strong><br><small>${appointment.email}</small></td>
            <td>${appointment.leader_name}</td>
            <td>${appointment.appointment_date}<br><small>${appointment.appointment_time}</small></td>
            <td><span class="status-badge status-${appointment.status}">${appointment.status}</span></td>
            <td>
                ${appointment.status === 'pending' ? `
                    <button class="action-btn approve-btn" onclick="updateStatus(${appointment.id}, 'approved')">Approve</button>
                    <button class="action-btn reject-btn" onclick="updateStatus(${appointment.id}, 'rejected')">Reject</button>
                ` : ''}
                <button class="action-btn view-btn" onclick="viewDetails(${appointment.id})">View</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Update appointment status
function updateStatus(id, status) {
    if (!confirm(`Are you sure you want to ${status} this appointment?`)) return;
    
    const formData = new FormData();
    formData.append('id', id);
    formData.append('status', status);
    
    fetch('update_status.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Appointment ${status} successfully!`);
            loadDashboard();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Update status error:', error);
        alert('Error updating appointment status');
    });
}

// View details
function viewDetails(id) {
    fetch(`get_appointment_details.php?id=${id}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const a = data.appointment;
            alert(`Client: ${a.client_name}\nEmail: ${a.email}\nPhone: ${a.phone}\nLeader: ${a.leader_name}\nDate: ${a.appointment_date} ${a.appointment_time}\nPurpose: ${a.purpose}\nStatus: ${a.status}`);
        } else {
            alert('Error loading appointment details');
        }
    })
    .catch(error => {
        console.error('View details error:', error);
        alert('Error loading appointment details');
    });
}

// Show add user form
function showAddUserForm() {
    document.getElementById('addUserForm').style.display = 'block';
}

// Hide add user form
function hideAddUserForm() {
    document.getElementById('addUserForm').style.display = 'none';
}

// Add new user
function addNewUser() {
    const username = document.getElementById('newUsername').value.trim();
    const password = document.getElementById('newPassword').value.trim();
    const email = document.getElementById('newEmail').value.trim();
    
    if (!username || !password || !email) {
        alert('Please fill all required fields');
        return;
    }
    
    const formData = new FormData();
    formData.append('username', username);
    formData.append('password', password);
    formData.append('email', email);
    formData.append('full_name', username);
    formData.append('role', 'admin');
    formData.append('phone', '');
    
    fetch('add_admin.php', { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Admin user created successfully!');
            hideAddUserForm();
            document.getElementById('addUserForm').reset();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Add user error:', error);
        alert('Error creating user');
    });
}

// Logout function
function logout() {
    fetch('logout.php')
        .then(res => {
            if (!res.ok) throw new Error("Network response was not ok");
            return res.json(); //  Parse as JSON
        })
        .then(data => {
            console.log("Logout response:", data); // should log: { success: true }
            if (data.success) {
                //  Redirect to login
                window.location.href = 'login.html';
            } else {
                alert("Logout failed.");
            }
        })
        .catch(err => {
            console.error("Logout error:", err);
            alert("An error occurred while logging out.");
        });
}


// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    checkAuth();
    loadDashboard();
    
    // Event listeners
    document.getElementById('statusFilter')?.addEventListener('change', loadAppointments);
    document.getElementById('leaderFilter')?.addEventListener('change', loadAppointments);
});