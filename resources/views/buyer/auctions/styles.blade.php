<style>
*{box-sizing:border-box} body{margin:0;background:#f7f6f4;color:#292521;font-family:'DM Sans',sans-serif} a{text-decoration:none;color:inherit} h1,h2{font-family:'Plus Jakarta Sans',sans-serif;margin:0 0 12px} p{line-height:1.6} .topbar{background:white;border-bottom:1px solid #ebe7e3;padding:18px 5%;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}.brand{font-weight:800;color:#9a5b3d;font-size:24px}.nav{display:flex;gap:16px;flex-wrap:wrap;font-size:14px}.container{max-width:1100px;margin:32px auto;padding:0 20px}.muted{color:#746c66;font-size:14px}.card{background:white;border:1px solid #ebe7e3;border-radius:18px;padding:22px;margin:16px 0;box-shadow:0 6px 24px #30251f08}.stats,.prices{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}.stats a,.prices div{padding:16px;border-radius:12px;background:#fff8e8}.stats strong,.prices strong{display:block;font-size:20px;color:#855912;margin-top:5px}.filters{display:flex;flex-wrap:wrap;gap:8px;margin:20px 0}.pill,.btn{display:inline-block;padding:9px 16px;border-radius:30px;font-size:14px;font-weight:700;border:1px solid #e7d8c0}.pill.active,.btn{background:#a66a12;color:white;border-color:#a66a12}.btn.secondary{background:white;color:#855912}.auction-row{display:flex;gap:18px;align-items:flex-start}.photo{width:104px;height:104px;border-radius:12px;object-fit:cover;background:#f4efeb;display:grid;place-items:center;color:#9a5b3d;flex-shrink:0}.info{flex:1;min-width:0}.status{display:inline-block;background:#fff2d6;color:#855912;border-radius:20px;padding:5px 12px;font-size:13px;font-weight:700}.status.win{background:#e6f4eb;color:#287a55}.status.loss{background:#f0eeeb;color:#625b55}.note{background:#fff8e8;border-radius:12px;padding:14px;color:#855912}.bid-row{display:flex;justify-content:space-between;gap:12px;padding:13px 0;border-bottom:1px solid #ebe7e3}.pagination{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:20px}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}@media(max-width:650px){.auction-row{flex-wrap:wrap}.stats,.prices{grid-template-columns:1fr}.photo{width:80px;height:80px}.card{padding:16px}}

.auction-success {
    background: #e8f5ec;
    color: #256542;
    border: 1px solid #b7dfc8;
    border-radius: 12px;
    padding: 14px 16px;
}

.status.outbid {
    background: #fff0ef;
    color: #9d2929;
}

.outbid-note {
    background: #fff0ef;
    color: #9d2929;
}

.btn:hover {
    filter: brightness(.95);
}

.btn:focus-visible,
.pill:focus-visible {
    outline: 2px solid #855912;
    outline-offset: 3px;
}

.bid-row strong {
    min-width: 0;
    text-align: right;
    overflow-wrap: anywhere;
}

/* Ukuran logo navbar My Auction */
.topbar .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 20px;
}

.topbar .pinta-logo {
    display: block;
    width: auto;
    height: 48px;
    max-width: 100px;
    object-fit: contain;
    flex-shrink: 0;
}

.pinta-brand-copy {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
}

.pinta-brand-copy strong {
    font-size: 20px;
}

.pinta-brand-copy small {
    font-size: 10px;
}

@media (max-width: 600px) {
    .topbar .pinta-logo {
        height: 40px;
        max-width: 85px;
    }
}
</style>
