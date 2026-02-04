// Vendor module button handlers - provides feedback when buttons are clicked
document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.card-actions .btn');
  
  buttons.forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const text = this.textContent.replace(/\s+/g, ' ').trim();
      
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'info',
          title: text,
          html: 'This feature will be available soon. Form and functionality coming in the next update.',
          confirmButtonColor: '#2ca078',
          confirmButtonText: 'Got it'
        });
      } else {
        alert(text + ' - Feature coming soon!');
      }
    });
  });
});
