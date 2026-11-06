<style>
    .member-space{--ms-brown:#563e1d;--ms-muted:#8b7967;--ms-border:#e9dfd2;--ms-cream:#faf6ef;font-size:13px;color:#40352a}
    .member-space [x-cloak]{display:none!important}
    .member-space a{text-decoration:none}
    .member-space .ms-breadcrumb{display:flex;align-items:center;gap:8px;color:var(--ms-muted);font-size:11px;margin-bottom:24px}
    .member-space .ms-breadcrumb .material-symbols-outlined{font-size:15px}
    .member-space .ms-hero{display:flex;align-items:center;justify-content:space-between;gap:24px;padding:32px;background:linear-gradient(120deg,#563e1d,#816341);border-radius:22px;margin-bottom:22px;color:#fff9ef}
    .member-space .ms-welcome{display:flex;align-items:center;gap:20px;min-width:0}
    .member-space .ms-welcome>div{min-width:0}
    .member-space .ms-avatar{display:grid;place-items:center;width:68px;height:68px;flex-shrink:0;border-radius:20px;background:#ffffff16;border:1px solid #ffffff26;font-size:23px;font-weight:600}
    .member-space .ms-eyebrow{font-size:9px;letter-spacing:1.8px;font-weight:700;color:#9e815c;margin-bottom:7px}
    .member-space .ms-hero .ms-eyebrow{color:#dbc4a1}
    .member-space h1{font-family:Inter,sans-serif;font-size:27px;line-height:1.35;overflow-wrap:anywhere}
    .member-space .ms-welcome p:not(.ms-eyebrow){color:#e5d4be;font-size:12px;margin-top:7px}
    .member-space .ms-member-badge{display:inline-flex;gap:7px;align-items:center;font-size:10px;margin-top:13px;color:#eadcc9;flex-wrap:wrap}
    .member-space .ms-member-badge i{width:5px;height:5px;border-radius:50%;background:#e0cda7}
    .member-space .ms-hero-actions{display:flex;flex-direction:column;gap:10px;flex-shrink:0}
    .member-space .ms-hero .program-button{background:#f8eddb;color:var(--ms-brown)}
    .member-space .program-button,.member-space .ms-ghost{display:inline-flex;align-items:center;justify-content:center;gap:8px}
    .member-space .ms-ghost{background:transparent;color:#f1e4d1;border:1px solid #ffffff35}
    .member-space .ms-hero-actions .material-symbols-outlined{font-size:17px}
    .member-space .program-card{border-color:var(--ms-border);border-radius:18px;padding:24px;box-shadow:0 4px 18px #563e1d03}
    .member-space .ms-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:23px}
    .member-space .ms-metrics .program-card{margin:0;padding:19px}
    .member-space .ms-metric-label{display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:11px;color:var(--ms-muted)}
    .member-space .ms-metric-label .material-symbols-outlined{font-size:20px;color:#b39771}
    .member-space .stat{font-size:26px;font-weight:600;letter-spacing:-.8px;margin:13px 0 6px;line-height:1.3}
    .member-space .stat small{font-size:11px;font-weight:400;letter-spacing:0}
    .member-space .muted{font-size:11px;color:var(--ms-muted);line-height:1.8}
    .member-space .ms-points{background:#f3eadb;border-color:#e7d7be}
    .member-space button.ms-text-button{padding:0;background:none;color:#876438;display:inline-flex;align-items:center;gap:10px;font-size:11px}
    .member-space .ms-tabs{display:flex;gap:5px;padding:6px;margin-bottom:24px;border:1px solid var(--ms-border);border-radius:14px;background:#f5f0e9;overflow-x:auto}
    .member-space .ms-tabs button{background:transparent;color:#8d7c69;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 17px;white-space:nowrap;flex:1;font-size:11px}
    .member-space .ms-tabs button.is-active{background:white;color:var(--ms-brown);box-shadow:0 2px 7px #563e1d09}
    .member-space .ms-tabs .material-symbols-outlined{font-size:18px}
    .member-space .ms-body-grid{display:grid;grid-template-columns:minmax(0,1fr) 270px;gap:22px;align-items:start}
    .member-space .ms-main,.member-space .ms-side{min-width:0}
    .member-space h2{font-family:Inter,sans-serif;font-size:17px;letter-spacing:-.4px;color:var(--ms-brown);margin-bottom:10px}
    .member-space .ms-section-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
    .member-space .ms-section-head h2{margin:0}
    .member-space .ms-side-icon{font-size:26px;color:#b29469;display:block;margin-bottom:15px}
    .member-space .ms-side h2{font-size:16px;line-height:1.6}
    .member-space .ms-rule-row{padding:14px 0;border-bottom:1px solid var(--ms-border);margin-bottom:12px}
    .member-space .ms-rule-row span{display:block;font-size:10px;color:var(--ms-muted);margin-bottom:5px}
    .member-space .ms-rule-row strong{font-size:11px;font-weight:600;color:#836239}
    .member-space .ms-community{background:#f7f1e7}
    .member-space .ms-community button{margin-top:16px}
    .member-space .ms-rental{padding:22px 0;border-bottom:1px solid var(--ms-border);font-size:12px}
    .member-space .ms-rental:last-of-type{border:0}
    .member-space .ms-payment{background:var(--ms-cream);border:1px solid var(--ms-border);border-radius:12px;padding:14px 16px;margin-top:12px}
    .member-space .ms-payment>strong{font-size:12px;color:#836239}
    .member-space .ms-payment dl{margin:10px 0}
    .member-space .ms-payment dl>div{display:flex;flex-wrap:wrap;justify-content:space-between;gap:6px 16px;margin-top:7px}
    .member-space .ms-payment dt{color:var(--ms-muted);font-size:11px}
    .member-space .ms-payment dd{margin:0;font-weight:600;font-size:12px}
    .member-space .ms-rental ul{background:var(--ms-cream);padding:12px 15px;border-radius:10px;margin-bottom:10px;line-height:2}
    .member-space .ms-rental form{background:#faf6ef;padding:14px;border-radius:10px;align-items:end}
    .member-space .ms-rental form label{flex:1;min-width:150px}
    .member-space .tag{font-size:9px;background:#f6eddd;color:#937244}
    .member-space .ms-status-active,.member-space .ms-status-completed{background:#edf3e8;color:#6d8253}
    .member-space .ms-status-cancelled{background:#fbede7;color:#af7161}
    .member-space .ms-empty{text-align:center;padding:35px 16px;display:block!important;color:var(--ms-muted)}
    .member-space .ms-empty>.material-symbols-outlined{display:block;font-size:36px;color:#c2ac8a;margin-bottom:12px}
    .member-space .ms-empty h3{font-size:14px;color:#836239;font-weight:600;margin-bottom:8px}
    .member-space .ms-empty p{font-size:11px;line-height:1.9}
    .member-space .ms-empty a{margin-top:18px}
    .member-space .ms-ticket{border-style:dashed;background:#fbf7ef;position:relative;padding:20px;overflow-wrap:anywhere}
    .member-space .ms-ticket>.material-symbols-outlined{display:block;color:#b4966b;margin-bottom:9px}
    .member-space .ms-ticket>strong{font-size:17px;color:#866438;letter-spacing:1px}
    .member-space .ms-profile-info{display:grid;gap:18px;grid-template-columns:1fr 1fr;padding:17px;background:var(--ms-cream);border-radius:12px;margin:18px 0 22px}
    .member-space .ms-profile-info span{display:block;color:var(--ms-muted);font-size:10px;margin-bottom:6px}
    .member-space .ms-profile-info strong{font-size:12px;font-weight:500;overflow-wrap:anywhere}
    .member-space .ms-logout{display:flex;align-items:center;justify-content:space-between;gap:12px;border-top:1px solid var(--ms-border);padding-top:22px;margin-top:26px}
    .member-space button.ms-logout-button{background:#faeee8;color:#a46350}
    .member-space .ms-ranking-filter{display:flex;flex-wrap:wrap;gap:12px;align-items:end;margin:18px 0}
    .member-space .ms-ranking-filter label{flex:1;margin:0}
    .member-space .ms-podium{display:flex;align-items:end;justify-content:center;padding:35px 12px 0;margin:22px 0;background:linear-gradient(0deg,#f5eee3,#fff);border-radius:16px;gap:5px}
    .member-space .ms-podium-person{display:flex;flex:1;max-width:155px;min-width:0;align-items:center;flex-direction:column;position:relative;gap:9px;text-align:center}
    .member-space .ms-podium-person>strong{font-size:11px;max-width:100%;overflow-wrap:anywhere}
    .member-space .ms-rank-avatar{width:35px;height:35px;flex-shrink:0;border-radius:12px;background:#f0e5d3;color:#927044;display:grid;place-items:center;font-size:12px;font-weight:600}
    .member-space .ms-podium-person>.ms-rank-avatar{width:44px;height:44px;font-size:15px;background:#ead9bf}
    .member-space .ms-place-1>.ms-rank-avatar{border:2px solid #b69255}
    .member-space .ms-crown{position:absolute;top:-25px;color:#b28c48;font-size:24px}
    .member-space .ms-podium-count{font-size:10px;max-width:100%;overflow-wrap:anywhere;color:#967246;background:#f0e6d7;border-radius:6px;padding:4px 10px}
    .member-space .ms-podium-step{width:100%;height:82px;display:grid;place-items:center;background:#cfb38b;color:#fff6e7;font-size:40px;font-weight:700;border-radius:12px 12px 0 0}
    .member-space .ms-place-1 .ms-podium-step{height:115px;background:linear-gradient(145deg,#826139,#563e1d)}
    .member-space .ms-place-3 .ms-podium-step{height:62px;background:#dfcbb0}
    .member-space .ms-podium-vacant{opacity:.5}
    .member-space .ms-my-rank{display:flex;align-items:center;gap:13px;border:1px solid #e7d7be;background:#faf4e8;border-radius:13px;padding:16px;margin:20px 0}
    .member-space .ms-my-rank>.material-symbols-outlined{color:#a78654;font-size:26px}
    .member-space .ms-my-rank strong{font-size:12px;color:#846337}
    .member-space .ms-ranking-heading{margin-top:26px}
    .member-space .ms-ranking-heading h3{font-size:12px;font-weight:600}
    .member-space .ms-ranking-list{list-style:none;padding:0;margin:0}
    .member-space .ms-ranking-list li{display:flex;align-items:center;gap:12px;padding:13px 10px;border-bottom:1px solid #f0e9de}
    .member-space .ms-ranking-list li.is-you{background:#faf4e8;border-radius:12px;border-color:transparent}
    .member-space .ms-rank-number{font-size:11px;color:#b29a79;width:22px}
    .member-space .ms-rank-name{flex:1;min-width:0}
    .member-space .ms-rank-name strong{font-size:12px;overflow-wrap:anywhere}
    .member-space .ms-rank-name p{font-size:9px}
    .member-space .ms-rank-score{font-size:13px;color:#8b6738;white-space:nowrap}
    .member-space .ms-rank-score small{font-size:9px;font-weight:400}
    .member-space .ms-ranking-note{margin-top:18px}
    @media(max-width:1000px){.member-space .ms-body-grid{grid-template-columns:minmax(0,1fr) 225px}.member-space .ms-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.member-space .ms-hero{padding:26px}.member-space h1{font-size:24px}}
    @media(max-width:760px){.member-space .ms-body-grid{grid-template-columns:1fr}.member-space .ms-side{display:grid;grid-template-columns:1fr 1fr;gap:15px}.member-space .ms-hero{align-items:start;flex-direction:column}.member-space .ms-hero-actions{flex-direction:row;flex-wrap:wrap}.member-space .ms-tabs button{flex:0 0 auto}.member-space .ms-avatar{width:50px;height:50px;border-radius:15px;font-size:18px}}
    @media(max-width:480px){.member-space .ms-hero{padding:22px}.member-space .ms-welcome{gap:13px}.member-space h1{font-size:22px}.member-space .ms-metrics{gap:10px}.member-space .ms-metrics .program-card{padding:15px}.member-space .stat{font-size:22px}.member-space .ms-side{grid-template-columns:1fr;gap:0}.member-space .program-card{padding:19px}.member-space .ms-ranking-list li{gap:9px;padding-left:4px;padding-right:4px}.member-space .ms-profile-info{grid-template-columns:1fr}.member-space .ms-podium{padding-left:6px;padding-right:6px}.member-space .ms-podium-person>strong{font-size:10px}.member-space .ms-ranking-filter{align-items:stretch;flex-direction:column}}
</style>
