

// ===== Filter tabs =====
document.querySelectorAll('.filter-tab').forEach(tab => {
  tab.addEventListener('click', function() {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    this.classList.add('active');
  });
});

// ===== Vote buttons =====
document.querySelectorAll('.vote-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const countEl = this.parentElement.querySelector('.vote-count');
    let count = parseFloat(countEl.textContent);
    if (this.classList.contains('up')) {
      this.style.transform = 'scale(1.3)';
      setTimeout(() => this.style.transform = '', 300);
      countEl.style.color = '#ff6b9d';
    }
  });
});