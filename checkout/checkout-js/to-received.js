function markAsDelivered(order_id, itemName) {
  if (!confirm(`Submit request for "${itemName}"?`)) return;

  const formData = new FormData();
  formData.append('action', 'mark_delivered');
  formData.append('order_id', order_id); // ✅ FIXED

  fetch('/SFIMS/includes/to-receive-inc.php', {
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
      alert('Failed to mark as delivered');
    });
}

function cancelOrder(orderId, itemName) {
  // Confirm before cancelling
  if (!confirm(`Are you sure you want to cancel "${itemName}"?`)) return;

  // Prepare form data to send to backend
  const formData = new FormData();
  formData.append('action', 'cancel_order'); // Action identifier
  formData.append('order_id', orderId);

  // Send request via fetch
  fetch('/SFIMS/includes/to-receive-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        // Remove the row from table without reloading
        const row = document.querySelector(`tr[data-cart-id='${orderId}']`);
        if (row) row.remove();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Failed to cancel order. Try again.');
    });
}
