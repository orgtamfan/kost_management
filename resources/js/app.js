document.addEventListener('click', (event) => {
    const link = event.target.closest('a');

    if (!link || link.target === '_blank' || link.origin !== window.location.origin) {
        return;
    }

    if (link.hash && link.pathname === window.location.pathname) {
        const target = document.querySelector(link.hash);

        if (target) {
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            window.history.pushState({}, '', link.hash);
            return;
        }
    }

    document.body.classList.add('is-leaving');
});
