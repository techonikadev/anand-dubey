/**
 * When a session or CSRF token expires (HTTP 419), Livewire normally shows a blocking
 * "This page has expired" dialog — on the admin login form that looks like sign-in is broken.
 * Reload quietly instead so the page picks up a fresh session and token.
 */
document.addEventListener('livewire:init', () => {
    window.Livewire.interceptRequest(({ onError }) => {
        onError(({ response, preventDefault }) => {
            if (response?.status === 419) {
                preventDefault();
                window.location.reload();
            }
        });
    });
});
