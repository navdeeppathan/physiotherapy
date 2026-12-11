<div id="pwaInstallBanner" style="display:none; position:fixed; bottom:16px; right:16px; z-index:9999; background:#0F1E3A; color:#fff; padding:12px 16px; border-radius:12px; box-shadow:0 10px 25px rgba(15,30,58,0.35); align-items:center; gap:12px; font-family:'Inter',sans-serif; max-width:320px;">
    <img src="/pwa-icon-192.png" alt="PhysioPii" width="36" height="36" style="width:36px; height:36px; border-radius:8px; background:#fff; padding:2px;">
    <div style="flex:1;">
        <div style="font-size:13px; font-weight:700;">Install PhysioPii App</div>
        <div style="font-size:11px; color:#CBD5E1;">Quick access from your home screen</div>
    </div>
    <button type="button" id="btnPwaInstall" style="background:#2563EB; color:#fff; border:none; border-radius:8px; padding:6px 12px; font-size:12px; font-weight:600; cursor:pointer;">Install</button>
    <button type="button" id="btnPwaDismiss" style="background:none; border:none; color:#94A3B8; font-size:16px; cursor:pointer; line-height:1;">&times;</button>
</div>

<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('/sw.js').catch(function () {});
    });
}

(function () {
    let deferredPrompt = null;
    const banner = document.getElementById('pwaInstallBanner');
    const installBtn = document.getElementById('btnPwaInstall');
    const dismissBtn = document.getElementById('btnPwaDismiss');

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        if (banner && !localStorage.getItem('pwa_banner_dismissed')) {
            banner.style.display = 'flex';
        }
    });

    if (installBtn) {
        installBtn.addEventListener('click', async function () {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            if (banner) banner.style.display = 'none';
        });
    }

    if (dismissBtn) {
        dismissBtn.addEventListener('click', function () {
            if (banner) banner.style.display = 'none';
            localStorage.setItem('pwa_banner_dismissed', '1');
        });
    }
})();
</script>
