document.addEventListener('DOMContentLoaded', () => {
  const menuButton = document.getElementById('menuBtn');
  const nav = document.getElementById('navLinks');
  if (menuButton && nav) {
    menuButton.addEventListener('click', () => nav.classList.toggle('open'));
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => nav.classList.remove('open')));
  }

  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealItems.forEach(item => observer.observe(item));
  } else {
    revealItems.forEach(item => item.classList.add('visible'));
  }

  const photoInput = document.getElementById('photo');
  const photoPreview = document.getElementById('photoPreview');
  if (photoInput && photoPreview) {
    photoInput.addEventListener('change', () => {
      const file = photoInput.files && photoInput.files[0];
      if (!file) { photoPreview.removeAttribute('src'); photoPreview.hidden = true; return; }
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
        photoInput.value = '';
        photoPreview.removeAttribute('src');
        photoPreview.hidden = true;
        alert('اختر صورة JPG أو PNG أو WEBP لا يتجاوز حجمها 5 ميغابايت.');
        return;
      }
      photoPreview.src = URL.createObjectURL(file);
      photoPreview.hidden = false;
    });
  }

  const form = document.getElementById('registerForm');
  const message = document.getElementById('statusMessage');
  const submit = document.getElementById('submitButton');
  if (form && message) {
    form.addEventListener('submit', async event => {
      event.preventDefault();
      message.textContent = '';
      message.className = '';
      if (submit) { submit.disabled = true; submit.dataset.originalText = submit.textContent; submit.textContent = 'جارٍ الإرسال...'; }
      try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } });
        const result = await response.json();
        message.textContent = result.message || 'تمت معالجة الطلب.';
        message.className = result.ok ? 'success-message' : 'error-message';
        if (result.ok) { form.reset(); if (photoPreview) { photoPreview.removeAttribute('src'); photoPreview.hidden = true; } }
      } catch (error) {
        message.textContent = 'تعذر الاتصال بالخادم. تحقق من اتصالك وحاول مجدداً.';
        message.className = 'error-message';
      } finally {
        if (submit) { submit.disabled = false; submit.textContent = submit.dataset.originalText || 'إرسال طلب التسجيل ←'; }
      }
    });
  }
});
