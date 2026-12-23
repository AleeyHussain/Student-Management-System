<style>
    #page-loader { display: none; position: fixed; inset: 0; z-index: 9999; align-items: center; justify-content: center; background: rgba(255,255,255,.65); }
    #page-loader span { width: 44px; height: 44px; border: 5px solid #173f3a; border-top-color: #ffcc4d; border-radius: 50%; animation: spin .8s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
<div id="page-loader" aria-hidden="true"><span></span></div>
<script>
    (function () {
        const loader = document.getElementById('page-loader');
        const show = () => loader.style.display = 'flex';

        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href]');
            if (!link || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || link.target === '_blank') return;
            if (/^(#|mailto:|tel:|javascript:)/.test(link.getAttribute('href'))) return;
            show();
        });
        document.addEventListener('submit', (e) => { if (!e.defaultPrevented) show(); });
        window.addEventListener('pageshow', () => loader.style.display = 'none');
    })();
</script>
