// Mark single order as delivered
function markAsDelivered(orderId, itemName) {
  if (!confirm(`Mark order for "${itemName}" to ship?`)) return;

  const formData = new FormData();
  formData.append('action', 'mark_delivered');
  formData.append('order_id', orderId);

  fetch('/SFIMS/includes/order-inc.php', {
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
      alert('❌ Failed to ship items');
    });
}

// Cancel order (mark as rejected)
function cancelOrder(orderId, itemName) {
  if (!confirm(`Cancel order for "${itemName}"?`)) return;

  const formData = new FormData();
  formData.append('action', 'deny_order');
  formData.append('order_id', orderId);

  fetch('/SFIMS/includes/order-inc.php', {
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
      alert('❌ Failed to cancel order');
    });
}

// Mark all approved orders as delivered
function deliverAllOrders() {
  if (!confirm('Mark ALL approved orders as delivered?')) return;

  const formData = new FormData();
  formData.append('action', 'deliver_all_orders');

  fetch('/SFIMS/includes/order-inc.php', {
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
      alert('❌ Failed to deliver all orders');
    });
}