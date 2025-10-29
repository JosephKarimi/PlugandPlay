// Plug & Play Accessories - Cart Functions

// Function to update totals when quantity changes
function updateCartTotals() {
  const rows = document.querySelectorAll(".cart-table tbody tr");
  let subtotal = 0;

  rows.forEach(row => {
    const price = parseFloat(row.children[1].textContent.replace(/[^\d.]/g, ""));
    const quantityInput = row.querySelector("input[type='number']");
    const quantity = parseInt(quantityInput.value);
    const totalCell = row.children[3];

    // Calculate total for this row
    const rowTotal = price * quantity;
    totalCell.textContent = `KSh ${rowTotal.toLocaleString()}`;

    // Add to subtotal
    subtotal += rowTotal;
  });

  // Update cart summary subtotal
  const subtotalElement = document.querySelector(".cart-summary p strong");
  if (subtotalElement) {
    subtotalElement.textContent = `KSh ${subtotal.toLocaleString()}`;
  }
}

// Attach event listeners to quantity inputs
document.querySelectorAll(".cart-table input[type='number']").forEach(input => {
  input.addEventListener("input", updateCartTotals);
});

// Remove item button
document.querySelectorAll(".btn-remove").forEach(btn => {
  btn.addEventListener("click", (e) => {
    const row = e.target.closest("tr");
    row.remove();
    updateCartTotals();
  });
});

// Initial calculation
updateCartTotals();
