<style>
    .auction-filters{display:flex;flex-wrap:wrap;gap:8px;margin:16px 0}
    .auction-filter{border:1px solid var(--line);border-radius:999px;padding:8px 12px;text-decoration:none;color:var(--muted);font-size:12px;font-weight:700}
    .auction-filter.selected{background:#fff2d6;color:#855912;border-color:#e5c88c}
    .auction-row{display:grid;grid-template-columns:76px minmax(0,1fr) auto;gap:14px;align-items:center;padding:16px 0;border-top:1px solid var(--line)}
    .auction-photo{width:76px;height:76px;object-fit:cover;border-radius:12px;background:#faf6f2;display:grid;place-items:center;color:var(--muted)}
    .auction-row h3{font-size:15px;margin-bottom:5px;overflow-wrap:anywhere}
    .auction-row p,.auction-meta{font-size:12px;color:var(--muted);line-height:1.7}
    .auction-price{color:#855912;font-weight:800;font-size:17px}
    .auction-tag{display:inline-block;border-radius:999px;padding:5px 10px;font-size:11px;font-weight:700;background:#f1efed;color:#625b55}
    .auction-tag.running{background:#fff2d6;color:#855912}
    .auction-tag.ended{background:#fff2d6;color:#855912}
    .auction-tag.closed{background:#e5f3ea;color:#287a55}
    .auction-tag.cancelled{background:#fce8e8;color:#a43535}
    .auction-clock{font-size:18px;font-weight:800;color:#855912;font-variant-numeric:tabular-nums}
    .auction-note{padding:14px;background:#fff8e8;border:1px solid #ead6ae;border-radius:12px;color:#855912;font-size:12px;line-height:1.7;margin-top:14px}
    .auction-table-wrap{overflow-x:auto}
    .auction-table{width:100%;border-collapse:collapse;font-size:12px;text-align:left;white-space:nowrap}
    .auction-table th,.auction-table td{padding:12px;border-bottom:1px solid var(--line)}
    .auction-table th{color:var(--muted)}
    .auction-pages{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:16px;font-size:12px}
    @media(max-width:680px){.auction-row{grid-template-columns:60px minmax(0,1fr)}.auction-photo{width:60px;height:60px}.auction-row>.btn{grid-column:2;justify-self:start}}
    .auction-success {
        padding: 14px 16px;
        margin-bottom: 16px;
        border-radius: 12px;
        background: #e9f5ed;
        color: #247a50;
        border: 1px solid #b7dfc8;
    }
    .auction-tag.ended {
        background: #fff0ef;
        color: #9d2929;
    }
    .auction-table th,
    .auction-table td {
        vertical-align: middle;
    }
</style>
