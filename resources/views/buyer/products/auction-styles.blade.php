<style>
    .auction-clock { background: #fff8e8; border: 1px solid #ead6ae; border-radius: 14px; padding: 16px; margin: 18px 0; color: #855912; }
    .auction-clock strong { display: block; font: 800 27px 'Plus Jakarta Sans', sans-serif; font-variant-numeric: tabular-nums; margin: 8px 0; }
    .auction-clock small, .auction-meta { font-size: 12px; line-height: 1.6; }
    .auction-prices { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 10px; margin: 16px 0; }
    .auction-tile { background: #faf9f8; border: 1px solid var(--line); border-radius: 12px; padding: 12px; min-width: 0; }
    .auction-tile.highlight { background: #fff2d6; color: #855912; border-color: #ead6ae; }
    .auction-tile small { display: block; font-size: 12px; }
    .auction-tile strong { display: block; font-size: 20px; margin-top: 5px; overflow-wrap: anywhere; }
    .auction-bid-preview { border-top: 1px solid var(--line); margin-top: 16px; padding-top: 16px; }
    .auction-bid-preview label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
    .auction-bid-preview input { width: 100%; padding: 12px; border: 1px solid var(--line); border-radius: 12px; background: #faf9f8; font: inherit; }
    .btn-auction { background: #a66a12; color: white; }
    .auction-bid-row { display: flex; justify-content: space-between; gap: 12px; align-items: center; border-bottom: 1px solid var(--line); padding: 12px 0; font-size: 13px; }
    .auction-bid-row:last-child { border: 0; }
    .auction-bid-row small { display: block; color: var(--muted); margin-top: 4px; }
    .auction-leading { color: #855912; font-weight: 700; }
    @media(max-width:1023px) { .auction-history { order: 4; } }
    .auction-feedback { padding: 12px; border-radius: 10px; margin: 12px 0; font-size: 13px; }
    .auction-feedback.success { background: #e8f5ec; color: #256542; }
    .auction-feedback.error { background: #fff0ef; color: #9d2929; }
    .auction-numeric {
        display: flex;
        align-items: center;
        border: 1px solid #ead6ae;
        border-radius: 12px;
        background: #faf9f8;
        overflow: hidden;
    }
    .auction-numeric > span {
        padding-left: 12px;
        color: #855912;
        font-weight: 700;
    }
    .auction-numeric input {
        border: 0;
        color: #54350d;
        -webkit-text-fill-color: #54350d;
        min-width: 0;
        background: transparent;
    }
    .auction-numeric:focus-within {
        outline: 2px solid #a66a12;
        outline-offset: 2px;
    }
    .auction-feedback[hidden] {
        display: none;
    }
    .auction-bid-preview input[aria-invalid="true"] {
        color: #9d2929;
    }
    .btn-auction:hover:not(:disabled) {
        background: #855912;
    }
</style>
