<style>
    .overview{--ink:#563e1d;--muted:#8c7c6c;--line:#eee6de;--sand:#f7f1eb;--gold:#be9463;color:#30281f;font-size:13px;min-width:0}
    .overview *{box-sizing:border-box}
    .overview [x-cloak]{display:none!important}
    .overview .ov-topbar{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 30px;background:#fff;border-bottom:1px solid var(--line)}
    .overview .ov-breadcrumb{display:flex;align-items:center;gap:9px;font-size:12px;color:var(--muted)}
    .overview .ov-breadcrumb strong{font-weight:600;color:var(--ink)}
    .overview .ov-topdate{font-size:12px;color:var(--muted);display:flex;align-items:center;gap:7px}
    .overview .ov-content{padding:28px 30px 32px;max-width:1800px;margin:auto}
    .overview .ov-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:24px}
    .overview .ov-eyebrow{font-size:10px;font-weight:700;letter-spacing:1.8px;color:var(--muted);text-transform:uppercase;margin-bottom:6px}
    .overview h1{font-size:27px;letter-spacing:-1px;line-height:1.25;font-weight:600;color:#35291c;margin:0 0 7px}
    .overview .ov-subtitle{font-size:12px;color:var(--muted);line-height:1.6}
    .overview .ov-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .overview .ov-button{display:inline-flex;align-items:center;justify-content:center;gap:7px;border:1px solid #e3d8cc;background:#fff;color:var(--ink);padding:9px 13px;border-radius:9px;font-size:11px;font-weight:600;white-space:nowrap;cursor:pointer;transition:background .15s}
    .overview .ov-button:hover{background:#f7f1eb}
    .overview .ov-button-primary{background:var(--ink);color:#fff;border-color:var(--ink)}
    .overview .ov-button-primary:hover{background:#705532}
    .overview .ov-button .material-symbols-outlined{font-size:17px}
    .overview .ov-card{background:#fff;border:1px solid var(--line);border-radius:15px;padding:22px;min-width:0;box-shadow:0 3px 12px #563e1d03}
    .overview .ov-cardhead{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:20px}
    .overview h2{font-size:14px;font-weight:600;letter-spacing:-.25px;color:#35291c;line-height:1.5;margin:0}
    .overview .ov-caption{font-size:10px;color:var(--muted);line-height:1.6;margin-top:4px}
    .overview .ov-tag{padding:5px 8px;border:1px solid var(--line);border-radius:6px;color:var(--muted);font-size:10px;white-space:nowrap}
    .overview .ov-link{font-size:10px;font-weight:600;color:var(--ink);display:inline-flex;align-items:center;gap:5px;white-space:nowrap}
    .overview .ov-link:hover{text-decoration:underline}
    .overview .ov-link .material-symbols-outlined{font-size:15px}
    .overview .ov-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:20px}
    .overview .ov-metric{padding:19px 20px}
    .overview .ov-metric-top{display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:11px;color:var(--muted);margin-bottom:15px}
    .overview .ov-icon{width:33px;height:33px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:var(--sand);color:#896843;flex-shrink:0}
    .overview .ov-icon .material-symbols-outlined{font-size:19px}
    .overview .ov-metric-value{font-size:clamp(19px,1.7vw,28px);font-weight:600;letter-spacing:-.9px;line-height:1.3;color:var(--ink);overflow-wrap:anywhere}
    .overview .ov-metric-foot{font-size:10px;color:var(--muted);margin-top:12px;display:flex;align-items:center;gap:5px;line-height:1.5}
    .overview .ov-positive{color:#60816a}.overview .ov-negative{color:#ae6e51}
    .overview .ov-layout{display:grid;grid-template-columns:minmax(0,2.15fr) minmax(290px,1fr);gap:20px;align-items:start}
    .overview .ov-stack{display:flex;flex-direction:column;gap:20px;min-width:0}
    .overview .ov-pair{display:grid;grid-template-columns:1.15fr 1fr;gap:20px;align-items:stretch}
    .overview .ov-finance-top{display:flex;justify-content:space-between;gap:15px;align-items:flex-end;margin-bottom:9px}
    .overview .ov-large{font-size:32px;font-weight:600;letter-spacing:-1.4px;line-height:1.25;color:var(--ink)}
    .overview .ov-legend{display:flex;flex-wrap:wrap;align-items:center;gap:14px;font-size:10px;color:var(--muted)}
    .overview .ov-dot{display:inline-block;width:7px;height:7px;border-radius:2px;margin-right:5px;flex-shrink:0}
    .overview .ov-chart{width:100%;height:auto;display:block;overflow:visible}
    .overview .ov-chart text{font-family:Inter,sans-serif;fill:#9a8b7c;font-size:10px}
    .overview .ov-chart .ov-bar{transition:opacity .2s;outline:none}.overview .ov-chart .ov-bar:hover,.overview .ov-chart .ov-bar:focus{opacity:.7}
    .overview .ov-finance-foot{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;border-top:1px solid var(--line);padding-top:17px;margin-top:5px}
    .overview .ov-finance-foot>div+div{padding-left:15px;border-left:1px solid var(--line)}
    .overview .ov-finance-foot strong{display:block;font-size:14px;font-weight:600;color:var(--ink);margin-top:5px;overflow-wrap:anywhere}
    .overview .ov-finance-foot span{font-size:10px;color:var(--muted)}
    .overview .ov-operational{color:#fff;background:linear-gradient(125deg,#563e1d,#80613b);border-color:transparent;position:relative;overflow:hidden}
    .overview .ov-operational:after{content:'';position:absolute;right:-40px;top:45px;width:170px;height:170px;border:1px solid #ffffff0c;border-radius:50%;box-shadow:0 0 0 28px #ffffff04,0 0 0 56px #ffffff03;pointer-events:none}
    .overview .ov-operational h2,.overview .ov-operational .ov-large{color:#fff}.overview .ov-operational .ov-caption{color:#e4cdb0}
    .overview .ov-live{display:inline-flex;align-items:center;gap:5px;font-size:9px;color:#e9dac8;border:1px solid #ffffff30;padding:4px 7px;border-radius:20px}
    .overview .ov-live:before{content:'';width:5px;height:5px;border-radius:50%;background:#d3c39f}
    .overview .ov-opstats{display:grid;grid-template-columns:1fr 1fr;margin:22px 0 18px;gap:16px}
    .overview .ov-opstats strong{font-size:24px;font-weight:500;display:block;line-height:1.3}.overview .ov-opstats span{font-size:10px;color:#e4cdb0}
    .overview .ov-opstats>div+div{border-left:1px solid #ffffff25;padding-left:18px}
    .overview .ov-operational .ov-button{border-color:#ffffff30;background:#ffffff10;color:white;position:relative;z-index:1;width:100%}
    .overview .ov-quick{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-top:18px}
    .overview .ov-quick a{text-align:center;font-size:9px;color:var(--muted)}
    .overview .ov-quick .ov-icon{width:42px;height:42px;border:1px solid var(--line);background:#fff;margin:0 auto 8px}
    .overview .ov-quick a:hover .ov-icon{background:var(--sand)}
    .overview .ov-alert{display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--line);padding:13px 0;color:var(--ink)}
    .overview .ov-alert:last-child{border:0;padding-bottom:0}.overview .ov-alert .ov-alert-text{flex:1;font-size:11px}.overview .ov-alert strong{font-size:13px}.overview .ov-alert .material-symbols-outlined:last-child{font-size:16px;color:#b7a691}
    .overview .ov-rank{display:flex;gap:10px;align-items:center;margin:19px 0}.overview .ov-rank:last-child{margin-bottom:0}
    .overview .ov-rank-num{font-size:10px;color:#b4a593;width:16px}.overview .ov-rank-body{min-width:0;flex:1}
    .overview .ov-row{display:flex;align-items:center;justify-content:space-between;gap:8px}
    .overview .ov-item-name{font-size:11px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .overview .ov-item-value{font-size:10px;font-weight:600;white-space:nowrap;color:var(--ink)}
    .overview .ov-track{height:7px;background:#f5f0ea;border-radius:3px;overflow:hidden;margin-top:8px}.overview .ov-track>span{display:block;height:100%;border-radius:3px;background:var(--ink)}
    .overview .ov-donut{width:148px;height:148px;border-radius:50%;margin:5px auto 22px;display:grid;place-items:center;position:relative}
    .overview .ov-donut:before{content:'';position:absolute;inset:17px;background:#fff;border-radius:50%}
    .overview .ov-donut-center{position:relative;text-align:center}.overview .ov-donut-center strong{font-size:27px;letter-spacing:-1px;font-weight:600;display:block;color:var(--ink)}
    .overview .ov-donut-center span{font-size:9px;color:var(--muted)}
    .overview .ov-status-list{display:grid;grid-template-columns:1fr 1fr;gap:12px 15px;font-size:10px;color:var(--muted)}
    .overview .ov-status-list strong{color:var(--ink);float:right;font-weight:600}
    .overview .ov-empty{text-align:center;color:var(--muted);font-size:11px;padding:28px 10px;line-height:1.8;background:#fdfbf8;border:1px dashed #e8ded1;border-radius:10px}
    .overview .ov-expense-total{font-size:26px;letter-spacing:-1px;font-weight:600;color:var(--ink);margin-bottom:17px}
    .overview .ov-expense-strip{height:15px;display:flex;border-radius:5px;overflow:hidden;gap:3px;background:#f5f0ea;margin-bottom:20px}
    .overview .ov-expense-row{display:flex;justify-content:space-between;align-items:center;gap:8px;margin:15px 0;font-size:10px;color:var(--muted)}
    .overview .ov-expense-row strong{font-weight:500;color:#554635;white-space:nowrap}
    .overview .ov-order{display:flex;gap:11px;padding:14px 0;border-bottom:1px solid var(--line);align-items:center;color:inherit}.overview .ov-order:last-child{border:0;padding-bottom:0}
    .overview .ov-order:hover .ov-item-name{color:#a17c4e}.overview .ov-avatar{width:33px;height:36px;border-radius:9px;background:var(--sand);display:grid;place-items:center;color:#8a6840;font-size:10px;font-weight:600;flex-shrink:0}
    .overview .ov-order-body{flex:1;min-width:0}.overview .ov-order-meta{display:flex;justify-content:space-between;gap:8px;align-items:center;margin-top:6px;font-size:9px;color:var(--muted)}
    .overview .ov-badge{padding:3px 6px;border-radius:4px;font-size:8px;white-space:nowrap;background:#f6f0e7;color:#977446}
    .overview .ov-inventory-row{margin-top:17px}.overview .ov-inventory-row .ov-track{height:5px}
    .overview .ov-inventory-total{font-size:10px;color:var(--muted);padding-top:14px;margin-top:18px;border-top:1px solid var(--line)}
    .overview .ov-details{padding:0;overflow:hidden}.overview .ov-details>summary{padding:19px 22px;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:10px;list-style:none;font-size:12px;font-weight:600;color:var(--ink)}
    .overview .ov-details>summary::-webkit-details-marker{display:none}.overview .ov-details>summary .material-symbols-outlined{font-size:18px}.overview .ov-details[open]>summary .ov-expand{transform:rotate(180deg)}
    .overview .ov-details-content{padding:0 20px 20px}.overview .ov-details-content>div{box-shadow:none!important}
    .overview .ov-footer-note{font-size:10px;color:#a69582;margin-top:20px;display:flex;align-items:center;gap:6px;line-height:1.6}
    .overview .ov-footer-note .material-symbols-outlined{font-size:14px}
    .overview .ov-flash{background:#f2f6ef;color:#587249;border:1px solid #dfe9d6;border-radius:10px;padding:12px 16px;margin-bottom:18px;font-size:12px}
    .overview .ov-flash-error{background:#fcf1eb;color:#a35f45;border-color:#f0d8cb}
    @media(min-width:1500px){.overview .ov-large{font-size:38px}.overview .ov-card{padding:25px}.overview .ov-content{padding:30px 36px}}
    @media(max-width:1200px){.overview .ov-layout{grid-template-columns:minmax(0,1.65fr) minmax(265px,1fr)}.overview .ov-pair{grid-template-columns:1fr}.overview .ov-metrics{gap:10px}.overview .ov-metric{padding:16px 14px}.overview .ov-finance-foot strong{font-size:12px}.overview .ov-status-list{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:1000px){.overview .ov-layout{grid-template-columns:1fr}.overview .ov-pair{grid-template-columns:1fr 1fr}.overview .ov-aside{display:grid;grid-template-columns:1fr 1fr;align-items:start}.overview .ov-status-list{grid-template-columns:1fr 1fr}.overview .ov-heading{align-items:flex-start}.overview .ov-topdate{display:none}}
    @media(max-width:640px){.overview .ov-topbar{padding:13px 18px}.overview .ov-content{padding:22px 16px}.overview .ov-heading{flex-direction:column;gap:16px;margin-bottom:18px}.overview h1{font-size:25px}.overview .ov-metrics{grid-template-columns:1fr 1fr;gap:10px}.overview .ov-metric-value{font-size:20px}.overview .ov-metric-top{font-size:10px;gap:4px}.overview .ov-icon{width:28px;height:28px}.overview .ov-metric-foot{font-size:9px}.overview .ov-pair,.overview .ov-aside{grid-template-columns:1fr}.overview .ov-card{padding:19px}.overview .ov-large{font-size:29px}.overview .ov-finance-top{align-items:flex-start;flex-direction:column}.overview .ov-finance-foot{gap:7px}.overview .ov-finance-foot>div+div{padding-left:8px}.overview .ov-finance-foot strong{font-size:11px}.overview .ov-details{padding:0}}
</style>
