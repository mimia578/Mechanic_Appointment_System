document.getElementById('appointmentForm').addEventListener('submit', function (e) {
  const phone = this.phoneNumber.value;
  if (!/^\d{10,15}$/.test(phone)) {
    alert("Enter a valid phone number (10-15 digits).");
    e.preventDefault();
  } else {
    alert("Form submitted successfully!");
  }
});
