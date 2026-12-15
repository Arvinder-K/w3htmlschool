document.addEventListener("DOMContentLoaded", function () {

if (gcmSettings.region_mode === 'non_eu') {
    if (typeof window.gtag === "function") {
        window.gtag('consent','update',{
            analytics_storage:'granted',
            ad_storage:'denied',
            ad_user_data:'denied',
            ad_personalization:'denied'
        });
    }
    return;
}

if (localStorage.getItem('gcm_consent_given')) return;

const banner=document.createElement('div');

banner.innerHTML=`
<div style="position:fixed;bottom:0;left:0;right:0;background:#111;color:#fff;padding:15px;z-index:9999;text-align:center;">
<p>We use cookies for analytics and marketing.</p>
<button id="gcm-accept">Accept</button>
<button id="gcm-decline">Decline</button>
</div>`;

document.body.appendChild(banner);

function safe(){return typeof window.gtag==="function";}

document.getElementById('gcm-accept').onclick=function(){
if(safe()){
window.gtag('consent','update',{analytics_storage:'granted'});
}
localStorage.setItem('gcm_consent_given','yes');
banner.remove();
};

document.getElementById('gcm-decline').onclick=function(){
if(safe()){
window.gtag('consent','update',{analytics_storage:'denied'});
}
localStorage.setItem('gcm_consent_given','no');
banner.remove();
};

});
