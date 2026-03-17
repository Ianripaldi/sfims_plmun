// ===========================================
// ACCOUNT MANAGEMENT FUNCTIONS
// ===========================================

// View account details
function viewAccount(userId) {
  window.location.href = `/SFIMS/admin/view-account.php?id=${userId}`;
}

// Edit account
function editAccount(userId) {
  window.location.href = `/SFIMS/admin/edit-account.php?id=${userId}`;
}

// Toggle account status (Activate/Deactivate)
function toggleStatus(userId, currentStatus) {
  const newStatus = currentStatus === 'Active' ? 'Inactive' : 'Active';
  const action = currentStatus === 'Active' ? 'deactivate' : 'activate';

  if (!confirm(`Are you sure you want to ${action} this account?`)) return;

  const formData = new FormData();
  formData.append('action', 'update_status');
  formData.append('user_id', userId);
  formData.append('status', newStatus);

  fetch('/SFIMS/includes/acc-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to update status');
    });
}

// Delete account
function deleteAccount(userId, userName) {
  if (!confirm(`Are you sure you want to delete the account for ${userName}?\n\nThis action cannot be undone!`)) return;

  // Double confirmation
  if (!confirm('This will permanently delete all data associated with this account. Continue?')) return;

  const formData = new FormData();
  formData.append('action', 'delete_account');
  formData.append('user_id', userId);

  fetch('/SFIMS/includes/acc-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to delete account');
    });
}

// Suspend account
function suspendAccount(userId) {
  if (!confirm('Suspend this account?')) return;

  const formData = new FormData();
  formData.append('action', 'update_status');
  formData.append('user_id', userId);
  formData.append('status', 'Suspended');

  fetch('/SFIMS/includes/acc-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to suspend account');
    });
}

// Search accounts
function searchAccounts() {
  const searchTerm = document.getElementById('search-input').value;

  if (searchTerm.length < 2) {
    alert('Please enter at least 2 characters to search');
    return;
  }

  window.location.href = `/SFIMS/admin/accounts.php?search=${encodeURIComponent(searchTerm)}`;
}

// Filter by department
function filterByDepartment(department) {
  window.location.href = `/SFIMS/admin/accounts.php?department=${encodeURIComponent(department)}`;
}

// Filter by role
function filterByRole(role) {
  window.location.href = `/SFIMS/admin/accounts.php?role=${encodeURIComponent(role)}`;
}

// Filter by status
function filterByStatus(status) {
  window.location.href = `/SFIMS/admin/accounts.php?status=${encodeURIComponent(status)}`;
}

// Reset password
function resetPassword(userId, userName) {
  const newPassword = prompt(`Reset password for ${userName}\n\nEnter new password:`, '');

  if (!newPassword) return;

  if (newPassword.length < 6) {
    alert('Password must be at least 6 characters long');
    return;
  }

  const formData = new FormData();
  formData.append('action', 'reset_password');
  formData.append('user_id', userId);
  formData.append('new_password', newPassword);

  fetch('/SFIMS/includes/acc-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to reset password');
    });
}

// Export accounts to CSV
function exportAccountsToCSV() {
  const table = document.querySelector('.summary-table');
  if (!table) {
    alert('No data to export');
    return;
  }

  let csv = [];
  const rows = table.querySelectorAll('tr');

  for (let row of rows) {
    let cols = row.querySelectorAll('td, th');
    let csvRow = [];

    for (let col of cols) {
      csvRow.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
    }

    csv.push(csvRow.join(','));
  }

  // Download CSV
  const csvContent = csv.join('\n');
  const blob = new Blob([csvContent], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `accounts_${new Date().toISOString().split('T')[0]}.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  window.URL.revokeObjectURL(url);
}

// Print accounts list
function printAccountsList() {
  window.print();
}

// Bulk action - Activate selected
function bulkActivate() {
  const checkboxes = document.querySelectorAll('.account-checkbox:checked');

  if (checkboxes.length === 0) {
    alert('Please select at least one account');
    return;
  }

  if (!confirm(`Activate ${checkboxes.length} account(s)?`)) return;

  const userIds = Array.from(checkboxes).map(cb => cb.value);

  const formData = new FormData();
  formData.append('action', 'bulk_activate');
  formData.append('user_ids', JSON.stringify(userIds));

  fetch('/SFIMS/includes/acc-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to activate accounts');
    });
}

// Bulk action - Deactivate selected
function bulkDeactivate() {
  const checkboxes = document.querySelectorAll('.account-checkbox:checked');

  if (checkboxes.length === 0) {
    alert('Please select at least one account');
    return;
  }

  if (!confirm(`Deactivate ${checkboxes.length} account(s)?`)) return;

  const userIds = Array.from(checkboxes).map(cb => cb.value);

  const formData = new FormData();
  formData.append('action', 'bulk_deactivate');
  formData.append('user_ids', JSON.stringify(userIds));

  fetch('/SFIMS/includes/acc-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to deactivate accounts');
    });
}

// Select all checkboxes
function selectAllAccounts(checked) {
  const checkboxes = document.querySelectorAll('.account-checkbox');
  checkboxes.forEach(cb => cb.checked = checked);
}

// Load account statistics
function loadAccountStats() {
  fetch('/SFIMS/includes/account-inc.php?action=get_stats')
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        document.getElementById('total-accounts').textContent = data.stats.total;
        document.getElementById('active-accounts').textContent = data.stats.active;
        document.getElementById('inactive-accounts').textContent = data.stats.inactive;
        document.getElementById('suspended-accounts').textContent = data.stats.suspended;
      }
    })
    .catch(error => console.error('Error loading stats:', error));
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
  // Load stats if stats elements exist
  if (document.getElementById('total-accounts')) {
    loadAccountStats();
  }

  // Add search on Enter key
  const searchInput = document.getElementById('search-input');
  if (searchInput) {
    searchInput.addEventListener('keypress', function (e) {
      if (e.key === 'Enter') {
        searchAccounts();
      }
    });
  }
});