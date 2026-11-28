<script>
    (function () {
        try {
            var stored = localStorage.getItem('codevagas-theme');
            var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        } catch (e) {
            // Tema por omissão quando o armazenamento não está disponível.
        }
    })();
</script>
