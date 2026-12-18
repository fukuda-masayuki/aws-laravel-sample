const password = document.querySelector('#password');
document.querySelector('.toggle')?.addEventListener('click', (event) => {
    const show = password.type === 'password';
    password.type = show ? 'text' : 'password';
    event.currentTarget.setAttribute('aria-pressed', String(show));
    event.currentTarget.setAttribute('aria-label', show ? 'パスワードを隠す' : 'パスワードを表示');
});

document.querySelector('#fill')?.addEventListener('click', () => {
    const [email, pass] = document.querySelectorAll('.demo code');
    document.querySelector('#email').value = email.textContent;
    password.value = pass.textContent;
    document.querySelector('.login-button').focus();
});
