document.addEventListener('click', async (event) => {
  const copy = event.target.closest('[data-vlhs-copy]');
  if (copy) {
    const field = document.getElementById(copy.dataset.vlhsCopy);
    field.select();
    try {
      await navigator.clipboard.writeText(field.value);
    } catch {
      document.execCommand('copy');
    }
    copy.textContent = 'Đã sao chép';
    return;
  }

  const button = event.target.closest('#vlhs-account');
  if (!button) return;
  if (button.dataset.reset === '1' && !confirm('Đặt lại mật khẩu? Mật khẩu cũ của khách sẽ không dùng được nữa.')) return;
  button.disabled = true;
  try {
    const body = new URLSearchParams({ action: 'vlhs_account', id: button.dataset.id, _ajax_nonce: button.dataset.nonce });
    const result = await (await fetch(window.ajaxurl, { method: 'POST', body })).json();
    if (!result.success) throw new Error(result.data);
    document.getElementById('vlhs-credentials').value = result.data;
    document.getElementById('vlhs-account-result').hidden = false;
    button.textContent = 'Đặt lại mật khẩu';
    button.dataset.reset = '1';
  } catch (error) {
    alert(error.message || 'Chưa thực hiện được, vui lòng tải lại trang.');
  }
  button.disabled = false;
});
