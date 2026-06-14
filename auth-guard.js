(function () {
    const publicPages = ['user-login.php', 'authenticate-user.php', 'login.php', 'authenticate.php'];
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';

    if (publicPages.includes(currentPage)) {
        return;
    }

    fetch('session-status.php', { credentials: 'same-origin', cache: 'no-store' })
        .then(response => {
            if (!response.ok) {
                throw new Error('Session status unavailable');
            }
            return response.json();
        })
        .then(status => {
            if (!status.userLoggedIn && !status.adminLoggedIn) {
                const next = `${currentPage}${window.location.search || ''}`;
                window.location.replace(`user-login.php?next=${encodeURIComponent(next)}`);
            }
        })
        .catch(() => {
            // Static demo mode cannot check PHP sessions.
        });
}());
