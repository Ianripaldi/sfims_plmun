function markShipped(order_id, itemName) {
  if (!confirm(`Mark "${itemName}" as shipped?`)) return;

  const formData = new FormData();
  formData.append('action', 'mark_shipped');
  formData.append('order_id', order_id);

  fetch('/SFIMS/includes/to-ship-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        // Optional: update table row live instead of reloading
        const row = document.querySelector(`tr[data-order-id='${order_id}']`);
        if (row) {
          const statusCell = row.querySelector('.status');
          if (statusCell) statusCell.textContent = '🚀 Shipped';
        }
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to mark as shipped');
    });
}


function shipAllOrders() {
  if (!confirm('Are you sure you want to mark all orders as shipped?')) return;

  const formData = new FormData();
  formData.append('action', 'ship_all_orders');

  fetch('/SFIMS/includes/to-ship-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);

        // Optional: update all table rows live
        document.querySelectorAll('tr[data-order-id] .status').forEach(cell => {
          cell.textContent = '🚀 Shipped';
        });

      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to ship all orders. Try again.');
    });
}


function cancelShipment(orderId, itemName) {
  // Confirm before cancelling
  if (!confirm(`Are you sure you want to cancel the shipment "${itemName}"?`)) return;

  const formData = new FormData();
  formData.append('action', 'cancel_shipment');
  formData.append('order_id', orderId);

  // Optional: disable button to prevent double click
  const button = document.querySelector(`button[data-order-id='${orderId}']`);
  if (button) button.disabled = true;

  fetch('/SFIMS/includes/to-ship-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        const row = document.querySelector(`tr[data-order-id='${orderId}']`);
        if (row) row.remove();
      } else {
        alert('❌ ' + data.message);
        if (button) button.disabled = false;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Failed to cancel order. Try again.');
      if (button) button.disabled = false;
    });
}



// ✅ Approve Single Request
function approveSingleRequest(reqId, itemName) {
  if (!confirm(`Approve request for "${itemName}"?`)) return;

  const formData = new FormData();
  formData.append('action', 'approve_request');
  formData.append('req_id', reqId);

  fetch('/SFIMS/includes/request-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);

        // Remove row from table
        const row = document.querySelector(`tr[data-req-id='${reqId}']`);
        if (row) row.remove();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error(error);
      alert('❌ Failed to approve request');
    });
}


// ❌ Reject Request
function denyRequest(reqId, itemName) {
  if (!confirm(`Reject request for "${itemName}"?`)) return;

  const formData = new FormData();
  formData.append('action', 'deny_request');
  formData.append('req_id', reqId);

  fetch('/SFIMS/includes/request-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('❌ ' + data.message);

        // Remove row from table
        const row = document.querySelector(`tr[data-req-id='${reqId}']`);
        if (row) row.remove();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error(error);
      alert('❌ Failed to reject request');
    });
}


// ✅ Approve All Requests
function approveAllRequests() {
  if (!confirm('Approve ALL pending requests?')) return;

  const formData = new FormData();
  formData.append('action', 'approve_all_requests');

  fetch('/SFIMS/includes/request-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);

        // Remove all rows
        document.querySelectorAll('tr[data-req-id]').forEach(row => row.remove());
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error(error);
      alert('❌ Failed to approve all requests');
    });
}

