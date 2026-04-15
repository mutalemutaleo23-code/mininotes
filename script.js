// Basic client-side validation to prevent empty submissions
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('noteForm');
  form.addEventListener('submit', function (e) {
    const title = document.getElementById('title').value.trim();
    const message = document.getElementById('message').value.trim();
    if (!title || !message) {
      e.preventDefault();
      alert('Please enter both a title and a message.');
    }
  });
});
