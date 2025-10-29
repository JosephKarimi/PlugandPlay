// Plug & Play Accessories - M-Pesa Payment Trigger
// NOTE: Actual payment processing must happen on the server for security.

document.addEventListener("DOMContentLoaded", () => {
  const payButton = document.querySelector("#pay-with-mpesa");

  if (payButton) {
    payButton.addEventListener("click", async () => {
      const amount = document.querySelector("#cart-total").textContent.replace(/[^\d]/g, "");
      const phone = prompt("Enter your M-Pesa phone number (2547XXXXXXXX):");

      if (!phone || !/^(2547\d{8})$/.test(phone)) {
        alert("Please enter a valid phone number starting with 2547.");
        return;
      }

      // Send request to backend (to be implemented in PHP)
      try {
        const response = await fetch("mpesa_payment.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ phone, amount })
        });

        const result = await response.json();
        if (result.success) {
          alert("Payment request sent! Check your phone to complete the transaction.");
        } else {
          alert("Payment failed: " + result.message);
        }
      } catch (err) {
        console.error(err);
        alert("Error connecting to payment server. Please try again.");
      }
    });
  }
});
