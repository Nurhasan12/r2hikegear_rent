<style>
    .login-page{margin:0;background:#f8f4ef;color:#35291c;font-family:Inter,sans-serif;font-size:13px;min-height:100vh;min-height:100dvh;display:grid;place-items:center;padding:28px 20px;box-sizing:border-box}
    .login-page *{box-sizing:border-box}
    .login-page [hidden]{display:none!important}
    .login-page a{color:#705532;text-decoration:none}
    .login-page a:hover{text-decoration:underline}
    .login-page button,.login-page input{font:inherit}
    .login-page button{cursor:pointer}
    .login-page .material-symbols-outlined{font-size:18px;font-weight:400;line-height:1}
    .login-shell{width:100%;max-width:420px}
    .login-back{display:inline-flex;align-items:center;gap:7px;font-size:11px;margin-bottom:18px;color:#8c7c6c!important}
    .login-card{background:#fff;border:1px solid #e9e0d6;border-radius:20px;padding:30px;box-shadow:0 10px 40px #563e1d06}
    .login-header{text-align:center;margin-bottom:23px}
    .login-header img{display:block;width:58px;height:58px;object-fit:contain;margin:0 auto 16px}
    .login-eyebrow{font-size:8px;letter-spacing:1.3px;font-weight:600;color:#9c876e;margin:0 0 9px}
    .login-header h1{font-size:23px;line-height:1.3;font-weight:600;letter-spacing:-.8px;margin:0 0 8px}
    .login-header>p:last-child{font-size:11px;color:#8c7c6c;margin:0;line-height:1.6}
    .login-tabs{display:grid;grid-template-columns:1fr 1fr;gap:5px;padding:5px;background:#f5f0ea;border:1px solid #eee5db;border-radius:11px;margin-bottom:20px}
    .login-tabs a{display:flex;align-items:center;justify-content:center;gap:7px;padding:10px 7px;border:1px solid transparent;border-radius:7px;background:transparent;color:#98846d;font-size:11px;font-weight:500;transition:background .15s,color .15s;text-decoration:none!important;cursor:pointer}
    .login-tabs a.is-active{background:#fff;border-color:#e6d9c9;color:#563e1d;box-shadow:0 2px 5px #563e1d06;font-weight:600}
    .login-intro{font-size:11px;line-height:1.7;color:#8c7c6c;margin:0 0 20px}
    .login-form{display:flex;flex-direction:column;gap:17px}
    .login-form label{display:block;font-size:11px;font-weight:500;color:#624d33}
    .login-form input:not([type=checkbox]):not([type=hidden]){display:block;width:100%;border:1px solid #e3d8cc;border-radius:9px;padding:12px;font-size:12px;outline:none;background:#fff;color:#35291c;box-shadow:none;margin-top:8px;transition:border-color .15s,box-shadow .15s}
    .login-form input::placeholder{color:#b4a797}
    .login-form input:not([type=checkbox]):focus{border-color:#a88960;box-shadow:0 0 0 3px #be946315}
    .login-password{position:relative}
    .login-form .login-password input{padding-right:44px!important}
    .login-password button{position:absolute;right:5px;top:50%;transform:translateY(-50%);display:grid;place-items:center;background:transparent;border:0;color:#a08c74;padding:9px;border-radius:6px}
    .login-password button:hover{background:#f7f1eb;color:#563e1d}
    .login-options{display:flex;align-items:center;justify-content:space-between;gap:12px;font-size:10px}
    .login-form .login-remember{display:inline-flex;align-items:center;gap:7px;font-size:10px;font-weight:400;color:#8c7c6c;cursor:pointer}
    .login-remember input{accent-color:#563e1d;width:14px;height:14px;margin:0}
    .login-submit{display:flex;align-items:center;justify-content:center;gap:9px;border:1px solid #563e1d;border-radius:9px;background:#563e1d;color:#fff;padding:12px;font-size:12px!important;font-weight:600!important;transition:background .15s}
    .login-submit:hover{background:#705532}
    .login-register{text-align:center;font-size:11px;color:#8c7c6c;border-top:1px solid #eee6de;padding-top:19px;margin:22px 0 0}
    .login-register a{font-weight:600;margin-left:3px}
    .login-error,.login-message:not(:empty){padding:11px 12px;border:1px solid #f0d3c7;background:#fcf1eb;color:#a35f45;border-radius:9px;margin-bottom:17px;font-size:11px;line-height:1.6}
    .login-footnote{text-align:center;font-size:10px;color:#ad9b86;margin:20px 0 0}
    .login-page button:focus-visible,.login-page a:focus-visible,.login-remember input:focus-visible{outline:2px solid #be9463;outline-offset:3px}
    @media(max-width:480px){.login-page{padding:20px 16px}.login-card{padding:24px 21px;border-radius:16px}.login-header h1{font-size:20px}.login-header img{width:48px;height:48px}.login-eyebrow{font-size:7px;letter-spacing:1px}}
</style>
