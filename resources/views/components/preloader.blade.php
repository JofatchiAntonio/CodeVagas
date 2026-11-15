{{--
    Animated preloader — "Editorial Ink".
    Greets the visitor only when they *enter* the site: on a direct visit or when
    arriving from another site. Internal navigations, reloads and form redirects
    skip it. Without JS the curtain never appears (progressive enhancement).
--}}
<script>
    (function () {
        var root = document.documentElement;

        function alreadyEntered() {
            try {
                return window.sessionStorage.getItem('cv-entered') === '1';
            } catch (e) {
                return false;
            }
        }

        function cameFromSite() {
            try {
                return document.referrer !== ''
                    && new URL(document.referrer).origin === window.location.origin;
            } catch (e) {
                return false;
            }
        }

        // Internal navigation, or a visit we already greeted → no curtain.
        if (alreadyEntered() || cameFromSite()) {
            return;
        }

        try {
            window.sessionStorage.setItem('cv-entered', '1');
        } catch (e) {
            // Storage unavailable — the referrer check still covers navigation.
        }

        root.classList.add('cv-loading');

        var done = false;
        var startedAt = Date.now();

        function finish() {
            if (done) return;
            done = true;
            root.classList.add('cv-loaded');
            window.setTimeout(function () {
                root.classList.remove('cv-loading', 'cv-loaded');
            }, 600);
        }

        function ready() {
            // A full 3s curtain — it only plays once, on entry to the site.
            var minimum = 3000;
            window.setTimeout(finish, Math.max(0, minimum - (Date.now() - startedAt)));
        }

        if (document.readyState === 'complete') {
            ready();
        } else {
            window.addEventListener('load', ready, { once: true });
        }

        // Safety net: the curtain can never trap the page.
        window.setTimeout(finish, 6000);
    })();
</script>

<div class="cv-preloader" role="status" aria-label="CodeVagas — onde boas conexões mudam tudo">
    <div class="flex flex-col items-center px-6 text-center">
        <span class="cv-preloader__mark">
            <x-application-logo class="h-12 w-12" />
        </span>
        <p class="cv-preloader__slogan mt-6 max-w-md font-display text-2xl font-semibold leading-snug tracking-tight text-paper sm:text-3xl">
            CodeVagas, <span class="italic text-accent-tint">onde boas conexões mudam tudo.</span>
        </p>
        <span class="cv-preloader__track mt-8" aria-hidden="true">
            <span class="cv-preloader__bar"></span>
        </span>
    </div>
</div>
