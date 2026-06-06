// --- SUPPORT CROSS-DOMAIN SESSIONS (Uniquement en Iframe) ---
if (window !== window.parent && window.__PHPSESSID) {
    const currentSessId = window.__PHPSESSID;
    const storedSessId = sessionStorage.getItem('PHPSESSID');

    if (!storedSessId) {
        sessionStorage.setItem('PHPSESSID', currentSessId);
    } else if (storedSessId !== currentSessId && !window.location.search.includes('PHPSESSID')) {
        const url = new URL(window.location.href);
        url.searchParams.set('PHPSESSID', storedSessId);
        window.location.replace(url.href);
    }

    // Cache le PHPSESSID dans l'URL pour le réalisme (l'émulateur ne le verra pas)
    if (window.location.search.includes('PHPSESSID')) {
        const cleanUrl = new URL(window.location.href);
        cleanUrl.searchParams.delete('PHPSESSID');
        window.history.replaceState({}, document.title, cleanUrl.href);
    }

    // MOCK DOCUMENT.COOKIE POUR LES CTF
    const originalCookie = Object.getOwnPropertyDescriptor(Document.prototype, 'cookie') || Object.getOwnPropertyDescriptor(HTMLDocument.prototype, 'cookie');
    Object.defineProperty(document, 'cookie', {
        get: function() {
            let realCookies = originalCookie ? originalCookie.get.call(this) : "";
            let fakeCookie = "PHPSESSID=" + sessionStorage.getItem('PHPSESSID');
            return realCookies ? realCookies + "; " + fakeCookie : fakeCookie;
        },
        set: function(val) {
            if (originalCookie) originalCookie.set.call(this, val);
        }
    });

    // Intercepte les liens
    document.addEventListener('click', function (e) {
        const a = e.target.closest('a');
        if (a && a.href && a.origin === window.location.origin) {
            const url = new URL(a.href);
            if (!url.searchParams.has('PHPSESSID')) {
                url.searchParams.set('PHPSESSID', sessionStorage.getItem('PHPSESSID'));
                a.href = url.href;
            }
        }
    });

    // Intercepte les formulaires
    document.addEventListener('submit', function (e) {
        const form = e.target;
        const url = new URL(form.action || window.location.href);
        if (!url.searchParams.has('PHPSESSID')) {
            url.searchParams.set('PHPSESSID', sessionStorage.getItem('PHPSESSID'));
            form.action = url.href;
        }
    });
}
