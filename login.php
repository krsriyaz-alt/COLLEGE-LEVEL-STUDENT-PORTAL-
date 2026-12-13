<!DOCTYPE html>
<!-- portal-build: 2026-12-03-a -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Premium UI</title>
    <script>
        // ---- TEMP DEBUG BANNER: remove this whole <script> block once the bug is found ----
        (function () {
            var box;
            function ensureBox() {
                if (box) return box;
                box = document.createElement('div');
                box.style.cssText = 'position:fixed;top:0;left:0;right:0;z-index:2147483647;background:#7f1d1d;color:#fff;font:12px/1.4 monospace;max-height:45vh;overflow-y:auto;padding:8px 10px;box-shadow:0 4px 10px rgba(0,0,0,.4)';
                var closeBtn = document.createElement('div');
                closeBtn.textContent = '✕ dismiss (errors still log below)';
                closeBtn.style.cssText = 'text-align:right;color:#fca5a5;font-weight:bold;padding-bottom:4px;cursor:pointer';
                closeBtn.onclick = function () { box.style.display = 'none'; };
                box.appendChild(closeBtn);
                (document.body || document.documentElement).appendChild(box);
                return box;
            }
            function log(prefix, msg) {
                try {
                    var b = ensureBox();
                    b.style.display = 'block';
                    var line = document.createElement('div');
                    line.style.cssText = 'border-top:1px solid rgba(255,255,255,.2);padding:4px 0;white-space:pre-wrap;word-break:break-word';
                    line.textContent = prefix + ': ' + msg;
                    b.appendChild(line);
                } catch (e) { /* nothing more we can do */ }
            }
            window.addEventListener('error', function (e) {
                log('JS ERROR', e.message + '  [' + (e.filename ? e.filename.split('/').pop() : '?') + ':' + e.lineno + ':' + e.colno + ']');
            });
            window.addEventListener('unhandledrejection', function (e) {
                log('PROMISE REJECTED', (e.reason && (e.reason.message || e.reason)) || 'unknown');
            });
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof bootstrap === 'undefined') log('LOAD CHECK', 'bootstrap did NOT load');
                if (typeof Swal === 'undefined') log('LOAD CHECK', 'SweetAlert2 (Swal) did NOT load');
                if (typeof Chart === 'undefined') log('LOAD CHECK', 'Chart.js did NOT load');
                if (typeof Sortable === 'undefined') log('LOAD CHECK', 'SortableJS did NOT load');
            });
        })();
        // ---- END TEMP DEBUG BANNER ----
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Lora:wght@500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --mouse-x: 50%; --mouse-y: 50%; } * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html, body { min-height: 100vh; height: 100%; width: 100%; max-width: 100%; overflow-x: hidden; background: #f1f5f9; color: #1e293b; transition: 0.3s ease; display: flex; justify-content: center; align-items: center; font-family: 'Poppins', sans-serif;}
        button, input, select, textarea { outline: none; font-family: inherit; } button { cursor: pointer; } input[type="number"]::-webkit-outer-spin-button, input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; } input[type="number"] { -moz-appearance: textfield; }
        
        /* 🔥 SUPER ANIMATIONS FOR ALL ELEMENTS 🔥 */
        .btn-login, .btn-action, .btn-nav, .btn-dash, .btn-add-filter, .btn-reset-filters, .btn-save-target, .top-btn, .global-theme-toggle, .side-btn, .option-card, .quick-nav-item { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important; }
        .btn-login:hover, .btn-action:hover, .btn-dash:hover, .top-btn:hover { transform: translateY(-4px) scale(1.02) !important; box-shadow: 0 12px 25px rgba(0,0,0,0.15) !important; filter: brightness(1.05) !important; }
        .btn-login:active, .btn-action:active, .btn-dash:active, .top-btn:active { transform: scale(0.95) translateY(2px) !important; box-shadow: 0 5px 10px rgba(0,0,0,0.1) !important; }
        .custom-input { background: #f8fafc; color: #1e293b; border: 1px solid #cbd5e1; width: 100%; padding: 12px; border-radius: 8px; font-size: 14px; transition: 0.3s; } .custom-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); transform: translateY(-2px); }
        .login-card { position: relative; display: flex; width: 1000px; height: 600px; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); background: #ffffff; z-index: 1; border: 1px solid #e2e8f0; transition: all 0.3s; }
        .panel-left-container { flex: 1; position: relative; overflow: hidden; } .login-view { position: absolute; top: 0; left: 0; width: 100%; height: 100%; padding: 60px; display: flex; flex-direction: column; justify-content: center; transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        #admin-view { transform: translateX(0); } #student-view { transform: translateX(-100%); } .show-student-mode #admin-view { transform: translateX(100%); } .show-student-mode #student-view { transform: translateX(0); }
        .login-view h1 { font-size: 32px; margin-bottom: 5px; color: #0f172a; font-weight: 800;} .student-mode-text { color: #3b82f6 !important; } .login-view .subtitle { font-size: 14px; color: #64748b; margin-bottom: 30px; font-weight: 500;}
        .input-group { position: relative; margin-bottom: 20px; border-bottom: 2px solid #cbd5e1; transition: 0.3s; } .input-group:focus-within { border-bottom-color: #3b82f6; }
        .input-group input { width: 100%; padding: 10px 0; background: transparent; border: none; color: #0f172a; font-size: 16px; outline: none; } .input-group .eye-icon { position: absolute; right: 0; top: 10px; cursor: pointer; color: #64748b; font-size: 18px; z-index: 10;}
        
        .forgot-link { display: block; text-align: right; font-size: 13px; color: #3b82f6; margin-top: 5px; padding-bottom: 15px; cursor: pointer; font-weight: 600; position: relative; z-index: 1000; transition: 0.3s;} .forgot-link:hover { color: #1e40af; text-decoration: underline; }
        
        .btn-login { width: 100%; padding: 15px; border: none; border-radius: 30px; background: linear-gradient(135deg, #3b82f6, #2563eb); background-size: 200% auto; color: #fff; font-size: 16px; font-weight: bold; margin-top: 5px; box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3); position: relative; z-index: 10; } .btn-login:hover { background-position: right center; }
        .bottom-buttons { display: flex; gap: 15px; justify-content: space-between; align-items: center; margin-top: auto; width: 100%; flex-wrap: wrap;} 
        .btn-action, .btn-dept { position: relative; z-index: 100; cursor: pointer; }
        .btn-action { flex: 1; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 25px; background: #f8fafc; color: #475569; font-size: 14px; font-weight: 600; text-align: center; } .btn-dept { flex: 100%; background: linear-gradient(135deg, #6366f1, #4f46e5); background-size: 200% auto; color: #fff; border: none; } .btn-dept:hover { background-position: right center; }
        .more-menu-wrap { position: relative; flex: 1; }
        .more-menu-wrap .btn-action { width: 100%; }
        .more-menu-dropdown { display: none; position: fixed; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 12px 25px rgba(0,0,0,0.25); overflow: hidden; z-index: 100000; min-width: 200px; }
        .more-menu-dropdown.show { display: block; }
        .more-menu-dropdown .menu-item { display: block; width: 100%; padding: 14px 16px; border: none; background: #fff; color: #475569; font-size: 14px; font-weight: 600; text-align: left; cursor: pointer; border-bottom: 1px solid #f1f5f9; }
        .more-menu-dropdown .menu-item:last-child { border-bottom: none; }
        .more-menu-dropdown .menu-item:hover { background: #f8fafc; }
        body.dark-mode-active .more-menu-dropdown { background: #1e293b !important; border-color: rgba(255,255,255,0.1) !important; }
        body.dark-mode-active .more-menu-dropdown .menu-item { background: #1e293b !important; color: #cbd5e1 !important; border-bottom-color: rgba(255,255,255,0.08) !important; }
        body.dark-mode-active .more-menu-dropdown .menu-item:hover { background: rgba(255,255,255,0.08) !important; }
        .panel-right { flex: 1.1; background: linear-gradient(135deg, #3b82f6, #6366f1); color: #fff; padding: 60px 40px; display: flex; flex-direction: column; position: relative; overflow: hidden; }
        .panel-right h1 { position: relative; z-index: 2; font-weight: 800; font-size: 36px; line-height: 1.2; margin-bottom: 10px; } .panel-right p { position: relative; z-index: 2; font-size: 15px; color: #e0e7ff; }
        .illustration-container { position: absolute; bottom: 0; left: 0; width: 100%; height: 75%; z-index: 1; display: flex; justify-content: center; align-items: flex-end; } .illustration-container img { width: 85%; max-height: 100%; object-fit: contain; object-position: bottom center; filter: drop-shadow(0 15px 15px rgba(0,0,0,0.2)); transition: 0.5s; } .illustration-container img:hover { transform: scale(1.05); }
        .global-theme-toggle { position: absolute; top: 20px; right: 20px; z-index: 10; background: #ffffff; color: #1e293b; border: 1px solid #cbd5e1; border-radius: 20px; padding: 8px 16px; font-size: 13px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .reset-overlay, .dept-modal-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px); z-index: 600; display: flex; justify-content: center; align-items: center; opacity: 0; pointer-events: none; transition: 0.4s ease; } .reset-overlay.active, .dept-modal-overlay.active, .reset-overlay.show, .dept-modal-overlay.show { opacity: 1; pointer-events: auto; }
        /* Bootstrap .modal-content compatibility: keep original block box + single top border on these card types (Bootstrap's shorthand would otherwise add flex layout + a thin border on the other 3 sides) */
        .reset-card.modal-content, .dept-login-card.modal-content, .wizard-card.modal-content { display: block; border-right: 0; border-bottom: 0; border-left: 0; }
        .glass-card.modal-content { display: block; }
        /* Bootstrap's .modal-content sets pointer-events:auto directly, which overrides the
           inherited pointer-events:none from the closed .reset-overlay/.dept-modal-overlay -
           making every modal's card invisibly clickable, sitting on top of whatever page is
           underneath, even while "closed". Force it back off, and only re-enable per-modal
           once that modal is actually open. */
        .reset-card.modal-content, .dept-login-card.modal-content, .wizard-card.modal-content, .glass-card.modal-content { pointer-events: none; }
        .reset-overlay.show .modal-content, .dept-modal-overlay.show .modal-content,
        .reset-overlay.active .modal-content, .dept-modal-overlay.active .modal-content { pointer-events: auto; }
        .modal-dialog.modal-dialog-centered { justify-content: center; }
        .reset-card, .dept-login-card { width: 450px; background: #ffffff; border-radius: 20px; padding: 35px; box-shadow: 0 25px 50px rgba(0,0,0,0.2); text-align: center; border-top: 4px solid #3b82f6; position: relative; transition: transform 0.3s;}
        .close-dept { position: absolute; top: 15px; right: 20px; cursor: pointer; color: #94a3b8; font-size: 20px; font-weight: bold; transition: 0.3s;} .close-dept:hover { color: #ef4444; transform: rotate(90deg); }
        .wizard-slider { position: fixed; top: 0; right: -100vw; width: 100vw; height: 100vh; background: rgba(241, 245, 249, 0.95); backdrop-filter: blur(10px); z-index: 200; display: flex; justify-content: center; align-items: center; transition: right 0.6s cubic-bezier(0.4, 0, 0.2, 1); } .wizard-slider.active { right: 0; }
        .wizard-card { width: 950px; max-width: 95vw; max-height: 90vh; overflow-y: auto; background: #ffffff; border-radius: 20px; padding: 40px; box-shadow: 0 25px 50px rgba(0,0,0,0.1); } .wizard-card::-webkit-scrollbar { width: 8px; } .wizard-card::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; } .top-btn { background: #f8fafc; border: 1px solid #cbd5e1; padding: 8px 15px; border-radius: 8px; color: #475569; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        h2.wizard-title { font-size: 26px; color: #1e293b; text-transform: uppercase; font-weight: 800;} h2.wizard-title span { color: #3b82f6; }
        .form-progress-wrapper { width: 100%; margin-bottom: 30px; display: none; } .form-progress-wrapper.active { display: block; } .form-progress-track { height: 8px; background: #e2e8f0; border-radius: 10px; overflow: hidden; margin-bottom: 10px; } .form-progress-fill { height: 100%; background: linear-gradient(90deg, #3b82f6, #2563eb); width: 0%; transition: 0.4s; } .form-progress-labels { display: flex; justify-content: space-between; font-size: 12px; color: #94a3b8; font-weight: bold; text-transform: uppercase; } .form-progress-labels span.active-label { color: #3b82f6; }
        .view-section { display: none; } .view-section.active-view { display: block; animation: tabFadeIn 0.4s forwards; } @keyframes tabFadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .registrar-login-container { max-width: 400px; margin: 40px auto; padding: 30px; background: #ffffff; border-radius: 15px; border: 1px solid #e2e8f0; text-align: center; } .registrar-login-container h3 { color: #1e293b; margin-bottom: 10px; font-size: 22px; font-weight: 700;} 
        .options-container { display: flex; flex-direction: column; gap: 20px; } .option-card { background: #ffffff; padding: 25px 30px; border-radius: 15px; border-left: 5px solid #3b82f6; cursor: pointer; border: 1px solid #e2e8f0; box-shadow: 0 2px 10px rgba(0,0,0,0.02); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); } .option-card:hover { transform: translateX(10px) translateY(-5px); background: #f8fafc; border-color: #cbd5e1; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; background: #f8fafc; padding: 25px; border-radius: 12px; border-left: 4px solid #3b82f6; } .form-group { display: flex; flex-direction: column; gap: 8px; } .form-group label { font-size: 13px; color: #475569; font-weight: 600; } .span-2 { grid-column: span 2; } .span-3 { grid-column: span 3; } .entry-locked-field { padding: 10px 12px; background: #eef2f7; border: 1px solid #dde3ea; border-radius: 8px; color: #475569; font-weight: 600; font-size: 14px; } 
        .nav-buttons { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; margin-bottom: 10px; border-top: 1px solid #e2e8f0; padding-top: 25px; width: 100%;} .btn-nav { padding: 14px 28px; background: #e2e8f0; color: #475569; border-radius: 10px; font-weight: bold; text-align: center; border:none;} .btn-next { background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; } .btn-submit-final { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }
        
        /* 🔥 PREMIUM SIDEBAR & MAIN PANEL LAYOUT 🔥 */
        .dashboard-overlay { position: fixed; top: 0; left: 100%; width: 100vw; height: 100vh; background-color: #f1f5f9; z-index: 100; transition: left 0.6s cubic-bezier(0.4, 0, 0.2, 1); display: flex; flex-direction: row; overflow: hidden; } 
        .dashboard-overlay.active { left: 0; }
        .premium-sidebar { width: 260px; background: #ffffff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; padding: 25px 15px; height: 100%; overflow-y: auto; flex-shrink: 0; z-index: 10; box-shadow: 2px 0 10px rgba(0,0,0,0.02);}
        .premium-sidebar::-webkit-scrollbar { width: 4px; } .premium-sidebar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        
        .sidebar-logo { display: flex; flex-direction: column; align-items: flex-start; padding: 10px 5px; border-bottom: 1px solid #e2e8f0; margin-bottom: 25px; }
        .sidebar-logo-top { display: flex; align-items: center; gap: 8px; }
        .sidebar-logo-icon { font-size: 24px; }
        .sidebar-logo-text { font-size: 13px; font-weight: 800; color: #10b981; line-height: 1.2; text-transform: uppercase; }
        .sidebar-logo-sub { font-size: 10px; color: #64748b; font-weight: 700; margin-top: 4px; margin-left: 32px; letter-spacing: 0.5px; }
        
        .sidebar-menu-title { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin: 20px 0 10px 10px; letter-spacing: 1px; }
        .side-btn { width: 100%; text-align: left; padding: 12px 15px; border: none; background: transparent; color: #475569; font-size: 14px; font-weight: 600; border-radius: 10px; cursor: pointer; transition: 0.3s; margin-bottom: 5px; display: flex; align-items: center; gap: 12px;}
        .side-btn:hover { background: #f8fafc; color: #10b981; padding-left: 20px; }
        .side-btn.active { background: rgba(16, 185, 129, 0.1); color: #10b981; border-right: 4px solid #10b981; }
        .side-btn.text-danger { color: #ef4444; } .side-btn.text-danger:hover { background: #fef2f2; }
        .premium-main-content { flex: 1; display: flex; flex-direction: column; height: 100%; overflow-y: auto; background: #f8fafc; position: relative;}
        .premium-main-content::-webkit-scrollbar { width: 8px; } .premium-main-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        
        .dash-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background: transparent; z-index: 5; position: sticky; top: 0; backdrop-filter: blur(10px); } 
        .dash-header h2 { color: #1e293b; font-size: 24px; text-transform: uppercase; font-weight: 800; margin: 0; } 
        .header-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap;}
        .btn-dash { padding: 10px 18px; border-radius: 8px; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 8px; border: none; position: relative; z-index: 100; cursor: pointer;} .btn-dash.light { background: #ffffff; color: #1e293b; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.02);} .btn-dash.primary { background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; } .btn-dash.success { background: linear-gradient(135deg, #10b981, #059669); color: #fff; } .btn-dash.warning { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; } .btn-dash.danger { background: #ef4444; color: white; } .badge { background: #ef4444; color: white; border-radius: 50%; padding: 2px 7px; font-size: 11px; font-weight: bold; margin-left: auto; }
        
        /* Removed: a stray `.dropdown-menu { position:relative; display:inline-block; margin-left:5px; }`
           rule lived here - unrelated to Bootstrap, but it happened to share Bootstrap's own
           .dropdown-menu class name. Equal specificity to .more-menu-dropdown's display:none/
           position:fixed (line 80 above), and declared later in this stylesheet, so it won the
           cascade: the More Options menu was ALWAYS display:inline-block + position:relative -
           sitting in normal document flow right after the button - regardless of whether Bootstrap's
           `.show` class was present. That's the actual root cause of it "showing before being
           clicked" and landing in a different spot each time: it was never hidden or floating to
           begin with, so what looked like a positioning bug was really this visibility bug. The
           strategy fix from before is still correct and stays in place for when the menu genuinely
           does open via Bootstrap. */
        .dropdown-content { display: none; position: absolute; right: 0; top: calc(100% + 5px); background-color: #ffffff; min-width: 230px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 12px; border: 1px solid #e2e8f0; z-index: 1000; overflow: hidden; animation: fadeIn 0.2s ease; }
        .dropdown-content.show { display: flex; flex-direction: column; }
        .dropdown-content button { background: transparent !important; color: #475569 !important; border: none !important; padding: 12px 20px; text-align: left; font-size: 13px; font-weight: 600; cursor: pointer; border-bottom: 1px solid #f1f5f9 !important; transition: 0.2s; border-radius: 0; box-shadow: none !important; justify-content: flex-start; display:flex; align-items:center; gap:10px;}
        .dropdown-content button:hover { background-color: #f8fafc !important; color: #3b82f6 !important; transform: none !important;}
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        
        .dash-content { padding: 10px 40px 40px 40px; flex: 1; display: flex; flex-direction: column; gap: 25px; } 
        .glass-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding:25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);}
        .glass-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); }
        .smart-filter-container { border-left: 5px solid #10b981; display: flex; flex-direction: column; gap: 20px; } .filter-controls-row { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; } .filter-group { display: flex; flex-direction: column; gap: 6px; flex: 1; min-width: 150px; } .filter-group label { font-size: 12px; color: #059669; font-weight: 700; }
        .btn-add-filter { padding: 12px 25px; background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; border-radius: 8px; font-weight: bold; position: relative; z-index: 50; cursor: pointer;} .btn-reset-filters { padding: 12px 25px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: bold; position: relative; z-index: 50; cursor: pointer;}
        .active-filters-wrapper { display: flex; flex-wrap: wrap; gap: 10px; width: 100%; min-height: 10px; } .filter-tag { background: #ecfdf5; border: 1px solid #34d399; color: #065f46; padding: 6px 14px; border-radius: 20px; font-size: 13px; display: inline-flex; align-items: center; gap: 10px; font-weight: 600;} .filter-tag span.close { cursor: pointer; color: #ef4444; font-weight: bold; font-size: 14px; }
        
        .table-wrapper { flex: 1; overflow-x: auto; padding: 1px; } 
        .admin-table { width: 100%; border-collapse: collapse; min-width: 1000px; } 
        .admin-table th, .admin-table td { padding: 16px 20px; text-align: left; border-bottom: 1px solid #e2e8f0; border-top: none; border-left: none; border-right: none;} 
        .admin-table th { background: #d1fae5; color: #065f46; text-transform: uppercase; font-size: 13px; position: sticky; top: 0; font-weight: 700; border-bottom: 2px solid #a7f3d0; } 
        .admin-table td { color: #334155; font-size: 14px; font-weight: 500;} 
        
        /* 🔥 THE FIX: NO MORE TABLE HOVER JUMP 🔥 */
        .admin-table tr { transition: 0.2s; position: relative; z-index: 1; } 
        .admin-table tr:hover { background-color: #f8fafc; z-index: 2; box-shadow: inset 0 0 0 9999px rgba(0,0,0,0.02); } 
        .admin-table img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #34d399; background: #fff;}
        .action-btns { display: flex; gap: 10px; position: relative; z-index: 50; } 
        .btn-view, .btn-edit, .btn-delete { padding: 7px 14px; color: #fff; border: none; border-radius: 6px; font-size: 12px; font-weight: bold; cursor: pointer; position: relative; z-index: 100; transition: 0.2s !important;} 
        .btn-view { background: linear-gradient(135deg, #3b82f6, #2563eb); } .btn-edit { background: linear-gradient(135deg, #f59e0b, #d97706); } .btn-delete { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .action-btns button:hover { transform: scale(1.05) !important; filter: brightness(1.1); box-shadow: 0 4px 10px rgba(0,0,0,0.15) !important; }
        .action-btns button:active { transform: scale(0.95) !important; }
        
        /* 🔥 DRAGGABLE CARDS STYLING 🔥 */
        .draggable-item { cursor: grab; } .draggable-item:active { cursor: grabbing; }
        .sortable-ghost { opacity: 0.5; background: linear-gradient(120deg, rgba(167,139,250,0.18), rgba(244,114,182,0.18)); border: 2px dashed #a78bfa; border-radius: 16px; }
        @keyframes liquidGradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .draggable-item.sortable-drag { background: linear-gradient(120deg, #667eea, #764ba2, #06b6d4, #667eea) !important; background-size: 300% 300% !important; animation: liquidGradientShift 1.8s ease infinite !important; box-shadow: 0 20px 45px rgba(102, 126, 234, 0.45) !important; transform: scale(1.04) rotate(-1deg); border: none !important; }
        .draggable-item.sortable-drag * { color: #fff !important; }
        .draggable-item.sortable-drag .num, .draggable-item.sortable-drag h3, .draggable-item.sortable-drag h4 { color: #fff !important; opacity: 0.98; }
        .drag-handle-icon { position: absolute; top: 15px; right: 15px; cursor: grab; color: #94a3b8; font-size: 16px; z-index: 10; padding: 5px; transition: 0.2s; border-radius: 4px;} 
        .drag-handle-icon:hover { background: rgba(0,0,0,0.05); color: #1e293b; }
        
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; } 
        .stat-card { text-align: left; display: flex; flex-direction: column; justify-content: space-between; align-items: flex-start; padding: 25px; position: relative;} 
        .stat-card.primary-stat { background: linear-gradient(135deg, #059669, #10b981); color: white; border: none;}
        .stat-card.primary-stat h4 { color: #a7f3d0; } .stat-card.primary-stat .num { color: #ffffff; } .stat-card.primary-stat .trend { color: #d1fae5; }
        .stat-card h4 { font-size: 13px; color: #64748b; font-weight: 700; margin-bottom: 10px;} 
        .stat-card .num { font-size: 38px; font-weight: 800; color: #1e293b; line-height: 1;}
        .stat-card .trend { font-size: 11px; color: #10b981; font-weight: 600; margin-top: 10px; display: flex; align-items: center; gap: 5px;}
        .stat-icon { position: absolute; top: 25px; right: 25px; width: 40px; height: 40px; background: rgba(0,0,0,0.05); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 18px;}
        .stat-card.primary-stat .stat-icon { background: rgba(255,255,255,0.2); }
        .editable-target { background: transparent; border: none; border-bottom: 2px dashed rgba(255,255,255,0.5); color: #ffffff; font-size: 38px; font-weight: 800; width: 100px; outline: none; padding:0;} 
        
        /* 🔥 GENDER CARD LIGHT STYLE (UPDATED) 🔥 */
        .gender-stat-card { background: #ffffff; border-radius: 16px; padding: 25px 30px; margin-bottom: 0px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; border: 1px solid #e2e8f0; border-left: 5px solid #8b5cf6; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); flex-wrap: wrap; gap: 15px; position: relative;}
        .gender-stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-left-color: #ec4899;}
        .gender-stat-card h3 { color: #1e293b; font-size: 18px; font-weight: 800; margin-bottom: 5px; transition: 0.3s;}
        .gender-stat-card p { color: #64748b; font-size: 13px; font-weight: 600; margin: 0; }
        .gender-counts { display: flex; gap: 15px; margin-right: 25px;}
        .g-box { padding: 10px 20px; border-radius: 12px; font-weight: 700; font-size: 16px; display: flex; align-items: center; gap: 8px; transition: 0.3s;} .g-box:hover { transform: scale(1.05); }
        .male-box { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2); }
        .female-box { background: rgba(236, 72, 153, 0.1); color: #ec4899; border: 1px solid rgba(236, 72, 153, 0.2); }
        .g-icon { font-size: 20px; }
        .dept-card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 10px; }
        .dept-card-box { background: #ffffff; border-radius: 16px; padding: 25px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.02); cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-top: 5px solid #3b82f6; position: relative; overflow: hidden;}
        .dept-card-box:hover { transform: translateY(-5px) scale(1.02); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-top-color: #10b981; }
        .dept-card-box h3 { font-size: 20px; color: #1e293b; margin-bottom: 8px; font-weight: 800; z-index: 2; position: relative;}
        .dept-card-box p { font-size: 14px; color: #64748b; font-weight: 600; z-index: 2; position: relative;}
        .dept-card-icon { position: absolute; right: -15px; bottom: -15px; font-size: 90px; opacity: 0.05; z-index: 1; transform: rotate(-15deg); transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);}
        .dept-card-box:hover .dept-card-icon { transform: rotate(0deg) scale(1.2); opacity: 0.1; }
        .progress-container { display: flex; flex-direction: column; gap: 10px; width: 100%; position:relative;} .progress-title { font-size: 13px; font-weight: 700; color: #475569;} .progress-bar-bg { width: 100%; height: 8px; background: #e2e8f0; border-radius: 10px; overflow: hidden;} .progress-bar-fill { height: 100%; background: linear-gradient(90deg, #10b981, #34d399); width: 0%; transition: 1s; border-radius: 10px;} .progress-text { font-size: 12px; font-weight: bold; color: #10b981; text-align: right; align-self: flex-end;}
        .chart-controls { display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; align-items: center; background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; } .chart-controls button { padding: 10px 25px; background: linear-gradient(135deg, #f59e0b, #d97706); border: none; color: #fff; font-weight: bold; border-radius: 8px; } .canvas-wrapper { width: 100%; height: 350px; position: relative; }
        .log-item { display: flex; justify-content: space-between; padding: 12px; background: rgba(0,0,0,0.03); border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #34d399; align-items: center; transition: 0.3s; animation: logItemIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) both;} .log-item:hover { transform: translateX(5px) scale(1.01); background: rgba(0,0,0,0.05); box-shadow: 0 6px 14px rgba(0,0,0,0.08); } .log-text { color: #334155; font-size: 14px; font-weight: 500; } .log-time { color: #94a3b8; font-size: 11px; font-weight: bold; }
        @keyframes logItemIn { from { opacity: 0; margin-left: -14px; } to { opacity: 1; margin-left: 0; } }
        .live-dot { display: inline-block; animation: liveDotPulse 1.6s ease-in-out infinite; }
        @keyframes liveDotPulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.45; transform: scale(0.85); } }

        /* Breakdown modal - glass cards with entrance & hover motion */
        .bd-card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px; text-align: left; max-height: 360px; overflow-y: auto; padding: 6px 4px; }
        .bd-glass-card { position: relative; cursor: pointer; border-radius: 14px; padding: 12px 12px 10px; background: rgba(255,255,255,0.55); backdrop-filter: blur(10px) saturate(160%); -webkit-backdrop-filter: blur(10px) saturate(160%); border: 1px solid rgba(255,255,255,0.6); box-shadow: 0 4px 16px rgba(15,23,42,0.06), inset 0 1px 0 rgba(255,255,255,0.6); transition: transform 0.3s cubic-bezier(0.4,0,0.2,1), box-shadow 0.3s cubic-bezier(0.4,0,0.2,1), border-color 0.3s ease; opacity: 0; animation: bdCardIn 0.45s cubic-bezier(0.4,0,0.2,1) forwards; }
        .bd-glass-card:hover { transform: translateY(-4px) scale(1.03); box-shadow: 0 10px 24px rgba(59,130,246,0.18), inset 0 1px 0 rgba(255,255,255,0.7); border-color: rgba(59,130,246,0.5); }
        .bd-glass-card:active { transform: translateY(-1px) scale(0.99); }
        .bd-glass-card .bd-count { font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1; }
        .bd-glass-card .bd-label { font-size: 12px; font-weight: 600; color: #475569; margin-top: 6px; line-height: 1.3; word-break: break-word; padding-right: 14px; }
        .bd-glass-card .bd-arrow { position: absolute; top: 12px; right: 10px; color: #93c5fd; font-size: 13px; transition: transform 0.3s ease, color 0.3s ease; }
        .bd-glass-card:hover .bd-arrow { transform: translateX(3px); color: #3b82f6; }
        @keyframes bdCardIn { from { opacity: 0; transform: translateY(10px) scale(0.96); } to { opacity: 1; transform: translateY(0) scale(1); } }
        .bd-breakdown-popup { background: linear-gradient(135deg, #eff6ff 0%, #faf5ff 50%, #fff7ed 100%) !important; }
        
        /* Report Builder CSS & DYNAMIC FILTERS */
        .pbi-field-tag { background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; cursor: grab; display: flex; align-items: center; gap: 5px; transition: 0.2s;} .pbi-field-tag:hover { background: #f1f5f9; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0,0,0,0.05);}
        .pbi-zone { border: 2px solid transparent; transition: 0.3s; } .pbi-zone.sortable-drag { border-color: #8b5cf6; background: rgba(139, 92, 246, 0.05); } .pbi-matrix-table { width: 100%; border-collapse: collapse; text-align: center; } .pbi-matrix-table th { background: #ede9fe; color: #5b21b6; padding: 12px; font-weight: 800; border: 1px solid #ddd6fe; text-transform: uppercase; font-size: 12px; } .pbi-matrix-table td { padding: 12px; border: 1px solid #e2e8f0; color: #334155; font-size: 14px; font-weight: 500; } .pbi-matrix-table td.pbi-row-head { background: #f8fafc; font-weight: 700; text-align: left; color: #0f172a; } .pbi-matrix-table td.pbi-total { background: #f1f5f9; font-weight: 800; color: #0f172a; }
        .pbi-filter-controls { margin-top: 5px; display: flex; gap: 5px; align-items: center; background: rgba(0,0,0,0.05); padding: 5px; border-radius: 5px; width: 100%; flex-wrap:wrap;}
        .pbi-filter-input, .pbi-filter-select { padding: 4px; font-size: 11px; border: 1px solid #cbd5e1; border-radius: 4px; outline: none; flex:1; min-width:60px;}
        /* 🔥 PERFECT STUDENT PROFILE VIEW ALIGNMENT 🔥 */
        .new-profile-wrapper { display: flex; gap: 30px; align-items: flex-start; flex-direction: row; padding-bottom: 30px; width: 100%; } 
        .new-profile-sidebar { width: 300px; background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 20px; padding-top: 80px; position: relative; flex-shrink: 0; border: 1px solid #e2e8f0; display: flex; flex-direction: column; margin-top: 50px; transition: 0.3s;} 
        .new-profile-sidebar:hover { box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
        .new-profile-photo-container { position: absolute; top: -60px; left: 50%; transform: translateX(-50%); width: 120px; height: 120px; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); background: #fff; overflow: hidden; transition: 0.4s; } 
        .new-profile-photo-container:hover { transform: translateX(-50%) scale(1.1); }
        .new-profile-photo-container img { width: 100%; height: 100%; object-fit: cover; background: #fff;} 
        .new-sidebar-details { text-align: left; width: 100%; padding: 0 10px; } 
        .new-sidebar-item { margin-bottom: 15px; font-size: 14px; color: #1e293b; line-height: 1.4; border-bottom: 1px dashed rgba(0,0,0,0.05); padding-bottom: 8px;} 
        .new-sidebar-item strong { color: #0f172a; font-weight: 800; display: block; margin-bottom: 3px; font-size: 12px; text-transform: uppercase; color: #64748b;} 
        .new-profile-main { flex: 1; min-width: 0; background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; transition: 0.3s; margin-top: 10px;} 
        .new-tabs-header { display: flex; background: #fff; border-bottom: 1px solid #e2e8f0; padding: 0 20px; overflow-x: auto; white-space: nowrap; } 
        .new-tab-btn { padding: 15px 25px; border: none; background: transparent; font-size: 14px; font-weight: 700; color: #64748b; border-bottom: 3px solid transparent; transition: 0.3s; outline: none; } 
        .new-tab-btn:hover { color: #3b82f6; background: rgba(59, 130, 246, 0.02); }
        .new-tab-btn.active { color: #3b82f6; border-bottom-color: #3b82f6; } 
        .new-tab-content { padding: 30px; display: none; } .new-tab-content.active { display: block; animation: tabFadeIn 0.4s forwards; } 
        .new-data-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px 20px; } 
        .new-data-group { display: flex; flex-direction: column; gap: 5px; transition: 0.2s;} .new-data-group:hover { transform: translateX(3px); }
        .new-data-label { font-size: 12px; color: #64748b; font-weight: 600; display: flex; align-items: center; gap: 3px; } .new-data-label.required::after { content: '*'; color: #ef4444; } 
        .new-data-value { font-size: 14px; color: #0f172a; font-weight: 700; word-break: break-word; text-transform: uppercase; } 
        .quick-nav-list { margin-top: 20px; border-top: 2px dashed rgba(0,0,0,0.1); padding-top: 15px; flex-grow: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; max-height: 250px;} .quick-nav-list::-webkit-scrollbar { width: 5px; } .quick-nav-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 5px; } .quick-nav-item { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 12px; transition: 0.3s; background: rgba(0,0,0,0.02); border: 1px solid transparent; cursor:pointer;} .quick-nav-item:hover { background: rgba(16, 185, 129, 0.05); transform: translateX(5px); } .quick-nav-item.active { background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981; border-color: rgba(16, 185, 129, 0.2); } .quick-nav-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; background: #fff;} .quick-nav-info h5 { font-size: 14px; color: #1e293b; margin:0 0 2px 0; font-weight: 700;} .quick-nav-info p { font-size: 12px; color: #64748b; margin:0; font-weight: 600;}
        /* 🔥 MASSIVE DARK MODE UI FIXES & PROFILE OVERLAY FIX 🔥 */
        html.dark-mode-active, body.dark-mode-active { background-color: #020617 !important; color: #f8fafc !important; } 
        body.dark-mode-active input:-webkit-autofill, body.dark-mode-active input:-webkit-autofill:hover, body.dark-mode-active input:-webkit-autofill:focus, body.dark-mode-active input:-webkit-autofill:active { -webkit-box-shadow: 0 0 0 30px #1e293b inset !important; -webkit-text-fill-color: #f8fafc !important; transition: background-color 5000s ease-in-out 0s; }
        body.dark-mode-active input:not([type="file"]):not([type="checkbox"]):not([type="radio"]):not(.btn-login), body.dark-mode-active select, body.dark-mode-active textarea, body.dark-mode-active .custom-input { background-color: #1e293b !important; color: #f8fafc !important; border-color: #475569 !important; }
        body.dark-mode-active .input-group input { color: #f8fafc !important; } body.dark-mode-active .login-card .custom-input { background-color: transparent !important; color: #f8fafc !important; border-bottom-color: #475569 !important; }
        body.dark-mode-active .glass-card, body.dark-mode-active .login-card, body.dark-mode-active .wizard-card, body.dark-mode-active .reset-card, body.dark-mode-active .new-profile-sidebar { background-color: #1e293b !important; border-color: #334155 !important; } 
        body.dark-mode-active .dashboard-overlay, body.dark-mode-active .form-grid, body.dark-mode-active .premium-main-content { background-color: #0f172a !important; }
        body.dark-mode-active .premium-sidebar { background-color: #1e293b !important; border-color: #334155 !important; }
        
        /* 🔥 PROFILE OVERLAY SPECIFIC DARK MODE FIX 🔥 */
        body.dark-mode-active #adminViewStudentOverlay .dash-header, 
        body.dark-mode-active #adminViewStudentOverlay .dash-content,
        body.dark-mode-active #studentDashboardOverlay .dash-header, 
        body.dark-mode-active #studentDashboardOverlay .dash-content { background-color: #0f172a !important; border-bottom-color: #334155 !important; }
        body.dark-mode-active .new-profile-photo-container { border-color: #1e293b !important; background-color: #1e293b !important; }
        
        body.dark-mode-active .side-btn { color: #cbd5e1 !important; }
        body.dark-mode-active .side-btn:hover { background: #0f172a !important; color: #34d399 !important; }
        body.dark-mode-active .side-btn.active { background: rgba(16, 185, 129, 0.1) !important; color: #34d399 !important; border-color: #34d399 !important;}
        body.dark-mode-active .sidebar-menu-title { color: #64748b !important; }
        body.dark-mode-active .dash-header h2 { color: #f8fafc !important; }
        body.dark-mode-active .bottom-buttons .btn-action { background: rgba(255,255,255,0.05) !important; color: #cbd5e1 !important; border: 1px solid rgba(255,255,255,0.1) !important; } body.dark-mode-active .bottom-buttons .btn-action:hover { background: rgba(255,255,255,0.1) !important; color: #fff !important; } body.dark-mode-active .bottom-buttons .btn-dept { background: linear-gradient(135deg, #4f46e5, #4338ca) !important; border: none !important; color: #fff !important; }
        body.dark-mode-active .swal2-popup { background-color: #1e293b !important; color: #f8fafc !important; border: 1px solid #334155; } body.dark-mode-active .swal2-title, body.dark-mode-active .swal2-html-container, body.dark-mode-active .swal2-content { color: #f8fafc !important; } body.dark-mode-active .swal2-input, body.dark-mode-active .swal2-textarea { background: #0f172a !important; color: #f8fafc !important; border: 1px solid #334155 !important; }
        body.dark-mode-active .new-profile-main, body.dark-mode-active .new-tab-content, body.dark-mode-active .new-data-grid { background-color: #0f172a !important; border-color: #334155 !important; } body.dark-mode-active .new-tabs-header { background-color: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode-active * { color: inherit; } 
        body.dark-mode-active .global-theme-toggle { background-color: #1e293b !important; color: #f8fafc !important; border-color: #334155 !important; }
        body.dark-mode-active .btn-reset-filters, body.dark-mode-active #toggleTableBtn, body.dark-mode-active #toggleAnalyticsBtn { background-color: rgba(255,255,255,0.1) !important; color: #f8fafc !important; border-color: #475569 !important; }
        body.dark-mode-active .chart-controls, body.dark-mode-active .pbi-zone, body.dark-mode-active .pbi-matrix-table td.pbi-total { background-color: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode-active .progress-bar-bg { background-color: #334155 !important; }
        body.dark-mode-active .pbi-field-tag { background: #1e293b !important; border-color: #334155 !important; color: #f8fafc !important; }
        body.dark-mode-active .pbi-filter-controls { background: rgba(0,0,0,0.3) !important; border-color:#334155 !important; }
        body.dark-mode-active .pbi-filter-input, body.dark-mode-active .pbi-filter-select { background: #0f172a !important; color:#f8fafc !important; border-color:#475569 !important; }
        body.dark-mode-active .pbi-matrix-table th { background: #312e81 !important; color: #c7d2fe !important; border-color: #4338ca !important; }
        body.dark-mode-active .pbi-matrix-table td { border-color: #334155 !important; color: #cbd5e1 !important; }
        body.dark-mode-active .pbi-matrix-table td.pbi-row-head { background: #0f172a !important; color: #f8fafc !important; }
        body.dark-mode-active .new-tab-btn { color: #94a3b8 !important; } body.dark-mode-active .new-tab-btn.active { color: #60a5fa !important; border-bottom-color: #60a5fa !important; }
        body.dark-mode-active .new-data-label { color: #94a3b8 !important; } body.dark-mode-active .new-data-value { color: #f8fafc !important; }
        body.dark-mode-active .admin-table th { background: #1e293b !important; color: #34d399 !important; border-color: #334155 !important;}
        body.dark-mode-active .admin-table td { color: #cbd5e1 !important; border-color: #334155 !important; }
        body.dark-mode-active .subtitle, body.dark-mode-active .log-text, body.dark-mode-active .log-time { color: #cbd5e1 !important; }
        body.dark-mode-active .log-item { background: rgba(255,255,255,0.05) !important; border-color: #334155 !important; }
        body.dark-mode-active .stat-card h4 { color: #94a3b8 !important; }
        body.dark-mode-active .stat-card .num { color: #f8fafc !important; }
        body.dark-mode-active .stat-card.primary-stat h4 { color: #a7f3d0 !important; }
        body.dark-mode-active .stat-card.primary-stat .num { color: #ffffff !important; }
        body.dark-mode-active .editable-target { color: #f8fafc !important; }
        body.dark-mode-active .dept-card-box { background: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode-active .dept-card-box h3 { color: #f8fafc !important; }
        body.dark-mode-active .dept-card-box p { color: #94a3b8 !important; }
        body.dark-mode-active .gender-stat-card { background: #1e293b; border-color: #334155; }
        body.dark-mode-active .gender-stat-card h3 { color: #f8fafc; }
        
        body.dark-mode-active .dropdown-content { background-color: #1e293b; border-color: #334155; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        body.dark-mode-active .dropdown-content button { color: #cbd5e1 !important; border-bottom-color: #334155 !important; }
        body.dark-mode-active .dropdown-content button:hover { background-color: #0f172a !important; color: #60a5fa !important; }
        
        body.dark-mode-active .top-btn, 
        body.dark-mode-active .btn-nav:not(.btn-next):not(.btn-submit-final),
        body.dark-mode-active .btn-dash.light { 
            background-color: #1e293b !important; border-color: #334155 !important; color: #f8fafc !important; 
        }
        body.dark-mode-active .registrar-login-container { background-color: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode-active .registrar-login-container h3 { color: #f8fafc !important; }
        body.dark-mode-active .option-card { background-color: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode-active .option-card:hover { background-color: #0f172a !important; }
        body.dark-mode-active .option-card h3 { color: #f8fafc !important; }
        body.dark-mode-active .option-card p { color: #cbd5e1 !important; }
        body.dark-mode-active h2.wizard-title { color: #f8fafc !important; }
        body.dark-mode-active h2.wizard-title span { color: #60a5fa !important; }
        body.dark-mode-active .form-group label { color: #cbd5e1 !important; }
        body.dark-mode-active .lang-box { background: rgba(255,255,255,0.05) !important; border-color: #334155 !important; }
        body.dark-mode-active .wizard-slider { background: rgba(2, 6, 23, 0.95) !important; }
        body.dark-mode-active .panel-header { border-bottom-color: #334155 !important; }
        body.dark-mode-active .form-progress-labels span { color: #64748b !important; }
        body.dark-mode-active .form-progress-labels span.active-label { color: #60a5fa !important; }
        body.dark-mode-active .form-progress-track { background: #334155 !important; }
        body.dark-mode-active h4[style*="color:#059669"] { color: #34d399 !important; border-bottom-color: #334155 !important;} 
        body.dark-mode-active .form-group[style*="background: #e0e7ff"] { background: rgba(79, 70, 229, 0.1) !important; border-left-color: #6366f1 !important; }
        body.dark-mode-active .form-group[style*="background: #e0e7ff"] label { color: #818cf8 !important; }
        body.dark-mode-active .new-sidebar-item { border-bottom-color: rgba(255,255,255,0.05) !important;}
        
        .dept-stat-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; transition: 0.3s; }
        .dept-stat-header { padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: #ffffff; border-bottom: 1px solid transparent; transition: 0.3s;}
        .dept-stat-header:hover { background: #f1f5f9; padding-left: 25px; }
        .dept-stat-title { font-weight: 700; color: #1e293b; font-size: 16px; }
        .dept-stat-total { background: #e0e7ff; color: #4f46e5; padding: 4px 10px; border-radius: 20px; font-size: 13px; font-weight: 800; }
        .dept-stat-body { display: none; padding: 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; }
        .dept-stat-body.active { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; animation: tabFadeIn 0.3s forwards;}
        
        body.dark-mode-active .dept-stat-card { background: #0f172a; border-color: #334155; }
        body.dark-mode-active .dept-stat-header { background: #1e293b; }
        body.dark-mode-active .dept-stat-header:hover { background: #0f172a; }
        body.dark-mode-active .dept-stat-title { color: #f8fafc; }
        body.dark-mode-active .dept-stat-total { background: rgba(79, 70, 229, 0.2); color: #818cf8; }
        body.dark-mode-active .dept-stat-body { background: #0f172a; border-color: #334155; }
        .req-item-card { background: #f8fafc; padding: 15px; border-radius: 10px; border-left: 4px solid #f59e0b; text-align: left; margin-bottom: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s;} .req-item-card:hover{transform: translateY(-3px); box-shadow: 0 8px 15px rgba(0,0,0,0.08);} .req-header { display: flex; justify-content: space-between; margin-bottom: 8px; } .req-reg { color: #059669; font-size: 14px; font-weight: 800;} .req-id { color: #64748b; font-size: 12px; font-weight: 600; } .req-msg { color: #1e293b !important; font-size: 14px; margin-bottom: 12px; line-height: 1.6; font-weight: 500;}
        /* CSS for HTML2PDF is no longer needed here as it's built dynamically via JS, but kept for legacy fallback */
        .pdf-export-mode { display: block !important; padding: 30px !important; margin: 0 auto !important; background: #ffffff !important; box-sizing: border-box !important; } .pdf-export-mode .new-profile-wrapper { display: block !important; margin-top: 0 !important; padding: 0 !important;} .pdf-export-mode .new-profile-sidebar { width: 100% !important; max-height: none !important; height: auto !important; background: transparent !important; box-shadow: none !important; border: none !important; border-bottom: 3px solid #3b82f6 !important; border-radius: 0 !important; display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: flex-start !important; padding: 0 0 20px 0 !important; margin-bottom: 20px !important; margin-top:0 !important;} .pdf-export-mode .new-profile-photo-container { position: static !important; transform: none !important; margin: 0 30px 0 0 !important; border: 3px solid #3b82f6 !important; box-shadow: none !important; width: 120px !important; height: 120px !important; flex-shrink: 0 !important; } .pdf-export-mode .new-sidebar-details { margin-top: 0 !important; display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 15px 30px !important; text-align: left !important; width: 100% !important; } .pdf-export-mode .new-profile-main { width: 100% !important; box-shadow: none !important; border: none !important; background: transparent !important; border-radius: 0 !important; display: block !important; margin-top:0 !important;} .pdf-export-mode .new-tabs-header, .pdf-export-mode .quick-nav-list, .pdf-export-mode .status-badge, .pdf-export-mode .global-theme-toggle { display: none !important; } .pdf-export-mode .new-tab-content { display: block !important; opacity: 1 !important; transform: none !important; animation: none !important; margin-bottom: 20px !important; padding: 0 0 20px 0 !important; page-break-inside: avoid !important; border-bottom: 1px dashed #e2e8f0 !important; } .pdf-export-mode .new-data-grid { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 15px 20px !important; width: 100% !important;} .pdf-export-mode * { color: #1e293b !important; }
        @media print { body * { visibility: hidden; } .swal2-container * { visibility: visible; } .swal2-actions { display: none !important; } .swal2-popup { position: absolute; left: 0; top: 0; box-shadow: none !important; background: #fff !important; } }
        
        #adminDashboardOverlay { z-index: 100; } 
        #adminViewStudentOverlay { z-index: 9999 !important; } 
        #studentDashboardOverlay { z-index: 100; } 
        #addStudentPanel { z-index: 200; } 
        /* deptLoginModal/addDeptModal/resetPasswordModal/adminRequestsModal/deptStatsModal/
           staffLoginModal/staffAccountModal are Bootstrap modals (class="... modal fade").
           Bootstrap inserts its own .modal-backdrop as a <body> sibling at z-index 1050.
           These 7 previously had no z-index override (falling back to .reset-overlay/
           .dept-modal-overlay's z-index:600) or a leftover pre-Bootstrap value (350/600) -
           both below 1050, so the dialog rendered behind its own backdrop: visible-but-
           darkened and unclickable, since the backdrop (not the dialog) would catch the
           click. Raised to Bootstrap's own --bs-modal-zindex (1055). transferModal/
           chartModalOverlay were already above 1050 and are unchanged. */
        #deptLoginModal { z-index: 1055 !important; }
        #addDeptModal { z-index: 1055 !important; }
        #resetPasswordModal { z-index: 1055 !important; }
        #adminRequestsModal { z-index: 1055 !important; } 
        #deptStatsModal { z-index: 1055 !important; } 
        #staffLoginModal { z-index: 1055 !important; }
        #staffAccountModal { z-index: 1055 !important; }
        #transferModal { z-index: 99999 !important; } 
        #chartModalOverlay { z-index: 9999; }
        /* Bootstrap's dropdown-toggle adds a visual ::after caret and, on the "More
           Options" button, its slightly wider content pushed the sibling "Student
           Portal" button (also flex:1) into wrapping onto 2 lines - flex items don't
           shrink below their own content's min-width by default. Removing the caret
           (never part of this design) and letting both buttons shrink freely restores
           the original 50/50 split. */
        .more-menu-wrap .dropdown-toggle::after { display: none; }
        .bottom-buttons > * { min-width: 0; }
        .swal2-container { z-index: 999999 !important; } 
        .swal2-popup.dept-fullscreen-popup { width: 100vw !important; max-width: 100vw !important; height: 100vh !important; max-height: 100vh !important; margin: 0 !important; border-radius: 0 !important; display: flex !important; flex-direction: column !important; padding: 30px !important; }
        .swal2-popup.dept-fullscreen-popup .swal2-html-container { flex: 1 !important; overflow-y: auto !important; max-height: none !important; margin: 15px 0 !important; }
        .swal2-popup.dept-fullscreen-popup .swal2-actions { flex-shrink: 0 !important; }
        
        /* 🔥 FULL MOBILE RESPONSIVENESS 🔥 */
        @media (max-width: 768px) { 
            body { overflow-y: auto; padding: 10px 0; overflow-x: hidden;} 
            .login-card { width: 95%; height: auto; min-height: 90vh; flex-direction: column-reverse; margin: 10px auto; border-radius: 15px; } 
            
            /* FIXED MOBILE SLIDER FOR LOGIN */
            .panel-left-container { height: auto; min-height: 450px; flex: none; display: flex; flex-direction: row; width: 200%; transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1); } 
            .login-view { width: 50%; position: relative; padding: 30px 20px; height: auto; transform: none !important; } 
            .panel-left-container.show-student-mode { transform: translateX(-50%); } 
            
            .panel-right { display: flex; min-height: 160px; padding: 15px; flex: none; text-align: center; border-left: none; border-bottom: 1px solid rgba(0,0,0,0.05); justify-content: center; align-items: center; flex-direction: column; } 
            .illustration-container { position: relative; bottom: auto; height: 70px; margin-top: 5px;} .illustration-container img { max-height: 65px;} 
            .bottom-buttons { margin-top: auto; gap: 10px; width: 100%; } .btn-action { padding: 10px; font-size: 13px; flex: 1; } 
            .dash-header { flex-direction: column; gap: 15px; padding: 15px; text-align: left; align-items: flex-start;} 
            .header-actions { justify-content: flex-start; width: 100%; overflow-x: auto; padding-bottom: 5px;} 
            .dash-content { padding: 15px; } 
            .wizard-card, .reset-card { width: 95%; max-width: 95%; padding: 20px; } 
            .form-grid { grid-template-columns: 1fr !important; }
            .span-2, .span-3 { grid-column: span 1 !important; }
            
            /* Profile View Adjustments */
            .new-profile-wrapper { flex-direction: column !important; align-items: center !important; margin-top: 40px !important; } 
            .new-profile-sidebar { width: 100% !important; max-width: 400px; margin-bottom: 20px; max-height: none !important; margin-top: 50px !important;} 
            .new-profile-main { width: 100% !important; margin-top: 0 !important;} 
            .new-data-grid { grid-template-columns: 1fr !important; } 
            
            /* Stats Row Adjustments */
            .stats-row { grid-template-columns: 1fr !important; gap: 15px !important; padding-bottom: 10px !important; } 
            #sortable-facilities, #sortable-widgets, #sortable-demographics, #sortable-school-bg { grid-template-columns: 1fr !important; }
            
            /* Sidebar Adjustments */
            .dashboard-overlay { flex-direction: column; overflow-y: auto;} 
            .premium-sidebar { width: 100%; height: auto; border-right: none; border-bottom: 1px solid #e2e8f0; padding: 15px; flex-shrink: 0;} 
            .premium-main-content { overflow-y: visible; }
            .side-btn { display: inline-block; width: auto; margin-right: 5px; padding: 8px 12px; font-size: 12px;} 
        }

        /* ===== Dark mode: the Department / Staff login pop-ups (the card itself used to stay white) ===== */
        body.dark-mode-active .dept-login-card,
        body.dark-mode-active .dept-login-card.modal-content { background-color: #1e293b !important; border-color: #334155 !important; }
        body.dark-mode-active .dept-login-card h2 { color: #f8fafc !important; }
        body.dark-mode-active .dept-login-card p { color: #94a3b8 !important; }
        body.dark-mode-active .dept-login-card .custom-input { background-color: transparent !important; color: #f8fafc !important; border-bottom-color: #475569 !important; }
        body.dark-mode-active .dept-login-card .custom-input::placeholder { color: #94a3b8 !important; }
        body.dark-mode-active .dept-login-card .eye-icon { color: #94a3b8 !important; }

        /* ===== One consistent frame on every screen size ===== */
        .login-card { max-width: 95vw; }
        .reset-card, .dept-login-card { max-width: calc(100vw - 24px); }
        @media (max-width: 768px) {
            /* the dark-mode switch used to sit on top of the welcome heading */
            .global-theme-toggle { top: 8px !important; right: 8px !important; padding: 6px 12px !important; font-size: 12px !important; }
            .login-card { margin-top: 46px; min-height: calc(100vh - 70px); }
            /* Gender card: the Male / Female boxes wrap inside the card instead of running off its edge */
            .gender-stat-card { flex-direction: column; align-items: flex-start !important; gap: 14px; padding: 20px !important; }
            .gender-counts { margin-right: 0 !important; flex-wrap: wrap; width: 100%; }
            .gender-counts .g-box { flex: 1 1 120px; justify-content: center; padding: 8px 14px; }
        }

        /* ===== Directory filter banner ===== */
        #directory-filter-banner { display: none; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 12px; margin-bottom: 12px; font-size: 13px; font-weight: 600; }
        #directory-filter-banner button { background: #fff; border: 1px solid #6ee7b7; color: #047857; border-radius: 8px; padding: 6px 12px; font-weight: 700; cursor: pointer; font-size: 12px; }
        body.dark-mode-active #directory-filter-banner { background: #052e2b; border-color: #065f46; color: #d1fae5; }
        body.dark-mode-active #directory-filter-banner button { background: #0f172a; border-color: #065f46; color: #6ee7b7; }


        /* ===== Side menu = slide-out drawer on every screen size, opened by the ☰ button ===== */
        .premium-sidebar { position: fixed !important; top: 0; left: 0; height: 100vh !important; width: 290px; max-width: 86vw; z-index: 1300; transform: translateX(-105%); transition: transform .3s cubic-bezier(.4,0,.2,1), box-shadow .3s; box-shadow: none; }
        .premium-sidebar.menu-open { transform: translateX(0); box-shadow: 14px 0 44px rgba(15,23,42,.28); }
        #sidebarBackdrop { position: fixed; inset: 0; background: rgba(15,23,42,.45); z-index: 1250; opacity: 0; visibility: hidden; transition: opacity .3s, visibility .3s; }
        #sidebarBackdrop.show { opacity: 1; visibility: visible; }
        .dash-title-wrap { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .menu-toggle { flex-shrink: 0; width: 44px; height: 44px; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; line-height: 1; border-radius: 12px; border: 1px solid #cbd5e1; background: #fff; color: #1e293b; cursor: pointer; box-shadow: 0 2px 8px rgba(15,23,42,.08); transition: transform .15s, box-shadow .15s; }
        .menu-toggle:hover { box-shadow: 0 4px 14px rgba(15,23,42,.14); }
        .menu-toggle:active { transform: scale(.94); }
        body.dark-mode-active .menu-toggle { background: #1e293b; color: #f8fafc; border-color: #334155; }
        @media (max-width: 768px) {
            /* phone: the drawer looks exactly like the desktop one (a vertical list), not a stretched strip */
            .premium-sidebar { width: min(290px, 86vw) !important; height: 100vh !important; display: flex !important; padding: 25px 15px !important; border-right: 1px solid #e2e8f0 !important; border-bottom: none !important; }
            .premium-sidebar .side-btn, .side-btn { display: block; width: 100% !important; margin: 0 0 4px 0 !important; padding: 12px 14px !important; font-size: 14px !important; }
            .dash-title-wrap h2 { font-size: 20px; }
        }

        /* ===== Insights: charts + needs attention ===== */
        .insights-grid { display: grid; grid-template-columns: 1fr 1fr 1.25fr; gap: 25px; margin-bottom: 25px; }
        .insight-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 20px 22px; box-shadow: 0 4px 18px rgba(15,23,42,.05); min-width: 0; }
        .insight-head { display: flex; align-items: center; justify-content: space-between; gap: 8px 10px; flex-wrap: wrap; margin-bottom: 12px; }
        #attn-remind-btn, .insight-head h3 { white-space: nowrap; }
        .insight-head h3 { font-size: 16px; font-weight: 800; margin: 0; color: #1e293b; }
        .chart-wrap { position: relative; height: 230px; }
        .attn-count { display: inline-block; min-width: 24px; padding: 1px 8px; margin-left: 6px; border-radius: 20px; background: #fef3c7; color: #b45309; font-size: 12px; font-weight: 800; text-align: center; }
        #attn-list { max-height: 262px; overflow-y: auto; }
        .attn-row { display: flex; gap: 12px; align-items: center; padding: 9px 8px; border-radius: 12px; cursor: pointer; transition: background .15s; }
        .attn-row:hover { background: #f1f5f9; }
        .attn-avatar { width: 36px; height: 36px; border-radius: 50%; background: #fef3c7; color: #b45309; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .attn-name { font-weight: 700; font-size: 14px; color: #1e293b; }
        .attn-sub { font-size: 12px; color: #64748b; }
        .chip { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 20px; background: #fee2e2; color: #b91c1c; margin: 3px 4px 0 0; }
        .chip.start { background: #e0e7ff; color: #3730a3; }
        .attn-more { text-align: center; padding: 10px; font-size: 13px; font-weight: 700; color: #059669; cursor: pointer; }
        .attn-empty { text-align: center; padding: 40px 10px; color: #64748b; font-weight: 600; }
        body.dark-mode-active .insight-card { background: #1e293b; border-color: #334155; }
        body.dark-mode-active .insight-head h3, body.dark-mode-active .attn-name { color: #f8fafc; }
        body.dark-mode-active .attn-sub { color: #94a3b8; }
        body.dark-mode-active .attn-row:hover { background: #0f172a; }
        body.dark-mode-active .attn-avatar, body.dark-mode-active .attn-count { background: #422006; color: #fbbf24; }
        body.dark-mode-active .chip { background: #450a0a; color: #fca5a5; }
        body.dark-mode-active .chip.start { background: #1e1b4b; color: #a5b4fc; }
        @media (max-width: 1100px) { .insights-grid { grid-template-columns: 1fr 1fr; } .insight-attention { grid-column: 1 / -1; } }
        @media (max-width: 768px) { .insights-grid { grid-template-columns: 1fr; gap: 16px; } .chart-wrap { height: 210px; } }

        /* ===== Student side: unread badge, announcement list, profile banner ===== */
        .ann-badge { display: inline-block; min-width: 20px; padding: 0 6px; margin-left: 6px; border-radius: 20px; background: #ef4444; color: #fff; font-size: 11px; font-weight: 800; line-height: 20px; text-align: center; }
        .ann-list { text-align: left; max-height: 55vh; overflow-y: auto; }
        .ann-item { background: #f8fafc; padding: 12px 14px; margin-bottom: 10px; border-left: 4px solid #cbd5e1; border-radius: 8px; }
        .ann-item.ann-new { border-left-color: #f59e0b; background: #fffbeb; }
        .ann-title { font-weight: 800; color: #1e293b; margin-bottom: 4px; }
        .ann-body { color: #475569; font-size: 14px; margin-bottom: 6px; }
        .ann-item small { color: #94a3b8; }
        .ann-pill { background: #f59e0b; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 7px; border-radius: 20px; vertical-align: middle; }
        .profile-banner { border-radius: 16px; padding: 14px 18px; margin: 20px 25px 0 25px; font-weight: 600; }
        @media (max-width: 768px) { .profile-banner { margin: 14px 14px 0 14px; } }
        .profile-banner.ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .profile-banner.warn { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
        .pb-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 8px; }
        .pb-track { height: 8px; background: #fde68a; border-radius: 8px; overflow: hidden; margin-bottom: 8px; }
        .pb-fill { height: 100%; background: linear-gradient(90deg, #f59e0b, #10b981); border-radius: 8px; transition: width .4s; }
        .pb-miss { font-size: 13px; font-weight: 500; }
        .pb-note { font-size: 12px; font-weight: 500; margin-top: 6px; opacity: .85; }
        body.dark-mode-active .profile-banner.ok { background: #052e2b; color: #d1fae5; border-color: #065f46; }
        body.dark-mode-active .profile-banner.warn { background: #3b2a06; color: #fde68a; border-color: #854d0e; }
        body.dark-mode-active .pb-track { background: #78350f; }
        body.dark-mode-active .ann-item { background: #0f172a; }
        body.dark-mode-active .ann-item.ann-new { background: #3b2a06; }
        body.dark-mode-active .ann-title { color: #f8fafc; }
        body.dark-mode-active .ann-body { color: #cbd5e1; }

        /* ===== Birthdays ===== */
        .birthday-card { margin-bottom: 25px; }
        .bday-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .bday-col-title { font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: .6px; margin-bottom: 8px; }
        .bday-row { display: flex; align-items: center; gap: 12px; padding: 8px 6px; border-radius: 12px; transition: background .15s; }
        .bday-row:hover { background: #f1f5f9; }
        .bday-avatar { width: 36px; height: 36px; border-radius: 50%; background: #fce7f3; color: #be185d; display: flex; align-items: center; justify-content: center; font-weight: 800; flex-shrink: 0; }
        .bday-today .bday-avatar { background: linear-gradient(135deg, #f9a8d4, #fbbf24); font-size: 18px; }
        .bday-when { margin-left: auto; font-size: 12px; font-weight: 800; color: #be185d; white-space: nowrap; }
        .bday-empty { color: #94a3b8; font-style: italic; font-size: 13px; padding: 8px 6px; }
        .bday-note { font-size: 12px; font-weight: 700; color: #059669; }
        body.dark-mode-active .bday-row:hover { background: #0f172a; }
        body.dark-mode-active .bday-avatar { background: #500724; color: #f9a8d4; }
        body.dark-mode-active .bday-when { color: #f9a8d4; }
        @media (max-width: 768px) { .bday-grid { grid-template-columns: 1fr; gap: 14px; } }
        .birthday-banner, .profile-banner { flex-shrink: 0; }
        .birthday-banner { margin: 20px 25px 0 25px; border-radius: 16px; padding: 18px 22px; background: linear-gradient(135deg, #fdf2f8, #fef3c7); border: 1px solid #fbcfe8; color: #9d174d; font-weight: 700; position: relative; overflow: hidden; }
        .birthday-banner h3 { margin: 0 0 4px; font-size: 20px; font-weight: 800; position: relative; }
        .birthday-banner div { position: relative; }
        .confetti { position: absolute; top: -24px; font-size: 18px; animation: bday-fall 3.6s linear infinite; pointer-events: none; }
        @keyframes bday-fall { to { transform: translateY(150px) rotate(360deg); opacity: 0; } }
        body.dark-mode-active .birthday-banner { background: linear-gradient(135deg, #500724, #422006); border-color: #831843; color: #fbcfe8; }
        @media (max-width: 768px) { .birthday-banner { margin: 14px 14px 0 14px; } }

        /* ===== Change history dialog ===== */
        .hist-list { text-align: left; max-height: 60vh; overflow-y: auto; }
        .hist-item { border-left: 4px solid #cbd5e1; padding: 10px 14px; margin-bottom: 10px; background: #f8fafc; border-radius: 8px; }
        .hist-item.h-created { border-left-color: #10b981; } .hist-item.h-updated { border-left-color: #3b82f6; }
        .hist-item.h-deleted { border-left-color: #ef4444; } .hist-item.h-imported { border-left-color: #8b5cf6; } .hist-item.h-transferred { border-left-color: #f59e0b; }
        .hist-head { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-weight: 800; font-size: 14px; color: #1e293b; }
        .hist-time { font-size: 12px; color: #94a3b8; font-weight: 600; }
        .hist-by { font-size: 12px; color: #64748b; margin: 2px 0 6px; }
        .hist-change { font-size: 13px; color: #475569; margin: 2px 0; }
        .hist-old { color: #b91c1c; text-decoration: line-through; } .hist-new { color: #047857; font-weight: 700; }
        body.dark-mode-active .hist-item { background: #0f172a; } body.dark-mode-active .hist-head { color: #f8fafc; } body.dark-mode-active .hist-change { color: #cbd5e1; }

        /* ===== Events ===== */
        .ev-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
        .ev-h2 { margin: 0; font-size: 22px; font-weight: 800; color: #1e293b; }
        .ev-sub { margin: 4px 0 0; color: #64748b; font-size: 13px; font-weight: 600; }
        .ev-tabs { display: flex; gap: 8px; margin-bottom: 18px; }
        .ev-tab { border: 1px solid #cbd5e1; background: #fff; color: #475569; padding: 7px 16px; border-radius: 20px; font-weight: 700; font-size: 13px; cursor: pointer; }
        .ev-tab.active { background: #10b981; border-color: #10b981; color: #fff; }
        .ev-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 22px; }
        .ev-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 18px rgba(15,23,42,.06); display: flex; flex-direction: column; min-width: 0; }
        .ev-card.ev-past { opacity: .72; }
        .ev-poster-wrap { position: relative; height: 180px; background: linear-gradient(135deg, #d1fae5, #e0e7ff); cursor: pointer; overflow: hidden; }
        .ev-poster-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .ev-ph { height: 100%; display: flex; align-items: center; justify-content: center; font-size: 48px; }
        .ev-date { position: absolute; top: 12px; left: 12px; background: #fff; border-radius: 12px; padding: 5px 10px; text-align: center; box-shadow: 0 2px 10px rgba(15,23,42,.18); line-height: 1.1; }
        .ev-date b { display: block; font-size: 20px; font-weight: 800; color: #1e293b; }
        .ev-date span { font-size: 11px; font-weight: 800; color: #10b981; text-transform: uppercase; letter-spacing: .5px; }
        .ev-body { padding: 14px 16px 16px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .ev-title { font-weight: 800; font-size: 16px; color: #1e293b; word-break: break-word; }
        .ev-meta { font-size: 13px; color: #64748b; font-weight: 600; }
        .ev-desc { font-size: 13px; color: #475569; }
        .ev-badge { align-self: flex-start; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px; background: #d1fae5; color: #047857; }
        .ev-badge.dept { background: #e0e7ff; color: #3730a3; }
        .ev-actions { display: flex; gap: 8px; margin-top: auto; padding-top: 8px; }
        .ev-actions button { flex: 1; border: 1px solid #cbd5e1; background: #fff; border-radius: 10px; padding: 7px; font-weight: 700; font-size: 12px; cursor: pointer; color: #334155; }
        .ev-actions button.danger { color: #b91c1c; border-color: #fecaca; }
        .ev-strip { display: flex; gap: 16px; overflow-x: auto; padding-bottom: 6px; }
        .ev-strip .ev-card { min-width: 240px; max-width: 240px; flex-shrink: 0; }
        .ev-strip .ev-poster-wrap { height: 130px; }
        .ev-empty { color: #94a3b8; font-style: italic; font-size: 13px; padding: 10px 4px; }
        .ev-form label { display: block; text-align: left; font-size: 12px; font-weight: 800; color: #64748b; margin: 12px 0 4px; text-transform: uppercase; letter-spacing: .4px; }
        .ev-form input[type=text], .ev-form input[type=date], .ev-form input[type=time], .ev-form textarea { width: 100%; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font-size: 14px; font-family: inherit; background: #fff; color: #1e293b; }
        .ev-form .ev-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .ev-audience { text-align: left; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 10px; padding: 8px 12px; font-size: 13px; font-weight: 600; margin: 0 0 4px; }
        .ev-poster-msg { text-align: left; font-size: 12px; font-weight: 700; margin-top: 6px; }
        .ev-poster-preview { margin-top: 8px; text-align: left; } .ev-poster-preview img { max-width: 100%; max-height: 160px; border-radius: 10px; border: 1px solid #e2e8f0; }
        body.dark-mode-active .ev-card { background: #1e293b; border-color: #334155; }
        body.dark-mode-active .ev-h2, body.dark-mode-active .ev-title { color: #f8fafc; }
        body.dark-mode-active .ev-desc { color: #cbd5e1; } body.dark-mode-active .ev-meta, body.dark-mode-active .ev-sub { color: #94a3b8; }
        body.dark-mode-active .ev-tab { background: #1e293b; border-color: #334155; color: #cbd5e1; } body.dark-mode-active .ev-tab.active { background: #10b981; color: #fff; }
        body.dark-mode-active .ev-date { background: #0f172a; } body.dark-mode-active .ev-date b { color: #f8fafc; }
        body.dark-mode-active .ev-poster-wrap { background: linear-gradient(135deg, #064e3b, #1e1b4b); }
        body.dark-mode-active .ev-badge { background: #064e3b; color: #6ee7b7; } body.dark-mode-active .ev-badge.dept { background: #1e1b4b; color: #a5b4fc; }
        body.dark-mode-active .ev-actions button { background: #0f172a; border-color: #334155; color: #e2e8f0; }
        @media (max-width: 768px) { .ev-grid { grid-template-columns: 1fr; gap: 16px; } .ev-strip .ev-card { min-width: 220px; max-width: 220px; } }
        @media (min-width: 769px) { #studentDashboardOverlay .dash-header h2 { white-space: nowrap; } }

        /* =====================================================================
           POLISH LAYER - typography, colour and motion. Purely visual; remove this block to go back.
           ===================================================================== */
        :root { --font-display: 'Outfit', 'Poppins', sans-serif; --ease-spring: cubic-bezier(.34, 1.56, .64, 1); --ease-out: cubic-bezier(.22, 1, .36, 1); }
        html { scroll-behavior: smooth; }

        /* --- typography: a display face for titles and numbers, Poppins stays for reading text --- */
        .stat-card .num, .dash-header h2, .login-view h1, .panel-right h1, .insight-head h3, .ev-h2, .ev-title, .dept-card-box h3, h2.wizard-title,
        .swal2-title, .attn-name, .ann-title, .hist-head, .dept-login-card h2, .reset-card h2, .registrar-login-container h3, .birthday-banner h3, .pb-top > span { font-family: var(--font-display); }
        .stat-card .num { font-variant-numeric: tabular-nums; letter-spacing: -.5px; font-weight: 700; }
        .stat-card h4 { text-transform: uppercase; letter-spacing: .9px; font-size: 11.5px; }
        .dash-header h2 { letter-spacing: .4px; }
        .insight-head h3, .ev-h2 { letter-spacing: -.2px; }

        /* --- surfaces: soft background glow, layered shadows, lively icons --- */
        .dashboard-overlay { background-image: radial-gradient(900px 520px at 105% -8%, rgba(16,185,129,.11), transparent 62%), radial-gradient(800px 520px at -8% 108%, rgba(99,102,241,.10), transparent 62%); }
        body.dark-mode-active .dashboard-overlay { background-image: radial-gradient(900px 520px at 105% -8%, rgba(16,185,129,.14), transparent 62%), radial-gradient(800px 520px at -8% 108%, rgba(99,102,241,.18), transparent 62%); }
        .glass-card, .insight-card, .ev-card, .dept-card-box, .gender-stat-card, .option-card { box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 10px 28px -12px rgba(15,23,42,.14); }
        .insight-card, .ev-card { transition: transform .35s var(--ease-out), box-shadow .35s var(--ease-out); }
        .glass-card:hover, .insight-card:hover, .ev-card:hover, .gender-stat-card:hover { transform: translateY(-6px); box-shadow: 0 2px 4px rgba(15,23,42,.05), 0 24px 44px -16px rgba(16,185,129,.30); }
        .stat-card:not(.primary-stat) .stat-icon { background: linear-gradient(135deg, rgba(16,185,129,.16), rgba(99,102,241,.16)); }
        .stat-card.primary-stat { box-shadow: 0 20px 36px -16px rgba(5,150,105,.7); }
        .stat-card:hover .stat-icon { animation: pBounce .7s var(--ease-spring); }
        .side-btn.active { background: linear-gradient(90deg, rgba(16,185,129,.18), rgba(16,185,129,.03)); box-shadow: inset 0 0 0 1px rgba(16,185,129,.14); }
        .ev-poster-wrap img { transition: transform .6s var(--ease-out); } .ev-card:hover .ev-poster-wrap img { transform: scale(1.06); }
        .form-progress-fill, .pb-fill { transition: width .9s var(--ease-out); }
        .dashboard-overlay ::-webkit-scrollbar, .dashboard-overlay::-webkit-scrollbar { width: 8px; height: 8px; }
        .dashboard-overlay ::-webkit-scrollbar-thumb, .dashboard-overlay::-webkit-scrollbar-thumb { background: rgba(100,116,139,.35); border-radius: 10px; }
        button:focus-visible, a:focus-visible, .side-btn:focus-visible { outline: 3px solid rgba(59,130,246,.5) !important; outline-offset: 2px; }
        .input-group:focus-within { box-shadow: 0 10px 14px -12px rgba(59,130,246,.9); }

        /* --- buttons: shine sweep on hover, ripple on press, soft coloured shadows --- */
        .btn-dash, .btn-login, .btn-nav, .btn-action, .side-btn, .swal2-confirm, .swal2-cancel, .ev-tab, .menu-toggle, .top-btn { position: relative; overflow: hidden; }
        .btn-dash::after, .btn-login::after, .btn-nav::after, .btn-action::after, .swal2-confirm::after { content: ''; position: absolute; top: 0; left: -120%; width: 55%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.38), transparent); transform: skewX(-20deg); transition: left .75s var(--ease-out); pointer-events: none; }
        .btn-dash:hover::after, .btn-login:hover::after, .btn-nav:hover::after, .btn-action:hover::after, .swal2-confirm:hover::after { left: 140%; }
        .btn-dash.primary { box-shadow: 0 8px 18px -8px rgba(37,99,235,.75), inset 0 1px 0 rgba(255,255,255,.25); }
        .btn-dash.success { box-shadow: 0 8px 18px -8px rgba(5,150,105,.75), inset 0 1px 0 rgba(255,255,255,.25); }
        .btn-dash.warning { box-shadow: 0 8px 18px -8px rgba(217,119,6,.75), inset 0 1px 0 rgba(255,255,255,.25); }
        .swal2-confirm { border-radius: 12px !important; box-shadow: 0 10px 20px -10px rgba(16,185,129,.8) !important; }
        .swal2-cancel { border-radius: 12px !important; }
        .p-ripple { position: absolute; border-radius: 50%; background: rgba(255,255,255,.55); transform: scale(0); animation: pRipple .65s ease-out forwards; pointer-events: none; }
        .btn-dash.light .p-ripple, .side-btn .p-ripple, .ev-tab .p-ripple, .menu-toggle .p-ripple, .top-btn .p-ripple { background: rgba(16,185,129,.28); }

        /* --- keyframes --- */
        @keyframes pRise { from { opacity: 0; transform: translateY(22px) scale(.985); } to { opacity: 1; transform: none; } }
        @keyframes pFadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes pPop { from { opacity: 0; transform: translateY(26px) scale(.94); } to { opacity: 1; transform: none; } }
        @keyframes pBounce { 0%, 100% { transform: scale(1); } 40% { transform: scale(1.2) rotate(-8deg); } 70% { transform: scale(.96); } }
        @keyframes pFloat { 0%, 100% { transform: translate(0, 0) scale(1); } 50% { transform: translate(46px, 34px) scale(1.12); } }
        @keyframes pRipple { to { transform: scale(4); opacity: 0; } }
        @keyframes pSwalIn { 0% { opacity: 0; transform: translateY(28px) scale(.9); } 100% { opacity: 1; transform: none; } }
        @keyframes pSwalOut { to { opacity: 0; transform: translateY(14px) scale(.94); } }
        .p-reveal { animation: pRise .65s var(--ease-out) backwards; animation-delay: var(--d, 0s); }

        /* --- opening / closing: login page, login pop-ups, forms, dialogs, dashboards --- */
        .login-card { animation: pPop .9s var(--ease-out) backwards; }
        .login-view > * { animation: pFadeUp .65s var(--ease-out) backwards; }
        .login-view > *:nth-child(1) { animation-delay: .30s; } .login-view > *:nth-child(2) { animation-delay: .38s; } .login-view > *:nth-child(3) { animation-delay: .46s; }
        .login-view > *:nth-child(4) { animation-delay: .54s; } .login-view > *:nth-child(5) { animation-delay: .62s; } .login-view > *:nth-child(n+6) { animation-delay: .70s; }
        .panel-right h1, .panel-right p { animation: pFadeUp .8s var(--ease-out) .45s backwards; }
        body::before, body::after { content: ''; position: fixed; border-radius: 50%; pointer-events: none; z-index: 0; }
        body::before { width: 460px; height: 460px; top: -140px; left: -140px; background: radial-gradient(circle at 30% 30%, rgba(59,130,246,.28), transparent 68%); animation: pFloat 16s ease-in-out infinite; }
        body::after { width: 520px; height: 520px; bottom: -180px; right: -160px; background: radial-gradient(circle at 60% 60%, rgba(16,185,129,.24), transparent 68%); animation: pFloat 19s ease-in-out infinite reverse; }
        body.dark-mode-active::before, body.dark-mode-active::after { opacity: .5; }
        /* Bootstrap pop-ups (department / staff login, reset password, new department, ...): spring in, quick fade out */
        .modal.reset-overlay .modal-dialog, .modal.dept-modal-overlay .modal-dialog { transform: translateY(46px) scale(.9); opacity: 0; transition: transform .5s var(--ease-spring), opacity .35s ease; }
        .modal.reset-overlay.show .modal-dialog, .modal.dept-modal-overlay.show .modal-dialog { transform: none; opacity: 1; }
        .modal.reset-overlay:not(.show) .modal-dialog, .modal.dept-modal-overlay:not(.show) .modal-dialog { transition-duration: .25s, .25s; transition-timing-function: ease-in; }
        .modal.reset-overlay.show .modal-content > *, .modal.dept-modal-overlay.show .modal-content > * { animation: pFadeUp .55s var(--ease-out) backwards; }
        .modal.show .modal-content > *:nth-child(1) { animation-delay: .12s; } .modal.show .modal-content > *:nth-child(2) { animation-delay: .17s; } .modal.show .modal-content > *:nth-child(3) { animation-delay: .22s; }
        .modal.show .modal-content > *:nth-child(4) { animation-delay: .27s; } .modal.show .modal-content > *:nth-child(5) { animation-delay: .32s; } .modal.show .modal-content > *:nth-child(n+6) { animation-delay: .37s; }
        .wizard-slider.active .wizard-card { animation: pPop .55s var(--ease-out) .2s backwards; }
        .swal2-popup.swal2-show { animation: pSwalIn .42s var(--ease-spring) both !important; }
        .swal2-popup.swal2-hide { animation: pSwalOut .22s ease-in both !important; }
        .swal2-popup { border-radius: 20px !important; box-shadow: 0 30px 70px -20px rgba(15,23,42,.45) !important; }
        .dashboard-overlay.active > .premium-main-content, .dashboard-overlay.active > .dash-header { animation: pFadeUp .7s var(--ease-out) .25s backwards; }
        body.p-leaving .dashboard-overlay.active { opacity: 0; transform: translateY(24px) scale(.985); transition: opacity .35s ease, transform .35s ease; }
        body.p-leaving .login-card { opacity: 0; transform: scale(.97); transition: opacity .3s ease, transform .3s ease; }

        /* the floating glow behind the login page stops moving once a dashboard is open (saves battery on phones) */
        body:has(.dashboard-overlay.active)::before, body:has(.dashboard-overlay.active)::after { animation: none; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .001ms !important; animation-delay: 0s !important; animation-iteration-count: 1 !important; transition-duration: .001ms !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>
    <button class="global-theme-toggle theme-toggle-btn" onclick="window.toggleTheme()">🌙 Dark Mode</button>
    <div class="login-card">
        <div class="panel-left-container" id="panel-left-container">
            <div class="login-view" id="admin-view">
                <div class="more-menu-wrap dropdown" style="position:absolute; top:18px; right:18px; flex:none;"><button type="button" class="btn-action btn-more dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="width:40px; height:40px; padding:0; font-size:17px; border-radius:50%; line-height:1; display:flex; align-items:center; justify-content:center;">☰</button><div class="more-menu-dropdown dropdown-menu"><button type="button" class="menu-item dropdown-item openSlideBtn">✍️ Register Student</button><button type="button" class="menu-item dropdown-item" onclick="window.openDeptLogin(this)">🏢 Department Login</button><button type="button" class="menu-item dropdown-item" onclick="window.openStaffLogin(this)">👤 Staff Login</button></div></div>
                <h1>Admin Login</h1><p class="subtitle">Enter your secure credentials to access control panel</p>
                <form id="admin-login-form" method="POST" autocomplete="off" onsubmit="event.preventDefault();">
                    <div class="input-group"><input type="text" name="admin_user" placeholder="Username" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent;"></div>
                    <div class="input-group"><input type="password" id="admin-password" name="admin_pass" placeholder="Password" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent;"><span class="eye-icon" id="toggle-admin-password">&#128065;</span></div>
                    <div style="text-align:right;"><span class="forgot-link" onclick="window.openResetModal('admin')">Update Credentials? 🔑</span></div>
                    <button type="submit" class="btn-login">Secure Login</button>
                </form>
                <div class="bottom-buttons"><button type="button" class="btn-action" id="goToStudentBtn">Student Portal</button><button type="button" class="btn-action" id="goToStudentEntryBtn1">📝 Student Entry</button></div>
            </div>
            <div class="login-view" id="student-view">
                <div class="more-menu-wrap dropdown" style="position:absolute; top:18px; right:18px; flex:none;"><button type="button" class="btn-action btn-more dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="width:40px; height:40px; padding:0; font-size:17px; border-radius:50%; line-height:1; display:flex; align-items:center; justify-content:center;">☰</button><div class="more-menu-dropdown dropdown-menu"><button type="button" class="menu-item dropdown-item openSlideBtn">✍️ Register Student</button><button type="button" class="menu-item dropdown-item" onclick="window.openDeptLogin(this)">🏢 Department Login</button><button type="button" class="menu-item dropdown-item" onclick="window.openStaffLogin(this)">👤 Staff Login</button></div></div>
                <h1 class="student-mode-text">Student Login</h1><p class="subtitle">Enter your Register Number and Date of Birth</p>
                <form id="student-login-form" method="POST" autocomplete="off" onsubmit="event.preventDefault();">
                    <div class="input-group"><input type="text" name="reg_no_login" placeholder="Register Number" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent;"></div>
                    <div class="input-group"><input type="password" id="student-password" name="dob_login" placeholder="Date of Birth (YYYY-MM-DD)" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent;"><span class="eye-icon" id="toggle-student-password">&#128065;</span></div>
                    <div style="text-align:right;"><span class="forgot-link" style="visibility:hidden;">Space</span></div>
                    <button type="submit" class="btn-login" style="margin-top:10px;">Access Dashboard</button>
                </form>
                <div class="bottom-buttons"><button type="button" class="btn-action" id="goToAdminBtn">Admin Portal</button><button type="button" class="btn-action" id="goToStudentEntryBtn2">📝 Student Entry</button></div>
            </div>
        </div>
        <div class="panel-right">
            <h1>Welcome to<br>Student Portal</h1><p>A unified platform for academic management and tracking.</p>
            <div class="illustration-container"><img src="image.png" alt="Student Illustration"></div>
        </div>
    </div>
    <!-- 🔥 NEW TRANSFER MODAL OVERLAY 🔥 -->
    <div class="reset-overlay modal fade" id="transferModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card wizard-card modal-content" style="width: 850px; max-width: 95vw; text-align: left; padding: 30px;">
            <div class="panel-header" style="margin-bottom: 20px; border-bottom: 2px dashed #e2e8f0; padding-bottom:15px;">
                <h2 style="margin:0; color:#1e293b; font-weight:800;">🔀 Transfer <span style="color:#f59e0b;">Students Portal</span></h2>
                <button class="top-btn" onclick="window.closeTransferModal()"><span>&#10005;</span> Close</button>
            </div>
            
            <div style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap:wrap; align-items: flex-end;">
                <div style="flex: 1; min-width: 280px;">
                    <label style="font-size: 13px; font-weight: 700; color: #475569; display:block; margin-bottom:6px;">Select Destination Department</label>
                    <select id="transfer-target-dept" class="custom-input" style="border: 2px solid #cbd5e1; font-weight:bold;"></select>
                </div>
                <div>
                    <button class="btn-dash success" style="padding: 12px 30px; font-size: 14px; background: linear-gradient(135deg, #10b981, #059669);" onclick="window.executeTransfer()">Transfer Selected Students 🚀</button>
                </div>
            </div>
            <div class="table-wrapper" style="max-height: 350px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 10px;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width:50px;"><input type="checkbox" id="transfer-select-all" onclick="window.toggleAllTransfer(this)" style="width:18px; height:16px; cursor:pointer;"></th>
                            <th>Student Name</th>
                            <th>Reg No</th>
                            <th>Current Dept</th>
                            <th>Year</th>
                            <th>Section</th>
                        </tr>
                    </thead>
                    <tbody id="transfer-student-list"></tbody>
                </table>
            </div>
        </div>
      </div>
    </div>
    <!-- DEPT STATS MODAL -->
    <div class="reset-overlay modal fade" id="deptStatsModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card wizard-card modal-content" style="width: 800px; max-width: 90vw; text-align: left; padding: 30px;">
            <div class="panel-header" style="margin-bottom: 20px;">
                <h2 style="margin:0; color:#1e293b; font-weight:800;">Department <span style="color:#3b82f6;">Statistics</span></h2>
                <div style="display:flex; gap:10px;">
                    <button class="btn-dash warning" id="transferStudentBtnModal" style="display:none;" onclick="window.openTransferModal()">🔀 Transfer Student</button>
                    <button class="top-btn" onclick="window.closeDeptStatsModal()"><span>&#10005;</span> Close</button>
                </div>
            </div>
            <div id="dept-stats-container" style="display:flex; flex-direction:column; gap:15px; max-height: 60vh; overflow-y:auto; padding-right:10px;"></div>
        </div>
      </div>
    </div>
    <div class="dept-modal-overlay modal fade" id="deptLoginModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="dept-login-card modal-content" id="deptLoginCard">
            <span class="close-dept" onclick="window.closeDeptLogin()">&#10005;</span><h2 style="color:#1e293b; margin-bottom:5px; font-weight:800;">Department Portal</h2><p style="color:#64748b; font-size:13px; margin-bottom:25px; font-weight:500;">Access to specific department records.</p>
            <form id="dept-login-form" method="POST" autocomplete="off" onsubmit="event.preventDefault();">
                <div class="input-group"><input type="text" name="dept_user" placeholder="Department ID" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent;"></div>
                <div class="input-group" style="position:relative;"><input type="password" id="dept-password" name="dept_pass" placeholder="Password" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent; padding-right:40px;"><span class="eye-icon" id="toggle-dept-password" style="position:absolute; right:0; top:10px;">&#128065;</span></div>
                <div style="text-align:right;"><span class="forgot-link" onclick="window.openResetModal('department')">Update Credentials? 🔑</span></div><button type="submit" class="btn-login" style="background:linear-gradient(135deg, #6366f1, #4f46e5); box-shadow:0 8px 20px rgba(99, 102, 241, 0.3);">Login to Dashboard</button>
            </form>
        </div>
      </div>
    </div>
    <div class="dept-modal-overlay modal fade" id="staffLoginModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="dept-login-card modal-content" id="staffLoginCard">
            <span class="close-dept" onclick="window.closeStaffLogin()">&#10005;</span><h2 style="color:#1e293b; margin-bottom:5px; font-weight:800;">Staff Portal</h2><p style="color:#64748b; font-size:13px; margin-bottom:25px; font-weight:500;">Access to your assigned class only.</p>
            <form id="staff-login-form" method="POST" autocomplete="off" onsubmit="event.preventDefault();">
                <div class="input-group"><input type="text" name="staff_user" placeholder="Staff Username" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent;"></div>
                <div class="input-group" style="position:relative;"><input type="password" id="staff-password" name="staff_pass" placeholder="Password" required autocomplete="off" class="custom-input" style="border:none; border-bottom:2px solid #cbd5e1; border-radius:0; background:transparent; padding-right:40px;"><span class="eye-icon" id="toggle-staff-password" style="position:absolute; right:0; top:10px;">&#128065;</span></div>
                <button type="submit" class="btn-login" style="background:linear-gradient(135deg, #10b981, #059669); box-shadow:0 8px 20px rgba(16, 185, 129, 0.3);">Login to Class Dashboard</button>
            </form>
        </div>
      </div>
    </div>
    <div class="reset-overlay modal fade" id="addDeptModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card glass-card modal-content" style="width: 500px;"><h2 style="color: #4f46e5;">Add New Department</h2><p>Create a dedicated portal for a new department</p>
            <form id="new-dept-form" onsubmit="window.saveNewDepartment(event)">
                <div style="margin-bottom:15px;"><input type="text" id="new_dept_name" placeholder="Department Name (e.g., B.Sc Maths)" class="custom-input" required></div><div style="margin-bottom:15px;"><input type="text" id="new_dept_user" placeholder="Login Username (e.g., MATHS_Admin)" class="custom-input" required></div><div style="margin-bottom:15px;"><input type="email" id="new_dept_email" placeholder="Department Email ID" class="custom-input" required></div><div style="margin-bottom:15px;"><input type="text" id="new_dept_pass" placeholder="Set Password (e.g., admin123)" class="custom-input" required></div>
                <div style="display:flex; gap:15px; margin-top:20px;"><button type="button" class="btn-nav" style="flex:1;" onclick="window.closeAddDeptModal()">Cancel</button><button type="submit" class="btn-login" style="flex:1; margin-top:0; padding:12px; border-radius:10px; background: linear-gradient(135deg, #4f46e5, #4338ca);">Create Dept Portal</button></div>
            </form>
            <div style="margin-top:20px; padding-top:15px; border-top:1px solid #e2e8f0; text-align:center;">
                <button type="button" onclick="window.openDeleteDeptModal()" style="background:#fee2e2; color:#ef4444; border:none; padding:12px 20px; border-radius:10px; font-weight:700; font-size:13px; cursor:pointer; width:100%;">🗑️ Delete Department</button>
            </div>
        </div>
      </div>
    </div>
    <div class="reset-overlay modal fade" id="staffAccountModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card glass-card modal-content" style="width: 500px;"><h2 style="color: #059669;">Create Staff Login</h2><p>Assign a staff member to one class (department + year + section)</p>
            <form id="new-staff-form" onsubmit="window.saveStaffAccount(event)">
                <div style="margin-bottom:15px;"><input type="text" id="new_staff_name" placeholder="Staff Full Name" class="custom-input" required></div>
                <div style="margin-bottom:15px;"><input type="tel" id="new_staff_phone" placeholder="Phone Number" class="custom-input"></div>
                <div style="margin-bottom:15px;"><input type="text" id="new_staff_user" placeholder="Login Username" class="custom-input" required></div>
                <div style="margin-bottom:15px;"><input type="text" id="new_staff_pass" placeholder="Set Password" class="custom-input" required></div>
                <div style="margin-bottom:15px;"><select id="new_staff_dept" class="custom-input" required><option value="">Select Department</option></select></div>
                <div style="display:flex; gap:15px; margin-bottom:15px;"><select id="new_staff_year" class="custom-input" required style="flex:1;"><option value="">Year</option><option value="1">1st Year</option><option value="2">2nd Year</option><option value="3">3rd Year</option><option value="4">4th Year</option></select><select id="new_staff_section" class="custom-input" required style="flex:1;"><option value="">Section</option><option value="A">A</option><option value="B">B</option></select></div>
                <div style="display:flex; gap:15px; margin-top:20px;"><button type="button" class="btn-nav" style="flex:1;" onclick="window.closeStaffAccountModal()">Cancel</button><button type="submit" class="btn-login" style="flex:1; margin-top:0; padding:12px; border-radius:10px; background: linear-gradient(135deg, #10b981, #059669);">Create Staff Login</button></div>
            </form>
            <hr style="margin:22px 0; border:none; border-top:1px solid #e2e8f0;">
            <h3 style="color:#2563eb; font-size:15px; margin-bottom:4px;">Change an Existing Staff Login</h3>
            <p style="font-size:12px; color:#64748b; margin-bottom:12px;">Leave a field blank to keep it unchanged.</p>
            <form id="edit-staff-form" onsubmit="window.updateStaffAccount(event)">
                <div style="margin-bottom:15px;"><input type="text" id="edit_staff_current_user" placeholder="Current Username" class="custom-input" required></div>
                <div style="margin-bottom:15px;"><input type="text" id="edit_staff_new_user" placeholder="New Username (optional)" class="custom-input"></div>
                <div style="margin-bottom:15px;"><input type="text" id="edit_staff_new_pass" placeholder="New Password (optional)" class="custom-input"></div>
                <div style="margin-bottom:15px;"><input type="tel" id="edit_staff_new_phone" placeholder="New Phone Number (optional)" class="custom-input"></div>
                <button type="submit" class="btn-login" style="width:100%; margin-top:0; padding:12px; border-radius:10px; background: linear-gradient(135deg, #3b82f6, #2563eb);">Update Staff Login</button>
            </form>
        </div>
      </div>
    </div>
    <div class="reset-overlay modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card glass-card modal-content"><h2 id="reset-title">Update Credentials</h2><p id="reset-desc">Verify identity via Email OTP to update credentials</p>
            <div id="reset-step-1"><input type="hidden" id="reset-type-field"><div style="margin-bottom:15px;"><input type="text" id="reset-id-input" placeholder="Enter Current Username" class="custom-input" required onkeypress="if(event.key === 'Enter') window.sendOTP()" autocomplete="off"></div><div style="margin-bottom:15px;"><input type="email" id="reset-email-input" placeholder="Enter Your Email ID" class="custom-input" required onkeypress="if(event.key === 'Enter') window.sendOTP()" autocomplete="off"></div><div style="display:flex; gap:15px; margin-top:20px;"><button type="button" class="btn-nav" style="flex:1;" onclick="window.closeResetModal()">Cancel</button><button type="button" class="btn-login" style="flex:1; margin-top:0; padding:12px; border-radius:10px;" id="sendOtpBtn" onclick="window.sendOTP()">Send OTP</button></div></div>
            <div id="reset-step-2" style="display:none;"><p style="color:#059669; font-size:13px; margin-bottom:15px; background: rgba(16, 185, 129, 0.1); padding: 8px; border-radius: 8px;">OTP sent to your email! Please enter it below.</p><div style="margin-bottom:15px;"><input type="text" id="reset-otp-input" placeholder="Enter 6-Digit OTP" class="custom-input" required style="font-weight:bold; text-align:center;" onkeypress="if(event.key === 'Enter') window.verifyAndResetPassword()" autocomplete="off"></div><div style="margin-bottom:15px;"><input type="text" id="reset-new-username" placeholder="Enter New Username" class="custom-input" required onkeypress="if(event.key === 'Enter') window.verifyAndResetPassword()" autocomplete="off"></div><div style="margin-bottom:15px;"><input type="password" id="reset-new-password" placeholder="Enter New Password" class="custom-input" required onkeypress="if(event.key === 'Enter') window.verifyAndResetPassword()" autocomplete="off"></div><div style="display:flex; gap:15px; margin-top:20px;"><button type="button" class="btn-nav" style="flex:1;" onclick="window.closeResetModal()">Cancel</button><button type="button" class="btn-login" style="flex:1; margin-top:0; padding:12px; border-radius:10px; background: linear-gradient(135deg, #10b981, #059669);" onclick="window.verifyAndResetPassword()">Update Securely</button></div></div>
        </div>
      </div>
    </div>
    <div class="reset-overlay modal fade" id="adminRequestsModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card modal-content" style="width: 600px; max-width: 90vw; border-top-color: #f59e0b;"><h2 style="margin-bottom: 5px;">Student Update Requests</h2><p style="margin-bottom: 20px;">Review and manage profile update requests loaded from Database.</p><div id="adminRequestsList" style="max-height: 350px; overflow-y: auto; padding-right: 5px;"></div><button class="btn-dash light" style="margin: 0 auto; margin-top: 20px;" onclick="window.closeRequestsModal()">Close Window</button></div>
      </div>
    </div>
    
    <!-- 🔥 NEW CHART MODAL 🔥 -->
    <div class="reset-overlay modal fade" id="chartModalOverlay" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" style="max-width:none;">
        <div class="reset-card wizard-card modal-content" style="width: 800px; max-width: 95vw; padding: 30px; border-top-color: #f59e0b;">
            <div class="panel-header" style="margin-bottom: 20px; border-bottom: 2px dashed #e2e8f0; padding-bottom:15px;">
                <h2 style="margin:0; color:#1e293b; font-weight:800;">Data <span style="color:#f59e0b;">Visualization</span></h2>
                <button class="top-btn" onclick="window.closeChartModal()"><span>&#10005;</span> Close</button>
            </div>
            <div class="chart-controls">
                <select id="chart-x-axis" class="custom-input"></select>
                <select id="chart-y-axis" class="custom-input"><option value="count">Count of Students</option></select>
                <select id="chart-type" class="custom-input">
                    <option value="bar">Bar Chart</option><option value="line">Line Trend Chart</option><option value="pie">Pie Chart</option><option value="doughnut">Doughnut Chart</option><option value="polarArea">Polar Area Chart</option>
                </select>
                <button class="btn-dash warning" onclick="window.buildCustomChart()">Generate Graph</button>
            </div>
            <div class="canvas-wrapper"><canvas id="customChartCanvas"></canvas></div>
        </div>
      </div>
    </div>
    <div class="wizard-slider" id="addStudentPanel">
        <div class="wizard-card">
            <div class="panel-header"><button class="top-btn" id="backToMenuBtn" style="display:none;"><span>&#8592;</span> Back</button><div style="flex-grow:1;"></div><button class="top-btn theme-toggle-btn" onclick="window.toggleTheme()" style="margin-right:10px;">🌙 Dark Mode</button><button class="top-btn" onclick="window.closeSlidingPanel()"><span>&#10005;</span> Close</button></div>
            <div id="registrar-login-section" class="registrar-login-container">
                <h3>Registrar Login</h3>
                <form id="registrar-login-form" method="POST" autocomplete="off" onsubmit="event.preventDefault();">
                    <div style="margin-bottom:15px;"><input type="text" name="reg_username" placeholder="Registrar ID" class="custom-input" required autocomplete="off"></div><div style="margin-bottom:15px; position:relative;"><input type="password" id="reg-password" name="reg_password" placeholder="Password" class="custom-input" required autocomplete="off" style="padding-right:40px;"><span class="eye-icon" id="toggle-reg-password" style="position:absolute; right:15px; top:12px; cursor:pointer; color:#64748b; font-size:18px; transition:0.3s;">&#128065;</span></div>
                    <div style="text-align:right;"><span class="forgot-link" style="margin-top:5px;" onclick="window.openResetModal('registrar')">Update Credentials? 🔑</span></div><button type="submit" class="btn-login" style="box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);">Authenticate</button>
                </form>
                <div style="text-align:center; margin-top:15px;"><button type="button" onclick="window.downloadImportTemplate()" style="background:#eef2ff; color:#4f46e5; border:1px solid #c7d2fe; padding:10px 18px; border-radius:20px; font-weight:700; font-size:13px; cursor:pointer;">📥 Download CSV Template</button></div>
            </div>
            
            <div id="registrar-wizard-section" style="display:none;">
                <form id="add-student-form" enctype="multipart/form-data" novalidate onsubmit="event.preventDefault();">
                    <input type="hidden" name="original_reg_no" id="original_reg_no" value="">
                    <div class="form-progress-wrapper" id="wizard-progress-wrapper"><div class="form-progress-track"><div class="form-progress-fill" id="wizard-progress-bar"></div></div><div class="form-progress-labels"><span id="lbl-step-1">General</span><span id="lbl-step-2">Academic</span><span id="lbl-step-3">Personal</span><span id="lbl-step-done">Done</span></div></div>
                    <div id="view-menu" class="view-section active-view">
                        <h2 class="wizard-title" id="wizard-main-title">Add <span>New Student</span></h2>
                        <div class="options-container">
                            <div class="option-card" onclick="window.goToStep(1)"><h3>GENERAL INFORMATION</h3><p>Name, Contact, IDs, Category, Extra Curricular</p></div>
                            <div class="option-card" onclick="window.goToStep(2)"><h3>ACADEMIC INFORMATION</h3><p>Course, Department, Batch, Roll Number</p></div>
                            <div class="option-card" onclick="window.goToStep(3)"><h3>PERSONAL INFORMATION</h3><p>Parenting Status, Address, Siblings</p></div>
                        </div>
                    </div>
                    <div id="view-step-1" class="view-section">
                        <h2 class="wizard-title">General <span>Information</span></h2>
                        <div class="form-grid">
                            <div class="form-group"><label>Application Number</label><input type="text" name="application_no" class="custom-input"></div><div class="form-group"><label>Student Name</label><input type="text" name="name" class="custom-input"></div><div class="form-group"><label>Gender</label><select name="gender" class="custom-input"><option value="">Select</option><option value="Male">Male</option><option value="Female">Female</option></select></div><div class="form-group"><label>Date of Birth</label><input type="date" name="dob" class="custom-input"></div>
                            <div class="form-group"><label>Blood Group</label><select name="blood_group" class="custom-input"><option value="">Select</option><option value="A+">A+</option><option value="A-">A-</option><option value="B+">B+</option><option value="B-">B-</option><option value="O+">O+</option><option value="O-">O-</option><option value="AB+">AB+</option><option value="AB-">AB-</option></select></div>
                            <div class="form-group"><label>Phone Number</label><input type="text" name="phone" class="custom-input" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"></div>
                            <div class="form-group"><label>Email ID</label><input type="email" name="email" id="student_email_input" class="custom-input" placeholder="username@gmail.com" pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$" title="Only @gmail.com email addresses are accepted" oninput="this.value=this.value.toLowerCase();"></div>
                            <div class="form-group"><label>Aadhaar Number</label><input type="text" name="aadhaar_no" maxlength="12" class="custom-input"></div><div class="form-group"><label>UMIS ID</label><input type="number" name="umis_id" class="custom-input"></div><div class="form-group"><label>EMIS ID</label><input type="number" name="emis_id" class="custom-input"></div><div class="form-group"><label>ABCD ID</label><input type="number" name="abcd_id" class="custom-input"></div><div class="form-group"><label>Passport</label><select name="passport" class="custom-input"><option value="No">No</option><option value="Yes">Yes</option></select></div>
                            <div class="form-group"><label>Nationality</label><input type="text" name="nationality" value="Indian" class="custom-input"></div><div class="form-group"><label>Nativity</label><input type="text" name="nativity" class="custom-input"></div><div class="form-group"><label>Mother Tongue</label><input type="text" name="mother_tongue" class="custom-input"></div><div class="form-group"><label>Community</label><input type="text" name="community" class="custom-input"></div><div class="form-group"><label>Caste</label><input type="text" name="caste" class="custom-input"></div><div class="form-group"><label>Religion</label><input type="text" name="religion" class="custom-input"></div>
                            <div class="form-group"><label>First Graduate</label><select name="first_graduate" class="custom-input"><option value="No">No</option><option value="Yes">Yes</option></select></div><div class="form-group"><label>Place Willing</label><select name="place_willing" class="custom-input"><option value="No">No</option><option value="Yes">Yes</option></select></div><div class="form-group"><label>Mode of Admission</label><select name="admission_mode" class="custom-input"><option value="General Admission">General Admission</option><option value="Management Quota">Management Quota</option><option value="Special Quota">Special Quota</option></select></div>
                            
                            <div class="form-group"><label>Special Category</label><select name="special_cat_status" id="special_cat_select" class="custom-input" onchange="window.handleSpecialCat()"><option value="No">No</option><option value="Yes">Yes</option></select></div><div class="form-group" id="special_cat_type_container" style="display:none;"><label>Category Type</label><select name="special_cat_type" class="custom-input"><option value="Physical">Physical</option><option value="Visual">Visual</option><option value="Mental">Mental</option></select></div>
                            <div class="form-group"><label>Extra Curricular Activities</label><select name="extra_curr" id="extra_curr_select" class="custom-input" onchange="window.handleExtraCurricular()"><option value="No">No</option><option value="Yes">Yes</option></select></div><div class="form-group" id="extra_curr_type_container" style="display:none;"><label>Activity Type</label><select name="extra_curr_type" id="extra_curr_type_select" class="custom-input" onchange="window.handleExtraCurricularType()"><option value="Sports">Sports</option><option value="Drawing">Drawing</option><option value="Singing">Singing</option><option value="Dancing">Dancing</option><option value="Others">Others</option></select></div><div class="form-group" id="extra_curr_others_container" style="display:none;"><label>Specify Other Activity</label><input type="text" name="extra_curr_others" class="custom-input" placeholder="Type activity name..."></div>
                            
                            <div class="form-group span-2">
                                <label>Languages Known & Proficiency</label>
                                <div style="display:flex; flex-direction:column; gap:10px; background:rgba(0,0,0,0.03); padding:15px; border:1px solid #cbd5e1; border-radius:8px;" class="lang-box">
                                    <label style="display:flex; align-items:center; gap:10px; font-weight:600;"><input type="checkbox" class="lang-chk" value="Tamil" onchange="window.updateLangStr()" style="width:16px; height:16px; cursor:pointer;"> Tamil <select class="lang-prof custom-input" onchange="window.updateLangStr()" style="display:none; width:160px; padding:4px 8px; font-size:12px; margin-left:auto;"><option value="Read and Write">Read and Write</option><option value="Read Only">Read Only</option><option value="Write Only">Write Only</option></select></label>
                                    <label style="display:flex; align-items:center; gap:10px; font-weight:600;"><input type="checkbox" class="lang-chk" value="English" onchange="window.updateLangStr()" style="width:16px; height:16px; cursor:pointer;"> English <select class="lang-prof custom-input" onchange="window.updateLangStr()" style="display:none; width:160px; padding:4px 8px; font-size:12px; margin-left:auto;"><option value="Read and Write">Read and Write</option><option value="Read Only">Read Only</option><option value="Write Only">Write Only</option></select></label>
                                    <label style="display:flex; align-items:center; gap:10px; font-weight:600;"><input type="checkbox" class="lang-chk" value="Hindi" onchange="window.updateLangStr()" style="width:16px; height:16px; cursor:pointer;"> Hindi <select class="lang-prof custom-input" onchange="window.updateLangStr()" style="display:none; width:160px; padding:4px 8px; font-size:12px; margin-left:auto;"><option value="Read and Write">Read and Write</option><option value="Read Only">Read Only</option><option value="Write Only">Write Only</option></select></label>
                                    <input type="hidden" name="language_known" id="language_known_hidden">
                                </div>
                            </div>
                            <div class="form-group span-3"><label>Why did you choose this college?</label><textarea name="why_college" class="custom-input" rows="2" placeholder="Your feedback..."></textarea></div>
                            <div class="form-group span-3" style="margin-top:10px;"><h4 style="color:#059669; border-bottom:1px solid #cbd5e1; padding-bottom:5px;">10th Standard Details</h4></div>
                            <div class="form-group"><label>10th Mark</label><input type="number" name="mark_10" class="custom-input" oninput="window.calc10()"></div>
                            <div class="form-group"><label>10th Total Mark</label><input type="number" name="total_mark_10" class="custom-input" value="500" readonly></div>
                            <div class="form-group"><label>10th Percentage (%)</label><input type="number" name="pct_10" class="custom-input" readonly></div>
                            <div class="form-group"><label>10th School Name</label><input type="text" name="school_10" class="custom-input"></div><div class="form-group"><label>District of School (10th)</label><input type="text" name="district_10" class="custom-input"></div><div class="form-group"><label>Board of Examination (10th)</label><select name="board_10" class="custom-input"><option value="">Select</option><option value="State Board">State Board</option><option value="CBSE">CBSE</option><option value="ICSE/ISC">ICSE/ISC</option></select></div>
                            <div class="form-group span-3" style="margin-top:10px;"><h4 style="color:#059669; border-bottom:1px solid #cbd5e1; padding-bottom:5px;">12th Standard Details</h4></div>
                            <div class="form-group"><label>12th Mark</label><input type="number" name="mark_12" class="custom-input" oninput="window.calc12()"></div>
                            <div class="form-group"><label>12th Total Mark</label><input type="number" name="total_mark_12" class="custom-input" value="600" readonly></div>
                            <div class="form-group"><label>12th Percentage (%)</label><input type="number" name="pct_12" class="custom-input" readonly></div>
                            <div class="form-group"><label>12th School Name</label><input type="text" name="school_12" class="custom-input"></div><div class="form-group"><label>District of School (12th)</label><input type="text" name="district_12" class="custom-input"></div><div class="form-group"><label>Board of Examination (12th)</label><select name="board_12" class="custom-input"><option value="">Select</option><option value="State Board">State Board</option><option value="CBSE">CBSE</option><option value="ICSE/ISC">ICSE/ISC</option></select></div>
                            <div class="form-group span-3" style="border: 1px dashed #3b82f6; padding: 15px; border-radius: 10px; background: rgba(59, 130, 246, 0.05); margin-top: 15px;"><label style="color: #059669; font-weight: bold; margin-bottom: 5px; font-size:14px;">Upload Profile Photo <small style="font-weight:600; color:#64748b;">(JPG or PNG, 100 KB to 250 KB)</small></label><input type="file" name="student_photo" accept="image/png, image/jpeg, image/jpg" class="custom-input"></div>
                            <div class="form-group span-3" style="display:grid; grid-template-columns:1fr 1fr; gap:20px;"><div style="border: 1px dashed #f59e0b; padding: 15px; border-radius: 10px; background: rgba(245, 158, 11, 0.05);"><label style="color: #d97706; font-weight: bold; margin-bottom: 5px; font-size:14px; display:block;">Upload TC Picture</label><input type="file" name="tc_photo" accept="image/png, image/jpeg, image/jpg" class="custom-input"></div><div style="border: 1px dashed #8b5cf6; padding: 15px; border-radius: 10px; background: rgba(139, 92, 246, 0.05);"><label style="color: #6366f1; font-weight: bold; margin-bottom: 5px; font-size:14px; display:block;">Upload Voter ID</label><input type="file" name="voter_id_photo" accept="image/png, image/jpeg, image/jpg, application/pdf" class="custom-input"></div></div>
                        </div>
                        <div class="nav-buttons"><button type="button" class="btn-nav" onclick="window.goToStep(0)">Cancel</button><button type="button" class="btn-nav btn-next" onclick="window.goToStep(2)">Next Step &#8594;</button></div>
                    </div>
                    <div id="view-step-2" class="view-section">
                        <h2 class="wizard-title">Academic <span>Information</span></h2>
                        <div class="form-grid">
                            <div class="form-group"><label>Register Number</label><input type="text" name="reg_no" class="custom-input" oninput="this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');"></div><div class="form-group"><label>Course Type</label><select id="course_level_select" name="course_level" class="custom-input" onchange="window.updateYearOptions(this.value)"><option value="">Select</option><option value="UG">UG</option><option value="PG">PG</option></select></div><div class="form-group"><label>Year of Study</label><select name="year_of_study" id="year_of_study_select" class="custom-input"><option value="">Select</option><option value="1">1st Year</option><option value="2">2nd Year</option><option value="3">3rd Year</option><option value="4">4th Year</option><option value="5">5th Year</option></select></div><div class="form-group"><label>Department Name</label><select id="department_name_select" class="custom-input" onchange="window.handleDeptSelectChange(this)"><option value="">Select Department</option><option value="__new__">+ Add New Department</option></select><input type="text" id="department_name_new_input" class="custom-input" placeholder="Enter new department name" style="display:none; margin-top:8px;" oninput="window.syncDeptHidden()"><input type="hidden" name="department_name" id="department_name_hidden"></div><div class="form-group"><label>Batch Year</label><input type="text" name="batch_year" placeholder="2024-2028" class="custom-input"></div><div class="form-group"><label>Student Status</label><select name="student_status" class="custom-input"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div><div class="form-group"><label>Mode of Education</label><input type="text" name="mode_of_edu" value="Regular" class="custom-input"></div><div class="form-group"><label>Mode of Management</label><input type="text" name="mode_of_mgmt" class="custom-input"></div><div class="form-group"><label>Section</label><input type="text" name="section" id="section_input" class="custom-input"></div><div class="form-group"><label>Medium</label><input type="text" name="medium" value="English" class="custom-input"></div><div class="form-group"><label>Part 1 Language</label><input type="text" name="part1_lang" class="custom-input"></div><div class="form-group"><label>Hosteller</label><select name="hosteller" class="custom-input"><option value="No">No</option><option value="Yes">Yes</option></select></div><div class="form-group"><label>Transport Mode</label><select name="transport_mode" class="custom-input"><option value="College Bus">College Bus</option><option value="Bike">Bike</option><option value="Others">Others</option></select></div>
                        </div>
                        <div class="nav-buttons"><button type="button" class="btn-nav" onclick="window.goToStep(1)">&#8592; Previous</button><button type="button" class="btn-nav btn-next" onclick="window.goToStep(3)">Next Step &#8594;</button></div>
                    </div>
                    <div id="view-step-3" class="view-section">
                        <h2 class="wizard-title">Personal <span>Information</span></h2>
                        <div class="form-grid">
                            
                            <div class="form-group span-3" style="background: #e0e7ff; padding: 15px; border-radius: 8px; border-left: 5px solid #4f46e5;"><label style="color:#312e81;">Single Parent Status</label><select name="parent_status" id="parent_status_select" class="custom-input" onchange="window.handleParentStatus()"><option value="">Select Option</option><option value="None">None</option><option value="Both Father & Mother">Both Father & Mother</option><option value="Mother">Mother</option><option value="Father">Father</option></select></div>
                            
                            <div class="form-group guardian-group" style="display:none;"><label>Guardian Name</label><input type="text" name="guardian_name" class="custom-input"></div><div class="form-group guardian-group" style="display:none;"><label>Guardian Mobile</label><input type="text" name="guardian_ph" class="custom-input" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"></div><div class="form-group guardian-group" style="display:none;"><label>Guardian Place</label><input type="text" name="guardian_place" class="custom-input"></div>
                            <div class="form-group father-group" style="display:none;"><label>Father Name</label><input type="text" name="father_name" class="custom-input"></div><div class="form-group father-group" style="display:none;"><label>Father Mobile</label><input type="text" name="father_ph" class="custom-input" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"></div><div class="form-group father-group" style="display:none;"><label>Father Qualification</label><select name="father_qual" class="custom-input" onchange="window.handleFatherQual(this)"><option value="">Select</option><option value="Private">Private</option><option value="Government">Government</option><option value="Daily Wages">Daily Wages</option></select></div><div class="form-group father-email-field" style="display:none;"><label>Father Email</label><input type="email" name="father_email" class="custom-input"></div><div class="form-group father-group" style="display:none;"><label>Father's Occupation</label><input type="text" name="father_occ" class="custom-input"></div><div class="form-group father-group" style="display:none;"><label>Father's Income</label><input type="text" name="father_inc" class="custom-input"></div>
                            
                            <div class="form-group mother-group" style="display:none;"><label>Mother Name</label><input type="text" name="mother_name" class="custom-input"></div><div class="form-group mother-group" style="display:none;"><label>Mother Mobile</label><input type="text" name="mother_ph" class="custom-input" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"></div><div class="form-group mother-group" style="display:none;"><label>Mother Qualification</label><select name="mother_qual" class="custom-input" onchange="window.handleMotherQual(this)"><option value="">Select</option><option value="Private">Private</option><option value="Government">Government</option><option value="Daily Wages">Daily Wages</option><option value="House Wife">House Wife</option></select></div><div class="form-group mother-email-field" style="display:none;"><label>Mother Email</label><input type="email" name="mother_email" class="custom-input"></div>
                            <div class="form-group mother-group mother-job-fields" style="display:none;"><label>Mother's Occupation</label><input type="text" name="mother_occ" class="custom-input"></div><div class="form-group mother-group mother-job-fields" style="display:none;"><label>Mother's Income</label><input type="text" name="mother_inc" class="custom-input"></div>
                            <div class="form-group span-3" style="border-top:1px dashed #cbd5e1; margin-top:10px; padding-top:15px;"><label>Siblings in same college?</label><select name="siblings" id="siblings_select" class="custom-input" onchange="window.handleSiblings()"><option value="No">No</option><option value="Yes">Yes</option></select></div>
                            <div class="form-group siblings-fields" style="display:none;"><label>Sibling Name</label><input type="text" name="sibling_name" class="custom-input"></div><div class="form-group siblings-fields" style="display:none;"><label>Sibling Status (e.g. Studying)</label><input type="text" name="sibling_status" class="custom-input"></div><div class="form-group siblings-fields" style="display:none;"><label>Sibling Department</label><input type="text" name="sibling_dept" placeholder="e.g. B.Sc CS" class="custom-input"></div><div class="form-group siblings-fields" style="display:none;"><label>Sibling Year</label><input type="text" name="sibling_year" placeholder="e.g. 2nd Year" class="custom-input"></div><div class="form-group siblings-fields" style="display:none;"><label>Sibling Batch</label><input type="text" name="sibling_batch" placeholder="e.g. 2024-2028" class="custom-input"></div>
                            <div class="form-group span-3" style="border-top:1px dashed #cbd5e1; margin-top:10px; padding-top:15px;"></div>
                            <div class="form-group"><label>Marital Status</label><select name="marital_status" class="custom-input"><option value="Single">Single</option><option value="Married">Married</option></select></div><div class="form-group"><label>Taluk</label><input type="text" name="taluk" class="custom-input"></div><div class="form-group span-3"><label>Address</label><input type="text" name="address" class="custom-input"></div><div class="form-group"><label>Area Name</label><input type="text" name="area" class="custom-input"></div><div class="form-group"><label>City</label><input type="text" name="city" class="custom-input"></div><div class="form-group"><label>State</label><input type="text" name="state" class="custom-input"></div><div class="form-group"><label>Pincode</label><input type="text" name="pincode" class="custom-input"></div><div class="form-group"><label>Country</label><input type="text" name="country" value="India" class="custom-input"></div>
                        </div>
                        <div class="nav-buttons"><button type="button" class="btn-nav" onclick="window.goToStep(2)">&#8592; Previous</button><button type="submit" class="btn-nav btn-submit-final">Save Record</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- STAFF DASHBOARD (scoped to one department + year + section only) -->
    <div id="staffDashboardOverlay" style="display:none; position:fixed; inset:0; background:#f8fafc; z-index:9999; overflow-y:auto; font-family:'Poppins',sans-serif;">
        <div style="max-width:900px; margin:0 auto; padding:24px 16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
                <div>
                    <h2 id="staffDashTitle" style="margin:0; color:#1e293b; font-weight:800; font-size:20px;">Staff Dashboard</h2>
                    <p id="staffDashSubtitle" style="margin:4px 0 0; color:#64748b; font-size:13px; font-weight:600;"></p>
                </div>
                <button type="button" onclick="window.staffLogout()" style="background:#ef4444; color:#fff; border:none; padding:10px 20px; border-radius:8px; font-weight:700; cursor:pointer; font-size:13px;">Logout</button>
            </div>
            <div id="staffStudentListContainer" style="background:#fff; border-radius:12px; padding:15px; box-shadow:0 2px 10px rgba(0,0,0,0.05);"></div>
        </div>
    </div>
    <!-- MAIN ADMIN CONTROL PANEL (REDESIGNED) -->
    <div class="dashboard-overlay" id="adminDashboardOverlay">
        <div id="sidebarBackdrop" onclick="window.setMenuOpen(false)"></div>
        
        <!-- Premium Left Sidebar (slide-out menu) -->
        <div class="premium-sidebar">
            <div class="sidebar-logo">
                <div class="sidebar-logo-top">
                    <span class="sidebar-logo-icon">🎓</span>
                    <span class="sidebar-logo-text">Nandha Arts & Science</span>
                </div>
                <div class="sidebar-logo-sub">(AUTONOMOUS)</div>
            </div>
            
            <div class="sidebar-menu-title">MENU</div>
            <button class="side-btn" id="nav-btn-analytics" onclick="window.showAdminView('analytics')">📊 Dashboard</button>
            <button class="side-btn" id="nav-btn-table" onclick="window.currentFilteredData = window.allStudentsData || []; window.showAdminView('table');">📋 Student Directory</button>
            <button class="side-btn" id="nav-btn-pbi" onclick="window.showAdminView('pbi')">⚡ Custom Report</button>
            <button class="side-btn" id="nav-btn-events" onclick="window.showAdminView('events')">📅 Events</button>
            
            <div class="sidebar-menu-title">GENERAL</div>
            <button class="side-btn" onclick="window.openBulkEmailModal()">📢 Announcements</button>
            <button class="side-btn" onclick="window.openRequestsModal()">📩 Requests <span class="badge" id="req-badge">0</span></button>
            <button class="side-btn" id="manageDeptBtn" style="display:none;" onclick="window.openAddDeptModal()">🏢 Manage Depts</button>
            <button class="side-btn" id="manageStaffBtn" style="display:none;" onclick="window.openStaffAccountModal()">👤 Manage Staff</button>
            <button class="side-btn" id="myPhoneBtn" style="display:none;" onclick="window.updateMyPhone()">📱 My Phone Number</button>
            <button class="side-btn" onclick="window.exportToCSV()">📥 Export Data</button>
            
            <!-- 🔥 NEW: DEPARTMENT FOOTER 🔥 -->
            <div style="margin-top: auto; padding-top: 20px; border-top: 1px dashed #e2e8f0; text-align: left; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.5px;">DEPARTMENT OF COMPUTER APPLICATION</div>
            
            <button class="side-btn theme-toggle-btn" onclick="window.toggleTheme()" style="margin-top: 15px;">🌙 Dark Mode</button>
            <button class="side-btn text-danger" onclick="window.closeDashboards()">🚪 Logout</button>
        </div>
        
        <!-- Premium Main Content Area -->
        <div class="premium-main-content">
            <div class="dash-header">
                <div class="dash-title-wrap">
                    <button type="button" id="menuToggle" class="menu-toggle" onclick="window.toggleMobileMenu()" aria-label="Menu" aria-expanded="false">☰</button>
                    <h2 id="dashboard-main-title">ADMIN CONTROL PANEL</h2>
                </div>
                <div class="header-actions">
                    <button class="btn-dash primary" style="background: linear-gradient(135deg, #10b981, #059669);" onclick="window.openAddPanel()">+ Add Student</button>
                    <button class="btn-dash light" onclick="window.triggerBulkImport()">Import Data</button>
                </div>
            </div>
            
            <div class="dash-content">
                <!-- Table Section -->
                <div id="admin-table-section" style="display:none;">
                    <div class="smart-filter-container glass-card" style="margin-bottom:20px;">
                        <div class="filter-controls-row">
                            <div class="filter-group" style="flex: 2;"><label>Global Smart Search</label><input type="text" id="global-search" placeholder="Search across all fields..." class="custom-input"></div>
                            <div class="filter-group"><label>Filter by Field</label><select id="adv-filter-field" class="custom-input"></select></div>
                            <div class="filter-group"><label>Value</label><input type="text" id="adv-filter-value" placeholder="Type value..." class="custom-input"></div>
                            <div class="filter-group"><label>Sort By</label><select id="sort-control" onchange="window.applyFilters()" class="custom-input"><option value="reg_asc">Reg Number (Ascending)</option><option value="reg_desc">Reg Number (Descending)</option><option value="name_asc">Name (A-Z)</option><option value="name_desc">Name (Z-A)</option></select></div>
                            <button class="btn-add-filter" onclick="window.addAdvancedFilter()">+ Filter</button>
                            <button class="btn-dash warning" style="padding: 12px 25px; border-radius: 8px; margin-left: 5px;" onclick="window.openChartModal()">📊 Visualize Data</button>
                            <button class="btn-reset-filters" onclick="window.resetAllFilters()">Clear</button>
                        </div>
                        <div class="active-filters-wrapper" id="active-filters-container"></div>
                    </div>
                    <div class="table-wrapper glass-card"><table class="admin-table"><thead><tr><th>Photo</th><th>Reg Number</th><th>Student Name</th><th>Department</th><th>Year</th><th>Batch</th><th>Manage</th></tr></thead><tbody id="admin-table-body"></tbody></table></div>
                </div>
                <!-- Analytics Section -->
                <div id="admin-analytics-section" style="display:flex; flex-direction:column; gap:25px;">
                    
                    <!-- TOP STATS (Now Draggable) -->
                    <div class="stats-row" id="sortable-stats">
                        <div class="stat-card glass-card primary-stat draggable-item" onclick="if(!window.isDragging) window.showTotalBreakdown()" style="cursor:pointer;">
                            <span class="drag-handle-icon" style="color:white; position:absolute; top:10px; right:10px; cursor:grab;">✋</span>
                            <div class="stat-icon">🎓</div>
                            <h4>Total Registered</h4>
                            <div class="num" id="stat-total">0</div>
                            <div class="trend">↑ Updated Just Now</div>
                        </div>
                        <div class="stat-card glass-card draggable-item">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#10b981;">✅</div>
                            <h4>Completed Profiles</h4>
                            <div class="num" id="stat-complete">0</div>
                            <div class="trend" style="color:#64748b;">Profiles with full data</div>
                        </div>
                        <div class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showIncompleteProfiles()" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#f59e0b;">⏳</div>
                            <h4>Incomplete Profiles</h4>
                            <div class="num" id="stat-pending">0</div>
                            <div class="trend" style="color:#64748b;">Needs updating</div>
                        </div>
                        <div class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showNotYetProfiles()" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#ef4444;">🚫</div>
                            <h4>Not Yet Filled</h4>
                            <div class="num" id="stat-notyet">0</div>
                            <div class="trend" style="color:#64748b;">No data entered</div>
                        </div>
                    </div>
                    
                    <!-- INSIGHTS: charts + students who need attention -->
                    <div id="insights-section" class="insights-grid">
                        <div class="insight-card">
                            <div class="insight-head"><h3>📊 Students by <span id="insight-bar-title">Year</span></h3></div>
                            <div class="chart-wrap"><canvas id="insightBarChart"></canvas></div>
                        </div>
                        <div class="insight-card">
                            <div class="insight-head"><h3>✅ Profile completion</h3></div>
                            <div class="chart-wrap"><canvas id="insightDonutChart"></canvas></div>
                        </div>
                        <div class="insight-card insight-attention">
                            <div class="insight-head"><h3>⚠️ Needs attention <span id="attn-count" class="attn-count">0</span></h3><button type="button" id="attn-remind-btn" class="btn-dash success" style="padding:7px 12px; font-size:12px; display:none;" onclick="window.sendProfileReminders()">📢 Remind all</button></div>
                            <div id="attn-list"></div>
                        </div>
                    </div>

                    <!-- BIRTHDAYS -->
                    <div id="birthday-section" class="insight-card birthday-card">
                        <div class="insight-head"><h3>🎂 Birthdays</h3><span id="bday-note" class="bday-note"></span></div>
                        <div class="bday-grid">
                            <div><div class="bday-col-title">Today <span id="bday-today-count" class="attn-count">0</span></div><div id="bday-today"></div></div>
                            <div><div class="bday-col-title">Next 7 days <span id="bday-next-count" class="attn-count">0</span></div><div id="bday-next"></div></div>
                        </div>
                    </div>

                    <!-- UPCOMING EVENTS -->
                    <div id="events-widget" class="insight-card" style="margin-bottom:25px;">
                        <div class="insight-head"><h3>📅 Upcoming events</h3><button type="button" class="btn-dash light" style="padding:7px 12px; font-size:12px;" onclick="window.showAdminView('events')">View all →</button></div>
                        <div id="events-widget-list" class="ev-strip"></div>
                    </div>

                    <!-- GENDER STATS LIGHT CARD (Draggable with other widgets) -->
                    <div id="sortable-gender" style="display:flex; flex-direction:column; gap:20px;">
                        <div id="gender-stats-card" class="gender-stat-card draggable-item" onclick="if(!window.isDragging) window.showGenderBreakdown()">
                            <span class="drag-handle-icon" style="position:absolute; top:20px; right:20px; color:#94a3b8; font-size:18px; cursor:grab; z-index:10;" onclick="event.stopPropagation()">✋</span>
                            <div class="gender-info">
                                <h3>👥 Gender Diversity</h3>
                                <p>Click to view department-wise breakdown</p>
                            </div>
                            <div class="gender-counts" style="margin-right: 30px;">
                                <div class="g-box male-box"><span class="g-icon">👦</span> <span id="total-male-count">0</span> Male</div>
                                <div class="g-box female-box"><span class="g-icon">👧</span> <span id="total-female-count">0</span> Female</div>
                            </div>
                        </div>
                    </div>
                    <!-- 🔥 NEW FACILITIES CARDS (HOSTEL & BUS) 🔥 -->
                    <div id="sortable-facilities" style="display:grid; grid-template-columns: 1fr 1fr; gap:25px; margin-bottom: 10px;">
                        <!-- HOSTELERS CARD -->
                        <div id="hosteler-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showCategoryDetails('Hosteler')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#8b5cf6; background:rgba(139, 92, 246, 0.1);">🏨</div>
                            <h4 style="color:#1e293b;">Hostelers</h4>
                            <div class="num" id="stat-hostelers">0</div>
                            <div class="trend" style="color:#64748b;">Students residing in college hostel</div>
                        </div>
                        
                        <!-- COLLEGE BUS CARD -->
                        <div id="bus-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showCategoryDetails('Bus')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#ec4899; background:rgba(236, 72, 153, 0.1);">🚌</div>
                            <h4 style="color:#1e293b;">College Bus</h4>
                            <div class="num" id="stat-bus">0</div>
                            <div class="trend" style="color:#64748b;">Students using college transport</div>
                        </div>
                    </div>
                    <!-- 🔥 NEW DEMOGRAPHIC BREAKDOWN CARDS (BLOOD GROUP / COMMUNITY / RELIGION) 🔥 -->
                    <div id="sortable-demographics" style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:25px; margin-bottom: 10px;">
                        <div id="blood-group-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showFieldBreakdown('blood_group')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#ef4444; background:rgba(239, 68, 68, 0.1);">🩸</div>
                            <h4 style="color:#1e293b;">Blood Group</h4>
                            <div class="num" id="stat-blood-groups">0</div>
                            <div class="trend" style="color:#64748b;">Tap to see students by group, year & dept</div>
                        </div>
                        <div id="community-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showFieldBreakdown('community')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#f59e0b; background:rgba(245, 158, 11, 0.1);">🤝</div>
                            <h4 style="color:#1e293b;">Community</h4>
                            <div class="num" id="stat-communities">0</div>
                            <div class="trend" style="color:#64748b;">Tap to see students by community, year & dept</div>
                        </div>
                        <div id="religion-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showFieldBreakdown('religion')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#8b5cf6; background:rgba(139, 92, 246, 0.1);">🛐</div>
                            <h4 style="color:#1e293b;">Religion</h4>
                            <div class="num" id="stat-religions">0</div>
                            <div class="trend" style="color:#64748b;">Tap to see students by religion, year & dept</div>
                        </div>
                    </div>
                    <!-- 🔥 NEW SCHOOL BACKGROUND CARDS (GOVERNMENT / PRIVATE SCHOOL) 🔥 -->
                    <div id="sortable-school-bg" style="display:grid; grid-template-columns: 1fr 1fr; gap:25px; margin-bottom: 10px;">
                        <div id="govt-school-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showSchoolTypeBreakdown('Government')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#3b82f6; background:rgba(59, 130, 246, 0.1);">🏛️</div>
                            <h4 style="color:#1e293b;">Government School</h4>
                            <div class="num" id="stat-govt-school">0</div>
                            <div class="trend" style="color:#64748b;">10th standard · tap for district & 12th too</div>
                        </div>
                        <div id="private-school-card" class="stat-card glass-card draggable-item" onclick="if(!window.isDragging) window.showSchoolTypeBreakdown('Private')" style="cursor:pointer; position:relative;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <div class="stat-icon" style="color:#14b8a6; background:rgba(20, 184, 166, 0.1);">🏫</div>
                            <h4 style="color:#1e293b;">Private School</h4>
                            <div class="num" id="stat-private-school">0</div>
                            <div class="trend" style="color:#64748b;">10th standard · medium & district · +12th</div>
                        </div>
                    </div>
                    <!-- DEPARTMENT CARDS SECTION (NOT Draggable) -->
                    <div id="dept-cards-wrapper" class="dept-card-grid"></div>

                    <!-- STAFF & LEADERSHIP OVERVIEW (NOT Draggable) -->
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:25px;">
                        <div class="glass-card" id="staff-directory-card" style="border-top: 4px solid #7c3aed; padding: 25px;">
                            <h3 style="color:#1e293b; margin-bottom:4px; font-weight:800; display:flex; align-items:center; gap:8px;">👤 Staff Directory <span id="stat-total-staff" style="background:#7c3aed; color:#fff; font-size:12px; font-weight:700; padding:2px 10px; border-radius:20px;">0 Staff</span></h3>
                            <p style="color:#64748b; font-size:12px; margin-bottom:18px;">Every staff login and which class they're incharge of</p>
                            <div id="staff-incharge-list" style="display:flex; flex-direction:column; gap:8px; max-height:280px; overflow-y:auto; padding-right:5px;"><p style="color:#94a3b8; font-size:13px; font-style:italic;">No staff logins created yet.</p></div>
                        </div>
                        <div class="glass-card" id="dept-leadership-card" style="border-top: 4px solid #0891b2; padding: 25px;">
                            <h3 style="color:#1e293b; margin-bottom:4px; font-weight:800; display:flex; align-items:center; gap:8px;">🎓 Department Leadership</h3>
                            <p style="color:#64748b; font-size:12px; margin-bottom:18px;">Who heads each department (HOD)</p>
                            <div id="dept-hod-list" style="display:flex; flex-direction:column; gap:8px; max-height:280px; overflow-y:auto; padding-right:5px;"><p style="color:#94a3b8; font-size:13px; font-style:italic;">Loading...</p></div>
                        </div>
                        <div class="glass-card" id="dept-staff-roster-card" style="border-top: 4px solid #f59e0b; padding: 25px;">
                            <h3 style="color:#1e293b; margin-bottom:4px; font-weight:800; display:flex; align-items:center; gap:8px;">📋 Department Staff Roster</h3>
                            <p style="color:#64748b; font-size:12px; margin-bottom:18px;">Names only, no login - for a real staff login use Manage Staff</p>
                            <div id="dept-staff-roster-list" style="display:flex; flex-direction:column; gap:10px; max-height:280px; overflow-y:auto; padding-right:5px;"><p style="color:#94a3b8; font-size:13px; font-style:italic;">Loading...</p></div>
                        </div>
                    </div>
                    
                    <!-- BOTTOM WIDGETS (Draggable) -->
                    <div id="sortable-widgets" style="display:grid; grid-template-columns: 2fr 1fr; gap:25px; align-items: start;">
                        <div class="stat-card glass-card draggable-item" id="dept-completion-card" style="text-align: left; align-items: flex-start; padding: 25px; border-top: none;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <h4 style="color:#1e293b; margin-bottom:15px;">📈 Profile Completion by Department</h4>
                            <div id="dept-completion-list" style="width:100%; display:flex; flex-direction:column; gap:14px;"><p style="color:#94a3b8; font-size:13px; font-style:italic;">Loading...</p></div>
                        </div>
                        
                        <div class="stat-card glass-card draggable-item" style="text-align: left; align-items: flex-start; padding: 25px; border-top: none;">
                            <span class="drag-handle-icon" style="position:absolute; top:10px; right:10px; cursor:grab; color:#94a3b8;">✋</span>
                            <h4 style="color:#1e293b;"><span class="live-dot">🔴</span> Live System Activity</h4>
                            <div id="activity-log-container" style="width: 100%; max-height: 250px; overflow-y: auto; display: flex; flex-direction: column; padding-right: 5px; margin-top: 15px;"><p style="color:#94a3b8; font-size:13px; font-style:italic;">Loading activity logs...</p></div>
                        </div>
                    </div>
                </div>
                <!-- Custom Report Builder -->
                <div id="admin-events-section" style="display:none;">
                    <div class="ev-head">
                        <div><h2 class="ev-h2">📅 Events</h2><p id="ev-subtitle" class="ev-sub"></p></div>
                        <button type="button" id="ev-new-btn" class="btn-dash success" style="display:none;" onclick="window.openEventForm()">➕ New event</button>
                    </div>
                    <div class="ev-tabs"><button type="button" id="ev-tab-up" class="ev-tab active" onclick="window.setEventsTab('up')">Upcoming</button><button type="button" id="ev-tab-past" class="ev-tab" onclick="window.setEventsTab('past')">Past</button></div>
                    <div id="events-grid" class="ev-grid"></div>
                </div>

                <div id="admin-pbi-section" style="display:none; flex-direction:column; gap:25px;">
                    <div class="custom-chart-card glass-card" style="border-top-color: #8b5cf6;">
                        <h3 style="color: #6d28d9; margin-bottom: 15px; font-weight: 800; display:flex; justify-content:space-between; align-items:center;">
                            <span>⚡ Custom Report Builder</span>
                            <button class="btn-dash light" onclick="window.resetPBI()">🔄 Reset Canvas</button>
                        </h3>
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 250px; background: rgba(0,0,0,0.02); border: 1px solid #e2e8f0; border-radius: 10px; padding: 15px;">
                                <h4 style="font-size: 13px; color: #475569; margin-bottom: 10px; text-transform: uppercase;">Available Fields</h4>
                                <input type="text" id="pbi-field-search" placeholder="Search fields..." class="custom-input" style="margin-bottom:10px; padding:8px;" onkeyup="window.filterPBIFields()">
                                <div id="pbi-fields" class="pbi-zone" style="display: flex; flex-wrap: wrap; gap: 8px; max-height: 300px; overflow-y: auto; padding-right:5px;"></div>
                            </div>
                            <div style="flex: 2; min-width: 300px; display: flex; flex-direction: column; gap: 15px;">
                                <div style="background: rgba(0,0,0,0.02); border: 1px dashed #cbd5e1; border-radius: 10px; padding: 15px;"><h4 style="font-size: 13px; color: #3b82f6; margin-bottom: 10px;">⬇️ ROWS (Drag Multiple Fields)</h4><div id="pbi-rows" class="pbi-zone" style="display: flex; flex-wrap: wrap; gap: 8px; min-height: 50px; background: rgba(255,255,255,0.5); border-radius: 6px; padding: 8px;"></div></div>
                                <div style="background: rgba(0,0,0,0.02); border: 1px dashed #cbd5e1; border-radius: 10px; padding: 15px;"><h4 style="font-size: 13px; color: #10b981; margin-bottom: 10px;">➡️ COLUMNS (Drag Multiple Fields)</h4><div id="pbi-cols" class="pbi-zone" style="display: flex; flex-wrap: wrap; gap: 8px; min-height: 50px; background: rgba(255,255,255,0.5); border-radius: 6px; padding: 8px;"></div></div>
                                <div style="background: rgba(0,0,0,0.02); border: 1px dashed #f59e0b; border-radius: 10px; padding: 15px;"><h4 style="font-size: 13px; color: #f59e0b; margin-bottom: 10px;">🔍 FILTERS (Drag multiple fields to apply conditions)</h4><div id="pbi-filters" class="pbi-zone" style="display: flex; flex-direction: column; gap: 8px; min-height: 50px; background: rgba(255,255,255,0.5); border-radius: 6px; padding: 8px;"></div></div>
                                
                                <div style="background: rgba(0,0,0,0.02); border: 1px dashed #cbd5e1; border-radius: 10px; padding: 15px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                    <div><h4 style="font-size: 13px; color: #f59e0b; margin-bottom: 5px;">🔢 METRIC (Value)</h4><select id="pbi-metric-type" class="custom-input" style="padding:8px; width:auto;"><option value="count">Count Students (Default)</option><option value="avg_10">Average 10th Mark</option><option value="avg_12">Average 12th Mark</option></select></div>
                                    <div><h4 style="font-size: 13px; color: #ef4444; margin-bottom: 5px;">📈 CHART TYPE</h4><select id="pbi-chart-type" class="custom-input" style="padding:8px; width:auto;"><option value="bar">Bar Chart</option><option value="line">Line Chart</option><option value="pie">Pie Chart</option><option value="doughnut">Doughnut Chart</option></select></div>
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <button class="btn-dash" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9); color: white; flex: 1; justify-content: center; padding: 12px; font-size: 15px;" onclick="window.generatePowerBIReport()">🚀 Generate Advanced Report</button>
                                    <button class="btn-dash success" style="flex: 1; justify-content: center; padding: 12px; font-size: 15px;" onclick="window.exportPBIReport()">📥 Export Report (CSV)</button>
                                </div>
                            </div>
                        </div>
                        
                        <div id="pbi-history-zone" style="display:none; margin-top:30px; border-top:2px dashed #cbd5e1; padding-top:20px;">
                            <h4 style="font-size: 14px; color: #6d28d9; margin-bottom: 15px;">📚 Saved Reports History</h4>
                            <div id="pbi-history-container" style="display:flex; gap:15px; overflow-x:auto; padding-bottom:10px;"></div>
                        </div>
                        <div id="pbi-output-area" style="margin-top: 25px; overflow-x: auto;"><p style="color: #94a3b8; text-align: center; font-style: italic; margin-top: 20px;">Drag fields above and click Generate to see the magic!</p></div>
                        <div class="canvas-wrapper" style="margin-top: 20px; display:none;" id="pbi-chart-wrapper"><canvas id="pbiChartCanvas"></canvas></div>
                        
                        <div id="pbi-student-table-container" style="display:none; margin-top:20px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- 🔥 STUDENT DASHBOARD PREMIUM LAYOUT 🔥 -->
    <div class="dashboard-overlay" id="studentDashboardOverlay" style="flex-direction: column;">
        <div class="dash-header" style="width:100%; border-bottom:1px solid #e2e8f0; background: #fff; z-index: 10;">
            <h2>My Profile</h2>
            <div class="header-actions">
                <button class="btn-dash primary" onclick="window.exportProfilePDF()">📄 Download Profile PDF</button>
                <button class="btn-dash primary" onclick="window.generateIDCard()">🪪 Download ID Card</button>
                <button class="btn-dash warning" id="student-ann-btn" onclick="window.viewAnnouncements()">📢 Announcements<span id="ann-badge" class="ann-badge" style="display:none;"></span></button>
                <button class="btn-dash primary" id="student-events-btn" onclick="window.viewEventsStudent()">📅 Events<span id="ev-badge" class="ann-badge" style="display:none;"></span></button>
                <button class="btn-dash success" onclick="window.requestProfileUpdate()">✉️ Request Update</button>
                <button class="btn-dash light theme-toggle-btn" onclick="window.toggleTheme()">🌙 Dark Mode</button>
                <button class="btn-dash danger" onclick="window.closeDashboards()">🚪 Logout</button>
            </div>
        </div>
        <div class="dash-content" style="background: #f8fafc; overflow-y: auto; flex: 1;">
            <div class="new-profile-wrapper">
                <div class="new-profile-sidebar"><div class="new-profile-photo-container"><img src="" id="s-dash-photo" alt="Profile Photo"></div><div class="new-sidebar-details"><div class="new-sidebar-item"><strong>Name</strong> <span id="s-dash-name-side"></span></div><div class="new-sidebar-item"><strong>Date of Birth</strong> <span id="s-dash-dob-side"></span></div><div class="new-sidebar-item"><strong>Gender</strong> <span id="s-dash-gender-side"></span></div><div class="new-sidebar-item"><strong>Blood Group</strong> <span id="s-dash-blood-side"></span></div><div class="new-sidebar-item"><strong>Address</strong> <span id="s-dash-address-side"></span></div></div><div style="margin-top: 20px; text-align: center;"><span class="status-badge" id="s-dash-status">Active</span></div><div id="s-dash-incharge-box" style="display:none; margin-top:20px; background:#fff7ed; border:1px solid #fed7aa; border-radius:10px; padding:14px;"><div style="color:#9a3412; font-weight:700; font-size:11px; text-transform:uppercase; margin-bottom:6px;">👤 Class Incharge</div><div id="s-dash-incharge-name" style="color:#1e293b; font-weight:700; font-size:14px;"></div><div id="s-dash-incharge-phone" style="color:#64748b; font-size:13px; margin-top:2px;"></div></div></div>
                <div class="new-profile-main">
                    <div class="new-tabs-header"><button class="new-tab-btn active" onclick="window.switchMainTab('s-tab-general', this)">General Information</button><button class="new-tab-btn" onclick="window.switchMainTab('s-tab-academic', this)">Academic Information</button><button class="new-tab-btn" onclick="window.switchMainTab('s-tab-personal', this)">Personal Information</button></div>
                    <div id="s-tab-general" class="new-tab-content active" style="padding:0;"><div style="padding: 25px;"><div class="new-data-grid" id="s-grid-general"></div></div></div>
                    <div id="s-tab-academic" class="new-tab-content" style="padding:0;"><div style="padding: 25px;"><div class="new-data-grid" id="s-grid-academic"></div></div></div>
                    <div id="s-tab-personal" class="new-tab-content" style="padding:0;"><div style="padding: 25px;"><div class="new-data-grid" id="s-grid-personal"></div></div></div>
                </div>
            </div>
        </div>
    </div>
    <!-- 🔥 STUDENT SELF-ENTRY OVERLAY 🔥 -->
    <div class="dashboard-overlay" id="studentEntryOverlay" style="flex-direction: column;">
        <div class="dash-header" style="width:100%; border-bottom:1px solid #e2e8f0; background: #fff; z-index: 10;">
            <h2>Complete Your Profile</h2>
            <div class="header-actions">
                <button class="btn-dash danger" onclick="window.closeDashboards()">🚪 Logout</button>
            </div>
        </div>
        <div class="dash-content" style="background: #f8fafc; overflow-y: auto; flex: 1; padding: 25px;">
            <div style="max-width: 900px; margin: 0 auto;">
                <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Fields marked 🔒 are already saved and can't be changed. Fill in the remaining fields below — you can come back anytime to finish the rest.</p>
                <div class="form-progress-wrapper active" id="se-progress-wrapper"><div class="form-progress-track"><div class="form-progress-fill" id="se-progress-bar"></div></div><div class="form-progress-labels"><span id="se-lbl-1">General</span><span id="se-lbl-2">Academic</span><span id="se-lbl-3">Personal</span><span id="se-lbl-done">Done</span></div></div>
                <form id="student-entry-form" onsubmit="window.submitStudentEntryForm(event)">
                    <div id="se-step-1" class="se-view-section">
                        <h2 class="wizard-title">General <span>Information</span></h2>
                        <div class="form-grid" id="se-fields-general"></div>
                        <div class="nav-buttons"><span></span><button type="button" class="btn-nav btn-next" onclick="window.seGoToStep(2)">Next Step &#8594;</button></div>
                    </div>
                    <div id="se-step-2" class="se-view-section" style="display:none;">
                        <h2 class="wizard-title">Academic <span>Information</span></h2>
                        <div class="form-grid" id="se-fields-academic"></div>
                        <div class="nav-buttons"><button type="button" class="btn-nav" onclick="window.seGoToStep(1)">&#8592; Previous</button><button type="button" class="btn-nav btn-next" onclick="window.seGoToStep(3)">Next Step &#8594;</button></div>
                    </div>
                    <div id="se-step-3" class="se-view-section" style="display:none;">
                        <h2 class="wizard-title">Personal <span>Information</span></h2>
                        <div class="form-grid" id="se-fields-personal"></div>
                        <div class="nav-buttons"><button type="button" class="btn-nav" onclick="window.seGoToStep(2)">&#8592; Previous</button><button type="submit" class="btn-nav btn-submit-final">💾 Save My Details</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- 🔥 ADMIN VIEW STUDENT OVERLAY 🔥 -->
    <div class="dashboard-overlay" id="adminViewStudentOverlay" style="z-index: 9999; flex-direction: column;">
        <div class="dash-header" style="width:100%; border-bottom:1px solid #e2e8f0; background: #fff;">
            <h2>Student Complete Profile</h2>
            <div class="header-actions">
                <button class="btn-dash primary" onclick="window.exportProfilePDF()">📄 Export Profile PDF</button>
                <button class="btn-dash light" onclick="window.showStudentHistory()">🕘 History</button>
                <button class="btn-dash primary" onclick="window.generateIDCard()">🪪 Download ID Card</button>
                <button class="btn-dash light theme-toggle-btn" onclick="window.toggleTheme()">🌙 Dark Mode</button>
                <button class="btn-dash light" onclick="window.closeAdminView()">&#8592; Back to Directory</button>
            </div>
        </div>
        <div class="dash-content" style="background: #f8fafc; overflow-y: auto; flex: 1;">
            <div class="new-profile-wrapper">
                <div class="new-profile-sidebar"><div class="new-profile-photo-container"><img src="" id="av-dash-photo" alt="Profile Photo"></div><div class="new-sidebar-details"><div class="new-sidebar-item"><strong>Name</strong> <span id="av-dash-name-side"></span></div><div class="new-sidebar-item"><strong>Date of Birth</strong> <span id="av-dash-dob-side"></span></div><div class="new-sidebar-item"><strong>Gender</strong> <span id="av-dash-gender-side"></span></div><div class="new-sidebar-item"><strong>Blood Group</strong> <span id="av-dash-blood-side"></span></div><div class="new-sidebar-item"><strong>Address</strong> <span id="av-dash-address-side"></span></div></div><div style="margin-top: 20px; text-align: center;"><span class="status-badge" id="av-dash-status">Active</span></div><div class="quick-nav-list" id="av-quick-list"></div></div>
                <div class="new-profile-main">
                    <div class="new-tabs-header"><button class="new-tab-btn active" onclick="window.switchMainTab('av-tab-general', this)">General Information</button><button class="new-tab-btn" onclick="window.switchMainTab('av-tab-academic', this)">Academic Information</button><button class="new-tab-btn" onclick="window.switchMainTab('av-tab-personal', this)">Personal Information</button></div>
                    <div id="av-tab-general" class="new-tab-content active" style="padding:0;"><div style="padding: 25px;"><div class="new-data-grid" id="av-grid-general"></div></div></div>
                    <div id="av-tab-academic" class="new-tab-content" style="padding:0;"><div style="padding: 25px;"><div class="new-data-grid" id="av-grid-academic"></div></div></div>
                    <div id="av-tab-personal" class="new-tab-content" style="padding:0;"><div style="padding: 25px;"><div class="new-data-grid" id="av-grid-personal"></div></div></div>
                </div>
            </div>
        </div>
    </div>
                <script>
        // ---- Confirm before an accidental refresh/close loses typed-but-unsaved input ----
        window.hasUnsavedChanges = false;
        document.addEventListener('input', function(e) {
            if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') && e.target.closest && e.target.closest('.wizard-card, .reset-card')) {
                window.hasUnsavedChanges = true;
            }
        });
        window.addEventListener('beforeunload', function(e) {
            if (window.hasUnsavedChanges) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        // 🔥 THE FIX: TABLE ROW CLICK BUG OVERRIDE 🔥
        if (!document.getElementById('bug-fix-style')) {
            const fixStyle = document.createElement('style');
            fixStyle.id = 'bug-fix-style';
            fixStyle.innerHTML = ".admin-table tr:hover { transform: none !important; box-shadow: inset 0 0 0 9999px rgba(0,0,0,0.02) !important; } .action-btns button { position: relative; z-index: 50; cursor: pointer; }";
            document.head.appendChild(fixStyle);
        }
        // 1. JSON PARSER
        window.parseServerResponse = function(text) {
            if (!text || text.trim() === '') return null;
            let clean = text.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '').replace(/<!--.*?-->/sg, '').trim();
            try { return JSON.parse(clean); } catch (e) {}
            let startObj = clean.indexOf('{'); let startArr = clean.indexOf('[');
            let start = (startObj !== -1 && startArr !== -1) ? Math.min(startObj, startArr) : Math.max(startObj, startArr);
            if (start === -1) return null;
            let possibleJson = clean.substring(start);
            let endChar = possibleJson.startsWith('[') ? ']' : '}';
            for (let i = possibleJson.length; i > 0; i--) {
                if (possibleJson[i - 1] === endChar) {
                    try { return JSON.parse(possibleJson.substring(0, i)); } catch (err) {}
                }
            }
            return null;
        }
        // 2. GLOBAL VARIABLES
        window.allStudentsData = []; 
        window.currentFilteredData = []; 
        window.currentStudentData = null; 
        window.dynamicChartInstance = null; 
        window.isEditMode = false; 
        window.returnToAdmin = false; 
        window.activeFilters = []; 
        window.isDarkMode = false; 
        window.currentUserType = ''; 
        window.studentLoginMode = 'view'; 
        window.currentDeptName = ''; 
        window.pbiChartInstance = null; 
        window.reportHistory = []; 
        window.currentActiveReportId = null; 
        window.isAnalyticsView = false;
        window.isDragging = false;
        window.formatRelativeTime = function(pastMs) {
            let diff = Date.now() - pastMs;
            let mins = Math.floor(diff / 60000);
            if(mins < 1) return 'Just now';
            if(mins < 60) return mins + 'm ago';
            let hrs = Math.floor(mins / 60);
            if(hrs < 24) return hrs + 'h ago';
            let days = Math.floor(hrs / 24);
            return days + 'd ago';
        };
        // Self-contained "No Photo" avatar (gray silhouette). Does not depend on any external
        // image service, so it always renders even if a third-party placeholder host is down.
        window.NO_PHOTO_IMG = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 150 150'%3E%3Crect width='150' height='150' fill='%23e2e8f0'/%3E%3Ccircle cx='75' cy='58' r='28' fill='%2394a3b8'/%3E%3Cpath d='M75 95c-30 0-45 18-45 35v20h90v-20c0-17-15-35-45-35z' fill='%2394a3b8'/%3E%3C/svg%3E";
        window.handleImgError = function(imgEl) { if(imgEl) { imgEl.onerror = null; imgEl.src = window.NO_PHOTO_IMG; } };
        // Real system activity (student/department/admin/registrar logins), read from the
        // activity_logs table via get_activity_logs.php so it reflects genuine events across
        // every device, not just "last 5 records in the current list".
        window.formatLogTimestamp = function(mysqlTimestamp) {
            if(!mysqlTimestamp) return '';
            let ms = new Date(String(mysqlTimestamp).replace(' ', 'T') + '+05:30').getTime();
            if(isNaN(ms)) return mysqlTimestamp;
            return window.formatRelativeTime(ms);
        };
        // Shows a rolling 15-day window of activity (not just the last 5 events).
        // This is a client-side safety filter — entries older than 15 days are also
        // purged on the server so the activity_logs table itself stays small (see
        // get_activity_logs.php note below).
        window.ACTIVITY_LOG_WINDOW_DAYS = 15;
        window.loadActivityLog = function() {
            let logContainer = document.getElementById('activity-log-container');
            if(!logContainer) return;
            let url = 'get_activity_logs.php?user_type=' + encodeURIComponent(window.currentUserType || 'admin') + '&dept_name=' + encodeURIComponent(window.currentDeptName || '') + window.scopeQuery();
            window.fetchJsonDiag(url).then(logs => {
                if(!Array.isArray(logs)) { throw new Error('Unexpected reply: ' + JSON.stringify(logs).slice(0, 120)); }
                if(!logs || logs.length === 0) {
                    logContainer.innerHTML = '<p style="color:#94a3b8; font-size:13px; font-style:italic;">No recent activity.</p>';
                    return;
                }
                let cutoffMs = Date.now() - (window.ACTIVITY_LOG_WINDOW_DAYS * 24 * 60 * 60 * 1000);
                let icons = { 'Admin': '🔑', 'Department': '🏢', 'Student': '🎓', 'Registrar': '📝' };
                let recent = logs.filter(ev => {
                    let t = ev.timestamp ? new Date(String(ev.timestamp).replace(' ', 'T') + '+05:30').getTime() : NaN;
                    return !isNaN(t) && t >= cutoffMs;
                });
                if(recent.length === 0) {
                    logContainer.innerHTML = '<p style="color:#94a3b8; font-size:13px; font-style:italic;">No activity in the last 15 days.</p>';
                    return;
                }
                logContainer.innerHTML = recent.map((ev, idx) => {
                    let icon = icons[ev.user_type] || '🔔';
                    let timeStr = window.formatLogTimestamp(ev.timestamp);
                    let delay = Math.min(idx * 0.05, 0.5).toFixed(2);
                    return '<div class="log-item" style="animation-delay:' + delay + 's;"><span class="log-text">' + icon + ' ' + (ev.action || 'Activity') + ' <span style="color:#94a3b8; font-weight:600;">(' + (ev.user_id || '') + ')</span></span><span class="log-time">' + timeStr + '</span></div>';
                }).join('');
            }).catch((err) => { window.activityLoadDetail = String((err && err.message) || err);
                logContainer.innerHTML = '<p style="color:#94a3b8; font-size:13px; font-style:italic;">Could not load activity right now. If this keeps happening, open check_install.php on your site.<br><small>' + window.escDiag(window.activityLoadDetail) + '</small></p>';
            });
        };
        window.downloadCSV = function(csvString, filename) {
            let blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
            let url = URL.createObjectURL(blob);
            let dlLink = document.createElement("a");
            dlLink.setAttribute("href", url);
            dlLink.setAttribute("download", filename);
            document.body.appendChild(dlLink);
            dlLink.click();
            dlLink.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        };
        
        window.SYS_FIELDS = { 'reg_no':'Register Number', 'application_no':'Application Number', 'batch_year':'Batch Year', 'year_of_study':'Year of Study', 'department_name':'Department Name', 'student_status':'Student Status', 'mode_of_edu':'Mode of Education', 'mode_of_mgmt':'Mode of Management', 'section':'Section', 'medium':'Medium', 'part1_lang':'Part 1 Language', 'hosteller':'Hosteller (Yes/No)', 'transport_mode':'Transport Mode', 'special_cat_status':'Special Category', 'special_cat_type':'Special Category Type', 'dob':'Date of Birth', 'name':'Student Name', 'gender':'Gender', 'blood_group':'Blood Group', 'phone':'Phone Number', 'email':'Email ID', 'nationality':'Nationality', 'aadhaar_no':'Aadhaar Number', 'community':'Community', 'caste':'Caste', 'religion':'Religion', 'nativity':'Nativity', 'mother_tongue':'Mother Tongue', 'first_graduate':'First Graduate', 'umis_id':'UMIS ID', 'emis_id':'EMIS ID', 'abcd_id':'ABCD ID', 'voter_id_photo':'Voter ID Document', 'extra_curr':'Extra Curricular', 'place_willing':'Place Willing', 'passport':'Passport', 'admission_mode':'Mode of Admission', 'language_known':'Language Known', 'why_college':'Why Choose College', 'mark_10':'10th Mark', 'total_mark_10':'10th Total Mark', 'pct_10':'10th Percentage (%)', 'school_10':'10th School Name', 'district_10':'10th District', 'board_10':'10th Board', 'mark_12':'12th Mark', 'total_mark_12':'12th Total Mark', 'pct_12':'12th Percentage (%)', 'school_12':'12th School Name', 'district_12':'12th District', 'board_12':'12th Board', 'parent_status':'Parent Status', 'guardian_name':'Guardian Name', 'guardian_ph':'Guardian Phone', 'guardian_place':'Guardian Place', 'father_name':"Father's Name", 'father_qual':"Father's Qualification", 'father_email':"Father's Email", 'mother_name':"Mother's Name", 'mother_qual':"Mother's Qualification", 'mother_email':"Mother's Email", 'taluk':'Taluk', 'siblings':'Siblings', 'sibling_name':'Sibling Name', 'sibling_status':'Sibling Status', 'sibling_dept':'Sibling Dept', 'sibling_year':'Sibling Year', 'sibling_batch':'Sibling Batch', 'marital_status':'Marital Status', 'address':'Address', 'area':'Area Name', 'city':'City', 'state':'State', 'pincode':'Pincode', 'country':'Country' };
        // 🔥 BUTTON FUNCTIONS (Edit, View, Delete, Dept, Add Student) 🔥
        window.openDeptLogin = function() { bootstrap.Modal.getOrCreateInstance(document.getElementById('deptLoginModal'), {backdrop:'static', keyboard:false}).show(); };
        // Closes a Bootstrap pop-up. If it ever fails to finish closing (a rare animation timing issue), finish the job,
        // otherwise the dashboard stays dimmed behind an invisible pop-up that steals the keyboard from every form.
        window.closeLoginModal = function(id) {
            let el = document.getElementById(id); if(!el) return;
            let inst = bootstrap.Modal.getInstance(el);
            if(inst) { try { inst.hide(); } catch(e) {} }
            setTimeout(function() {
                if(!el.classList.contains('show')) return;
                el.classList.remove('show'); el.style.display = 'none'; el.setAttribute('aria-hidden', 'true'); el.removeAttribute('aria-modal'); el.removeAttribute('role');
                document.querySelectorAll('.modal-backdrop').forEach(function(b) { b.remove(); });
                document.body.classList.remove('modal-open'); document.body.style.removeProperty('overflow'); document.body.style.removeProperty('padding-right');
                if(inst) { try { inst.dispose(); } catch(e) {} }
            }, 700);
        };
        window.closeDeptLogin = function() { window.closeLoginModal('deptLoginModal'); };
        window.openStaffLogin = function() { bootstrap.Modal.getOrCreateInstance(document.getElementById('staffLoginModal'), {backdrop:'static', keyboard:false}).show(); };
        window.closeStaffLogin = function() { window.closeLoginModal('staffLoginModal'); };
        window.populateDeptDropdown = function() {
            let sel = document.getElementById('department_name_select');
            let hidden = document.getElementById('department_name_hidden');
            if(!sel || !hidden) return;
            // allStudentsData is only loaded after an admin logs in — but this
            // dropdown is also used by the public "Register Student" wizard,
            // reachable straight from the login page with no admin session at
            // all, where allStudentsData is always empty. Seed from the known
            // department list first so the dropdown is never empty, then merge
            // in anything extra found in allStudentsData when it IS available.
            let names = new Set(window.STUDENT_ENTRY_DEPARTMENTS || []);
            (window.allStudentsData || []).forEach(function(s) { if(s.department_name && s.department_name.trim() !== '') names.add(s.department_name.trim()); });
            let sorted = Array.from(names).sort();
            let current = hidden.value || '';
            let optionsHtml = '<option value="">Select Department</option>';
            sorted.forEach(function(d) { optionsHtml += '<option value="' + d.replace(/"/g, '&quot;') + '">' + d + '</option>'; });
            if(current && sorted.indexOf(current) === -1) { optionsHtml += '<option value="' + current.replace(/"/g, '&quot;') + '">' + current + '</option>'; }
            optionsHtml += '<option value="__new__">+ Add New Department</option>';
            sel.innerHTML = optionsHtml;
            sel.value = current;
            let newInput = document.getElementById('department_name_new_input');
            if(newInput) newInput.style.display = 'none';
            // Refresh from the live departments table so newly created
            // departments (with zero students so far) show up too, without
            // waiting for a full page reload.
            fetch('get_all_departments.php')
                .then(function(res) { return res.text(); })
                .then(function(text) {
                    let liveNames;
                    try { liveNames = JSON.parse(text); } catch(err) { return; }
                    if(!Array.isArray(liveNames) || liveNames.length === 0) return;
                    let changed = false;
                    liveNames.forEach(function(n) {
                        if(n && window.STUDENT_ENTRY_DEPARTMENTS.indexOf(n) === -1) {
                            window.STUDENT_ENTRY_DEPARTMENTS.push(n);
                            changed = true;
                        }
                    });
                    if(changed) {
                        let selNow = document.getElementById('department_name_select');
                        let hiddenNow = document.getElementById('department_name_hidden');
                        if(!selNow || !hiddenNow) return;
                        let keepCurrent = hiddenNow.value || selNow.value || '';
                        let namesNow = new Set(window.STUDENT_ENTRY_DEPARTMENTS || []);
                        (window.allStudentsData || []).forEach(function(s) { if(s.department_name && s.department_name.trim() !== '') namesNow.add(s.department_name.trim()); });
                        let sortedNow = Array.from(namesNow).sort();
                        let html2 = '<option value="">Select Department</option>';
                        sortedNow.forEach(function(d) { html2 += '<option value="' + d.replace(/"/g, '&quot;') + '">' + d + '</option>'; });
                        if(keepCurrent && sortedNow.indexOf(keepCurrent) === -1) { html2 += '<option value="' + keepCurrent.replace(/"/g, '&quot;') + '">' + keepCurrent + '</option>'; }
                        html2 += '<option value="__new__">+ Add New Department</option>';
                        selNow.innerHTML = html2;
                        selNow.value = keepCurrent;
                    }
                })
                .catch(function() { /* offline or endpoint missing — static list still works */ });
        };
        window.handleDeptSelectChange = function(sel) {
            let newInput = document.getElementById('department_name_new_input');
            let hidden = document.getElementById('department_name_hidden');
            if(!newInput || !hidden) return;
            if(sel.value === '__new__') {
                newInput.style.display = 'block';
                newInput.value = '';
                hidden.value = '';
                newInput.focus();
            } else {
                newInput.style.display = 'none';
                hidden.value = sel.value;
            }
        };
        window.syncDeptHidden = function() {
            let newInput = document.getElementById('department_name_new_input');
            let hidden = document.getElementById('department_name_hidden');
            if(newInput && hidden) hidden.value = newInput.value.trim();
        };
        window.updateYearOptions = function(courseLevel) {
            let sel = document.getElementById('year_of_study_select');
            if(!sel) return;
            let currentVal = sel.value;
            let opts = [['', 'Select']];
            if(courseLevel === 'UG') {
                opts = opts.concat([['1','1st Year'], ['2','2nd Year'], ['3','3rd Year']]);
            } else if(courseLevel === 'PG') {
                opts = opts.concat([['1','1st Year'], ['2','2nd Year']]);
            } else {
                opts = opts.concat([['1','1st Year'], ['2','2nd Year'], ['3','3rd Year'], ['4','4th Year'], ['5','5th Year']]);
            }
            sel.innerHTML = opts.map(function(o) { return '<option value="' + o[0] + '">' + o[1] + '</option>'; }).join('');
            if(opts.some(function(o) { return o[0] === currentVal; })) sel.value = currentVal;
        };
        window.openAddDeptModal = function() { bootstrap.Modal.getOrCreateInstance(document.getElementById('addDeptModal'), {backdrop:'static', keyboard:false}).show(); };
        window.closeAddDeptModal = function() { bootstrap.Modal.getInstance(document.getElementById('addDeptModal'))?.hide(); document.getElementById('new-dept-form').reset(); };
        window.saveNewDepartment = function(e) {
            e.preventDefault();
            let deptName = document.getElementById('new_dept_name').value.trim();
            let deptUser = document.getElementById('new_dept_user').value.trim();
            let deptEmail = document.getElementById('new_dept_email').value.trim();
            let deptPass = document.getElementById('new_dept_pass').value.trim();
            if(!deptName || !deptUser || !deptEmail || !deptPass) {
                Swal.fire('Error', 'Please fill all fields.', 'error');
                return;
            }
            let fd = new FormData();
            fd.append('dept_name', deptName);
            fd.append('dept_user', deptUser);
            fd.append('dept_email', deptEmail);
            fd.append('dept_pass', deptPass);
            Swal.fire({ title: 'Creating Department...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            fetch('add_new_dept.php', { method: 'POST', body: fd })
                .then(res => res.text())
                .then(data => {
                    data = data.trim();
                    if(data === 'Success') {
                        Swal.fire('Success', 'Department created.', 'success');
                        window.closeAddDeptModal();
                        if(typeof window.refreshAdminData === 'function') window.refreshAdminData();
                    } else {
                        Swal.fire('Error', data.replace('Error: ', '') || 'Could not create department.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Server error. Please try again.', 'error');
                });
        };
        window.openStaffAccountModal = function(lockDept) {
            let sel = document.getElementById('new_staff_dept');
            let effectiveLock = lockDept || ((window.currentUserType === 'department' && window.currentDeptName) ? window.currentDeptName : '');
            if(sel) {
                if(effectiveLock) {
                    sel.innerHTML = '<option value="' + effectiveLock + '" selected>' + effectiveLock + '</option>';
                    sel.disabled = true;
                    sel.style.cssText += 'background:#f1f5f9; color:#64748b; cursor:not-allowed;';
                } else {
                    let depts = window.STUDENT_ENTRY_DEPARTMENTS || [];
                    sel.innerHTML = '<option value="">Select Department</option>' + depts.map(function(d) { return '<option value="' + d + '">' + d + '</option>'; }).join('');
                    sel.disabled = false;
                    sel.style.background = ''; sel.style.color = ''; sel.style.cursor = '';
                }
            }
            bootstrap.Modal.getOrCreateInstance(document.getElementById('staffAccountModal'), {backdrop:'static', keyboard:false}).show();
        };
        window.closeStaffAccountModal = function() { bootstrap.Modal.getInstance(document.getElementById('staffAccountModal'))?.hide(); document.getElementById('new-staff-form').reset(); };
        window.renderStaffDashboard = function() {
            let dept = window.currentStaffDept || '';
            let yr = window.currentStaffYear || '';
            let sec = window.currentStaffSection || '';
            let students = (window.allStudentsData || []).filter(function(s) {
                let d = s.department_name && s.department_name.trim() === dept.trim();
                let y = s.year_of_study ? String(s.year_of_study).trim() : '';
                let se = s.section && s.section.trim() !== '' ? s.section.trim() : 'Unassigned';
                return d && y === yr && se === sec;
            });
            let title = document.getElementById('staffDashTitle');
            let subtitle = document.getElementById('staffDashSubtitle');
            if(title) title.innerText = (window.currentStaffName ? window.currentStaffName + ' — ' : '') + (dept || 'Staff');
            if(subtitle) subtitle.innerText = (window.YEAR_LABELS[yr] || yr + ' Year') + ' • Section ' + sec + ' • ' + students.length + ' student' + (students.length === 1 ? '' : 's');
            let container = document.getElementById('staffStudentListContainer');
            if(container) {
                if(students.length === 0) {
                    container.innerHTML = '<div style="text-align:center; padding:40px; color:#94a3b8; font-weight:600;">No students found for this class yet.</div>';
                } else {
                    let rows = students.map(function(s, i) {
                        return '<tr style="border-bottom:1px solid #f1f5f9;">' +
                               '<td style="padding:10px; color:#94a3b8; font-size:12px;">' + (i + 1) + '</td>' +
                               '<td style="padding:10px; font-weight:700; color:#1e293b;">' + (s.name || 'Unnamed') + '</td>' +
                               '<td style="padding:10px; color:#475569;">' + (s.reg_no || '-') + '</td>' +
                               '<td style="padding:10px; color:#475569;">' + (s.gender || '-') + '</td>' +
                               '<td style="padding:10px; color:#475569;">' + (s.phone || '-') + '</td>' +
                               '</tr>';
                    }).join('');
                    container.innerHTML = '<div style="overflow-x:auto;"><table style="width:100%; border-collapse:collapse; font-size:13px;">' +
                                           '<thead><tr style="border-bottom:2px solid #e2e8f0;"><th style="padding:10px; text-align:left; color:#64748b; font-size:11px; text-transform:uppercase;">#</th><th style="padding:10px; text-align:left; color:#64748b; font-size:11px; text-transform:uppercase;">Name</th><th style="padding:10px; text-align:left; color:#64748b; font-size:11px; text-transform:uppercase;">Reg No</th><th style="padding:10px; text-align:left; color:#64748b; font-size:11px; text-transform:uppercase;">Gender</th><th style="padding:10px; text-align:left; color:#64748b; font-size:11px; text-transform:uppercase;">Mobile</th></tr></thead>' +
                                           '<tbody>' + rows + '</tbody></table></div>';
                }
            }
            let overlay = document.getElementById('staffDashboardOverlay');
            if(overlay) overlay.style.display = 'block';
        };
        window.staffLogout = function() {
            Swal.fire({ title: 'Logging out...', icon: 'success', timer: 1000, showConfirmButton: false }).then(() => { window.finishLogout(); });
        };
        window.saveStaffAccount = function(e) {
            e.preventDefault();
            let staffName = document.getElementById('new_staff_name').value.trim();
            let staffPhone = document.getElementById('new_staff_phone').value.trim();
            let staffUser = document.getElementById('new_staff_user').value.trim();
            let staffPass = document.getElementById('new_staff_pass').value.trim();
            let staffDept = document.getElementById('new_staff_dept').value;
            let staffYear = document.getElementById('new_staff_year').value;
            let staffSection = document.getElementById('new_staff_section').value;
            if(!staffName || !staffUser || !staffPass || !staffDept || !staffYear || !staffSection) {
                Swal.fire('Error', 'Please fill all fields.', 'error');
                return;
            }
            let fd = new FormData();
            fd.append('staff_name', staffName);
            fd.append('staff_phone', staffPhone);
            fd.append('staff_user', staffUser);
            fd.append('staff_pass', staffPass);
            fd.append('department_name', staffDept);
            fd.append('year_of_study', staffYear);
            fd.append('section', staffSection);
            Swal.fire({ title: 'Creating Staff Login...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            fetch('add_staff_account.php', { method: 'POST', body: fd })
                .then(res => res.text())
                .then(data => {
                    data = data.trim();
                    if(data === 'Success') {
                        Swal.fire('Success', 'Staff login created.', 'success');
                        window.closeStaffAccountModal();
                        window.loadAllStaffData();
                    } else {
                        Swal.fire('Error', data.replace('Error: ', '') || 'Could not create staff login.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Server error. Please try again.', 'error');
                });
        };
        window.updateStaffAccount = function(e) {
            e.preventDefault();
            let currentUser = document.getElementById('edit_staff_current_user').value.trim();
            let newUser = document.getElementById('edit_staff_new_user').value.trim();
            let newPass = document.getElementById('edit_staff_new_pass').value.trim();
            let newPhone = document.getElementById('edit_staff_new_phone').value.trim();
            if(!currentUser) { Swal.fire('Error', 'Enter the current username.', 'error'); return; }
            if(!newUser && !newPass && !newPhone) { Swal.fire('Error', 'Enter a new username, password, or phone number to change.', 'error'); return; }
            if(window.currentUserType === 'department' && window.currentDeptName) {
                let match = (window.allStaffData || []).find(function(st) { return st.username === currentUser; });
                if(!match || !match.department_name || match.department_name.trim() !== window.currentDeptName.trim()) {
                    Swal.fire('Error', 'That username isn\'t a staff login in your department.', 'error');
                    return;
                }
            }
            let fd = new FormData();
            fd.append('action', 'update');
            fd.append('current_user', currentUser);
            if(newUser) fd.append('staff_user', newUser);
            if(newPass) fd.append('staff_pass', newPass);
            if(newPhone) fd.append('staff_phone', newPhone);
            Swal.fire({ title: 'Updating Staff Login...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            fetch('add_staff_account.php', { method: 'POST', body: fd })
                .then(res => res.text())
                .then(data => {
                    data = data.trim();
                    if(data === 'Success') {
                        Swal.fire('Updated', 'Staff login updated.', 'success');
                        document.getElementById('edit-staff-form').reset();
                        window.loadAllStaffData();
                    } else {
                        Swal.fire('Error', data.replace('Error: ', '') || 'Could not update staff login.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Server error. Please try again.', 'error');
                });
        };
        window.openDeleteDeptModal = function() {
            let depts = {};
            (window.allStudentsData || []).forEach(s => {
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                if(d === 'Unassigned') return;
                if(!depts[d]) depts[d] = 0;
                depts[d]++;
            });
            let deptNames = Object.keys(depts).sort();
            if(deptNames.length === 0) {
                Swal.fire('No Departments', 'There are no departments available to delete.', 'info');
                return;
            }
            let listHtml = deptNames.map(d =>
                '<div style="display:flex; justify-content:space-between; align-items:center; padding:12px; border-bottom:1px solid #e2e8f0;"><div style="text-align:left;"><strong style="color:#1e293b;">' + d + '</strong><div style="font-size:12px; color:#64748b;">' + depts[d] + ' student(s)</div></div><button type="button" class="btn-delete-dept-row" data-dept="' + d.replace(/"/g, '&quot;') + '" style="background:#fee2e2; color:#ef4444; border:none; padding:8px 14px; border-radius:8px; font-weight:700; cursor:pointer;">🗑️ Delete</button></div>'
            ).join('');
            Swal.fire({
                title: '🗑️ Delete Department',
                html: '<p style="color:#64748b; font-size:13px; margin-bottom:10px; text-align:left;">Select a department below to permanently remove it.</p><div style="max-height:320px; overflow-y:auto;">' + listHtml + '</div>',
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Close',
                width: '480px',
                didOpen: () => {
                    document.querySelectorAll('.btn-delete-dept-row').forEach(btn => {
                        btn.addEventListener('click', function() { window.confirmDeleteDepartment(this.getAttribute('data-dept')); });
                    });
                }
            });
        };
        window.confirmDeleteDepartment = function(deptName) {
            Swal.fire({
                title: 'Are you sure?',
                html: 'This will permanently delete <strong>' + deptName + '</strong> and cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if(result.isConfirmed) {
                    // Backup first: download every field for every student in
                    // this department as a CSV (opens fine in Excel) before
                    // the department (and its students) get deleted.
                    let deptStudents = (window.allStudentsData || []).filter(x => {
                        let d = x.department_name && x.department_name.trim() !== '' ? x.department_name.trim() : 'Unassigned';
                        return d === deptName;
                    });
                    if(deptStudents.length > 0) {
                        let allFieldKeys = Object.keys(window.SYS_FIELDS || {});
                        let headerRow = allFieldKeys.map(f => window.SYS_FIELDS[f] || f).join(",");
                        let csvContent = headerRow + "\n";
                        deptStudents.forEach(r => {
                            let rowData = allFieldKeys.map(f => '"' + (r[f] !== undefined && r[f] !== null ? r[f].toString().replace(/"/g, '""') : '') + '"').join(",");
                            csvContent += rowData + "\n";
                        });
                        let safeDeptName = deptName.replace(/[^a-zA-Z0-9]/g, '_');
                        let dateStamp = new Date().toISOString().slice(0, 10);
                        window.downloadCSV(csvContent, 'Backup_' + safeDeptName + '_' + dateStamp + '.csv');
                    }
                    let fd = new FormData();
                    fd.append('dept_name', deptName);
                    fetch('delete_department.php', { method: 'POST', body: fd }).then(res => res.text()).then(data => {
                        if(data.trim() === 'Success') {
                            Swal.fire('Deleted!', 'Department removed. A backup CSV was downloaded to your device.', 'success');
                            window.refreshAdminData();
                        } else {
                            window.allStudentsData = (window.allStudentsData || []).filter(x => {
                                let d = x.department_name && x.department_name.trim() !== '' ? x.department_name.trim() : 'Unassigned';
                                return d !== deptName;
                            });
                            window.currentFilteredData = window.allStudentsData;
                            window.applyFilters();
                            if(typeof window.renderDeptCards === 'function') window.renderDeptCards();
                            Swal.fire('Deleted (Simulated)!', 'Department removed from UI.', 'success');
                        }
                    }).catch(() => {
                        window.allStudentsData = (window.allStudentsData || []).filter(x => {
                            let d = x.department_name && x.department_name.trim() !== '' ? x.department_name.trim() : 'Unassigned';
                            return d !== deptName;
                        });
                        window.currentFilteredData = window.allStudentsData;
                        window.applyFilters();
                        if(typeof window.renderDeptCards === 'function') window.renderDeptCards();
                        Swal.fire('Deleted (Simulated)!', 'Department removed from UI.', 'success');
                    });
                }
            });
        };
        window.openAddPanel = function() { window.isEditMode = false; let title = document.getElementById('wizard-main-title'); if(title) title.innerHTML = 'Add <span>New Student</span>'; let form = document.getElementById('add-student-form'); if(form) form.reset(); let deptHidden = document.getElementById('department_name_hidden'); if(deptHidden) deptHidden.value = ''; window.populateDeptDropdown();
            if(window.currentUserType === 'staff') {
                let lockedStyle = 'background:#f1f5f9; color:#64748b; cursor:not-allowed;';
                let deptSel = document.getElementById('department_name_select');
                let deptNewInput = document.getElementById('department_name_new_input');
                let yearSel = document.getElementById('year_of_study_select');
                let sectionInput = document.getElementById('section_input');
                if(deptSel) { deptSel.innerHTML = '<option value="' + window.currentStaffDept + '" selected>' + window.currentStaffDept + '</option>'; deptSel.disabled = true; deptSel.style.cssText += lockedStyle; }
                if(deptNewInput) deptNewInput.style.display = 'none';
                if(deptHidden) deptHidden.value = window.currentStaffDept;
                if(yearSel) { yearSel.innerHTML = '<option value="' + window.currentStaffYear + '" selected>' + (window.YEAR_LABELS[window.currentStaffYear] || window.currentStaffYear + ' Year') + '</option>'; yearSel.style.cssText += lockedStyle; yearSel.style.pointerEvents = 'none'; }
                if(sectionInput) { sectionInput.value = window.currentStaffSection; sectionInput.readOnly = true; sectionInput.style.cssText += lockedStyle; }
            }
            document.getElementById('addStudentPanel').classList.add('active'); window.goToStep(0); };
        window.closeSlidingPanel = function() { document.getElementById('addStudentPanel').classList.remove('active'); };
        window.goToStep = function(step) { document.querySelectorAll('.view-section').forEach(el => el.classList.remove('active-view')); if(step === 0) { let menu = document.getElementById('view-menu'); if(menu) menu.classList.add('active-view'); let backBtn = document.getElementById('backToMenuBtn'); if(backBtn) backBtn.style.display = 'none'; } else { let targetStep = document.getElementById('view-step-' + step); if(targetStep) targetStep.classList.add('active-view'); let backBtn = document.getElementById('backToMenuBtn'); if(backBtn) backBtn.style.display = 'block'; } /* Progress bar: #wizard-progress-wrapper is display:none until '.active' is added; this mirrors the working seGoToStep() pattern below, which the wizard's own goToStep never had. */ let progressWrap = document.getElementById('wizard-progress-wrapper'); if(progressWrap) progressWrap.classList.toggle('active', step > 0); if(step > 0) { let pct = ((step - 1) / 3) * 100; let bar = document.getElementById('wizard-progress-bar'); if(bar) bar.style.width = pct + '%'; document.querySelectorAll('#wizard-progress-wrapper .form-progress-labels span').forEach(function(el, idx) { el.classList.toggle('active-label', idx === (step - 1)); }); } };
        window.viewStudent = function(reg_no) { const s = window.allStudentsData.find(x => String(x.reg_no) === String(reg_no)); if(s) { window.currentStudentData = s; window.fillProfileUI(s, 'av-'); document.getElementById('adminViewStudentOverlay').classList.add('active'); window.switchMainTab('av-tab-general', document.querySelector('#adminViewStudentOverlay .new-tab-btn')); window.renderAdminQuickNav(String(s.reg_no).trim()); } };
        window.renderAdminQuickNav = function(activeRegNo) {
            let list = document.getElementById('av-quick-list');
            if(!list) return;
            let data = (window.currentFilteredData && window.currentFilteredData.length) ? window.currentFilteredData : (window.allStudentsData || []);
            let label = '<div style="font-size:11px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px; margin-bottom:5px;">Other Students</div>';
            list.innerHTML = label + data.map(function(st) {
                let reg = String(st.reg_no || '').trim();
                let pic = (st.photo_path && String(st.photo_path).trim() !== '' && String(st.photo_path) !== 'null' && String(st.photo_path) !== 'undefined') ? st.photo_path : window.NO_PHOTO_IMG;
                let activeCls = (reg === activeRegNo) ? ' active' : '';
                return '<div class="quick-nav-item' + activeCls + '" onclick="window.viewStudent(\'' + reg + '\')"><img class="quick-nav-img" src="' + pic + '" onerror="window.handleImgError(this)"><div class="quick-nav-info"><h5>' + (st.name || '-') + '</h5><p>' + reg + '</p></div></div>';
            }).join('');
        };
        window.closeAdminView = function() { document.getElementById('adminViewStudentOverlay').classList.remove('active'); };
        window.editStudent = function(reg_no) { const s = window.allStudentsData.find(x => String(x.reg_no) === String(reg_no)); if(s) { window.isEditMode = true; window.currentStudentData = s; let title = document.getElementById('wizard-main-title'); if(title) title.innerHTML = 'Edit <span>Student</span>'; for (let key in s) { let el = document.querySelector('#add-student-form [name="' + key + '"]'); if(el && el.type !== 'file') { el.value = s[key] || ''; } } let origRegEl = document.getElementById('original_reg_no'); if(origRegEl) origRegEl.value = s.reg_no || ''; window.populateDeptDropdown(); document.getElementById('addStudentPanel').classList.add('active'); window.goToStep(1); } };
        window.deleteStudent = function(reg_no) { Swal.fire({ title: 'Are you sure?', text: "You won't be able to revert this!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8', confirmButtonText: 'Yes, delete it!' }).then((result) => { if (result.isConfirmed) { let fd = new FormData(); fd.append('reg_no', reg_no); fetch('delete_student.php', { method: 'POST', body: fd }).then(res => res.text()).then(data => { if(data.trim() === 'Success') { Swal.fire('Deleted!', 'Record deleted.', 'success'); window.refreshAdminData(); } else { Swal.fire('Deleted (Simulated)!', 'Record removed from UI.', 'success'); window.allStudentsData = window.allStudentsData.filter(x => String(x.reg_no) !== String(reg_no)); window.applyFilters(); } }).catch(() => { Swal.fire('Deleted (Simulated)!', 'Record removed from UI.', 'success'); window.allStudentsData = window.allStudentsData.filter(x => String(x.reg_no) !== String(reg_no)); window.applyFilters(); }); } }); };
        window.switchMainTab = function(tabId, btn) { let parent = btn.closest('.new-profile-main'); parent.querySelectorAll('.new-tab-btn').forEach(b => b.classList.remove('active')); parent.querySelectorAll('.new-tab-content').forEach(c => c.classList.remove('active')); btn.classList.add('active'); document.getElementById(tabId).classList.add('active'); };
        window.toggleTheme = function() { window.isDarkMode = !window.isDarkMode; if(window.isDarkMode) { document.documentElement.classList.add('dark-mode-active'); document.body.classList.add('dark-mode-active'); } else { document.documentElement.classList.remove('dark-mode-active'); document.body.classList.remove('dark-mode-active'); } if(window.dynamicChartInstance) window.buildCustomChart(window.currentFilteredData); };
        window.exportPBIReport = function() {
            let table = document.getElementById('pbi-export-table');
            if(!table) { Swal.fire('No Report Yet', 'Please generate a report first, then export.', 'warning'); return; }
            let csvContent = "";
            table.querySelectorAll('tr').forEach(row => {
                let cols = row.querySelectorAll('th, td');
                let rowData = Array.from(cols).map(col => '"' + col.innerText.replace(/"/g, '""').replace(/\s+/g, ' ').trim() + '"').join(",");
                csvContent += rowData + "\n";
            });
            window.downloadCSV(csvContent, "Custom_Report.csv");
            Swal.fire('Exported! 📥', 'Report exported as CSV successfully.', 'success');
        };
        window.exportPBIStudentList = function(id) {
            let r = (window.reportHistory || []).find(x => x.id === id);
            if(!r || !r.filteredStudents || r.filteredStudents.length === 0) { Swal.fire('No Data', 'No students available to export for this report.', 'warning'); return; }
            let csvContent = "Reg No,Name,Department,Year of Study,Batch Year\n";
            r.filteredStudents.forEach(st => {
                let rowData = ['"' + (st.reg_no || '') + '"', '"' + (st.name || '').toString().replace(/"/g, '""') + '"', '"' + (st.department_name || '').toString().replace(/"/g, '""') + '"', '"' + (st.year_of_study || '') + '"', '"' + (st.batch_year || '') + '"'].join(",");
                csvContent += rowData + "\n";
            });
            window.downloadCSV(csvContent, "Report_Student_List.csv");
            Swal.fire('Exported! 📥', 'Student list exported as CSV successfully.', 'success');
        };
        // 3. WINDOW ONLOAD
        window.onload = () => {
            if (window.history.replaceState) { window.history.replaceState(null, null, window.location.pathname); } 
            
            let forms = ['admin-login-form', 'student-login-form', 'registrar-login-form', 'dept-login-form'];
            forms.forEach(f => { let el = document.getElementById(f); if(el) el.reset(); });
            const fFilter = document.getElementById('adv-filter-field'); 
            const fX = document.getElementById('chart-x-axis'); 
            const fY = document.getElementById('chart-y-axis'); 
            
            if(fFilter && fX && fY) {
                // "Value Average" only makes sense for genuinely numeric fields — averaging a text
                // field like Department Name or Email produces no usable number, so only offer it
                // for fields that are actually numbers (marks/percentages).
                const numericAvgFields = ['mark_10', 'total_mark_10', 'pct_10', 'mark_12', 'total_mark_12', 'pct_12'];
                for(const key in window.SYS_FIELDS) { 
                    fFilter.add(new Option(window.SYS_FIELDS[key], key)); 
                    fX.add(new Option(window.SYS_FIELDS[key], key)); 
                    if(numericAvgFields.includes(key)) { fY.add(new Option("Value Average: " + window.SYS_FIELDS[key], key)); }
                }
            }
            
            try {
                if(typeof Sortable !== 'undefined') {
                    const dragOptions = {
                        animation: 150, 
                        group: 'dashboard-cards',
                        ghostClass: 'sortable-ghost', 
                        handle: '.drag-handle-icon',
                        onStart: function() { window.isDragging = true; },
                        onEnd: function() { setTimeout(() => { window.isDragging = false; }, 200); }
                    };
                    
                    let sortContainers = ['sortable-stats', 'sortable-gender', 'sortable-facilities', 'sortable-demographics', 'sortable-school-bg', 'sortable-widgets'];
                    sortContainers.forEach(id => {
                        let el = document.getElementById(id);
                        if(el) new Sortable(el, dragOptions);
                    });
                }
                
                if(typeof window.initPBI === 'function') window.initPBI(); 
                if(typeof window.populatePBIFields === 'function') window.populatePBIFields();
            } catch(err) { console.log('Sortable error:', err); }
            
            let panelLeft = document.getElementById('panel-left-container');
            let btnGotoStu = document.getElementById('goToStudentBtn');
            let btnGotoAdm = document.getElementById('goToAdminBtn');
            if(btnGotoStu && panelLeft) btnGotoStu.addEventListener('click', () => { window.studentLoginMode = 'view'; panelLeft.classList.add('show-student-mode'); }); 
            if(btnGotoAdm && panelLeft) btnGotoAdm.addEventListener('click', () => panelLeft.classList.remove('show-student-mode'));
            let btnGotoStuEntry1 = document.getElementById('goToStudentEntryBtn1');
            let btnGotoStuEntry2 = document.getElementById('goToStudentEntryBtn2');
            if(btnGotoStuEntry1 && panelLeft) btnGotoStuEntry1.addEventListener('click', () => { window.studentLoginMode = 'entry'; panelLeft.classList.add('show-student-mode'); });
            if(btnGotoStuEntry2 && panelLeft) btnGotoStuEntry2.addEventListener('click', () => { window.studentLoginMode = 'entry'; });
            
            let togAdmPwd = document.getElementById('toggle-admin-password');
            if(togAdmPwd) togAdmPwd.addEventListener('click', function() { const pwd = document.getElementById('admin-password'); if(pwd) pwd.type = pwd.type === 'password' ? 'text' : 'password'; }); 
            let togStuPwd = document.getElementById('toggle-student-password');
            if(togStuPwd) togStuPwd.addEventListener('click', function() { const pwd = document.getElementById('student-password'); if(pwd) pwd.type = pwd.type === 'password' ? 'text' : 'password'; }); 
            let togRegPwd = document.getElementById('toggle-reg-password');
            if(togRegPwd) togRegPwd.addEventListener('click', function() { const pwd = document.getElementById('reg-password'); if(pwd) pwd.type = pwd.type === 'password' ? 'text' : 'password'; }); 
            let togDeptPwd = document.getElementById('toggle-dept-password');
            if(togDeptPwd) togDeptPwd.addEventListener('click', function() { const pwd = document.getElementById('dept-password'); if(pwd) pwd.type = pwd.type === 'password' ? 'text' : 'password'; });
            let togStaffPwd = document.getElementById('toggle-staff-password');
            if(togStaffPwd) togStaffPwd.addEventListener('click', function() { const pwd = document.getElementById('staff-password'); if(pwd) pwd.type = pwd.type === 'password' ? 'text' : 'password'; });
            
            document.querySelectorAll('.openSlideBtn').forEach(btn => btn.addEventListener('click', window.openAddPanel));
            
            let backBtn = document.getElementById('backToMenuBtn');
            if(backBtn) {
                backBtn.addEventListener('click', () => { 
                    let viewMenu = document.getElementById('view-menu');
                    let regLoginSec = document.getElementById('registrar-login-section');
                    let regWizSec = document.getElementById('registrar-wizard-section');
                    if(!window.isEditMode && viewMenu && viewMenu.classList.contains('active-view')) { 
                        if(regLoginSec) regLoginSec.style.display = 'block'; 
                        if(regWizSec) regWizSec.style.display = 'none'; 
                        backBtn.style.display = 'none'; 
                    } else { 
                        window.goToStep(0); 
                    } 
                });
            }
            
            let glbSearch = document.getElementById('global-search');
            if(glbSearch) glbSearch.addEventListener('input', () => window.applyFilters()); 
            
            window.addEventListener('click', function(e) {
                let menu = document.getElementById('workspace-dropdown');
                let btn = document.getElementById('workspace-btn');
                if(menu && menu.classList.contains('show') && e.target !== btn && !btn.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });

            // 4. FORM EVENT LISTENERS
            let adminForm = document.getElementById('admin-login-form');
            if(adminForm) {
                adminForm.addEventListener('submit', function(e) { 
                    e.preventDefault(); 
                    let fd = new FormData(this);
                    window.activeUsername = fd.get('admin_user'); 
                    fd.append('login_type', 'admin'); 
                    
                    fetch('check_login.php', { method: 'POST', body: fd }).then(res => res.text()).then(text => { 
                        let res = window.parseServerResponse(text);
                        if(res && res.status === 'success') { window.onAdminLoggedIn(res); } else { Swal.fire('Failed', res ? res.message : 'Invalid Credentials', 'error'); } 
                    }).catch(err => { 
                        console.warn('Backend not found. Opening UI for testing.');
                        window.currentUserType = 'admin';
                        let mainTitle = document.getElementById('dashboard-main-title');
                        if(mainTitle) mainTitle.innerText = 'ADMIN CONTROL PANEL';
                        document.getElementById('adminDashboardOverlay').classList.add('active');
                        window.showAdminView('analytics');
                    }); 
                });
            }
            let regForm = document.getElementById('registrar-login-form');
            if(regForm) {
                regForm.addEventListener('submit', function(e) { 
                    e.preventDefault(); let fd = new FormData(this); fd.append('login_type', 'registrar'); 
                    fetch('check_login.php', { method: 'POST', body: fd }).then(res => res.text()).then(text => { 
                        let res = window.parseServerResponse(text);
                        if(res && res.status === 'success') { 
                            let regLog = document.getElementById('registrar-login-section');
                            let regWiz = document.getElementById('registrar-wizard-section');
                            if(regLog) regLog.style.display = 'none'; 
                            if(regWiz) regWiz.style.display = 'block'; 
                            window.goToStep(0); 
                        } 
                        else { Swal.fire('Error', res ? res.message : 'Invalid Credentials', 'error'); } 
                    }).catch(err => { 
                        console.warn('Backend not found. Opening UI for testing.');
                        let regLog = document.getElementById('registrar-login-section');
                        let regWiz = document.getElementById('registrar-wizard-section');
                        if(regLog) regLog.style.display = 'none'; 
                        if(regWiz) regWiz.style.display = 'block'; 
                        window.goToStep(0); 
                    }); 
                });
            }
            let deptForm = document.getElementById('dept-login-form');
            if(deptForm) {
                deptForm.addEventListener('submit', function(e) { 
                    e.preventDefault(); 
                    let fd = new FormData(this);
                    window.activeUsername = fd.get('dept_user'); 
                    fd.append('login_type', 'department'); 
                    
                    fetch('check_login.php', { method: 'POST', body: fd }).then(res => res.text()).then(text => { 
                        let res = window.parseServerResponse(text);
                        if(res && res.status === 'success') { window.onDepartmentLoggedIn(res); } else { Swal.fire('Failed', res ? res.message : 'Invalid Credentials', 'error'); } 
                    }).catch(err => { 
                        console.warn('Backend not found. Opening UI for testing.');
                        window.currentUserType = 'department'; window.currentDeptName = 'BCA'; 
                        let mainTitle = document.getElementById('dashboard-main-title');
                        if(mainTitle) mainTitle.innerText = 'BCA PANEL';
                        window.closeDeptLogin(); 
                        document.getElementById('adminDashboardOverlay').classList.add('active'); window.showAdminView('analytics'); 
                    }); 
                });
            }
            let staffForm = document.getElementById('staff-login-form');
            if(staffForm) {
                staffForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    let fd = new FormData(this);
                    fd.append('login_type', 'staff');
                    fetch('check_login.php', { method: 'POST', body: fd }).then(res => res.text()).then(text => {
                        let res = window.parseServerResponse(text);
                        if(res && res.status === 'success') { window.onStaffLoggedIn(res); } else { Swal.fire('Failed', res ? res.message : 'Invalid Credentials', 'error'); }
                    }).catch(err => {
                        console.warn('Backend not found. Opening UI for testing.');
                        window.currentUserType = 'staff';
                        window.currentStaffDept = 'BCA'; window.currentDeptName = 'BCA'; window.currentStaffYear = '2'; window.currentStaffSection = 'A'; window.currentStaffName = 'Demo Staff';
                        window.allStudentsData = window.allStudentsData || [];
                        window.currentFilteredData = window.allStudentsData;
                        let mainTitle = document.getElementById('dashboard-main-title');
                        if(mainTitle) mainTitle.innerText = 'DEMO STAFF — BCA (2nd Year • SEC A)';
                        window.closeStaffLogin();
                        document.getElementById('adminDashboardOverlay').classList.add('active'); window.showAdminView('analytics');
                    });
                });
            }
            let stuForm = document.getElementById('student-login-form');
            if(stuForm) {
                stuForm.addEventListener('submit', function(e) {
                    e.preventDefault(); const fd = new FormData(this); fd.append('login_type', 'student'); 
                    fetch('check_login.php', { method: 'POST', body: fd }).then(res => res.text()).then(text => {
                        let res = window.parseServerResponse(text);
                        if(res && res.status === 'success') { window.onStudentLoggedIn(res); } else { Swal.fire('Failed', res ? res.message : 'Invalid Credentials', 'error'); }
                    }).catch(err => { 
                        console.warn('Backend not found. Opening UI for testing.');
                        window.currentUserType = 'student'; window.currentStudentData = window.allStudentsData[0] || {};
                        if(window.studentLoginMode === 'entry') {
                            window.showStudentEntryForm(window.currentStudentData);
                        } else {
                            window.fillProfileUI(window.currentStudentData, 's-');
                            let stuDash = document.getElementById('studentDashboardOverlay');
                            if(stuDash) stuDash.classList.add('active');
                        }
                    });
                });
            }
            let addStuForm = document.getElementById('add-student-form');
            if(addStuForm) {
                addStuForm.addEventListener('submit', function(e) { 
                    e.preventDefault();
                    let emailField = document.getElementById('student_email_input');
                    if(emailField && emailField.value.trim() !== '' && !/^[a-zA-Z0-9._%+-]+@gmail\.com$/.test(emailField.value.trim())) {
                        Swal.fire('Invalid Email', 'Please enter a valid @gmail.com email address.', 'warning');
                        emailField.focus();
                        return;
                    }
                    const url = window.isEditMode ? 'update_student.php' : 'save_student.php'; 
                    let fd = new FormData(this);
                    let deptNameUsed = (fd.get('department_name') || '').trim();
                    fetch(url, { method: 'POST', body: fd }).then(res => res.text()).then(data => { 
                        if(data.trim() === 'Success') { 
                            if(deptNameUsed !== '' && window.STUDENT_ENTRY_DEPARTMENTS.indexOf(deptNameUsed) === -1) {
                                window.STUDENT_ENTRY_DEPARTMENTS.push(deptNameUsed);
                            }
                            Swal.fire('Saved!', 'Record stored securely.', 'success'); 
                            window.closeSlidingPanel(); 
                            window.refreshAdminData();
                        } else { Swal.fire('Error', data, 'error'); } 
                    }).catch(err => Swal.fire('Network Error', err.message, 'error')); 
                });
            }
        };
        // Bootstrap Dropdown replaces the old manual toggleMoreMenu(). The dropdown
        // sits inside #admin-view / #student-view (and .panel-left-container on
        // mobile), which carry a CSS `transform` for the slide animation - a
        // transform on an ancestor makes IT the containing block for `position:fixed`
        // descendants (CSS Transforms spec), and Popper's `strategy` option can't
        // override that: it only changes POPPER'S OWN math (viewport-relative vs
        // offsetParent-relative), not which containing block the browser actually
        // renders against. A prior version of this file set
        // `popperConfig:{strategy:'fixed'}` to try to escape that, but the browser
        // still rendered the "fixed" menu relative to #admin-view regardless (the
        // transform decides the containing block, not Popper's assumption) - so the
        // two disagreed and the menu appeared offset by however far #admin-view sat
        // from the true viewport origin, landing in a different wrong spot depending
        // on scroll position. Using Popper's default 'absolute' strategy instead
        // computes the menu's position relative to #admin-view directly (it's
        // already `position:absolute`, a valid offsetParent on its own, transform
        // aside), so Popper's math and the browser's rendering agree again; its
        // built-in flip/overflow-prevention still keeps the menu clear of
        // .panel-left-container's `overflow:hidden`. autoClose defaults to true, so
        // clicking outside or on a menu item already closes it, matching before.
        if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
            try {
                document.querySelectorAll('.more-menu-wrap .dropdown-toggle').forEach(function(btn) {
                    new bootstrap.Dropdown(btn);
                });
            } catch (err) {
                console.warn('Dropdown init failed, "More Options" menu will be degraded:', err);
            }
        } else {
            console.warn('bootstrap.bundle.min.js did not load - "More Options" dropdown and all modals will not work. Check the CDN link/network.');
        }
        window.toggleWorkspaceMenu = function(e) {
            e.stopPropagation();
            let dd = document.getElementById('workspace-dropdown');
            if(dd) dd.classList.toggle('show');
        };
        // ---- What happens after a successful login. Kept as functions so a page refresh can reuse them. ----
        window.onAdminLoggedIn = function(res) { 
                            window.currentUserType = 'admin'; window.allStudentsData = res.students; window.currentFilteredData = res.students; window.hasUnsavedChanges = false;
                            window.loadAllStaffData();
                            window.loadActivityLog();
                            window.restoreTargetCapacity();
                            let mainTitle = document.getElementById('dashboard-main-title');
                            if(mainTitle) mainTitle.innerText = 'ADMIN CONTROL PANEL';
                            let manageBtn = document.getElementById('manageDeptBtn');
                            if(manageBtn) manageBtn.style.display = 'inline-block';
                            let manageStaffBtn = document.getElementById('manageStaffBtn');
                            if(manageStaffBtn) manageStaffBtn.style.display = 'inline-block';
                            window.applyFilters(); window.updateRequestBadge(); document.getElementById('adminDashboardOverlay').classList.add('active'); window.showAdminView('analytics'); 
                        };
        window.onDepartmentLoggedIn = function(res) { 
                            window.currentUserType = 'department'; window.currentDeptName = res.dept_name || ''; window.hasUnsavedChanges = false;
                            window.allStudentsData = res.students; window.currentFilteredData = res.students; 
                            window.loadAllStaffData();
                            window.loadActivityLog();
                            window.restoreTargetCapacity();
                            let mainTitle = document.getElementById('dashboard-main-title');
                            if(mainTitle) mainTitle.innerText = window.currentDeptName ? window.currentDeptName.toUpperCase() + ' PANEL' : 'DEPARTMENT PANEL';
                            if(window.currentDeptName) {
                                fetch('get_dept_info.php?dept_name=' + encodeURIComponent(window.currentDeptName)).then(function(r) { return r.json(); }).then(function(info) {
                                    if(info && info.hod_name && mainTitle) { mainTitle.innerText = info.hod_name.toUpperCase() + ' — ' + window.currentDeptName.toUpperCase() + ' PANEL'; }
                                }).catch(function() {});
                            }
                            let manageBtn = document.getElementById('manageDeptBtn');
                            if(manageBtn) manageBtn.style.display = 'none';
                            let manageStaffBtn = document.getElementById('manageStaffBtn');
                            if(manageStaffBtn) manageStaffBtn.style.display = 'inline-block';
                            window.applyFilters(); window.updateRequestBadge(); window.closeDeptLogin(); 
                            document.getElementById('adminDashboardOverlay').classList.add('active'); window.showAdminView('analytics'); 
                        };
        window.onStaffLoggedIn = function(res) {
                            window.currentUserType = 'staff';
                            window.hasUnsavedChanges = false;
                            window.currentStaffDept = res.dept_name || '';
                            window.currentDeptName = window.currentStaffDept;
                            window.currentStaffYear = String(res.year_of_study || res.year || '');
                            window.currentStaffSection = res.section || '';
                            window.currentStaffName = res.staff_name || '';
                            window.currentStaffUsername = res.username || '';
                            window.allStudentsData = res.students || [];
                            window.currentFilteredData = res.students || [];
                            window.loadAllStaffData();
                            window.loadActivityLog();
                            window.restoreTargetCapacity();
                            let mainTitle = document.getElementById('dashboard-main-title');
                            if(mainTitle) mainTitle.innerText = (window.currentStaffName ? window.currentStaffName.toUpperCase() + ' — ' : '') + (window.currentStaffDept || 'STAFF') + ' (' + (window.YEAR_LABELS[window.currentStaffYear] || window.currentStaffYear + ' Year') + ' • SEC ' + window.currentStaffSection + ')';
                            let manageBtn = document.getElementById('manageDeptBtn');
                            if(manageBtn) manageBtn.style.display = 'none';
                            let manageStaffBtn = document.getElementById('manageStaffBtn');
                            if(manageStaffBtn) manageStaffBtn.style.display = 'none';
                            let staffDirCard = document.getElementById('staff-directory-card');
                            if(staffDirCard) staffDirCard.style.display = 'none';
                            let deptLeadCard = document.getElementById('dept-leadership-card');
                            if(deptLeadCard) deptLeadCard.style.display = 'none';
                            let staffRosterCard = document.getElementById('dept-staff-roster-card');
                            if(staffRosterCard) staffRosterCard.style.display = 'none';
                            let myPhoneBtn = document.getElementById('myPhoneBtn');
                            if(myPhoneBtn) myPhoneBtn.style.display = 'block';
                            window.closeStaffLogin();
                            window.applyFilters(); window.updateRequestBadge();
                            document.getElementById('adminDashboardOverlay').classList.add('active'); window.showAdminView('analytics');
                        };
        window.onStudentLoggedIn = function(res) {
                            window.currentUserType = 'student'; window.hasUnsavedChanges = false; const s = res.data; window.currentStudentData = s;
                            if(window.studentLoginMode === 'entry') {
                                window.showStudentEntryForm(s);
                            } else {
                                window.fillProfileUI(s, 's-');
                                window.loadAllStaffData();
                                let stuDash = document.getElementById('studentDashboardOverlay');
                                if(stuDash) stuDash.classList.add('active');
                            }
                        };
        window.refreshAdminData = function() {
            if(!window.currentUserType || window.currentUserType === 'student') return;
            let fd = new FormData();
            fd.append('login_type', 'resume'); // answered from the login session - no password is kept in the page
            fetch('check_login.php', { method: 'POST', body: fd }).then(res => res.text()).then(text => {
                let res = window.parseServerResponse(text);
                if(res && res.status === 'success' && res.students) {
                    window.allStudentsData = res.students;
                    window.applyFilters();
                    window.updateRequestBadge();
                }
            }).catch(err => console.error('Refresh Error:', err));
        };
        // ---- Logout: end the login on the server too, then reload ----
        window.finishLogout = function() {
            window.hasUnsavedChanges = false; // otherwise the browser's "leave site?" box can block the logout
            let done = false;
            let go = function() { if(done) return; done = true; document.body.classList.add('p-leaving'); setTimeout(function() { window.location.reload(); }, window.PREFERS_REDUCED ? 0 : 380); };
            try { fetch('logout.php', { method: 'POST' }).then(go).catch(go); } catch(e) { go(); }
            setTimeout(go, 2500);
        };
        // ---- After a refresh: if the server still has you logged in, go straight back to your dashboard ----
        window.resumeSession = function() {
            let fd = new FormData();
            fd.append('login_type', 'resume');
            fetch('check_login.php', { method: 'POST', body: fd }).then(r => r.text()).then(text => {
                let res = window.parseServerResponse(text);
                if(!res || res.status !== 'success') return;
                if(res.role === 'admin') window.onAdminLoggedIn(res);
                else if(res.role === 'department') window.onDepartmentLoggedIn(res);
                else if(res.role === 'staff') window.onStaffLoggedIn(res);
                else if(res.role === 'student') { window.studentLoginMode = 'dashboard'; window.onStudentLoggedIn(res); }
            }).catch(function() {});
        };
        window.addEventListener('load', function() { window.resumeSession(); });
        window.parseCSVRow = function(str) {
            let arr = []; let quote = false; let row = '';
            for (let i=0; i<str.length; i++) {
                let c = str[i];
                if (c === '"' && !quote) quote = true;
                else if (c === '"' && quote) quote = false;
                else if (c === ',' && !quote) { arr.push(row.trim()); row = ''; }
                else { row += c; }
            }
            arr.push(row.trim());
            return arr;
        };
        window.filterAndUploadCSV = function(file) {
            return new Promise((resolve) => {
                if (window.currentUserType === 'department' && window.currentDeptName) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        let lines = e.target.result.split(/\r?\n/);
                        if (lines.length > 0) {
                            let headerStr = lines[0];
                            let headers = window.parseCSVRow(headerStr).map(h => h.toLowerCase().replace(/['"]/g, ''));
                            let deptIndex = headers.findIndex(h => h.includes('department') || h.includes('dept'));
                            if (deptIndex !== -1) {
                                let myDept = window.currentDeptName.trim().toLowerCase();
                                let filteredLines = [headerStr];
                                for (let i = 1; i < lines.length; i++) {
                                    if (!lines[i].trim()) continue;
                                    let cols = window.parseCSVRow(lines[i]);
                                    if (cols.length > deptIndex) {
                                        let rowDept = cols[deptIndex].replace(/['"]/g, '').trim().toLowerCase();
                                        if (rowDept === myDept) {
                                            filteredLines.push(lines[i]);
                                        }
                                    }
                                }
                                let newCsv = filteredLines.join('\n');
                                let blob = new Blob([newCsv], { type: 'text/csv' });
                                let newFile = new File([blob], file.name, { type: 'text/csv' });
                                resolve(newFile);
                            } else { resolve(file); }
                        } else { resolve(file); }
                    };
                    reader.onerror = () => resolve(file);
                    reader.readAsText(file);
                } else { resolve(file); }
            });
        };
        window.toggleDeptEdit = function(inputId, btnId, deptName, fieldType) {
            let inp = document.getElementById(inputId);
            let btn = document.getElementById(btnId);
            
            if(inp.disabled) {
                inp.disabled = false;
                inp.focus();
                inp.style.borderBottom = '2px solid #3b82f6';
                btn.innerText = 'Save';
                btn.style.background = '#10b981';
                btn.style.color = '#fff';
            } else {
                inp.disabled = true;
                inp.style.borderBottom = 'none';
                btn.innerText = 'Saving...';
                
                let fd = new FormData();
                fd.append('dept_name', deptName);
                fd.append('field_type', fieldType); 
                fd.append('field_value', inp.value);
                fetch('update_dept_info.php', { method: 'POST', body: fd })
                .then(res => res.text())
                .then(data => {
                    btn.innerText = 'Edit';
                    btn.style.background = '#f1f5f9';
                    btn.style.color = '#475569';
                    if(data.trim() === 'Success') {
                        Swal.fire({toast:true, position:'top-end', icon:'success', title:'Saved to Database!', showConfirmButton:false, timer:1500});
                    } else {
                        Swal.fire('Error', 'Failed to save to database.', 'error');
                    }
                }).catch(err => {
                    btn.innerText = 'Edit';
                    btn.style.background = '#f1f5f9';
                    btn.style.color = '#475569';
                    Swal.fire({toast:true, position:'top-end', icon:'success', title:'Saved Locally!', showConfirmButton:false, timer:1500});
                });
            }
        };
        // A student counts as "not yet filled" once they have login credentials
        // (reg_no + dob, set by admin via bulk import) but haven't logged into
        // Student Entry and submitted their one-time profile form yet. `name` is
        // the cleanest signal for that: it's one of the very first fields Student
        // Entry asks for, and it's never set until the student actually submits.
        // (The previous check required dob to ALSO be empty, which no bulk-
        // imported account could ever satisfy, since dob IS its login password —
        // so this count silently stayed at 0 for every such account.)
        window.isProfileNotYetFilled = function(s) {
            return !s.name || String(s.name).trim() === '';
        };
        window.renderCompactStudentRows = function(students) {
            if (!students || students.length === 0) return '<p style="color:#94a3b8;">No students found.</p>';
            return students.map(function(s) {
                let y = s.year_of_study ? (window.YEAR_LABELS[String(s.year_of_study).trim()] || String(s.year_of_study).trim()) : 'N/A';
                let sec = s.section && String(s.section).trim() !== '' ? (' • Sec ' + String(s.section).trim()) : '';
                return '<div style="padding:9px 0; border-bottom:1px dashed #e2e8f0;">' +
                    '<div style="font-weight:700; color:#1e293b;">' + (s.name || 'Unnamed') + ' <span style="font-weight:400; color:#94a3b8; font-size:12px;">(' + (s.reg_no || '-') + ')</span></div>' +
                    '<div style="font-size:12px; color:#64748b; margin-top:2px;">' + y + ' • ' + (s.department_name || 'Unassigned') + sec + '</div>' +
                '</div>';
            }).join('');
        };
        window.viewDirectoryBtnHtml = function(onclickCall) {
            return '<button onclick="' + onclickCall + '" class="btn-dash primary" style="width:100%; justify-content:center; padding:12px; font-size:14px; background:linear-gradient(135deg, #3b82f6, #2563eb); border-radius:8px; margin-top:15px; color:#fff; border:none; cursor:pointer;">📋 View Student Directory</button>';
        };
        window.viewSpecificDirectory = function(type, p1 = '', p2 = '', p3 = '') {
            Swal.close(); 
            
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let filtered = [];
            if(type === 'Hosteler') {
                filtered = baseData.filter(s => s.hosteller && s.hosteller.trim().toLowerCase() === 'yes');
            } else if(type === 'Bus') {
                filtered = baseData.filter(s => s.transport_mode && s.transport_mode.trim().toLowerCase() === 'college bus');
            } else if(type === 'Dept') {
                filtered = baseData.filter(s => s.department_name && s.department_name.trim() === p1.trim());
            } else if(type === 'DeptYear') {
                // p1 = department name, p2 = year_of_study value ('1'-'4')
                filtered = baseData.filter(s => {
                    let deptOk = s.department_name && s.department_name.trim() === p1.trim();
                    let y = s.year_of_study ? String(s.year_of_study).trim() : '';
                    return deptOk && y === p2;
                });
            } else if(type === 'DeptYearSection') {
                // p1 = department name, p2 = year_of_study value, p3 = section (or 'Unassigned')
                filtered = baseData.filter(s => {
                    let deptOk = s.department_name && s.department_name.trim() === p1.trim();
                    let y = s.year_of_study ? String(s.year_of_study).trim() : '';
                    let sec = s.section && s.section.trim() !== '' ? s.section.trim() : 'Unassigned';
                    return deptOk && y === p2 && sec === p3;
                });
            } else if(type === 'GenderDept') {
                // p1 = department name, p2 = 'male' | 'female'
                filtered = baseData.filter(s => {
                    let deptOk = s.department_name && s.department_name.trim() === p1.trim();
                    let g = s.gender && s.gender.trim().toLowerCase() === 'male' ? 'male' : (s.gender && s.gender.trim().toLowerCase() === 'female' ? 'female' : null);
                    return deptOk && g === p2;
                });
            } else if(type === 'Field') {
                // p1 = field key (blood_group/community/religion), p2 = its value ('Not Specified' matches blank)
                filtered = baseData.filter(s => {
                    let v = s[p1] && String(s[p1]).trim() !== '' ? String(s[p1]).trim() : 'Not Specified';
                    return v === p2;
                });
            } else if(type === 'SchoolType') {
                // p1 = 'Government' | 'Private', p2 = '10' | '12' (which level's school to match)
                let schoolField = p2 === '12' ? 'school_12' : 'school_10';
                filtered = baseData.filter(s => window.classifySchoolType(s[schoolField]) === p1);
            } else if(type === 'SchoolTypeDistrict') {
                // p1 = 'Government' | 'Private', p2 = '10' | '12', p3 = district name
                let schoolField = p2 === '12' ? 'school_12' : 'school_10';
                let districtField = p2 === '12' ? 'district_12' : 'district_10';
                filtered = baseData.filter(s => {
                    if (window.classifySchoolType(s[schoolField]) !== p1) return false;
                    let d = s[districtField] && String(s[districtField]).trim() !== '' ? String(s[districtField]).trim() : 'Not Specified';
                    return d === p3;
                });
            } else if(type === 'Incomplete') {
                let requiredFields = ['name', 'reg_no', 'gender', 'dob', 'department_name', 'phone', 'email', 'address'];
                filtered = baseData.filter(s => !window.isProfileNotYetFilled(s) && !requiredFields.every(f => s[f] && String(s[f]).trim() !== ''));
            } else if(type === 'NotYet') {
                filtered = baseData.filter(window.isProfileNotYetFilled);
            } else {
                filtered = baseData;
            }
            window.currentFilteredData = filtered;
            window.renderAdminTable(filtered);
            window.showAdminView('table');
            
            Swal.fire({toast:true, position:'top-end', icon:'success', title: type + ' Directory Loaded!', showConfirmButton:false, timer:1500});
        };
        // 🔥 MISSING CORE FUNCTIONS (RESTORED — these were referenced throughout
        // the app via onclick/onchange handlers but never defined, which broke
        // navigation, filtering, charts, analytics, and the transfer modal) 🔥
        window.showAdminView = function(view) {
            window.isAnalyticsView = (view === 'analytics');
            let tableSec = document.getElementById('admin-table-section');
            let analyticsSec = document.getElementById('admin-analytics-section');
            let pbiSec = document.getElementById('admin-pbi-section');
            let evSec = document.getElementById('admin-events-section');
            setTimeout(function() { window.polishReveal(document.getElementById('admin-' + view + '-section')); }, 60);
            if(evSec) evSec.style.display = (view === 'events') ? 'block' : 'none';
            if(tableSec) tableSec.style.display = (view === 'table') ? 'block' : 'none';
            if(analyticsSec) analyticsSec.style.display = (view === 'analytics') ? 'flex' : 'none';
            if(pbiSec) pbiSec.style.display = (view === 'pbi') ? 'flex' : 'none';
            document.querySelectorAll('#nav-btn-analytics, #nav-btn-table, #nav-btn-pbi, #nav-btn-events').forEach(b => b.classList.remove('active'));
            let activeBtn = document.getElementById('nav-btn-' + view);
            if(activeBtn) activeBtn.classList.add('active');
            if(view === 'analytics') {
                // The dashboard always shows the WHOLE picture. A filter picked from a card belongs to the directory only.
                window.activeFilters = [];
                let gs = document.getElementById('global-search'); if(gs) gs.value = '';
                let fc = document.getElementById('active-filters-container'); if(fc) fc.innerHTML = '';
                window.currentFilteredData = window.allStudentsData || [];
                window.updateAnalyticsDashboard(window.allStudentsData || []);
                window.loadActivityLog();
            } else if(view === 'table') {
                window.renderAdminTable(window.currentFilteredData || window.allStudentsData || []);
                window.updateDirectoryBanner();
            } else if(view === 'events') {
                window.refreshEventsView();
            }
        };
        // Shows "Showing 15 of 51 students" with a one-tap way back to everyone
        window.updateDirectoryBanner = function() {
            let sec = document.getElementById('admin-table-section'); if(!sec) return;
            let b = document.getElementById('directory-filter-banner');
            if(!b) { b = document.createElement('div'); b.id = 'directory-filter-banner'; sec.insertBefore(b, sec.firstChild); }
            let all = (window.allStudentsData || []).length, now = (window.currentFilteredData || []).length;
            if(now < all) {
                b.style.display = 'flex';
                b.innerHTML = '<span>🔎 Showing <b>' + now + '</b> of <b>' + all + '</b> students (filtered)</span><button type="button" onclick="window.clearDirectoryFilter()">✕ Show all students</button>';
            } else { b.style.display = 'none'; }
        };
        window.clearDirectoryFilter = function() {
            window.activeFilters = [];
            let gs = document.getElementById('global-search'); if(gs) gs.value = '';
            let fc = document.getElementById('active-filters-container'); if(fc) fc.innerHTML = '';
            window.currentFilteredData = window.allStudentsData || [];
            window.renderAdminTable(window.currentFilteredData);
            window.updateDirectoryBanner();
        };
        // The side menu is a drawer: hidden until the ☰ button is tapped
        window.setMenuOpen = function(open) {
            let sb = document.querySelector('.premium-sidebar'); if(!sb) return;
            sb.classList.toggle('menu-open', !!open);
            let bd = document.getElementById('sidebarBackdrop'); if(bd) bd.classList.toggle('show', !!open);
            let b = document.getElementById('menuToggle');
            if(b) { b.innerText = open ? '✕' : '☰'; b.setAttribute('aria-expanded', open ? 'true' : 'false'); }
        };
        window.toggleMobileMenu = function() {
            let sb = document.querySelector('.premium-sidebar');
            window.setMenuOpen(!(sb && sb.classList.contains('menu-open')));
        };
        document.addEventListener('click', function(e) {
            let sb = document.querySelector('.premium-sidebar');
            if(!sb || !sb.classList.contains('menu-open')) return;
            if(e.target.closest && e.target.closest('.side-btn')) { setTimeout(function() { window.setMenuOpen(false); }, 60); }
        });
        document.addEventListener('keydown', function(e) { if(e.key === 'Escape') window.setMenuOpen(false); });
        window.renderAdminTable = function(data) {
            let tbody = document.getElementById('admin-table-body');
            if(!tbody) return;
            data = data || [];
            if(data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; color:#94a3b8; padding:30px;">No students found.</td></tr>';
                return;
            }
            tbody.innerHTML = data.map(function(s) {
                let pic = (s.photo_path && String(s.photo_path).trim() !== '' && String(s.photo_path) !== 'null' && String(s.photo_path) !== 'undefined') ? s.photo_path : window.NO_PHOTO_IMG;
                let reg = String(s.reg_no || '').trim();
                return '<tr>' +
                    '<td><img src="' + pic + '" alt="' + (s.name || '') + '" onerror="window.handleImgError(this)"></td>' +
                    '<td><b>' + (s.reg_no || '-') + '</b></td>' +
                    '<td>' + (s.name || '-') + '</td>' +
                    '<td>' + (s.department_name || '-') + '</td>' +
                    '<td>' + (s.year_of_study || '-') + '</td>' +
                    '<td>' + (s.batch_year || '-') + '</td>' +
                    '<td><div class="action-btns">' +
                        '<button type="button" class="btn-view" onclick="window.viewStudent(\'' + reg + '\')">View</button>' +
                        '<button type="button" class="btn-edit" onclick="window.editStudent(\'' + reg + '\')">Edit</button>' +
                        '<button type="button" class="btn-delete" onclick="window.deleteStudent(\'' + reg + '\')">Delete</button>' +
                    '</div></td>' +
                '</tr>';
            }).join('');
        };
        window.applyFilters = function() {
            let search = (document.getElementById('global-search') ? document.getElementById('global-search').value : '').toLowerCase().trim();
            let sort = document.getElementById('sort-control') ? document.getElementById('sort-control').value : 'reg_asc';
            let data = [...(window.allStudentsData || [])];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                data = data.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            if(search) {
                data = data.filter(s => Object.values(s).some(v => v && String(v).toLowerCase().includes(search)));
            }
            (window.activeFilters || []).forEach(f => {
                data = data.filter(s => String(s[f.field] || '').toLowerCase().trim() === String(f.value).toLowerCase().trim());
            });
            data.sort((a, b) => {
                if(sort === 'reg_asc') return String(a.reg_no || '').localeCompare(String(b.reg_no || ''), undefined, {numeric: true});
                if(sort === 'reg_desc') return String(b.reg_no || '').localeCompare(String(a.reg_no || ''), undefined, {numeric: true});
                if(sort === 'name_asc') return String(a.name || '').localeCompare(String(b.name || ''));
                if(sort === 'name_desc') return String(b.name || '').localeCompare(String(a.name || ''));
                return 0;
            });
            window.currentFilteredData = data;
            window.renderAdminTable(data);
            window.updateAnalyticsDashboard(window.allStudentsData || []); // dashboard numbers are never narrowed by a directory filter
            if(typeof window.updateDirectoryBanner === 'function') window.updateDirectoryBanner();
            let container = document.getElementById('active-filters-container');
            if(container) {
                container.innerHTML = (window.activeFilters || []).map((f, idx) => {
                    let label = window.SYS_FIELDS[f.field] || f.field;
                    return '<div class="filter-tag">' + label + ': ' + f.value + ' <span class="close" onclick="window.removeAdvancedFilter(' + idx + ')">&times;</span></div>';
                }).join('');
            }
        };
        window.removeAdvancedFilter = function(idx) {
            if(!window.activeFilters) return;
            window.activeFilters.splice(idx, 1);
            window.applyFilters();
        };
        window.addAdvancedFilter = function() {
            let fieldEl = document.getElementById('adv-filter-field');
            let valueEl = document.getElementById('adv-filter-value');
            let field = fieldEl ? fieldEl.value : '';
            let value = valueEl ? valueEl.value.trim() : '';
            if(!field || !value) { Swal.fire('Missing Info', 'Select a field and enter a value first.', 'warning'); return; }
            if(!window.activeFilters) window.activeFilters = [];
            window.activeFilters.push({ field: field, value: value });
            if(valueEl) valueEl.value = '';
            window.applyFilters();
        };
        window.resetAllFilters = function() {
            window.activeFilters = [];
            let gs = document.getElementById('global-search'); if(gs) gs.value = '';
            let fv = document.getElementById('adv-filter-value'); if(fv) fv.value = '';
            window.applyFilters();
        };
        window.updateDeptCompletionCard = function(data) {
            let container = document.getElementById('dept-completion-list');
            if(!container) return;
            data = data || [];
            let requiredFields = ['name', 'reg_no', 'gender', 'dob', 'department_name', 'phone', 'email', 'address'];
            let depts = {};
            data.forEach(function(s) {
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                if(!depts[d]) depts[d] = { total: 0, complete: 0 };
                depts[d].total++;
                if(requiredFields.every(function(f) { return s[f] && String(s[f]).trim() !== ''; })) depts[d].complete++;
            });
            let names = Object.keys(depts).sort();
            if(names.length === 0) {
                container.innerHTML = '<p style="color:#94a3b8; font-size:13px; font-style:italic;">No students yet.</p>';
                return;
            }
            container.innerHTML = names.map(function(d) {
                let pct = depts[d].total > 0 ? Math.round((depts[d].complete / depts[d].total) * 100) : 0;
                let color = pct >= 80 ? '#10b981' : (pct >= 50 ? '#f59e0b' : '#ef4444');
                return '<div style="width:100%;">' +
                       '<div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:4px;"><span style="font-weight:700; color:#1e293b;">' + d + '</span><span style="color:#64748b;">' + depts[d].complete + '/' + depts[d].total + ' (' + pct + '%)</span></div>' +
                       '<div style="background:#e2e8f0; border-radius:20px; height:8px; overflow:hidden;"><div style="background:' + color + '; height:100%; width:' + pct + '%; transition:width 0.3s;"></div></div>' +
                       '</div>';
            }).join('');
        };

        // ===================== INSIGHTS: charts + needs attention =====================
        window.escHtml = function(x) { return String(x == null ? '' : x).replace(/[&<>"']/g, function(c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
        window.REQUIRED_PROFILE_FIELDS = [['name','Name'],['gender','Gender'],['dob','Date of birth'],['department_name','Department'],['phone','Phone'],['email','Email'],['address','Address']];
        window.missingFieldsOf = function(s) {
            s = s || {};
            return window.REQUIRED_PROFILE_FIELDS.filter(function(f) { return !(s[f[0]] && String(s[f[0]]).trim() !== ''); }).map(function(f) { return f[1]; });
        };
        window.needsAttentionList = function(data) {
            return (data || []).map(function(s) { return { s: s, missing: window.missingFieldsOf(s), notYet: !!window.isProfileNotYetFilled(s) }; })
                .filter(function(x) { return x.missing.length > 0 || x.notYet; })
                .sort(function(a, b) { return (b.notYet - a.notYet) || (b.missing.length - a.missing.length) || String(a.s.name || a.s.reg_no).localeCompare(String(b.s.name || b.s.reg_no)); });
        };
        window.renderAttentionList = function(data) {
            let box = document.getElementById('attn-list'); if(!box) return;
            let list = window.needsAttentionList(data);
            window.attentionTargets = list.map(function(x) { return x.s.reg_no; });
            let cnt = document.getElementById('attn-count'); if(cnt) cnt.innerText = list.length;
            let btn = document.getElementById('attn-remind-btn'); if(btn) btn.style.display = list.length ? '' : 'none';
            if(!list.length) { box.innerHTML = '<div class="attn-empty">🎉 Every profile is complete.</div>'; return; }
            let html = list.slice(0, 6).map(function(x) {
                let s = x.s, hasName = !!(s.name && String(s.name).trim()), title = hasName ? s.name : 'Name not set';
                let sub = [s.reg_no, s.department_name, s.year_of_study ? ('Year ' + s.year_of_study) : ''].filter(function(v) { return v && String(v).trim(); }).join(' · ');
                let chips = x.notYet ? '<span class="chip start">Not started</span>' : x.missing.slice(0, 3).map(function(m) { return '<span class="chip">' + window.escHtml(m) + '</span>'; }).join('') + (x.missing.length > 3 ? '<span class="chip">+' + (x.missing.length - 3) + '</span>' : '');
                return '<div class="attn-row" data-reg="' + window.escHtml(s.reg_no) + '"><div class="attn-avatar">' + window.escHtml(hasName ? String(title).trim().charAt(0).toUpperCase() : '?') + '</div><div><div class="attn-name">' + window.escHtml(title) + '</div><div class="attn-sub">' + window.escHtml(sub) + '</div><div>' + chips + '</div></div></div>';
            }).join('');
            if(list.length > 6) html += '<div class="attn-more" onclick="window.showAttentionDirectory()">View all ' + list.length + ' in Student Directory →</div>';
            box.innerHTML = html;
            box.onclick = function(e) { let r = e.target.closest && e.target.closest('.attn-row'); if(r) window.viewStudent(r.getAttribute('data-reg')); };
        };
        window.showAttentionDirectory = function() {
            let regs = {}; (window.attentionTargets || []).forEach(function(r) { regs[r] = true; });
            window.currentFilteredData = (window.allStudentsData || []).filter(function(s) { return regs[s.reg_no]; });
            window.showAdminView('table');
        };
        window.sendProfileReminders = function() {
            let ids = window.attentionTargets || []; if(!ids.length) return;
            Swal.fire({
                title: 'Remind ' + ids.length + ' student' + (ids.length > 1 ? 's' : '') + '?',
                html: '<p style="margin:0 0 10px; color:#64748b; font-size:14px;">They will see this in their Announcements.</p>',
                input: 'textarea',
                inputValue: 'Please log in and complete your profile details (phone, email, address and any other missing fields). Thank you.',
                showCancelButton: true, confirmButtonText: '📢 Send reminder', confirmButtonColor: '#10b981', showLoaderOnConfirm: true,
                preConfirm: function(msg) {
                    msg = (msg || '').trim();
                    if(!msg) { Swal.showValidationMessage('Please type a message'); return false; }
                    let fd = new FormData();
                    fd.append('subject', 'Please complete your profile'); fd.append('message', msg);
                    fd.append('recipient_type', 'selective'); fd.append('selected_ids', JSON.stringify(ids));
                    return fetch('bulk_mail.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); }).then(function(t) {
                        if(String(t).trim().indexOf('Success') !== 0) throw new Error(String(t).replace(/^(System )?Error:\s*/, '') || 'Could not send');
                        return t;
                    }).catch(function(err) { Swal.showValidationMessage(err.message); });
                }
            }).then(function(r) { if(r.isConfirmed && r.value) Swal.fire('Sent ✅', 'Reminder sent to ' + ids.length + ' student' + (ids.length > 1 ? 's' : '') + '.', 'success'); });
        };
        window.insightCharts = {};
        window.renderInsights = function(data) {
            data = data || [];
            if(!document.getElementById('insights-section')) return;
            window.renderAttentionList(data);
            if(typeof Chart === 'undefined') return;
            let dark = document.body.classList.contains('dark-mode-active');
            let text = dark ? '#cbd5e1' : '#475569', grid = dark ? '#334155' : '#e2e8f0';
            let depts = {}, years = {}, genders = {};
            data.forEach(function(s) {
                let d = (s.department_name || '').trim() || 'Unassigned'; depts[d] = (depts[d] || 0) + 1;
                let y = (s.year_of_study || '').trim(); y = y ? ('Year ' + y) : 'Not set'; years[y] = (years[y] || 0) + 1;
                let g = (s.gender || '').trim() || 'Not set'; genders[g] = (genders[g] || 0) + 1;
            });
            let group = Object.keys(depts).length > 1 ? ['Department', depts] : (Object.keys(years).length > 1 ? ['Year', years] : ['Gender', genders]);
            let labels = Object.keys(group[1]);
            if(group[0] === 'Year') labels.sort(); else labels.sort(function(a, b) { return group[1][b] - group[1][a]; });
            let values = labels.map(function(l) { return group[1][l]; });
            let palette = ['#10b981', '#6366f1', '#f59e0b', '#ec4899', '#06b6d4', '#8b5cf6', '#ef4444', '#84cc16'];
            let t = document.getElementById('insight-bar-title'); if(t) t.innerText = group[0];
            if(window.insightCharts.bar) window.insightCharts.bar.destroy();
            window.insightCharts.bar = new Chart(document.getElementById('insightBarChart').getContext('2d'), {
                type: 'bar',
                data: { labels: labels, datasets: [{ data: values, backgroundColor: labels.map(function(_, i) { return palette[i % palette.length]; }), borderRadius: 8, maxBarThickness: 46 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                    scales: { x: { ticks: { color: text }, grid: { display: false } }, y: { beginAtZero: true, ticks: { color: text, precision: 0 }, grid: { color: grid } } } }
            });
            let requiredFields = ['name', 'reg_no', 'gender', 'dob', 'department_name', 'phone', 'email', 'address'];
            let complete = data.filter(function(s) { return requiredFields.every(function(f) { return s[f] && String(s[f]).trim() !== ''; }); }).length;
            let notYet = data.filter(window.isProfileNotYetFilled).length;
            let pending = Math.max(0, data.length - complete - notYet);
            let pct = data.length ? Math.round(complete / data.length * 100) : 0;
            if(window.insightCharts.donut) window.insightCharts.donut.destroy();
            window.insightCharts.donut = new Chart(document.getElementById('insightDonutChart').getContext('2d'), {
                type: 'doughnut',
                data: { labels: ['Complete', 'Incomplete', 'Not started'], datasets: [{ data: [complete, pending, notYet], backgroundColor: ['#10b981', '#f59e0b', '#94a3b8'], borderWidth: 0 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { color: text, usePointStyle: true, padding: 16 } } } },
                plugins: [{ id: 'centerText', afterDraw: function(chart) {
                    let a = chart.chartArea, c = chart.ctx; c.save(); c.textAlign = 'center'; c.textBaseline = 'middle';
                    c.fillStyle = dark ? '#f8fafc' : '#1e293b'; c.font = '800 28px Poppins, sans-serif';
                    c.fillText(pct + '%', (a.left + a.right) / 2, (a.top + a.bottom) / 2 - 6);
                    c.fillStyle = text; c.font = '600 12px Poppins, sans-serif';
                    c.fillText('complete', (a.left + a.right) / 2, (a.top + a.bottom) / 2 + 18); c.restore();
                } }]
            });
        };

        // ===================== STUDENT SIDE: unread announcements + profile banner =====================
        window.annSeenKey = function() { let s = window.currentStudentData; return 'ann_seen_' + (s && s.reg_no ? s.reg_no : ''); };
        window.annGetSeen = function() { try { return parseInt(localStorage.getItem(window.annSeenKey()) || '0', 10) || 0; } catch(e) { return 0; } };
        window.annSetSeen = function(n) { try { localStorage.setItem(window.annSeenKey(), String(n)); } catch(e) {} };
        window.fetchAnnouncements = function() {
            let url = 'get_announcements.php';
            if(window.currentStudentData && window.currentStudentData.reg_no) url += '?reg_no=' + encodeURIComponent(window.currentStudentData.reg_no);
            return fetch(url).then(function(r) { return r.text(); }).then(function(t) { let d = window.parseServerResponse(t); return Array.isArray(d) ? d : []; });
        };
        window.refreshAnnouncementBadge = function() {
            if(window.currentUserType !== 'student') return;
            window.fetchAnnouncements().then(function(list) {
                let seen = window.annGetSeen();
                let unread = list.filter(function(a) { return (parseInt(a.id, 10) || 0) > seen; }).length;
                let b = document.getElementById('ann-badge'); if(!b) return;
                b.innerText = unread > 99 ? '99+' : unread; b.style.display = unread ? 'inline-block' : 'none';
            }).catch(function() {});
        };
        window.startAnnouncementBadge = function() {
            window.refreshAnnouncementBadge();
            if(window.annTimer) clearInterval(window.annTimer);
            window.annTimer = setInterval(window.refreshAnnouncementBadge, 90000);
        };
        window.viewAnnouncements = function() {
            Swal.fire({ title: '📢 Official Announcements', html: '<div id="announcement-list" class="ann-list">Loading...</div>', confirmButtonText: 'Close', width: 640,
                didOpen: function() {
                    window.fetchAnnouncements().then(function(list) {
                        let seen = window.annGetSeen(), maxId = seen, html = '';
                        if(!list.length) html = '<p style="color:#64748b;">No announcements yet.</p>';
                        list.forEach(function(a) {
                            let id = parseInt(a.id, 10) || 0; if(id > maxId) maxId = id;
                            let isNew = id > seen;
                            html += '<div class="ann-item' + (isNew ? ' ann-new' : '') + '"><div class="ann-title">' + (isNew ? '<span class="ann-pill">NEW</span> ' : '') + window.escHtml(a.subject) + '</div><div class="ann-body">' + window.escHtml(a.message).replace(/\n/g, '<br>') + '</div><small>🕒 ' + window.escHtml(a.date) + '</small></div>';
                        });
                        let el = document.getElementById('announcement-list'); if(el) el.innerHTML = html;
                        window.annSetSeen(maxId);
                        let b = document.getElementById('ann-badge'); if(b) b.style.display = 'none';
                    }).catch(function() { let el = document.getElementById('announcement-list'); if(el) el.innerHTML = '<p style="color:#b45309;">Could not load announcements. Please try again.</p>'; });
                } });
        };
        window.renderProfileBanner = function() {
            let s = window.currentStudentData || {};
            let wrap = document.querySelector('#studentDashboardOverlay .new-profile-wrapper'); if(!wrap) return;
            let missing = window.missingFieldsOf(s), total = window.REQUIRED_PROFILE_FIELDS.length;
            let pct = Math.round((total - missing.length) / total * 100);
            let b = document.getElementById('profile-banner');
            if(!b) { b = document.createElement('div'); b.id = 'profile-banner'; wrap.parentNode.insertBefore(b, wrap); }
            if(!missing.length) { b.className = 'profile-banner ok'; b.innerHTML = '✅ Your profile is complete. Well done!'; return; }
            b.className = 'profile-banner warn';
            b.innerHTML = '<div class="pb-top"><span>Your profile is ' + pct + '% complete</span><button type="button" class="btn-dash success" onclick="window.requestProfileUpdate()">✉️ Request update</button></div><div class="pb-track"><div class="pb-fill" style="width:' + pct + '%"></div></div><div class="pb-miss">Missing: ' + missing.map(function(m) { return '<span class="chip">' + window.escHtml(m) + '</span>'; }).join('') + '</div><div class="pb-note">Tip: use <b>Student Entry</b> on the login page to fill these in.</div>';
        };
        window.addEventListener('load', function() {
            let o = window.onStudentLoggedIn;
            if(typeof o === 'function') window.onStudentLoggedIn = function(res) { o(res); try { window.renderProfileBanner(); window.renderBirthdayGreeting(); window.loadEvents(); window.startAnnouncementBadge(); setTimeout(function() { window.polishReveal(document.getElementById('studentDashboardOverlay')); }, 500); } catch(e) { console.error(e); } };
            ['onAdminLoggedIn', 'onDepartmentLoggedIn', 'onStaffLoggedIn'].forEach(function(fn) { let f = window[fn]; if(typeof f === 'function') window[fn] = function(res) { f(res); try { window.autoBirthdayWishes(); window.loadEvents(); } catch(e) { console.error(e); } }; });
            let t = window.toggleTheme;
            if(typeof t === 'function') window.toggleTheme = function() { let r = t.apply(this, arguments); setTimeout(function() { if(window.allStudentsData && document.getElementById('insights-section')) window.renderInsights(window.allStudentsData); }, 80); return r; };
        });

        // ===================== BIRTHDAYS =====================
        window.parseDob = function(v) {
            v = String(v || '').trim(); let m;
            if((m = v.match(/^(\d{4})-(\d{2})-(\d{2})/))) return { y: +m[1], m: +m[2], d: +m[3] };
            if((m = v.match(/^(\d{2})[-\/](\d{2})[-\/](\d{4})/))) return { y: +m[3], m: +m[2], d: +m[1] };
            return null;
        };
        window.birthdayData = function(data) {
            let now = new Date(), t0 = new Date(now.getFullYear(), now.getMonth(), now.getDate()), today = [], next = [];
            (data || []).forEach(function(s) {
                let b = window.parseDob(s.dob); if(!b || !b.m || !b.d) return;
                let nb = new Date(t0.getFullYear(), b.m - 1, b.d);
                if(nb < t0) nb = new Date(t0.getFullYear() + 1, b.m - 1, b.d);
                let days = Math.round((nb - t0) / 86400000);
                let item = { s: s, days: days, age: nb.getFullYear() - b.y, date: nb };
                if(days === 0) today.push(item); else if(days <= 7) next.push(item);
            });
            next.sort(function(a, b) { return a.days - b.days; });
            return { today: today, next: next };
        };
        window.renderBirthdays = function(data) {
            let sec = document.getElementById('birthday-section'); if(!sec) return;
            let b = window.birthdayData(data);
            let row = function(x, isToday) {
                let s = x.s, nm = (s.name && String(s.name).trim()) ? s.name : s.reg_no;
                let sub = [s.department_name, s.year_of_study ? ('Year ' + s.year_of_study) : '', (x.age > 0 && x.age < 100) ? ('turns ' + x.age) : ''].filter(function(v) { return v && String(v).trim(); }).join(' · ');
                let when = isToday ? '🎉 Today' : (x.days === 1 ? 'Tomorrow' : x.date.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short' }));
                return '<div class="bday-row' + (isToday ? ' bday-today' : '') + '" data-reg="' + window.escHtml(s.reg_no) + '" style="cursor:pointer;"><div class="bday-avatar">' + (isToday ? '🎂' : window.escHtml(String(nm).trim().charAt(0).toUpperCase())) + '</div><div><div class="attn-name">' + window.escHtml(nm) + '</div><div class="attn-sub">' + window.escHtml(sub) + '</div></div><div class="bday-when">' + when + '</div></div>';
            };
            document.getElementById('bday-today').innerHTML = b.today.length ? b.today.map(function(x) { return row(x, true); }).join('') : '<div class="bday-empty">No birthdays today</div>';
            document.getElementById('bday-next').innerHTML = b.next.length ? b.next.map(function(x) { return row(x, false); }).join('') : '<div class="bday-empty">No birthdays in the next 7 days</div>';
            document.getElementById('bday-today-count').innerText = b.today.length;
            document.getElementById('bday-next-count').innerText = b.next.length;
            let info = window.birthdayWishInfo, note = document.getElementById('bday-note');
            if(note) note.innerText = (b.today.length && info) ? (info.sent > 0 ? ('✅ Wishes sent to ' + info.sent + ' student' + (info.sent > 1 ? 's' : '') + ' just now') : '✅ Wishes already sent today') : '';
            sec.onclick = function(e) { let r = e.target.closest && e.target.closest('.bday-row'); if(r) window.viewStudent(r.getAttribute('data-reg')); };
        };
        window.autoBirthdayWishes = function() {
            if(window.__bdayWishDone) return; window.__bdayWishDone = true;
            fetch('birthday_wishes.php', { method: 'POST' }).then(function(r) { return r.text(); }).then(function(t) {
                let d = window.parseServerResponse(t);
                if(d && typeof d.sent !== 'undefined') { window.birthdayWishInfo = d; window.renderBirthdays(window.allStudentsData || []); }
            }).catch(function() {});
        };
        window.renderBirthdayGreeting = function() {
            let s = window.currentStudentData || {}, b = window.parseDob(s.dob), now = new Date();
            let wrap = document.querySelector('#studentDashboardOverlay .new-profile-wrapper'); if(!wrap) return;
            let el = document.getElementById('birthday-banner');
            if(!b || b.m !== now.getMonth() + 1 || b.d !== now.getDate()) { if(el) el.remove(); return; }
            if(!el) { el = document.createElement('div'); el.id = 'birthday-banner'; wrap.parentNode.insertBefore(el, document.getElementById('profile-banner') || wrap); }
            let first = String(s.name || '').trim().split(/\s+/)[0] || 'Student', conf = '';
            for(let i = 0; i < 14; i++) conf += '<span class="confetti" style="left:' + (i * 7 + 2) + '%; animation-delay:' + ((i % 5) * 0.6) + 's;">' + ['🎉', '🎈', '✨', '🎊'][i % 4] + '</span>';
            el.className = 'birthday-banner';
            el.innerHTML = conf + '<h3>🎂 Happy Birthday, ' + window.escHtml(first) + '!</h3><div>Wishing you a wonderful year ahead. 🎉</div>';
        };

        // ===================== CHANGE HISTORY =====================
        window.HIST_LABELS = { reg_no: 'Register no', name: 'Name', gender: 'Gender', dob: 'Date of birth', phone: 'Phone', email: 'Email', address: 'Address', department_name: 'Department', year_of_study: 'Year', section: 'Section', batch_year: 'Batch', blood_group: 'Blood group', aadhaar_no: 'Aadhaar number', photo_path: 'Photo', tc_photo: 'TC copy', voter_id_photo: 'Voter ID copy', father_name: "Father's name", mother_name: "Mother's name" };
        window.histLabel = function(k) { return window.HIST_LABELS[k] || String(k).replace(/_/g, ' ').replace(/^./, function(c) { return c.toUpperCase(); }); };
        window.histTime = function(t) {
            let d = new Date(String(t).replace(' ', 'T')); if(isNaN(d)) return window.escHtml(t);
            return window.escHtml(d.toLocaleString('en-GB', { day: 'numeric', month: 'short', year: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true }));
        };
        window.histItemHtml = function(h) {
            let d = h.details || {}, a = h.action, icon = { created: '➕', updated: '✏️', deleted: '🗑️', imported: '📥', transferred: '🔀' }[a] || '•', title = '', body = '';
            if(a === 'created') { title = 'Student added'; body = '<div class="hist-change">' + window.escHtml([d.name, d.department, d.year ? 'Year ' + d.year : '', d.section ? 'Section ' + d.section : ''].filter(Boolean).join(' · ')) + '</div>'; }
            else if(a === 'deleted') { title = 'Student deleted'; body = '<div class="hist-change">' + window.escHtml([d.name, d.department, d.year ? 'Year ' + d.year : '', d.section ? 'Section ' + d.section : ''].filter(Boolean).join(' · ')) + '</div>'; }
            else if(a === 'imported') { title = 'CSV import'; body = '<div class="hist-change">' + window.escHtml(d.result || '') + '</div>'; }
            else if(a === 'transferred') { title = 'Department changed'; let c = d.department || []; body = '<div class="hist-change"><span class="hist-old">' + window.escHtml(c[0] || '(none)') + '</span> → <span class="hist-new">' + window.escHtml(c[1] || '') + '</span></div>'; }
            else {
                let keys = Object.keys(d); title = 'Details updated (' + keys.length + ' field' + (keys.length > 1 ? 's' : '') + ')';
                body = keys.slice(0, 8).map(function(k) {
                    let v = d[k] || [];
                    if(k === 'aadhaar_no' || /photo|copy/.test(k)) return '<div class="hist-change"><b>' + window.escHtml(window.histLabel(k)) + '</b> updated</div>';
                    return '<div class="hist-change"><b>' + window.escHtml(window.histLabel(k)) + ':</b> <span class="hist-old">' + window.escHtml(v[0] || '(empty)') + '</span> → <span class="hist-new">' + window.escHtml(v[1] || '(empty)') + '</span></div>';
                }).join('') + (keys.length > 8 ? '<div class="hist-change">…and ' + (keys.length - 8) + ' more</div>' : '');
            }
            return '<div class="hist-item h-' + window.escHtml(a) + '"><div class="hist-head"><span>' + icon + ' ' + title + '</span><span class="hist-time">' + window.histTime(h.changed_at) + '</span></div><div class="hist-by">by ' + window.escHtml(h.changed_by) + ' (' + window.escHtml(h.role) + ')</div>' + body + '</div>';
        };
        window.showStudentHistory = function() {
            let s = window.currentStudentData; if(!s) return;
            Swal.fire({ title: '🕘 Change history', html: '<div id="hist-list" class="hist-list">Loading...</div>', width: 680, confirmButtonText: 'Close',
                didOpen: function() {
                    window.fetchJsonDiag('get_student_history.php?reg_no=' + encodeURIComponent(s.reg_no)).then(function(list) {
                        let el = document.getElementById('hist-list'); if(!el) return;
                        el.innerHTML = (Array.isArray(list) && list.length) ? list.map(window.histItemHtml).join('') : '<p style="color:#64748b;">No changes recorded yet. From now on, every add, edit and import is saved here.</p>';
                    }).catch(function(err) { let el = document.getElementById('hist-list'); if(el) el.innerHTML = '<p style="color:#b45309;">Could not load the history.<br><small>' + window.escHtml((err && err.message) || err) + '</small></p>'; });
                } });
        };

        // ===================== EVENTS =====================
        window.eventsData = [];
        window.eventsTab = 'up';
        window.evDateParts = function(d) {
            let dt = new Date(String(d) + 'T00:00:00');
            if(isNaN(dt)) return { day: '', mon: '', long: String(d) };
            return { day: dt.getDate(), mon: dt.toLocaleDateString('en-GB', { month: 'short' }), long: dt.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) };
        };
        window.evTime12 = function(t) {
            t = String(t || '').trim(); let m = t.match(/^(\d{1,2}):(\d{2})$/);
            if(!m) return t;
            let h = +m[1], ap = h >= 12 ? 'PM' : 'AM'; h = h % 12 || 12;
            return h + ':' + m[2] + ' ' + ap;
        };
        window.eventCardHtml = function(e, opts) {
            opts = opts || {};
            let dp = window.evDateParts(e.event_date), esc = window.escHtml;
            let meta = [dp.long, window.evTime12(e.event_time), e.venue].filter(function(v) { return v && String(v).trim(); }).map(esc).join(' · ');
            let desc = String(e.description || ''); if(desc.length > 140) desc = desc.slice(0, 140) + '…';
            let poster = e.poster_path
                ? '<img loading="lazy" src="' + esc(e.poster_path) + '" alt="' + esc(e.title) + ' poster">'
                : '<div class="ev-ph">📅</div>';
            let badge = e.scope === 'department' ? '<span class="ev-badge dept">🏢 ' + esc(e.department_name) + ' only</span>' : '<span class="ev-badge">🏫 Whole college</span>';
            let actions = (e.can_edit && !opts.readonly) ? '<div class="ev-actions"><button type="button" onclick="window.openEventForm(' + (+e.id) + ')">✏️ Edit</button><button type="button" class="danger" onclick="window.deleteEvent(' + (+e.id) + ')">🗑️ Delete</button></div>' : '';
            return '<div class="ev-card' + (e.upcoming ? '' : ' ev-past') + '"><div class="ev-poster-wrap" onclick="window.openEventDetail(' + (+e.id) + ')">' + poster + '<div class="ev-date"><b>' + esc(dp.day) + '</b><span>' + esc(dp.mon) + '</span></div></div><div class="ev-body"><div class="ev-title">' + esc(e.title) + '</div><div class="ev-meta">' + meta + '</div>' + (desc ? '<div class="ev-desc">' + esc(desc).replace(/\n/g, ' ') + '</div>' : '') + badge + actions + '</div></div>';
        };
        window.openEventDetail = function(id) {
            let e = (window.eventsData || []).find(function(x) { return +x.id === +id; }); if(!e) return;
            let dp = window.evDateParts(e.event_date), esc = window.escHtml;
            let meta = [dp.long, window.evTime12(e.event_time), e.venue].filter(function(v) { return v && String(v).trim(); }).map(esc).join(' · ');
            Swal.fire({ title: esc(e.title), width: 640, confirmButtonText: 'Close',
                html: (e.poster_path ? '<img src="' + esc(e.poster_path) + '" alt="' + esc(e.title) + ' poster" style="max-width:100%; max-height:62vh; border-radius:12px; margin-bottom:10px;">' : '') + '<div style="color:#64748b; font-weight:700; font-size:14px; margin-bottom:6px;">' + meta + '</div>' + (e.description ? '<div style="text-align:left; white-space:pre-wrap; font-size:14px;">' + esc(e.description) + '</div>' : '') });
        };
        window.loadEvents = function() {
            return window.fetchJsonDiag('get_events.php').then(function(list) {
                window.eventsData = Array.isArray(list) ? list : [];
                window.renderEventsWidget(); window.renderStudentEvents(); window.renderEventsView();
            }).catch(function(err) { console.error('Events:', err); });
        };
        window.refreshEventsView = function() { window.loadEvents(); };
        window.setEventsTab = function(t) {
            window.eventsTab = t;
            document.getElementById('ev-tab-up').classList.toggle('active', t === 'up');
            document.getElementById('ev-tab-past').classList.toggle('active', t === 'past');
            window.renderEventsView();
        };
        window.renderEventsView = function() {
            let grid = document.getElementById('events-grid'); if(!grid) return;
            let role = window.currentUserType, canCreate = (role === 'admin' || role === 'department');
            let btn = document.getElementById('ev-new-btn'); if(btn) btn.style.display = canCreate ? '' : 'none';
            let sub = document.getElementById('ev-subtitle');
            if(sub) sub.innerText = role === 'admin' ? 'College-wide events reach every student. Department events appear only to that department.' : (role === 'department' ? 'Events you add here are shown only to students of your department.' : 'Events for the whole college and for your department.');
            let list = (window.eventsData || []).filter(function(e) { return window.eventsTab === 'up' ? e.upcoming : !e.upcoming; });
            if(window.eventsTab === 'past') list = list.slice().reverse();
            grid.innerHTML = list.length ? list.map(function(e) { return window.eventCardHtml(e); }).join('') : '<div class="ev-empty">' + (window.eventsTab === 'up' ? 'No upcoming events yet.' : 'No past events in the last 60 days.') + '</div>';
        };
        window.renderEventsWidget = function() {
            let box = document.getElementById('events-widget-list'); if(!box) return;
            let list = (window.eventsData || []).filter(function(e) { return e.upcoming; }).slice(0, 6);
            box.innerHTML = list.length ? list.map(function(e) { return window.eventCardHtml(e, { readonly: true }); }).join('') : '<div class="ev-empty">No upcoming events.</div>';
        };
        window.deleteEvent = function(id) {
            Swal.fire({ title: 'Delete this event?', text: 'Students will no longer see it.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Delete', showLoaderOnConfirm: true,
                preConfirm: function() {
                    let fd = new FormData(); fd.append('event_id', id);
                    return fetch('delete_event.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); }).then(function(t) {
                        if(String(t).trim() !== 'Success') throw new Error(String(t).replace(/^Error:\s*/, ''));
                        return true;
                    }).catch(function(err) { Swal.showValidationMessage(err.message); });
                } }).then(function(r) { if(r.isConfirmed && r.value) { window.loadEvents(); } });
        };
        window.openEventForm = function(id) {
            let role = window.currentUserType; if(role !== 'admin' && role !== 'department') return;
            let e = id ? (window.eventsData || []).find(function(x) { return +x.id === +id; }) : null, esc = window.escHtml;
            let who = role === 'admin' ? (e && e.scope === 'department' ? 'students of <b>' + esc(e.department_name) + '</b> only' : '<b>all students of the college</b>') : 'students of <b>' + esc(window.currentDeptName || 'your department') + '</b> only';
            Swal.fire({ title: e ? '✏️ Edit event' : '➕ New event', width: 560, focusConfirm: false, showCancelButton: true, confirmButtonText: e ? 'Save changes' : 'Publish event', confirmButtonColor: '#10b981', showLoaderOnConfirm: true,
                html: '<div class="ev-form"><p class="ev-audience">📣 Visible to: ' + who + '</p>' +
                    '<label>Title *</label><input type="text" id="ev-title" maxlength="200" value="' + esc(e ? e.title : '') + '">' +
                    '<div class="ev-row"><div><label>Date *</label><input type="date" id="ev-date" value="' + esc(e ? e.event_date : '') + '"></div><div><label>Time</label><input type="time" id="ev-time" value="' + esc(e && /^\d{1,2}:\d{2}$/.test(e.event_time || '') ? (e.event_time.length === 4 ? '0' + e.event_time : e.event_time) : '') + '"></div></div>' +
                    '<label>Venue</label><input type="text" id="ev-venue" maxlength="200" value="' + esc(e ? e.venue : '') + '">' +
                    '<label>Description</label><textarea id="ev-desc" rows="3">' + esc(e ? e.description : '') + '</textarea>' +
                    '<label>Poster (PNG only, max 3 MB)</label><input type="file" id="ev-poster" accept="image/png,.png">' +
                    '<div id="ev-poster-msg" class="ev-poster-msg"></div><div id="ev-poster-preview" class="ev-poster-preview">' + ((e && e.poster_path) ? '<img src="' + esc(e.poster_path) + '" alt="current poster"><div style="font-size:12px;color:#64748b;margin-top:4px;"><label style="display:inline;text-transform:none;font-size:12px;"><input type="checkbox" id="ev-remove-poster"> Remove this poster</label></div>' : '') + '</div></div>',
                didOpen: function() {
                    setTimeout(function() { let t = document.getElementById('ev-title'); if(t) t.focus(); }, 60); // cursor starts in the title box
                    let inp = document.getElementById('ev-poster');
                    inp.addEventListener('change', function() {
                        let msg = document.getElementById('ev-poster-msg'), prev = document.getElementById('ev-poster-preview'), f = inp.files[0];
                        msg.innerText = '';
                        if(!f) return;
                        if(f.type !== 'image/png' || !/\.png$/i.test(f.name)) { msg.style.color = '#b91c1c'; msg.innerText = '❌ Only PNG images are allowed. Please choose a .png file.'; inp.value = ''; return; }
                        if(f.size > 3 * 1024 * 1024) { msg.style.color = '#b91c1c'; msg.innerText = '❌ This PNG is larger than 3 MB.'; inp.value = ''; return; }
                        msg.style.color = '#059669'; msg.innerText = '✅ ' + f.name;
                        prev.innerHTML = '<img src="' + URL.createObjectURL(f) + '" alt="poster preview">';
                    });
                },
                preConfirm: function() {
                    let title = document.getElementById('ev-title').value.trim(), date = document.getElementById('ev-date').value;
                    if(!title) { Swal.showValidationMessage('Please type the event title'); return false; }
                    if(!date) { Swal.showValidationMessage('Please choose the event date'); return false; }
                    let fd = new FormData();
                    if(e) fd.append('event_id', e.id);
                    fd.append('title', title); fd.append('event_date', date);
                    fd.append('event_time', document.getElementById('ev-time').value);
                    fd.append('venue', document.getElementById('ev-venue').value.trim());
                    fd.append('description', document.getElementById('ev-desc').value.trim());
                    let f = document.getElementById('ev-poster').files[0]; if(f) fd.append('poster', f);
                    let rm = document.getElementById('ev-remove-poster'); if(rm && rm.checked) fd.append('remove_poster', '1');
                    return fetch('save_event.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); }).then(function(t) {
                        if(String(t).trim() !== 'Success') throw new Error(String(t).replace(/^Error:\s*/, '') || 'Could not save');
                        return true;
                    }).catch(function(err) { Swal.showValidationMessage(err.message); });
                } }).then(function(r) { if(r.isConfirmed && r.value) { window.loadEvents(); Swal.fire({ icon: 'success', title: e ? 'Event updated' : 'Event published', timer: 1400, showConfirmButton: false }); } });
        };
        // ---- student side ----
        window.evSeenKey = function() { let s = window.currentStudentData; return 'ev_seen_' + (s && s.reg_no ? s.reg_no : ''); };
        window.evGetSeen = function() { try { return parseInt(localStorage.getItem(window.evSeenKey()) || '0', 10) || 0; } catch(x) { return 0; } };
        window.evSetSeen = function(n) { try { localStorage.setItem(window.evSeenKey(), String(n)); } catch(x) {} };
        window.renderStudentEvents = function() {
            if(window.currentUserType !== 'student') return;
            let wrap = document.querySelector('#studentDashboardOverlay .new-profile-wrapper'); if(!wrap) return;
            let upcoming = (window.eventsData || []).filter(function(e) { return e.upcoming; });
            let strip = document.getElementById('student-events-strip');
            if(!upcoming.length) { if(strip) strip.remove(); }
            else {
                if(!strip) { strip = document.createElement('div'); strip.id = 'student-events-strip'; strip.className = 'insight-card'; strip.style.margin = '20px 25px 0 25px'; wrap.parentNode.insertBefore(strip, wrap); }
                strip.innerHTML = '<div class="insight-head"><h3>📅 Upcoming events</h3><button type="button" class="btn-dash light" style="padding:7px 12px; font-size:12px;" onclick="window.viewEventsStudent()">See all →</button></div><div class="ev-strip">' + upcoming.slice(0, 6).map(function(e) { return window.eventCardHtml(e, { readonly: true }); }).join('') + '</div>';
            }
            let seen = window.evGetSeen(), unread = (window.eventsData || []).filter(function(e) { return e.upcoming && (+e.id) > seen; }).length;
            let b = document.getElementById('ev-badge'); if(b) { b.innerText = unread; b.style.display = unread ? 'inline-block' : 'none'; }
        };
        window.viewEventsStudent = function() {
            let all = window.eventsData || [], up = all.filter(function(e) { return e.upcoming; }), past = all.filter(function(e) { return !e.upcoming; }).reverse();
            let html = '<div class="ev-grid" style="text-align:left;">' + (up.length ? up.map(function(e) { return window.eventCardHtml(e, { readonly: true }); }).join('') : '<div class="ev-empty">No upcoming events right now.</div>') + '</div>';
            if(past.length) html += '<h4 style="text-align:left; margin:20px 0 10px; color:#64748b;">Recent past events</h4><div class="ev-grid">' + past.slice(0, 4).map(function(e) { return window.eventCardHtml(e, { readonly: true }); }).join('') + '</div>';
            Swal.fire({ title: '📅 College events', html: html, width: 860, confirmButtonText: 'Close' });
            let max = 0; all.forEach(function(e) { if((+e.id) > max) max = +e.id; });
            window.evSetSeen(max);
            let b = document.getElementById('ev-badge'); if(b) b.style.display = 'none';
        };

        // ===================== POLISH: motion helpers =====================
        window.PREFERS_REDUCED = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
        // Cards rise in one after another (only the visible ones; each animation plays once, then the class is removed)
        window.polishReveal = function(root) {
            if(window.PREFERS_REDUCED) return;
            root = root || document;
            let sels = '.stats-row > *, .insight-card, .gender-stat-card, .dept-card-box, .glass-card, .ev-card, .option-card, .profile-banner, .birthday-banner, .new-profile-sidebar, .new-profile-main';
            let nodes = Array.prototype.slice.call(root.querySelectorAll(sels)).filter(function(n) { return n.offsetParent !== null; });
            nodes = nodes.filter(function(n) { return !nodes.some(function(o) { return o !== n && o.contains(n); }); });
            nodes.forEach(function(n, i) { n.classList.remove('p-reveal'); n.style.setProperty('--d', Math.min(i * 0.055, 0.7) + 's'); });
            void document.body.offsetWidth; // restart the animation
            nodes.forEach(function(n) {
                n.classList.add('p-reveal');
                n.addEventListener('animationend', function h(e) { if(e.target !== n) return; n.classList.remove('p-reveal'); n.removeEventListener('animationend', h); });
            });
        };
        // Numbers on the stat cards count up to their value
        window.initCountUp = function() {
            if(window.PREFERS_REDUCED || !window.MutationObserver) return;
            let obs = new MutationObserver(function(muts) {
                muts.forEach(function(m) {
                    let el = m.target.nodeType === 3 ? m.target.parentNode : m.target;
                    if(!el || el.__cu) return;
                    let txt = (el.textContent || '').trim(); if(!/^\d+$/.test(txt)) return;
                    let to = parseInt(txt, 10), from = parseInt(el.dataset.prev || '0', 10);
                    if(from === to) { el.dataset.prev = to; return; }
                    el.__cu = true; let t0 = performance.now(), dur = 900;
                    (function step(t) {
                        let p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
                        el.textContent = String(Math.round(from + (to - from) * e));
                        if(p < 1) requestAnimationFrame(step);
                        else { el.textContent = String(to); el.dataset.prev = to; setTimeout(function() { el.__cu = false; }, 0); }
                    })(t0);
                });
            });
            document.querySelectorAll('.stat-card .num').forEach(function(el) { obs.observe(el, { childList: true, characterData: true, subtree: true }); });
        };
        // Ripple on buttons
        document.addEventListener('pointerdown', function(e) {
            if(window.PREFERS_REDUCED) return;
            let b = e.target.closest && e.target.closest('.btn-dash, .btn-login, .btn-nav, .btn-action, .side-btn, .swal2-confirm, .swal2-cancel, .ev-tab, .menu-toggle, .top-btn');
            if(!b) return;
            let r = b.getBoundingClientRect(), d = Math.max(r.width, r.height), s = document.createElement('span');
            s.className = 'p-ripple'; s.style.width = s.style.height = d + 'px';
            s.style.left = (e.clientX - r.left - d / 2) + 'px'; s.style.top = (e.clientY - r.top - d / 2) + 'px';
            b.appendChild(s); setTimeout(function() { if(s.parentNode) s.parentNode.removeChild(s); }, 700);
        }, true);
        window.addEventListener('load', function() {
            window.initCountUp();
            if(window.Chart) {
                // change single settings only - replacing the whole 'animation' object breaks Chart.js colour animations
                try { Chart.defaults.font.family = "'Poppins', sans-serif"; Chart.defaults.animation.duration = 1100; Chart.defaults.animation.easing = 'easeOutQuart'; } catch(e) { console.error(e); }
            }
        });

        // ===================== Student photograph: only 100 KB to 250 KB is accepted =====================
        document.addEventListener('change', function(e) {
            let t = e.target;
            if(!t || t.type !== 'file' || t.name !== 'student_photo' || !t.files || !t.files[0]) return;
            let kb = t.files[0].size / 1024;
            if(kb >= 100 && kb <= 250) return;
            e.stopImmediatePropagation(); t.value = '';
            let yours = kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : (kb < 100 ? Math.floor(kb) : Math.ceil(kb)) + ' KB';
            Swal.fire({ icon: 'error', title: 'Photo size not allowed', html: 'The photo must be between <b>100 KB</b> and <b>250 KB</b>.<br>Your file is <b>' + yours + '</b>.<br><small style="color:#64748b;">Please resize or compress the photo and choose it again.</small>', confirmButtonText: 'OK' });
        }, true);
        window.updateAnalyticsDashboard = function(data) {
            data = data || [];
            window.updateDeptCompletionCard(data);
            let total = data.length;
            let requiredFields = ['name', 'reg_no', 'gender', 'dob', 'department_name', 'phone', 'email', 'address'];
            let complete = data.filter(s => requiredFields.every(f => s[f] && String(s[f]).trim() !== '')).length;
            let notYet = data.filter(window.isProfileNotYetFilled).length;
            let pending = total - complete - notYet;
            let elTotal = document.getElementById('stat-total'); if(elTotal) elTotal.innerText = total;
            let elComplete = document.getElementById('stat-complete'); if(elComplete) elComplete.innerText = complete;
            let elPending = document.getElementById('stat-pending'); if(elPending) elPending.innerText = pending;
            let elNotYet = document.getElementById('stat-notyet'); if(elNotYet) elNotYet.innerText = notYet;
            let male = data.filter(s => s.gender && s.gender.trim().toLowerCase() === 'male').length;
            let female = data.filter(s => s.gender && s.gender.trim().toLowerCase() === 'female').length;
            let elMale = document.getElementById('total-male-count'); if(elMale) elMale.innerText = male;
            let elFemale = document.getElementById('total-female-count'); if(elFemale) elFemale.innerText = female;
            let hostelers = data.filter(s => s.hosteller && s.hosteller.trim().toLowerCase() === 'yes').length;
            let bus = data.filter(s => s.transport_mode && s.transport_mode.trim().toLowerCase() === 'college bus').length;
            let elHost = document.getElementById('stat-hostelers'); if(elHost) elHost.innerText = hostelers;
            let elBus = document.getElementById('stat-bus'); if(elBus) elBus.innerText = bus;
            let bloodGroups = new Set(data.map(s => s.blood_group && s.blood_group.trim()).filter(v => v));
            let communities = new Set(data.map(s => s.community && s.community.trim()).filter(v => v));
            let religions = new Set(data.map(s => s.religion && s.religion.trim()).filter(v => v));
            let elBlood = document.getElementById('stat-blood-groups'); if(elBlood) elBlood.innerText = bloodGroups.size;
            let elCommunity = document.getElementById('stat-communities'); if(elCommunity) elCommunity.innerText = communities.size;
            let elReligion = document.getElementById('stat-religions'); if(elReligion) elReligion.innerText = religions.size;
            let govtCount = data.filter(s => window.classifySchoolType(s.school_10) === 'Government').length;
            let privCount = data.filter(s => window.classifySchoolType(s.school_10) === 'Private').length;
            let elGovt = document.getElementById('stat-govt-school'); if(elGovt) elGovt.innerText = govtCount;
            let elPriv = document.getElementById('stat-private-school'); if(elPriv) elPriv.innerText = privCount;
            let targetEl = document.getElementById('custom-total-students');
            let target = targetEl ? (parseInt(targetEl.value) || 0) : 0;
            let pct = target > 0 ? Math.min(100, Math.round((total / target) * 100)) : 0;
            let bar = document.getElementById('stat-progress'); if(bar) bar.style.width = pct + '%';
            let txt = document.getElementById('stat-progress-text'); if(txt) txt.innerText = pct + '%';
            if(typeof window.renderDeptCards === 'function') window.renderDeptCards();
            if(typeof window.renderInsights === 'function') window.renderInsights(data);
            if(typeof window.renderBirthdays === 'function') window.renderBirthdays(window.allStudentsData || data);
            if(typeof window.renderEventsWidget === 'function') window.renderEventsWidget();
        };
        window.buildCustomChart = function(data) {
            data = data || window.currentFilteredData || window.allStudentsData || [];
            let xEl = document.getElementById('chart-x-axis');
            let yEl = document.getElementById('chart-y-axis');
            let tEl = document.getElementById('chart-type');
            let xField = xEl ? xEl.value : '';
            let yField = yEl ? yEl.value : 'count';
            let cType = tEl ? tEl.value : 'bar';
            let canvasEl = document.getElementById('customChartCanvas');
            if(!canvasEl) return;
            if(!xField) { Swal.fire('Info', 'Select an X-axis field first.', 'info'); return; }
            if(yField !== 'count' && !data.some(s => !isNaN(parseFloat(s[yField])))) { 
                Swal.fire('Info', 'This field has no numeric data to average. Please choose a numeric field like Marks or Percentage, or use Count of Students.', 'info'); 
                return; 
            }
            let groups = {};
            data.forEach(s => {
                let key = s[xField] && String(s[xField]).trim() !== '' ? String(s[xField]).trim() : 'Unspecified';
                if(!groups[key]) groups[key] = { count: 0, sum: 0 };
                groups[key].count += 1;
                let v = parseFloat(s[yField]);
                if(!isNaN(v)) groups[key].sum += v;
            });
            let labels = Object.keys(groups).sort();
            let values = labels.map(l => yField === 'count' ? groups[l].count : parseFloat((groups[l].sum / groups[l].count).toFixed(2)));
            const ctx = canvasEl.getContext('2d');
            if(window.dynamicChartInstance) window.dynamicChartInstance.destroy();
            Chart.defaults.color = window.isDarkMode ? '#cbd5e1' : '#475569';
            window.dynamicChartInstance = new Chart(ctx, {
                type: cType,
                data: {
                    labels: labels,
                    datasets: [{
                        label: window.SYS_FIELDS[xField] || xField,
                        data: values,
                        backgroundColor: labels.map((_, i) => 'hsla(' + Math.round((i * 360) / Math.max(labels.length, 1)) + ', 70%, 60%, 0.8)'),
                        borderColor: '#3b82f6',
                        borderWidth: 1
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        };
        window.showGenderBreakdown = function() {
            let data = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                data = data.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let depts = {};
            data.forEach(s => {
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                if(!depts[d]) depts[d] = { male: 0, female: 0 };
                let g = s.gender && s.gender.trim().toLowerCase() === 'male' ? 'male' : (s.gender && s.gender.trim().toLowerCase() === 'female' ? 'female' : null);
                if(g) depts[d][g] += 1;
            });
            let rows = Object.keys(depts).sort().map(d => {
                let safeDept = d.replace(/'/g, "\\'");
                let maleHtml = depts[d].male > 0 ?
                    '<button type="button" onclick="window.showGenderDeptDetail(\'' + safeDept + '\', \'male\')" style="background:#eff6ff; border:1px solid #bfdbfe; color:#2563eb; font-weight:700; font-size:12px; padding:5px 12px; border-radius:20px; cursor:pointer; display:inline-flex; align-items:center; gap:4px;">👦 ' + depts[d].male + '</button>' :
                    '<span style="background:#f8fafc; border:1px solid #e2e8f0; color:#cbd5e1; font-weight:700; font-size:12px; padding:5px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:4px;">👦 0</span>';
                let femaleHtml = depts[d].female > 0 ?
                    '<button type="button" onclick="window.showGenderDeptDetail(\'' + safeDept + '\', \'female\')" style="background:#fdf2f8; border:1px solid #fbcfe8; color:#db2777; font-weight:700; font-size:12px; padding:5px 12px; border-radius:20px; cursor:pointer; display:inline-flex; align-items:center; gap:4px;">👧 ' + depts[d].female + '</button>' :
                    '<span style="background:#f8fafc; border:1px solid #e2e8f0; color:#cbd5e1; font-weight:700; font-size:12px; padding:5px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:4px;">👧 0</span>';
                return '<div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e2e8f0;"><span style="font-weight:700; color:#1e293b;">' + d + '</span><span style="display:flex; gap:8px;">' + maleHtml + femaleHtml + '</span></div>';
            }).join('');
            Swal.fire({
                title: 'Gender Diversity Breakdown',
                html: '<div style="text-align:left; max-height:300px; overflow-y:auto;">' + (rows || '<p style="color:#94a3b8;">No data available.</p>') + '</div><div style="font-size:12px; color:#94a3b8; margin-top:10px;">Tap a count to see those students.</div>',
                confirmButtonText: 'Close',
                confirmButtonColor: '#94a3b8'
            });
        };
        window.showGenderDeptDetail = function(deptName, gender) {
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let filtered = baseData.filter(s => {
                let deptOk = s.department_name && s.department_name.trim() === deptName.trim();
                let g = s.gender && s.gender.trim().toLowerCase() === 'male' ? 'male' : (s.gender && s.gender.trim().toLowerCase() === 'female' ? 'female' : null);
                return deptOk && g === gender;
            });
            let icon = gender === 'male' ? '👦' : '👧';
            let safeDept = deptName.replace(/'/g, "\\'");
            Swal.fire({
                title: icon + ' ' + deptName + ' — ' + (gender === 'male' ? 'Male' : 'Female') + ' (' + filtered.length + ')',
                html: '<div style="text-align:left; max-height:280px; overflow-y:auto;">' + window.renderCompactStudentRows(filtered) + '</div>' + window.viewDirectoryBtnHtml("window.viewSpecificDirectory('GenderDept', '" + safeDept + "', '" + gender + "')"),
                showConfirmButton: false, showCancelButton: true, cancelButtonText: '⬅ Back', width: '480px'
            }).then((res) => { if(!res.isConfirmed) window.showGenderBreakdown(); });
        };
        window.showIncompleteProfiles = function() {
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let requiredFields = ['name', 'reg_no', 'gender', 'dob', 'department_name', 'phone', 'email', 'address'];
            let filtered = baseData.filter(s => !window.isProfileNotYetFilled(s) && !requiredFields.every(f => s[f] && String(s[f]).trim() !== ''));
            if(filtered.length === 0) {
                Swal.fire('All Complete! ✅', 'Every student profile has full data.', 'success');
                return;
            }
            let rows = filtered.map(s =>
                '<div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e2e8f0;"><div><strong style="color:#1e293b;">' + (s.name || 'Unnamed') + '</strong><div style="font-size:12px; color:#64748b;">' + (s.reg_no || '-') + ' | ' + (s.department_name || 'Unassigned') + '</div></div></div>'
            ).join('');
            Swal.fire({
                title: '⏳ Incomplete Profiles (' + filtered.length + ')',
                html: '<div style="text-align:left; max-height:280px; overflow-y:auto;">' + rows + '</div><button onclick="window.viewSpecificDirectory(\'Incomplete\')" class="btn-dash primary" style="width:100%; justify-content:center; padding:12px; font-size:14px; background:linear-gradient(135deg, #3b82f6, #2563eb); border-radius:8px; margin-top:15px; color:#fff; border:none; cursor:pointer;">📋 View Student Directory</button>',
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Close',
                width: '480px'
            });
        };
        window.showNotYetProfiles = function() {
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            // "Not Yet" = has login credentials (created via bulk import: reg_no +
            // dob) but hasn't logged into Student Entry and submitted their
            // one-time profile form yet — see window.isProfileNotYetFilled.
            let filtered = baseData.filter(window.isProfileNotYetFilled);
            if(filtered.length === 0) {
                Swal.fire('All Good! ✅', 'Every student with login access has completed their Student Entry.', 'success');
                return;
            }
            let rows = filtered.map(s =>
                '<div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px dashed #e2e8f0;"><div><strong style="color:#1e293b;">' + (s.reg_no || 'Unknown Reg No') + '</strong><div style="font-size:12px; color:#64748b;">Dept: ' + (s.department_name || 'Not set yet') + ' &nbsp;|&nbsp; Year: ' + (s.year_of_study || 'Not set yet') + '</div></div><span style="font-size:11px; color:#ef4444; font-weight:700; background:rgba(239,68,68,0.1); padding:3px 8px; border-radius:20px;">No Entry</span></div>'
            ).join('');
            Swal.fire({
                title: '🚫 Not Yet Filled (' + filtered.length + ')',
                html: '<div style="text-align:left; max-height:280px; overflow-y:auto;">' + rows + '</div><div style="font-size:12px; color:#94a3b8; margin-top:10px;">These students have login access (Register Number + DOB) but haven\'t submitted their Student Entry form yet — department and year will show once they do.</div><button onclick="window.viewSpecificDirectory(\'NotYet\')" class="btn-dash primary" style="width:100%; justify-content:center; padding:12px; font-size:14px; background:linear-gradient(135deg, #3b82f6, #2563eb); border-radius:8px; margin-top:15px; color:#fff; border:none; cursor:pointer;">📋 View Student Directory</button>',
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Close',
                width: '480px'
            });
        };
        window.openTransferModal = function() {
            let deptSelect = document.getElementById('transfer-target-dept');
            let depts = [...new Set((window.allStudentsData || []).map(s => s.department_name).filter(Boolean))].sort();
            if(deptSelect) deptSelect.innerHTML = depts.map(d => '<option value="' + d + '">' + d + '</option>').join('');
            let tbody = document.getElementById('transfer-student-list');
            if(tbody) {
                let data = window.allStudentsData || [];
                tbody.innerHTML = data.length ? data.map(s =>
                    '<tr><td><input type="checkbox" value="' + s.reg_no + '" style="width:16px;height:16px;cursor:pointer;"></td><td>' + (s.name || '-') + '</td><td>' + (s.reg_no || '-') + '</td><td>' + (s.department_name || '-') + '</td><td>' + (s.year_of_study || '-') + '</td><td>' + (s.section || '-') + '</td></tr>'
                ).join('') : '<tr><td colspan="6" style="text-align:center;color:#94a3b8;">No students available.</td></tr>';
            }
            let deptStatsEl = document.getElementById('deptStatsModal');
            let showTransfer = function() {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('transferModal'), {backdrop:'static', keyboard:false}).show();
            };
            if(deptStatsEl && deptStatsEl.classList.contains('show')) {
                deptStatsEl.addEventListener('hidden.bs.modal', showTransfer, { once: true });
                bootstrap.Modal.getInstance(deptStatsEl)?.hide();
            } else {
                showTransfer();
            }
        };
        window.closeTransferModal = function() {
            bootstrap.Modal.getInstance(document.getElementById('transferModal'))?.hide();
        };
        window.closeDeptStatsModal = function() {
            bootstrap.Modal.getInstance(document.getElementById('deptStatsModal'))?.hide();
        };
        window.toggleAllTransfer = function(checkbox) {
            document.querySelectorAll('#transfer-student-list input[type="checkbox"]').forEach(cb => cb.checked = checkbox.checked);
        };
        window.executeTransfer = function() {
            let selected = Array.from(document.querySelectorAll('#transfer-student-list input[type="checkbox"]:checked')).map(cb => cb.value);
            let targetSelect = document.getElementById('transfer-target-dept');
            let targetDept = targetSelect ? targetSelect.value : '';
            if(selected.length === 0) { Swal.fire('Info', 'Select at least one student to transfer.', 'info'); return; }
            if(!targetDept) { Swal.fire('Info', 'Choose a destination department.', 'info'); return; }
            selected.forEach(reg => {
                let s = (window.allStudentsData || []).find(x => String(x.reg_no) === String(reg));
                if(s) s.department_name = targetDept;
            });
            Swal.fire('Transferred!', selected.length + ' student(s) moved to ' + targetDept + '.', 'success');
            window.closeTransferModal();
            window.applyFilters();
        };
        window.renderDeptCards = function() {
            let container = document.getElementById('dept-cards-wrapper');
            if(!container) return;
            container.innerHTML = '';
            
            let depts = {};
            let hasData = false;
            
            (window.allStudentsData || []).forEach(s => {
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                if(!depts[d]) depts[d] = 0;
                depts[d]++;
                hasData = true;
            });
            
            if (window.currentUserType === 'department' && window.currentDeptName) {
                let myDept = window.currentDeptName;
                let myCount = depts[myDept] || 0; 
                depts = {}; 
                depts[myDept] = myCount; 
            } else if (!hasData) {
                depts = { 'BCA': 15, 'BSC.CS': 14, 'Computer Application': 5 };
            }
            
            let colors = ['#3b82f6', '#8b5cf6', '#ec4899', '#10b981', '#f59e0b'];
            let colorIdx = 0;
            for(let [deptName, count] of Object.entries(depts)) {
                let deptStaffLogins = (window.allStaffData || []).filter(function(st) { return st.department_name && st.department_name.trim() === deptName.trim(); });
                let staffCount = deptStaffLogins.length;
                let safeId = deptName.replace(/[^a-zA-Z0-9]/g, '');
                let staffLoginTags = deptStaffLogins.map(function(st) {
                    let safeUser = String(st.username || '').replace(/'/g, "\\'");
                    return '<span onclick="window.showStaffDetails(\'' + safeUser + '\')" style="background:#eff6ff; border:1px solid #bfdbfe; color:#2563eb; font-size:10px; font-weight:700; padding:2px 8px; border-radius:20px; cursor:pointer;">👤 ' + st.staff_name + '</span>';
                }).join('');
                let canManageRoster = window.currentUserType === 'admin' || window.currentUserType === 'department';
                let rosterBadge = canManageRoster ?
                    '<div onclick="event.stopPropagation(); window.quickAddStaffName(\'' + deptName + '\')" style="position:relative; z-index:2; margin-top:10px; display:inline-flex; align-items:center; gap:6px; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:20px; padding:5px 12px; font-size:12px; font-weight:700; color:#475569; cursor:pointer;">👤 ' + staffCount + ' Staff <span style="color:#7c3aed;">+ Add Name</span></div>' :
                    '<div style="position:relative; z-index:2; margin-top:10px; display:inline-flex; align-items:center; gap:6px; background:#f1f5f9; border:1px solid #e2e8f0; border-radius:20px; padding:5px 12px; font-size:12px; font-weight:700; color:#475569;">👤 ' + staffCount + ' Staff</div>';
                let card = document.createElement('div');
                card.className = 'dept-card-box';
                card.style.borderTop = '5px solid ' + colors[colorIdx % colors.length];
                card.innerHTML = '<h3 style="font-size: 20px; color: #1e293b; margin-bottom: 8px; font-weight: 800; z-index: 2; position: relative;">' + deptName + '</h3>' +
                                 '<p style="font-size: 14px; color: #64748b; font-weight: 600; z-index: 2; position: relative;">Total Students: <span style="color:' + colors[colorIdx % colors.length] + '; font-weight:800;">' + count + '</span></p>' +
                                 rosterBadge +
                                 (staffLoginTags ? '<div onclick="event.stopPropagation()" style="position:relative; z-index:2; margin-top:8px; display:flex; flex-wrap:wrap; gap:5px;">' + staffLoginTags + '</div>' : '') +
                                 '<div id="card-roster-' + safeId + '" onclick="event.stopPropagation()" style="position:relative; z-index:2; margin-top:8px; display:flex; flex-wrap:wrap; gap:5px;"></div>' +
                                 '<div class="dept-card-icon" style="position: absolute; right: -15px; bottom: -15px; font-size: 90px; opacity: 0.05; z-index: 1; transform: rotate(-15deg); transition: 0.3s;">📚</div>';
                card.onclick = () => window.showDeptDetails(deptName);
                container.appendChild(card);
                window.refreshCardRosterMini(deptName);
                colorIdx++;
            }
        };
        window.scopeQuery = function() {
            if(window.currentUserType !== 'staff') return '';
            return '&year_of_study=' + encodeURIComponent(window.currentStaffYear || '') + '&section=' + encodeURIComponent(window.currentStaffSection || '') + '&username=' + encodeURIComponent(window.currentStaffUsername || '');
        };
        window.updateStudentInchargeDisplay = function() {
            let box = document.getElementById('s-dash-incharge-box');
            if(!box) return;
            let s = window.currentStudentData;
            if(!s || window.currentUserType !== 'student') { box.style.display = 'none'; return; }
            let match = (window.allStaffData || []).find(function(st) {
                return st.department_name && s.department_name && st.department_name.trim() === s.department_name.trim() &&
                       String(st.year_of_study) === String(s.year_of_study) &&
                       st.section && s.section && st.section.trim() === s.section.trim();
            });
            if(!match) { box.style.display = 'none'; return; }
            document.getElementById('s-dash-incharge-name').innerText = match.staff_name;
            document.getElementById('s-dash-incharge-phone').innerText = (match.phone && match.phone.trim() !== '') ? '📞 ' + match.phone : 'No phone number on file';
            box.style.display = 'block';
        };
        window.fetchJsonDiag = function(url) {
            return fetch(url).then(function(r) { return r.text().then(function(t) {
                try { return JSON.parse(t); } catch(e) {
                    let snip = t.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 160);
                    throw new Error('Server replied HTTP ' + r.status + ': ' + (snip || '(empty reply)'));
                }
            }); });
        };
        window.escDiag = function(x) { return String(x || '').replace(/[&<>"]/g, function(c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]; }); };
        window.loadAllStaffData = function() {
            window.fetchJsonDiag('get_all_staff.php').then(list => { window.staffLoadFailed = !Array.isArray(list); window.staffLoadDetail = Array.isArray(list) ? '' : 'Unexpected reply: ' + JSON.stringify(list).slice(0, 120); window.allStaffData = Array.isArray(list) ? list : []; window.updateStaffLeadershipCard(); window.updateStaffRosterCard(); window.updateStudentInchargeDisplay(); if(typeof window.renderDeptCards === 'function') window.renderDeptCards(); }).catch((err) => { window.staffLoadFailed = true; window.staffLoadDetail = String((err && err.message) || err); window.allStaffData = window.allStaffData || []; window.updateStaffLeadershipCard(); window.updateStaffRosterCard(); window.updateStudentInchargeDisplay(); });
        };
        window.showStaffDetails = function(username) {
            let st = (window.allStaffData || []).find(function(s) { return s.username === username; });
            if(!st) { Swal.fire('Not Found', 'Could not find that staff login.', 'error'); return; }
            let yr = window.YEAR_LABELS[String(st.year_of_study)] || (st.year_of_study + ' Year');
            let safeUser = String(st.username || '').replace(/'/g, "\\'");
            let safePhone = String(st.phone || '').replace(/'/g, "\\'");
            let canEdit = window.currentUserType === 'admin' || window.currentUserType === 'department';
            Swal.fire({
                title: st.staff_name,
                html: '<div style="text-align:left; font-size:14px;">' +
                      '<div style="padding:8px 0; border-bottom:1px dashed #e2e8f0;"><span style="color:#94a3b8; font-size:11px; text-transform:uppercase; font-weight:700;">Username</span><div style="color:#1e293b; font-weight:600;">' + st.username + '</div></div>' +
                      '<div style="padding:8px 0; border-bottom:1px dashed #e2e8f0;"><span style="color:#94a3b8; font-size:11px; text-transform:uppercase; font-weight:700;">Phone Number</span><div style="display:flex; justify-content:space-between; align-items:center;"><div style="color:#1e293b; font-weight:600;">' + (st.phone && st.phone.trim() !== '' ? st.phone : '<span style=\"color:#cbd5e1; font-style:italic;\">Not set</span>') + '</div>' + (canEdit ? '<button type="button" onclick="window.quickEditStaffPhone(\'' + safeUser + '\', \'' + safePhone + '\')" style="background:#eff6ff; border:1px solid #bfdbfe; color:#2563eb; font-size:11px; font-weight:700; padding:4px 10px; border-radius:20px; cursor:pointer;">✏️ Edit</button>' : '') + '</div></div>' +
                      '<div style="padding:8px 0; border-bottom:1px dashed #e2e8f0;"><span style="color:#94a3b8; font-size:11px; text-transform:uppercase; font-weight:700;">Incharge Of</span><div style="color:#1e293b; font-weight:600;">' + st.department_name + ' • ' + yr + ' • Section ' + st.section + '</div></div>' +
                      '</div>',
                confirmButtonText: 'Close',
                confirmButtonColor: '#94a3b8'
            });
        };
        window.quickEditStaffPhone = function(username, currentPhone) {
            Swal.fire({
                title: 'Update Phone Number',
                input: 'tel',
                inputValue: currentPhone || '',
                inputPlaceholder: 'Phone number',
                showCancelButton: true,
                confirmButtonText: 'Save',
                preConfirm: function(phone) {
                    let fd = new FormData();
                    fd.append('action', 'update');
                    fd.append('current_user', username);
                    fd.append('staff_phone', phone || '');
                    return fetch('add_staff_account.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); });
                }
            }).then(function(result) {
                if(!result.isConfirmed) return;
                if(result.value && result.value.trim() === 'Success') {
                    window.loadAllStaffData();
                    Swal.fire({icon:'success', title:'Phone Updated', timer:1200, showConfirmButton:false}).then(function() {
                        window.showStaffDetails(username);
                    });
                } else {
                    Swal.fire('Error', 'Could not save. Please try again.', 'error');
                }
            });
        };
        window.updateMyPhone = function() {
            if(!window.currentStaffUsername) { Swal.fire('Error', 'Could not identify your login. Please log out and back in.', 'error'); return; }
            let mine = (window.allStaffData || []).find(function(st) { return st.username === window.currentStaffUsername; });
            let currentPhone = mine ? mine.phone : '';
            Swal.fire({
                title: 'My Phone Number',
                html: '<p style="font-size:12px; color:#64748b; margin:-8px 0 12px;">Shown to students in your class, and to admin/department.</p>',
                input: 'tel',
                inputValue: currentPhone || '',
                inputPlaceholder: 'Phone number',
                showCancelButton: true,
                confirmButtonText: 'Save',
                preConfirm: function(phone) {
                    let fd = new FormData();
                    fd.append('action', 'update');
                    fd.append('current_user', window.currentStaffUsername);
                    fd.append('staff_phone', phone || '');
                    return fetch('add_staff_account.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); });
                }
            }).then(function(result) {
                if(!result.isConfirmed) return;
                if(result.value && result.value.trim() === 'Success') {
                    window.loadAllStaffData();
                    Swal.fire({icon:'success', title:'Phone Number Saved', timer:1400, showConfirmButton:false});
                } else {
                    Swal.fire('Error', 'Could not save. Please try again.', 'error');
                }
            });
        };
        window.updateStaffLeadershipCard = function() {
            let staffList = window.allStaffData || [];
            let isDept = window.currentUserType === 'department' && window.currentDeptName;
            if(isDept) { staffList = staffList.filter(function(st) { return st.department_name && st.department_name.trim() === window.currentDeptName.trim(); }); }
            let totalEl = document.getElementById('stat-total-staff');
            if(totalEl) totalEl.innerText = staffList.length + ' Staff';
            let inchargeContainer = document.getElementById('staff-incharge-list');
            if(inchargeContainer) {
                if(staffList.length === 0) {
                    inchargeContainer.innerHTML = window.staffLoadFailed ? '<p style="color:#b45309; font-size:13px; font-weight:600;">⚠️ Could not load the staff list from the server. Open <b>check_install.php</b> on your site to see which file is missing or old.<br><small style="font-weight:400; color:#92400e;">' + window.escDiag(window.staffLoadDetail) + '</small></p>' : '<p style="color:#94a3b8; font-size:13px; font-style:italic;">No staff logins created yet.</p>';
                } else {
                    inchargeContainer.innerHTML = staffList.map(function(st) {
                        let yr = window.YEAR_LABELS[String(st.year_of_study)] || (st.year_of_study + ' Year');
                        let safeUser = String(st.username || '').replace(/'/g, "\\'");
                        return '<div onclick="window.showStaffDetails(\'' + safeUser + '\')" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px 12px; display:flex; justify-content:space-between; align-items:center; gap:10px; cursor:pointer;">' +
                               '<span style="font-weight:700; color:#1e293b; font-size:13px;">' + st.staff_name + '</span>' +
                               '<span style="color:#64748b; font-size:12px; text-align:right;">' + st.department_name + ' • ' + yr + ' • Sec ' + st.section + '</span>' +
                               '</div>';
                    }).join('');
                }
            }
            let hodContainer = document.getElementById('dept-hod-list');
            if(hodContainer) {
                let deptNames = Array.from(new Set((window.allStudentsData || []).map(function(s) { return s.department_name && s.department_name.trim(); }).filter(Boolean)));
                if(isDept) deptNames = deptNames.filter(function(d) { return d === window.currentDeptName.trim(); });
                if(deptNames.length === 0) {
                    hodContainer.innerHTML = '<p style="color:#94a3b8; font-size:13px; font-style:italic;">No departments yet.</p>';
                } else {
                    hodContainer.innerHTML = deptNames.map(function(d) {
                        return '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px 12px; display:flex; justify-content:space-between; align-items:center;" id="hod-row-' + d.replace(/[^a-zA-Z0-9]/g, '') + '"><span style="font-weight:700; color:#1e293b; font-size:13px;">' + d + '</span><span style="color:#94a3b8; font-size:12px; font-style:italic;">Loading...</span></div>';
                    }).join('');
                    deptNames.forEach(function(d) {
                        fetch('get_dept_info.php?dept_name=' + encodeURIComponent(d)).then(function(res) { return res.json(); }).then(function(data) {
                            let row = document.getElementById('hod-row-' + d.replace(/[^a-zA-Z0-9]/g, ''));
                            if(row) {
                                let span = row.querySelector('span:last-child');
                                let hodName = data && data.hod_name ? data.hod_name : '';
                                if(span) { span.innerText = hodName || 'Not set'; span.style.cssText = hodName ? 'color:#64748b; font-size:12px;' : 'color:#cbd5e1; font-size:12px; font-style:italic;'; }
                            }
                        }).catch(function() {
                            let row = document.getElementById('hod-row-' + d.replace(/[^a-zA-Z0-9]/g, ''));
                            if(row) { let span = row.querySelector('span:last-child'); if(span) span.innerText = 'Unavailable'; }
                        });
                    });
                }
            }
        };
        window.updateStaffRosterCard = function() {
            let rosterContainer = document.getElementById('dept-staff-roster-list');
            if(!rosterContainer) return;
            let isDept = window.currentUserType === 'department' && window.currentDeptName;
            let deptNames = Array.from(new Set((window.allStudentsData || []).map(function(s) { return s.department_name && s.department_name.trim(); }).filter(Boolean)));
            if(isDept) deptNames = deptNames.filter(function(d) { return d === window.currentDeptName.trim(); });
            if(deptNames.length === 0) {
                rosterContainer.innerHTML = '<p style="color:#94a3b8; font-size:13px; font-style:italic;">No departments yet.</p>';
                return;
            }
            rosterContainer.innerHTML = deptNames.map(function(d) {
                let safeId = d.replace(/[^a-zA-Z0-9]/g, '');
                return '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:10px 12px;">' +
                       '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">' +
                       '<span style="font-weight:700; color:#1e293b; font-size:13px;">' + d + '</span>' +
                       '<button type="button" class="btn-dash light" onclick="window.quickAddStaffName(\'' + d + '\')" style="padding:3px 9px; font-size:11px; font-weight:bold;">+ Add</button>' +
                       '</div>' +
                       '<div id="roster-names-' + safeId + '" style="display:flex; flex-wrap:wrap; gap:6px;"><span style="color:#94a3b8; font-size:11px; font-style:italic;">Loading...</span></div>' +
                       '</div>';
            }).join('');
            deptNames.forEach(function(d) {
                window.refreshStaffRosterRow(d);
            });
        };
        window.refreshStaffRosterRow = function(deptName) {
            let safeId = deptName.replace(/[^a-zA-Z0-9]/g, '');
            fetch('get_dept_info.php?dept_name=' + encodeURIComponent(deptName)).then(function(res) { return res.json(); }).then(function(info) {
                let namesBox = document.getElementById('roster-names-' + safeId);
                if(!namesBox) return;
                let names = (info && info.staff_members) ? info.staff_members.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];
                if(names.length === 0) {
                    namesBox.innerHTML = '<span style="color:#cbd5e1; font-size:11px; font-style:italic;">No names added yet.</span>';
                } else {
                    namesBox.innerHTML = names.map(function(n) {
                        return '<span style="background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; font-size:11px; font-weight:600; padding:3px 8px; border-radius:20px; display:inline-flex; align-items:center; gap:5px;">' + n +
                               '<span onclick="window.removeStaffRosterName(\'' + deptName + '\', \'' + n.replace(/'/g, "\\'") + '\')" style="cursor:pointer; color:#c2410c; font-weight:800;">&times;</span></span>';
                    }).join('');
                }
            }).catch(function() {
                let namesBox = document.getElementById('roster-names-' + safeId);
                if(namesBox) namesBox.innerHTML = '<span style="color:#cbd5e1; font-size:11px; font-style:italic;">Unavailable.</span>';
            });
        };
        window.refreshCardRosterMini = function(deptName) {
            let safeId = deptName.replace(/[^a-zA-Z0-9]/g, '');
            fetch('get_dept_info.php?dept_name=' + encodeURIComponent(deptName)).then(function(res) { return res.json(); }).then(function(info) {
                let box = document.getElementById('card-roster-' + safeId);
                if(!box) return;
                let names = (info && info.staff_members) ? info.staff_members.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];
                box.innerHTML = names.map(function(n) {
                    return '<span style="background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; font-size:10px; font-weight:600; padding:2px 7px; border-radius:20px;">' + n + '</span>';
                }).join('');
            }).catch(function() {});
        };
        window.refreshPopupRoster = function(deptName, safeId) {
            let canManageRoster = window.currentUserType === 'admin' || window.currentUserType === 'department';
            fetch('get_dept_info.php?dept_name=' + encodeURIComponent(deptName)).then(function(res) { return res.json(); }).then(function(info) {
                let box = document.getElementById('popup-roster-' + safeId);
                if(!box) return;
                let names = (info && info.staff_members) ? info.staff_members.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];
                if(names.length === 0) {
                    box.innerHTML = '<span style="color:#cbd5e1; font-size:11px; font-style:italic;">No names added yet.</span>';
                } else {
                    box.innerHTML = names.map(function(n) {
                        let removeBtn = canManageRoster ? ('<span onclick="window.removeStaffRosterName(\'' + deptName + '\', \'' + n.replace(/'/g, "\\'") + '\')" style="cursor:pointer; color:#c2410c; font-weight:800;">&times;</span>') : '';
                        return '<span style="background:#fff7ed; border:1px solid #fed7aa; color:#9a3412; font-size:11px; font-weight:600; padding:3px 8px; border-radius:20px; display:inline-flex; align-items:center; gap:5px;">' + n + removeBtn + '</span>';
                    }).join('');
                }
            }).catch(function() {
                let box = document.getElementById('popup-roster-' + safeId);
                if(box) box.innerHTML = '<span style="color:#cbd5e1; font-size:11px; font-style:italic;">Unavailable.</span>';
            });
        };
        window.quickAddStaffName = function(deptName, reopenPopupAfter) {
            Swal.fire({
                title: 'Add Staff Name',
                html: '<p style="font-size:12px; color:#64748b; margin:-8px 0 12px;">Name only - no login is created. For a real staff login, use Manage Staff.</p>',
                input: 'text',
                inputPlaceholder: 'Staff name',
                showCancelButton: true,
                confirmButtonText: 'Add',
                preConfirm: function(name) {
                    if(!name || !name.trim()) { Swal.showValidationMessage('Enter a name.'); return false; }
                    return fetch('get_dept_info.php?dept_name=' + encodeURIComponent(deptName)).then(function(r) { return r.json(); }).then(function(info) {
                        let existing = (info && info.staff_members) ? info.staff_members.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];
                        existing.push(name.trim());
                        let fd = new FormData();
                        fd.append('dept_name', deptName);
                        fd.append('field_type', 'staff');
                        fd.append('field_value', existing.join(', '));
                        return fetch('update_dept_info.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); });
                    });
                }
            }).then(function(result) {
                if(!result.isConfirmed) return;
                if(result.value && result.value.trim() === 'Success') {
                    window.refreshStaffRosterRow(deptName);
                    window.refreshCardRosterMini(deptName);
                    Swal.fire({icon:'success', title:'Name Added', text:deptName + '\'s roster has been updated.', timer:1400, showConfirmButton:false}).then(function() {
                        if(reopenPopupAfter) window.showDeptDetails(deptName);
                    });
                } else {
                    Swal.fire('Error', 'Could not save. Please try again.', 'error');
                }
            });
        };
        window.removeStaffRosterName = function(deptName, name) {
            fetch('get_dept_info.php?dept_name=' + encodeURIComponent(deptName)).then(function(r) { return r.json(); }).then(function(info) {
                let existing = (info && info.staff_members) ? info.staff_members.split(',').map(function(s) { return s.trim(); }).filter(Boolean) : [];
                existing = existing.filter(function(n) { return n !== name; });
                let fd = new FormData();
                fd.append('dept_name', deptName);
                fd.append('field_type', 'staff');
                fd.append('field_value', existing.join(', '));
                return fetch('update_dept_info.php', { method: 'POST', body: fd }).then(function(r) { return r.text(); });
            }).then(function(data) {
                if(data && data.trim() === 'Success') {
                    window.refreshStaffRosterRow(deptName);
                    window.refreshCardRosterMini(deptName);
                    let safeId = deptName.replace(/[^a-zA-Z0-9]/g, '');
                    window.refreshPopupRoster(deptName, safeId);
                }
            }).catch(function() {});
        };
        window.renderYearCards = function(deptName, yearCount, deptInfo, yearSections) {
            let info = deptInfo || {};
            let sections = yearSections || {};
            let safeDept = String(deptName).replace(/'/g, "\\'");
            let uidBase = safeDept.replace(/[^a-zA-Z0-9]/g, '');
            let colors = ['#3b82f6', '#8b5cf6', '#ec4899', '#10b981'];
            let out = '';
            ['1', '2', '3', '4'].forEach(function(yr, idx) {
                let count = yearCount[yr] || 0;
                let secMap = sections[yr] || {};
                let secKeys = Object.keys(secMap).sort();
                let color = colors[idx % colors.length];
                out += '<div style="margin-bottom:16px;">' +
                       '<div style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase; margin-bottom:8px; display:flex; align-items:center; justify-content:space-between;">' +
                       '<span>' + (window.YEAR_LABELS[yr] || (yr + ' Year')) + '</span>' +
                       '<span style="color:#94a3b8; font-weight:600; text-transform:none; font-size:11px;">' + count + ' student' + (count === 1 ? '' : 's') + '</span>' +
                       '</div>' +
                       '<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:10px;">';
                if(secKeys.length === 0) {
                    let inchargeVal = info['year_' + yr + '_incharge'] || '';
                    let uid = 'year-incharge-' + yr + '-' + uidBase;
                    let btnId = 'btn-' + uid;
                    out += '<div style="background:#f1f5f9; border:1px solid #e2e8f0; border-radius:10px; padding:14px;">' +
                           '<div style="font-weight:700; color:#94a3b8; font-size:12px; margin-bottom:10px;">No students yet</div>' +
                           '<div style="font-size:10px; color:#94a3b8; font-weight:700; text-transform:uppercase; margin-bottom:4px;">Incharge Staff</div>' +
                           '<div style="display:flex; align-items:center; gap:6px;">' +
                           '<input type="text" id="' + uid + '" value="' + inchargeVal + '" placeholder="Not Assigned" disabled style="border:none; background:transparent; font-size:13px; font-weight:600; color:#475569; flex:1; outline:none; padding:2px; min-width:0;">' +
                           '<button type="button" class="btn-dash light" id="' + btnId + '" onclick="window.toggleDeptEdit(\'' + uid + '\', \'' + btnId + '\', \'' + safeDept + '\', \'year' + yr + '_incharge\')" style="padding:4px 10px; font-size:11px; font-weight:bold; min-width:50px; flex-shrink:0;">Edit</button>' +
                           '</div>' +
                           '</div>';
                } else {
                    secKeys.forEach(function(sk) {
                        let safeSecKey = String(sk).replace(/[^a-zA-Z0-9]/g, '') || 'sec';
                        let safeSecQuote = String(sk).replace(/'/g, "\\'");
                        let secCount = secMap[sk];
                        let inchargeField = 'year' + yr + '_sec_' + safeSecKey + '_incharge';
                        let staffMatch = (window.allStaffData || []).find(function(st) {
                            return st.department_name && st.department_name.trim() === String(deptName).trim() && String(st.year_of_study) === String(yr) && st.section && st.section.trim() === String(sk).trim();
                        });
                        let inchargeVal = staffMatch ? staffMatch.staff_name : (info[inchargeField] || '');
                        let uid = 'sec-incharge-' + yr + '-' + safeSecKey + '-' + uidBase;
                        let btnId = 'btn-' + uid;
                        let inchargeAction = staffMatch ?
                            '<span title="Name comes from an actual staff login for this class" style="font-size:10px; color:#10b981; font-weight:700; flex-shrink:0; white-space:nowrap;">✓ Linked</span>' :
                            (window.currentUserType === 'staff' ? '' : '<button type="button" class="btn-dash light" id="' + btnId + '" onclick="window.toggleDeptEdit(\'' + uid + '\', \'' + btnId + '\', \'' + safeDept + '\', \'' + inchargeField + '\')" style="padding:4px 10px; font-size:11px; font-weight:bold; min-width:50px; flex-shrink:0;">Edit</button>');
                        out += '<div onclick="window.viewSpecificDirectory(\'DeptYearSection\', \'' + safeDept + '\', \'' + yr + '\', \'' + safeSecQuote + '\')" style="background:#f1f5f9; border:1px solid #e2e8f0; border-radius:10px; padding:14px; cursor:pointer; transition:0.2s;">' +
                               '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">' +
                               '<span style="font-weight:800; color:#1e293b; font-size:14px;">Section ' + sk + '</span>' +
                               '<span style="background:' + color + '; color:#fff; font-weight:700; font-size:12px; padding:3px 10px; border-radius:20px;">' + secCount + '</span>' +
                               '</div>' +
                               '<div style="font-size:10px; color:#94a3b8; font-weight:700; text-transform:uppercase; margin-bottom:4px;">Incharge Staff</div>' +
                               '<div style="display:flex; align-items:center; gap:6px;" onclick="event.stopPropagation()">' +
                               '<input type="text" id="' + uid + '" value="' + inchargeVal + '" placeholder="Not Assigned" disabled style="border:none; background:transparent; font-size:13px; font-weight:600; color:#475569; flex:1; outline:none; padding:2px; min-width:0;">' +
                               inchargeAction +
                               '</div>' +
                               '</div>';
                    });
                }
                out += '</div></div>';
            });
            return out;
        };
        window.showDeptDetails = function(deptName) {
            let deptStudents = (window.allStudentsData || []).filter(s => {
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                return d === deptName;
            });
            
            let maleCount = 0; let femaleCount = 0; let yearCount = { '1':0, '2':0, '3':0, '4':0 };
            let yearSections = { '1':{}, '2':{}, '3':{}, '4':{} };
            
            deptStudents.forEach(s => {
                let g = s.gender && s.gender.trim().toLowerCase() === 'male' ? 'Male' : (s.gender && s.gender.trim().toLowerCase() === 'female' ? 'Female' : 'Other');
                if(g === 'Male') maleCount++; else if (g === 'Female') femaleCount++;
                
                let y = s.year_of_study && s.year_of_study.trim() !== '' ? s.year_of_study.trim() : 'N/A';
                if(yearCount[y] !== undefined) yearCount[y]++;
                if(yearSections[y]) {
                    let sec = s.section && s.section.trim() !== '' ? s.section.trim() : 'Unassigned';
                    yearSections[y][sec] = (yearSections[y][sec] || 0) + 1;
                }
            });
            
            fetch('get_dept_info.php?dept_name=' + encodeURIComponent(deptName))
            .then(res => res.json())
            .then(data => {
                let currentHOD = data.hod_name || '';
                let safeRosterId = deptName.replace(/[^a-zA-Z0-9]/g, '');
                let deptStaffList = (window.allStaffData || []).filter(function(st) { return st.department_name && st.department_name.trim() === deptName.trim(); });
                let deptStaffHtml = deptStaffList.length === 0 ?
                    '<p style="color:#94a3b8; font-size:12px; font-style:italic; margin:0;">No staff logins yet for this department.</p>' :
                    deptStaffList.map(function(st) {
                        let yr = window.YEAR_LABELS[String(st.year_of_study)] || (st.year_of_study + ' Year');
                        let safeUser = String(st.username || '').replace(/'/g, "\\'");
                        return '<div onclick="window.showStaffDetails(\'' + safeUser + '\')" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:8px 10px; display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; cursor:pointer;">' +
                               '<span style="font-weight:700; color:#1e293b; font-size:12px;">' + st.staff_name + '</span>' +
                               '<span style="color:#64748b; font-size:11px;">' + yr + ' • Sec ' + st.section + '</span>' +
                               '</div>';
                    }).join('');
                let staffAddBtn = window.currentUserType === 'admin' ? '<button type="button" class="btn-dash light" onclick="window.quickAddStaffName(\'' + deptName + '\', true)" style="padding:4px 10px; font-size:11px; font-weight:bold;">+ Add Name</button>' : '';
                let dirButton = '';
                if(window.currentUserType === 'admin') {
                    dirButton = '<button onclick="window.viewSpecificDirectory(\'Dept\', \'' + deptName + '\')" class="btn-dash primary" style="width:100%; justify-content:center; padding:12px; font-size:14px; background:linear-gradient(135deg, #3b82f6, #2563eb); margin-top:15px; border-radius:8px;">📋 View Student Directory</button>';
                }
                Swal.fire({
                    customClass: window.currentUserType === 'admin' ? { popup: 'dept-fullscreen-popup' } : {},
                    title: deptName + ' Analytics',
                    html: '<div style="text-align:left; font-size:14px; font-family:\'Poppins\',sans-serif;">' +
                          '<div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #cbd5e1;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase; margin-bottom:5px;">Head of Department</div>' +
                          '<div style="display:flex; align-items:center; gap:10px;">' +
                          '<span style="font-size:18px;">🎓</span>' +
                          '<input type="text" id="edit-hod-name" value="' + currentHOD + '" disabled style="border:none; background:transparent; font-size:16px; font-weight:700; color:#1e293b; width:100%; outline:none; padding:5px; transition:0.3s;">' +
                          (window.currentUserType === 'staff' ? '' : '<button type="button" class="btn-dash light" id="btn-edit-hod" onclick="window.toggleDeptEdit(\'edit-hod-name\', \'btn-edit-hod\', \'' + deptName + '\', \'hod\')" style="padding:6px 15px; font-size:12px; font-weight:bold; min-width: 80px;">Edit</button>') +
                          '</div></div>' +
                          '<div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #cbd5e1;">' +
                          '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">' +
                          '<span style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase;">👤 Staff in this Department (' + deptStaffList.length + ')</span>' +
                          staffAddBtn +
                          '</div>' +
                          deptStaffHtml +
                          '</div>' +
                          '<div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #cbd5e1;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase; margin-bottom:8px;">📋 Staff Roster (names only)</div>' +
                          '<div id="popup-roster-' + safeRosterId + '" style="display:flex; flex-wrap:wrap; gap:6px;"><span style="color:#cbd5e1; font-size:11px; font-style:italic;">Loading...</span></div>' +
                          '</div>' +
                          '<div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:15px;">' +
                          '<div style="background:#f1f5f9; padding:10px; border-radius:8px;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:11px;">MALE STUDENTS</div>' +
                          '<div style="color:#3b82f6; font-weight:800; font-size:18px;">' + maleCount + '</div>' +
                          '</div><div style="background:#f1f5f9; padding:10px; border-radius:8px;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:11px;">FEMALE STUDENTS</div>' +
                          '<div style="color:#ec4899; font-weight:800; font-size:18px;">' + femaleCount + '</div>' +
                          '</div></div>' +
                          '<div style="color:#10b981; font-weight:bold; font-size:13px; margin-bottom:8px; text-transform:uppercase;">📅 Year-wise Sections</div>' +
                          window.renderYearCards(deptName, yearCount, data, yearSections) +
                          dirButton + '</div>',
                    showConfirmButton: true,
                    confirmButtonText: 'Close',
                    confirmButtonColor: '#94a3b8',
                    didOpen: () => { window.refreshPopupRoster(deptName, safeRosterId); }
                });
            }).catch(err => {
                let currentHOD = '';
                let safeRosterId = deptName.replace(/[^a-zA-Z0-9]/g, '');
                let deptStaffList = (window.allStaffData || []).filter(function(st) { return st.department_name && st.department_name.trim() === deptName.trim(); });
                let deptStaffHtml = deptStaffList.length === 0 ?
                    '<p style="color:#94a3b8; font-size:12px; font-style:italic; margin:0;">No staff logins yet for this department.</p>' :
                    deptStaffList.map(function(st) {
                        let yr = window.YEAR_LABELS[String(st.year_of_study)] || (st.year_of_study + ' Year');
                        let safeUser = String(st.username || '').replace(/'/g, "\\'");
                        return '<div onclick="window.showStaffDetails(\'' + safeUser + '\')" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:8px 10px; display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; cursor:pointer;">' +
                               '<span style="font-weight:700; color:#1e293b; font-size:12px;">' + st.staff_name + '</span>' +
                               '<span style="color:#64748b; font-size:11px;">' + yr + ' • Sec ' + st.section + '</span>' +
                               '</div>';
                    }).join('');
                let staffAddBtn = window.currentUserType === 'admin' ? '<button type="button" class="btn-dash light" onclick="window.quickAddStaffName(\'' + deptName + '\', true)" style="padding:4px 10px; font-size:11px; font-weight:bold;">+ Add Name</button>' : '';
                let dirButton = '';
                if(window.currentUserType === 'admin') {
                    dirButton = '<button onclick="window.viewSpecificDirectory(\'Dept\', \'' + deptName + '\')" class="btn-dash primary" style="width:100%; justify-content:center; padding:12px; font-size:14px; background:linear-gradient(135deg, #3b82f6, #2563eb); margin-top:15px; border-radius:8px;">📋 View Student Directory</button>';
                }
                Swal.fire({
                    customClass: window.currentUserType === 'admin' ? { popup: 'dept-fullscreen-popup' } : {},
                    title: deptName + ' Analytics',
                    html: '<div style="text-align:left; font-size:14px; font-family:\'Poppins\',sans-serif;">' +
                          '<div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #cbd5e1;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase; margin-bottom:5px;">Head of Department</div>' +
                          '<div style="display:flex; align-items:center; gap:10px;">' +
                          '<span style="font-size:18px;">🎓</span>' +
                          '<input type="text" id="edit-hod-name" value="' + currentHOD + '" disabled style="border:none; background:transparent; font-size:16px; font-weight:700; color:#1e293b; width:100%; outline:none; padding:5px; transition:0.3s;">' +
                          (window.currentUserType === 'staff' ? '' : '<button type="button" class="btn-dash light" id="btn-edit-hod" onclick="window.toggleDeptEdit(\'edit-hod-name\', \'btn-edit-hod\', \'' + deptName + '\', \'hod\')" style="padding:6px 15px; font-size:12px; font-weight:bold; min-width: 80px;">Edit</button>') +
                          '</div></div>' +
                          '<div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #cbd5e1;">' +
                          '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">' +
                          '<span style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase;">👤 Staff in this Department (' + deptStaffList.length + ')</span>' +
                          staffAddBtn +
                          '</div>' +
                          deptStaffHtml +
                          '</div>' +
                          '<div style="margin-bottom:15px; padding-bottom:15px; border-bottom:1px dashed #cbd5e1;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:12px; text-transform:uppercase; margin-bottom:8px;">📋 Staff Roster (names only)</div>' +
                          '<div id="popup-roster-' + safeRosterId + '" style="display:flex; flex-wrap:wrap; gap:6px;"><span style="color:#cbd5e1; font-size:11px; font-style:italic;">Loading...</span></div>' +
                          '</div>' +
                          '<div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:15px;">' +
                          '<div style="background:#f1f5f9; padding:10px; border-radius:8px;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:11px;">MALE STUDENTS</div>' +
                          '<div style="color:#3b82f6; font-weight:800; font-size:18px;">' + maleCount + '</div>' +
                          '</div><div style="background:#f1f5f9; padding:10px; border-radius:8px;">' +
                          '<div style="color:#64748b; font-weight:bold; font-size:11px;">FEMALE STUDENTS</div>' +
                          '<div style="color:#ec4899; font-weight:800; font-size:18px;">' + femaleCount + '</div>' +
                          '</div></div>' +
                          '<div style="color:#10b981; font-weight:bold; font-size:13px; margin-bottom:8px; text-transform:uppercase;">📅 Year-wise Sections</div>' +
                          window.renderYearCards(deptName, yearCount, {}, yearSections) +
                          dirButton + '</div>',
                    showConfirmButton: true,
                    confirmButtonText: 'Close',
                    confirmButtonColor: '#94a3b8',
                    didOpen: () => { window.refreshPopupRoster(deptName, safeRosterId); }
                });
            });
        };
        window.showCategoryDetails = function(category) {
            let filtered = [];
            let title = '';
            
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            if(category === 'Hosteler') {
                filtered = baseData.filter(s => s.hosteller && s.hosteller.trim().toLowerCase() === 'yes');
                title = 'Hostelers Analytics';
            } else if (category === 'Bus') {
                filtered = baseData.filter(s => s.transport_mode && s.transport_mode.trim().toLowerCase() === 'college bus');
                title = 'College Bus Analytics';
            }
            let tMale=0; let tFemale=0;
            let years = {'1':0, '2':0, '3':0, '4':0};
            let depts = {};
            filtered.forEach(s => {
                let g = s.gender && s.gender.trim().toLowerCase() === 'male' ? 'Male' : (s.gender && s.gender.trim().toLowerCase() === 'female' ? 'Female' : 'Other');
                if(g === 'Male') tMale++; else if(g === 'Female') tFemale++;
                
                let y = s.year_of_study ? s.year_of_study.toString().trim() : 'N/A';
                if(years[y] !== undefined) years[y]++;
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                if(!depts[d]) depts[d] = 0;
                depts[d]++;
            });
            let htmlString = '<div style="text-align:left; font-size:14px; font-family:\'Poppins\',sans-serif;">' +
                '<div style="display:flex; justify-content:space-between; margin-bottom:15px;">' +
                    '<div style="background:rgba(59, 130, 246, 0.1); padding:10px 15px; border-radius:8px; color:#3b82f6; font-weight:700; flex:1; margin-right:10px; text-align:center;">👦 Male: <span style="font-size:18px;">' + tMale + '</span></div>' +
                    '<div style="background:rgba(236, 72, 153, 0.1); padding:10px 15px; border-radius:8px; color:#ec4899; font-weight:700; flex:1; text-align:center;">👧 Female: <span style="font-size:18px;">' + tFemale + '</span></div>' +
                '</div>' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; padding:15px; border-radius:10px; margin-bottom:15px;">' +
                    '<div style="color:#10b981; font-weight:bold; font-size:13px; margin-bottom:10px; text-transform:uppercase;">📅 Year-wise Count</div>' +
                    '<div style="display:flex; justify-content:space-between; margin-bottom:5px; font-weight:600;"><span>1st Year:</span> <span>' + years['1'] + '</span></div>' +
                    '<div style="display:flex; justify-content:space-between; margin-bottom:5px; font-weight:600;"><span>2nd Year:</span> <span>' + years['2'] + '</span></div>' +
                    '<div style="display:flex; justify-content:space-between; margin-bottom:5px; font-weight:600;"><span>3rd Year:</span> <span>' + years['3'] + '</span></div>' +
                    '<div style="display:flex; justify-content:space-between; font-weight:600;"><span>4th Year:</span> <span>' + years['4'] + '</span></div>' +
                '</div>';
            if(category === 'Hosteler' || category === 'Bus') {
                htmlString += '<div style="background:#f8fafc; border:1px solid #e2e8f0; padding:15px; border-radius:10px; margin-bottom:15px; max-height:150px; overflow-y:auto;">' +
                    '<div style="color:#8b5cf6; font-weight:bold; font-size:13px; margin-bottom:10px; text-transform:uppercase;">🏢 Department-wise Count</div>';
                for(let d in depts) {
                    htmlString += '<div style="display:flex; justify-content:space-between; margin-bottom:5px; font-weight:600;"><span>' + d + ':</span> <span>' + depts[d] + '</span></div>';
                }
                htmlString += '</div>';
            }
            
            htmlString += '<button onclick="window.viewSpecificDirectory(\'' + category + '\')" class="btn-dash primary" style="width:100%; justify-content:center; padding:12px; font-size:14px; background:linear-gradient(135deg, #3b82f6, #2563eb); border-radius:8px;">📋 View Student Directory</button>' +
            '</div>';
            Swal.fire({
                title: title,
                html: htmlString,
                showConfirmButton: true,
                confirmButtonText: 'Close',
                confirmButtonColor: '#94a3b8'
            });
        };
        window.openChartModal = function() {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('chartModalOverlay'), {backdrop:'static', keyboard:false}).show();
            window.buildCustomChart(window.currentFilteredData);
        };
        window.closeChartModal = function() {
            bootstrap.Modal.getInstance(document.getElementById('chartModalOverlay'))?.hide();
        };
        window.YEAR_LABELS = {'1':'1st Year','2':'2nd Year','3':'3rd Year','4':'4th Year','5':'5th Year'};
        window.showTotalBreakdown = function() {
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let tMale = 0, tFemale = 0, tOther = 0;
            let years = {};
            let deptSec = {};
            let yearOrder = ['1st Year','2nd Year','3rd Year','4th Year','5th Year'];
            baseData.forEach(s => {
                let g = s.gender && s.gender.trim().toLowerCase() === 'male' ? 'male' : (s.gender && s.gender.trim().toLowerCase() === 'female' ? 'female' : 'other');
                if(g === 'male') tMale++; else if(g === 'female') tFemale++; else tOther++;
                let y = s.year_of_study ? String(s.year_of_study).trim() : '';
                let yLabel = window.YEAR_LABELS[y] || (y !== '' ? y : 'Not Specified');
                years[yLabel] = (years[yLabel] || 0) + 1;
                let d = s.department_name && s.department_name.trim() !== '' ? s.department_name.trim() : 'Unassigned';
                let sec = s.section && String(s.section).trim() !== '' ? String(s.section).trim() : '';
                let key = sec ? (d + ' — Sec ' + sec) : d;
                if(!deptSec[key]) deptSec[key] = { total: 0, years: {} };
                deptSec[key].total++;
                deptSec[key].years[yLabel] = (deptSec[key].years[yLabel] || 0) + 1;
            });
            let yearKeys = Object.keys(years).sort((a,b) => {
                let ia = yearOrder.indexOf(a), ib = yearOrder.indexOf(b);
                if(ia === -1 && ib === -1) return a.localeCompare(b);
                if(ia === -1) return 1; if(ib === -1) return -1;
                return ia - ib;
            });
            let yearRows = yearKeys.map(y => '<div style="display:flex; justify-content:space-between; margin-bottom:5px; font-weight:600;"><span>' + y + ':</span><span>' + years[y] + '</span></div>').join('') || '<p style="color:#94a3b8; margin:0;">No data.</p>';
            let deptRows = Object.keys(deptSec).sort().map(k => {
                let entry = deptSec[k];
                let subYearKeys = Object.keys(entry.years).sort((a,b) => {
                    let ia = yearOrder.indexOf(a), ib = yearOrder.indexOf(b);
                    if(ia === -1 && ib === -1) return a.localeCompare(b);
                    if(ia === -1) return 1; if(ib === -1) return -1;
                    return ia - ib;
                });
                let subYearRows = subYearKeys.map(y => '<div style="display:flex; justify-content:space-between; padding:2px 0 2px 16px; font-size:12px; color:#64748b;"><span>' + y + '</span><span>' + entry.years[y] + '</span></div>').join('');
                return '<div style="margin-bottom:10px; padding-bottom:8px; border-bottom:1px dashed #e2e8f0;">' +
                    '<div style="display:flex; justify-content:space-between; font-weight:700; color:#1e293b;"><span>' + k + '</span><span>' + entry.total + '</span></div>' +
                    subYearRows +
                '</div>';
            }).join('') || '<p style="color:#94a3b8; margin:0;">No data.</p>';
            let otherRow = tOther > 0 ? '<div style="background:rgba(148,163,184,0.15); padding:10px 15px; border-radius:8px; color:#64748b; font-weight:700; flex:1; margin-left:10px; text-align:center;">⚧ Other: <span style="font-size:18px;">' + tOther + '</span></div>' : '';
            let htmlString = '<div style="text-align:left; font-size:14px;">' +
                '<div style="display:flex; justify-content:space-between; margin-bottom:15px;">' +
                    '<div style="background:rgba(59,130,246,0.1); padding:10px 15px; border-radius:8px; color:#3b82f6; font-weight:700; flex:1; margin-right:10px; text-align:center;">👦 Male: <span style="font-size:18px;">' + tMale + '</span></div>' +
                    '<div style="background:rgba(236,72,153,0.1); padding:10px 15px; border-radius:8px; color:#ec4899; font-weight:700; flex:1; text-align:center;">👧 Female: <span style="font-size:18px;">' + tFemale + '</span></div>' +
                    otherRow +
                '</div>' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; padding:15px; border-radius:10px; margin-bottom:15px;">' +
                    '<div style="color:#10b981; font-weight:bold; font-size:13px; margin-bottom:10px; text-transform:uppercase;">📅 Year-wise Count</div>' + yearRows +
                '</div>' +
                '<div style="background:#f8fafc; border:1px solid #e2e8f0; padding:15px; border-radius:10px; max-height:260px; overflow-y:auto;">' +
                    '<div style="color:#8b5cf6; font-weight:bold; font-size:13px; margin-bottom:10px; text-transform:uppercase;">🏢 Department &amp; Section-wise Count (by year)</div>' + deptRows +
                '</div>' +
            '</div>';
            Swal.fire({ title: '🎓 Total Registered Breakdown', html: htmlString, confirmButtonText: 'Close', confirmButtonColor: '#94a3b8', width: '480px' });
        };
        window.FIELD_BREAKDOWN_META = {
            blood_group: { label: 'Blood Group', icon: '🩸' },
            community: { label: 'Community', icon: '🤝' },
            religion: { label: 'Religion', icon: '🛐' }
        };
        window.showFieldBreakdown = function(fieldKey) {
            let meta = window.FIELD_BREAKDOWN_META[fieldKey] || { label: fieldKey, icon: '📊' };
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let groups = {};
            baseData.forEach(s => {
                let v = s[fieldKey] && String(s[fieldKey]).trim() !== '' ? String(s[fieldKey]).trim() : 'Not Specified';
                groups[v] = (groups[v] || 0) + 1;
            });
            let keys = Object.keys(groups).sort((a,b) => groups[b] - groups[a]);
            let cards = keys.map((k, i) => {
                let safeText = String(k).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                let safeAttr = safeText.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                return '<div class="bd-glass-card" style="animation-delay:' + (i * 40) + 'ms" ' +
                    'onclick="window.showFieldBreakdownDetail(\'' + fieldKey + '\', \'' + encodeURIComponent(k) + '\')" ' +
                    'title="' + safeAttr + '">' +
                        '<div class="bd-count">' + groups[k] + '</div>' +
                        '<div class="bd-label">' + safeText + '</div>' +
                        '<div class="bd-arrow">→</div>' +
                    '</div>';
            }).join('');
            Swal.fire({
                title: meta.icon + ' ' + meta.label + ' Breakdown',
                html: '<div class="bd-card-grid">' + (cards || '<p style="color:#94a3b8; grid-column:1/-1;">No data available.</p>') + '</div><div style="font-size:12px; color:#94a3b8; margin-top:12px;">Tap any ' + meta.label.toLowerCase() + ' to see its students with year &amp; department.</div>',
                confirmButtonText: 'Close', confirmButtonColor: '#94a3b8', width: '520px',
                customClass: { popup: 'bd-breakdown-popup' }
            });
        };
        window.showFieldBreakdownDetail = function(fieldKey, encodedValue) {
            let value = decodeURIComponent(encodedValue);
            let meta = window.FIELD_BREAKDOWN_META[fieldKey] || { label: fieldKey, icon: '📊' };
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let filtered = baseData.filter(s => {
                let v = s[fieldKey] && String(s[fieldKey]).trim() !== '' ? String(s[fieldKey]).trim() : 'Not Specified';
                return v === value;
            });
            let safeValue = value.replace(/'/g, "\\'");
            Swal.fire({
                title: meta.icon + ' ' + value + ' (' + filtered.length + ')',
                html: '<div style="text-align:left; max-height:280px; overflow-y:auto;">' + window.renderCompactStudentRows(filtered) + '</div>' + window.viewDirectoryBtnHtml("window.viewSpecificDirectory('Field', '" + fieldKey + "', '" + safeValue + "')"),
                showCancelButton: true, showConfirmButton: false, cancelButtonText: '⬅ Back',
                cancelButtonColor: '#94a3b8', width: '480px'
            }).then((res) => { if(!res.isConfirmed) window.showFieldBreakdown(fieldKey); });
        };
        // ⚠️ There's no dedicated "Government/Private" field in the student data yet, so this
        // classifies by matching "govt"/"government" in the school name. Anything that doesn't
        // match (and isn't blank) is treated as Private. Flagged in the modal itself too.
        window.classifySchoolType = function(schoolName) {
            if(!schoolName || String(schoolName).trim() === '') return 'Unknown';
            let n = String(schoolName).trim().toLowerCase();
            if(n.indexOf('govt') !== -1 || n.indexOf('government') !== -1) return 'Government';
            return 'Private';
        };
        window.showSchoolTypeBreakdown = function(type) {
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            function buildLevel(schoolField, districtField, levelLabel, level) {
                let matched = baseData.filter(s => window.classifySchoolType(s[schoolField]) === type);
                let districts = {};
                matched.forEach(s => {
                    let d = s[districtField] && String(s[districtField]).trim() !== '' ? String(s[districtField]).trim() : 'Not Specified';
                    districts[d] = (districts[d] || 0) + 1;
                });
                let distRows = Object.keys(districts).sort((a,b) => districts[b] - districts[a]).map(d => {
                    let safeD = d.replace(/'/g, "\\'");
                    return '<div onclick="window.showSchoolTypeDetail(\'' + type + '\', \'' + level + '\', \'' + safeD + '\')" style="display:flex; justify-content:space-between; margin-bottom:5px; font-weight:600; cursor:pointer; text-decoration:underline; text-decoration-style:dotted;"><span>' + d + ':</span><span>' + districts[d] + '</span></div>';
                }).join('') || '<p style="color:#94a3b8; margin:0;">No data.</p>';
                let mediumBlock = '';
                if(type === 'Private') {
                    let eng = matched.filter(s => s.medium && s.medium.trim().toLowerCase() === 'english').length;
                    let tam = matched.filter(s => s.medium && s.medium.trim().toLowerCase() === 'tamil').length;
                    let other = matched.length - eng - tam;
                    mediumBlock = '<div style="display:flex; gap:8px; margin-bottom:12px;">' +
                        '<div style="background:rgba(59,130,246,0.1); padding:8px 10px; border-radius:8px; color:#3b82f6; font-weight:700; flex:1; text-align:center; font-size:12px;">English: ' + eng + '</div>' +
                        '<div style="background:rgba(16,185,129,0.1); padding:8px 10px; border-radius:8px; color:#10b981; font-weight:700; flex:1; text-align:center; font-size:12px;">Tamil: ' + tam + '</div>' +
                        (other > 0 ? '<div style="background:rgba(148,163,184,0.15); padding:8px 10px; border-radius:8px; color:#64748b; font-weight:700; flex:1; text-align:center; font-size:12px;">Other: ' + other + '</div>' : '') +
                    '</div>';
                }
                return '<div style="background:#f8fafc; border:1px solid #e2e8f0; padding:15px; border-radius:10px; margin-bottom:15px;">' +
                    '<div style="color:#3b82f6; font-weight:bold; font-size:13px; margin-bottom:10px; text-transform:uppercase;">' + levelLabel + ' — ' + matched.length + ' student(s)</div>' +
                    mediumBlock +
                    '<div style="font-size:12px; color:#94a3b8; margin-bottom:6px; font-weight:700;">BY DISTRICT (tap to view)</div>' +
                    distRows +
                '</div>';
            }
            let html = buildLevel('school_10', 'district_10', '📘 10th Standard', '10') + buildLevel('school_12', 'district_12', '📗 12th Standard', '12');
            let dualBtns = '<div style="display:flex; gap:10px; margin-top:15px;">' +
                '<button onclick="window.viewSpecificDirectory(\'SchoolType\', \'' + type + '\', \'10\')" class="btn-dash primary" style="flex:1; justify-content:center; padding:12px; font-size:13px; background:linear-gradient(135deg, #3b82f6, #2563eb); border-radius:8px; color:#fff; border:none; cursor:pointer;">📋 10th Directory</button>' +
                '<button onclick="window.viewSpecificDirectory(\'SchoolType\', \'' + type + '\', \'12\')" class="btn-dash primary" style="flex:1; justify-content:center; padding:12px; font-size:13px; background:linear-gradient(135deg, #3b82f6, #2563eb); border-radius:8px; color:#fff; border:none; cursor:pointer;">📋 12th Directory</button>' +
            '</div>';
            Swal.fire({
                title: (type === 'Government' ? '🏛️' : '🏫') + ' ' + type + ' School Students',
                html: '<div style="text-align:left; max-height:380px; overflow-y:auto;">' + html + '</div>' + dualBtns +
                    '<div style="font-size:11px; color:#94a3b8; margin-top:8px;">Classified by matching "govt / government" in the school name — there\'s no dedicated field for this yet, so double-check a few against the Student Directory.</div>',
                confirmButtonText: 'Close', confirmButtonColor: '#94a3b8', width: '480px'
            });
        };
        window.showSchoolTypeDetail = function(type, level, district) {
            let baseData = window.allStudentsData || [];
            if(window.currentUserType === 'department' && window.currentDeptName) {
                baseData = baseData.filter(s => s.department_name && s.department_name.trim() === window.currentDeptName.trim());
            }
            let schoolField = level === '12' ? 'school_12' : 'school_10';
            let districtField = level === '12' ? 'district_12' : 'district_10';
            let filtered = baseData.filter(s => {
                if (window.classifySchoolType(s[schoolField]) !== type) return false;
                let d = s[districtField] && String(s[districtField]).trim() !== '' ? String(s[districtField]).trim() : 'Not Specified';
                return d === district;
            });
            let safeDistrict = district.replace(/'/g, "\\'");
            Swal.fire({
                title: (type === 'Government' ? '🏛️' : '🏫') + ' ' + district + ' — ' + (level === '12' ? '12th' : '10th') + ' (' + filtered.length + ')',
                html: '<div style="text-align:left; max-height:280px; overflow-y:auto;">' + window.renderCompactStudentRows(filtered) + '</div>' + window.viewDirectoryBtnHtml("window.viewSpecificDirectory('SchoolTypeDistrict', '" + type + "', '" + level + "', '" + safeDistrict + "')"),
                showConfirmButton: false, showCancelButton: true, cancelButtonText: '⬅ Back', width: '480px'
            }).then((res) => { if(!res.isConfirmed) window.showSchoolTypeBreakdown(type); });
        };
        window.fillProfileUI = function(s, pfx) {
            const getVal = (v) => v ? String(v) : '-';
            
            const safeImg = (id, val) => { 
                let el = document.getElementById(id); 
                if(el) {
                    el.onerror = null;
                    if(val && String(val).trim() !== '' && String(val).trim() !== 'null' && String(val).trim() !== 'undefined') {
                        el.onerror = function() { window.handleImgError(el); };
                        el.src = val; 
                    } else {
                        el.src = window.NO_PHOTO_IMG; 
                    }
                } 
            };
            
            safeImg(pfx+'dash-photo', s.photo_path);
            
            let sideDetails = document.getElementById(pfx+'dash-name-side'); if(sideDetails) {
                sideDetails.innerText = getVal(s.name);
                document.getElementById(pfx+'dash-dob-side').innerText = getVal(s.dob);
                document.getElementById(pfx+'dash-gender-side').innerText = getVal(s.gender);
                document.getElementById(pfx+'dash-blood-side').innerText = getVal(s.blood_group);
                document.getElementById(pfx+'dash-address-side').innerText = getVal((s.address || '') + (s.city ? ', '+s.city : ''));
                document.getElementById(pfx+'dash-status').innerText = getVal(s.student_status || 'Active');
            }
            const genHtml = '<div class="new-data-group"><span class="new-data-label">Application No</span><span class="new-data-value">' + getVal(s.application_no) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">Student Name</span><span class="new-data-value">' + getVal(s.name) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">Register No</span><span class="new-data-value">' + getVal(s.reg_no) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">Gender</span><span class="new-data-value">' + getVal(s.gender) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Date of Birth</span><span class="new-data-value">' + getVal(s.dob) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Blood Group</span><span class="new-data-value">' + getVal(s.blood_group) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mobile Number</span><span class="new-data-value">' + getVal(s.phone) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">Email</span><span class="new-data-value" style="text-transform:lowercase;">' + getVal(s.email) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Aadhaar No</span><span class="new-data-value">' + getVal(s.aadhaar_no) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">UMIS ID</span><span class="new-data-value">' + getVal(s.umis_id) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">EMIS ID</span><span class="new-data-value">' + getVal(s.emis_id) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">ABCD ID</span><span class="new-data-value">' + getVal(s.abcd_id) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Community</span><span class="new-data-value">' + getVal(s.community) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Caste</span><span class="new-data-value">' + getVal(s.caste) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Religion</span><span class="new-data-value">' + getVal(s.religion) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mother Tongue</span><span class="new-data-value">' + getVal(s.mother_tongue) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Nationality</span><span class="new-data-value">' + getVal(s.nationality) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Nativity</span><span class="new-data-value">' + getVal(s.nativity) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">First Graduate</span><span class="new-data-value">' + getVal(s.first_graduate) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Special Category</span><span class="new-data-value">' + getVal(s.special_cat_status) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Special Cat. Type</span><span class="new-data-value">' + getVal(s.special_cat_type) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Extra Curricular</span><span class="new-data-value">' + getVal(s.extra_curr) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Extra Curr. Type</span><span class="new-data-value">' + getVal(s.extra_curr_type === 'Others' ? s.extra_curr_others : s.extra_curr_type) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Place Willing</span><span class="new-data-value">' + getVal(s.place_willing) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Passport</span><span class="new-data-value">' + getVal(s.passport) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Admission Mode</span><span class="new-data-value">' + getVal(s.admission_mode) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Languages Known</span><span class="new-data-value">' + getVal(s.language_known) + '</span></div>' +
                '<div class="new-data-group" style="grid-column: 1 / -1;"><span class="new-data-label">Why Choose College</span><span class="new-data-value">' + getVal(s.why_college) + '</span></div>' +
                '<div class="new-data-group" style="grid-column: 1 / -1;"><span class="new-data-label">Voter ID</span><span class="new-data-value">' + (s.voter_id_photo ? '<a href="' + s.voter_id_photo + '" target="_blank" style="color:#3b82f6;">View Document</a>' : '-') + '</span></div>' +
                '<div class="new-data-group" style="grid-column: 1 / -1;"><span class="new-data-label">TC Document</span><span class="new-data-value">' + (s.tc_photo ? '<a href="' + s.tc_photo + '" target="_blank" style="color:#3b82f6;">View Document</a>' : '-') + '</span></div>' +
                '<div class="new-data-group" style="grid-column: 1 / -1; margin-top: 15px;"><h4 style="color:#3b82f6; border-bottom:1px dashed #cbd5e1; padding-bottom:5px;">10th Standard Records</h4></div>' +
                '<div class="new-data-group"><span class="new-data-label">10th Mark</span><span class="new-data-value">' + getVal(s.mark_10) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">10th Total Mark</span><span class="new-data-value">' + getVal(s.total_mark_10) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">10th Percentage</span><span class="new-data-value">' + (s.pct_10 ? s.pct_10 + '%' : '-') + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">10th School Name</span><span class="new-data-value">' + getVal(s.school_10) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">District of School</span><span class="new-data-value">' + getVal(s.district_10) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Board of Exam</span><span class="new-data-value">' + getVal(s.board_10) + '</span></div>' +
                '<div class="new-data-group" style="grid-column: 1 / -1; margin-top: 15px;"><h4 style="color:#3b82f6; border-bottom:1px dashed #cbd5e1; padding-bottom:5px;">12th Standard Records</h4></div>' +
                '<div class="new-data-group"><span class="new-data-label">12th Mark</span><span class="new-data-value">' + getVal(s.mark_12) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">12th Total Mark</span><span class="new-data-value">' + getVal(s.total_mark_12) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">12th Percentage</span><span class="new-data-value">' + (s.pct_12 ? s.pct_12 + '%' : '-') + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">12th School Name</span><span class="new-data-value">' + getVal(s.school_12) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">District of School</span><span class="new-data-value">' + getVal(s.district_12) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Board of Exam</span><span class="new-data-value">' + getVal(s.board_12) + '</span></div>';
            document.getElementById(pfx+'grid-general').innerHTML = genHtml;
            const acaHtml = '<div class="new-data-group"><span class="new-data-label required">Reg No</span><span class="new-data-value">' + getVal(s.reg_no) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">Department</span><span class="new-data-value">' + getVal(s.department_name) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Year of Study</span><span class="new-data-value">' + getVal(s.year_of_study) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Batch</span><span class="new-data-value">' + getVal(s.batch_year) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mode of Education</span><span class="new-data-value">' + getVal(s.mode_of_edu) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mode of Management</span><span class="new-data-value">' + getVal(s.mode_of_mgmt) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Section</span><span class="new-data-value">' + getVal(s.section) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Medium</span><span class="new-data-value">' + getVal(s.medium) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Part 1 Language</span><span class="new-data-value">' + getVal(s.part1_lang) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Hosteller</span><span class="new-data-value">' + getVal(s.hosteller) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Transport Mode</span><span class="new-data-value">' + getVal(s.transport_mode) + '</span></div>';
            document.getElementById(pfx+'grid-academic').innerHTML = acaHtml;
            const perHtml = '<div class="new-data-group" style="grid-column: 1 / -1;"><span class="new-data-label" style="color:#4f46e5;">Parenting Status</span><span class="new-data-value" style="color:#312e81;">' + getVal(s.parent_status) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Guardian Name</span><span class="new-data-value">' + getVal(s.guardian_name) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Guardian Mobile</span><span class="new-data-value">' + getVal(s.guardian_ph) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Guardian Place</span><span class="new-data-value">' + getVal(s.guardian_place) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Father\'s Name</span><span class="new-data-value">' + getVal(s.father_name) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Father\'s Mobile</span><span class="new-data-value">' + getVal(s.father_ph) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Father\'s Qualification</span><span class="new-data-value">' + getVal(s.father_qual) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Father\'s Email</span><span class="new-data-value" style="text-transform:lowercase;">' + getVal(s.father_email) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mother\'s Name</span><span class="new-data-value">' + getVal(s.mother_name) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mother\'s Mobile</span><span class="new-data-value">' + getVal(s.mother_ph) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mother\'s Qualification</span><span class="new-data-value">' + getVal(s.mother_qual) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Mother\'s Email</span><span class="new-data-value" style="text-transform:lowercase;">' + getVal(s.mother_email) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Taluk</span><span class="new-data-value">' + getVal(s.taluk) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Siblings Status</span><span class="new-data-value">' + getVal(s.siblings) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Sibling Name</span><span class="new-data-value">' + getVal(s.sibling_name) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Sibling Detail</span><span class="new-data-value">' + getVal(s.sibling_status) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Sibling Dept</span><span class="new-data-value">' + getVal(s.sibling_dept) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Sibling Year</span><span class="new-data-value">' + getVal(s.sibling_year) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Sibling Batch</span><span class="new-data-value">' + getVal(s.sibling_batch) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Marital Status</span><span class="new-data-value">' + getVal(s.marital_status) + '</span></div>' +
                '<div class="new-data-group" style="grid-column: 1 / -1;"><span class="new-data-label required">Address</span><span class="new-data-value">' + getVal(s.address) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Area Name</span><span class="new-data-value">' + getVal(s.area) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">City</span><span class="new-data-value">' + getVal(s.city) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">State</span><span class="new-data-value">' + getVal(s.state) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label required">Pincode</span><span class="new-data-value">' + getVal(s.pincode) + '</span></div>' +
                '<div class="new-data-group"><span class="new-data-label">Country</span><span class="new-data-value">' + getVal(s.country) + '</span></div>';
            document.getElementById(pfx+'grid-personal').innerHTML = perHtml;
        };
        // 🔥 STUDENT SELF-ENTRY: fields other than reg_no/dob (the login credentials), each
        // shown as an editable input if empty, or a locked 🔒 read-only display if already filled.
        // 🔥 STUDENT SELF-ENTRY: 3-step form (General/Academic/Personal) matching
        // the Register Student wizard's structure and conditional field logic, but on
        // its own se_-prefixed ids/classes so it can't collide with the wizard's own
        // (both forms exist in the DOM at the same time).
        window.STUDENT_ENTRY_DEPARTMENTS = ['BCA','B.COM','B.COM CA','B.COM CS','B.COM IT','B.COM PA','B.COM PSYCHOLOGY','BSC.BIOTECH','BSC.CS','BSC.AI&DS','BSC.AI&ML','BSC.IT','BSC.CT','BSC.CA','ENGLISH','TAMIL'];

        window.STUDENT_ENTRY_GENERAL = [
            ['application_no', 'Application Number', 'text'],
            ['name', 'Student Name', 'text'],
            ['dob', 'Date of Birth', 'text'],
            ['gender', 'Gender', 'select', ['Male','Female']],
            ['blood_group', 'Blood Group', 'select', ['A+','A-','B+','B-','O+','O-','AB+','AB-']],
            ['photo_path', 'Profile Photo', 'file', null, 'student_photo'],
            ['phone', 'Phone Number', 'text'],
            ['email', 'Email ID', 'email'],
            ['aadhaar_no', 'Aadhaar Number', 'text'],
            ['umis_id', 'UMIS ID', 'text'],
            ['emis_id', 'EMIS ID', 'text'],
            ['abcd_id', 'ABCD ID', 'text'],
            ['passport', 'Passport', 'select', ['No','Yes']],
            ['nationality', 'Nationality', 'text'],
            ['nativity', 'Nativity', 'text'],
            ['mother_tongue', 'Mother Tongue', 'text'],
            ['community', 'Community', 'text'],
            ['caste', 'Caste', 'text'],
            ['religion', 'Religion', 'text'],
            ['first_graduate', 'First Graduate', 'select', ['No','Yes']],
            ['place_willing', 'Place Willing', 'select', ['No','Yes']],
            ['admission_mode', 'Mode of Admission', 'select', ['General Admission','Management Quota','Special Quota']],
            ['special_cat_status', 'Special Category', 'select', ['No','Yes']],
            ['special_cat_type', 'Category Type', 'select', ['Physical','Visual','Mental']],
            ['extra_curr', 'Extra Curricular Activities', 'select', ['No','Yes']],
            ['extra_curr_type', 'Activity Type', 'select', ['Sports','Drawing','Singing','Dancing','Others']],
            ['extra_curr_others', 'Specify Other Activity', 'text'],
            ['language_known', 'Languages Known', 'text'],
            ['why_college', 'Why Choose College', 'text'],
            ['mark_10', '10th Mark', 'number'],
            ['total_mark_10', '10th Total Mark', 'fixed500'],
            ['pct_10', '10th Percentage', 'pct'],
            ['school_10', '10th School Name', 'text'], ['district_10', 'District of School (10th)', 'text'], ['board_10', 'Board of Examination (10th)', 'select', ['State Board','CBSE','ICSE/ISC']],
            ['mark_12', '12th Mark', 'number'],
            ['total_mark_12', '12th Total Mark', 'fixed600'],
            ['pct_12', '12th Percentage', 'pct'],
            ['school_12', '12th School Name', 'text'], ['district_12', 'District of School (12th)', 'text'], ['board_12', 'Board of Examination (12th)', 'select', ['State Board','CBSE','ICSE/ISC']],
            ['tc_photo', 'Transfer Certificate', 'file'],
            ['voter_id_photo', 'Voter ID', 'file']
        ];

        window.STUDENT_ENTRY_ACADEMIC = [
            ['department_name', 'Department Name', 'select', window.STUDENT_ENTRY_DEPARTMENTS],
            ['batch_year', 'Batch Year', 'text'],
            ['year_of_study', 'Year of Study', 'select', [['1','1st Year'],['2','2nd Year'],['3','3rd Year'],['4','4th Year'],['5','5th Year']]],
            ['mode_of_edu', 'Mode of Education', 'text'],
            ['mode_of_mgmt', 'Mode of Management', 'text'],
            ['section', 'Section', 'text'],
            ['medium', 'Medium', 'text'],
            ['part1_lang', 'Part 1 Language', 'text'],
            ['hosteller', 'Hosteller', 'select', ['No','Yes']],
            ['transport_mode', 'Transport Mode', 'select', ['College Bus','Bike','Others']]
        ];

        window.STUDENT_ENTRY_PERSONAL = [
            ['parent_status', 'Single Parent Status', 'select', [['None','None'],['Both Father & Mother','Both Father & Mother'],['Mother','Mother'],['Father','Father']]],
            ['guardian_name', 'Guardian Name', 'text'], ['guardian_ph', 'Guardian Mobile', 'text'], ['guardian_place', 'Guardian Place', 'text'],
            ['father_name', "Father's Name", 'text'], ['father_ph', "Father's Mobile", 'text'],
            ['father_qual', "Father's Qualification", 'select', ['Private','Government','Daily Wages']],
            ['father_email', "Father's Email", 'email'],
            ['father_occ', "Father's Occupation", 'text'], ['father_inc', "Father's Income", 'text'],
            ['mother_name', "Mother's Name", 'text'], ['mother_ph', "Mother's Mobile", 'text'],
            ['mother_qual', "Mother's Qualification", 'select', ['Private','Government','Daily Wages','House Wife']],
            ['mother_email', "Mother's Email", 'email'],
            ['mother_occ', "Mother's Occupation", 'text'], ['mother_inc', "Mother's Income", 'text'],
            ['siblings', 'Siblings in same college?', 'select', ['No','Yes']],
            ['sibling_name', 'Sibling Name', 'text'], ['sibling_status', 'Sibling Status (e.g. Studying)', 'text'], ['sibling_dept', 'Sibling Department', 'text'], ['sibling_year', 'Sibling Year', 'text'], ['sibling_batch', 'Sibling Batch', 'text'],
            ['marital_status', 'Marital Status', 'select', ['Single','Married']],
            ['taluk', 'Taluk', 'text'],
            ['address', 'Address', 'text'],
            ['area', 'Area Name', 'text'], ['city', 'City', 'text'], ['state', 'State', 'text'], ['pincode', 'Pincode', 'text'], ['country', 'Country', 'text']
        ];

        // Every field across all three sections, used by the submit handler to resend
        // already-locked values (which have no live <input> for FormData to pick up).
        window.STUDENT_ENTRY_ALL_FIELDS = window.STUDENT_ENTRY_GENERAL.concat(window.STUDENT_ENTRY_ACADEMIC, window.STUDENT_ENTRY_PERSONAL);

        function seDisplayValue(val, options) {
            if (options && Array.isArray(options) && options.length && Array.isArray(options[0])) {
                let match = options.find(function(o) { return o[0] === val; });
                return match ? match[1] : val;
            }
            return val;
        }

        function seCurrentVal(s, key) {
            // Prefers a live (currently-editable) input's value over the saved one, so
            // conditional groups react correctly while the student is still filling the
            // form this session, and fall back to the saved value once it's locked.
            let el = document.querySelector('#student-entry-form [name="' + key + '"]');
            if (el && el.type !== 'file') return el.value;
            return (s[key] !== undefined && s[key] !== null) ? String(s[key]) : '';
        }

        function seRenderField(s, f, opts) {
            opts = opts || {};
            let key = f[0], label = f[1], type = f[2], options = f[3], uploadName = f[4] || key;
            let val = s[key];
            let filled = val !== undefined && val !== null && String(val).trim() !== '';
            let groupClass = opts.groupClass ? (' ' + opts.groupClass) : '';
            let styleParts = [];
            if (opts.wrapperStyle) styleParts.push(opts.wrapperStyle);
            if (opts.hiddenInitially) styleParts.push('display:none');
            let styleAttr = styleParts.length ? (' style="' + styleParts.join(';') + ';"') : '';
            let extraAttrs = opts.extraAttrs || '';

            if (type === 'file') {
                if (filled) {
                    return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + ' \uD83D\uDD12</label>' +
                        '<img src="' + val + '" style="max-width:110px; max-height:110px; border-radius:8px; display:block; margin-top:6px; border:1px solid #e2e8f0; object-fit:cover;" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';">' +
                        '<div style="display:none; font-size:13px; color:#059669; margin-top:4px;">\u2713 File already uploaded</div></div>';
                }
                let accept = 'image/png, image/jpeg, image/jpg' + (key === 'voter_id_photo' ? ', application/pdf' : '');
                return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + (uploadName === 'student_photo' ? ' <small style="font-weight:600; color:#64748b;">(100 KB to 250 KB)</small>' : '') + '</label><input type="file" name="' + uploadName + '" accept="' + accept + '" class="custom-input entry-input" ' + extraAttrs + '></div>';
            }
            if (type === 'fixed500' || type === 'fixed600') {
                return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + ' \uD83D\uDD12</label><div class="entry-locked-field">' + (type === 'fixed500' ? '500' : '600') + '</div></div>';
            }
            if (filled) {
                let displayVal = seDisplayValue(val, options);
                let suffix = (type === 'pct') ? '%' : '';
                return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + ' \uD83D\uDD12</label><div class="entry-locked-field">' + String(displayVal) + suffix + '</div></div>';
            }
            if (type === 'pct') {
                return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + '</label><input type="text" name="' + key + '" class="custom-input entry-input" readonly style="background:#f1f5f9;" placeholder="Auto-calculated" ' + extraAttrs + '></div>';
            }
            if (type === 'select') {
                let optsHtml = '<option value="">Select</option>' + options.map(function(o) {
                    if (Array.isArray(o)) return '<option value="' + o[0] + '">' + o[1] + '</option>';
                    return '<option value="' + o + '">' + o + '</option>';
                }).join('');
                return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + '</label><select name="' + key + '" class="custom-input entry-input" ' + extraAttrs + '>' + optsHtml + '</select></div>';
            }
            return '<div class="form-group' + groupClass + '"' + styleAttr + '><label>' + label + '</label><input type="' + type + '" name="' + key + '" class="custom-input entry-input" ' + extraAttrs + '></div>';
        }

        function seSectionHeader(text) {
            return '<div class="form-group span-3" style="margin-top:10px;"><h4 style="color:#059669; border-bottom:1px solid #cbd5e1; padding-bottom:5px;">' + text + '</h4></div>';
        }

        function seRenderGeneral(s) {
            let specVal = seCurrentVal(s, 'special_cat_status') || 'No';
            let ecVal = seCurrentVal(s, 'extra_curr') || 'No';
            let ecTypeVal = seCurrentVal(s, 'extra_curr_type');
            let html = '<div class="form-group"><label>Register Number \uD83D\uDD12</label><div class="entry-locked-field">' + (s.reg_no || '-') + '</div></div>';
            window.STUDENT_ENTRY_GENERAL.forEach(function(f) {
                let key = f[0];
                if (key === 'special_cat_status') {
                    html += seRenderField(s, f, { extraAttrs: 'id="se_special_cat_select" onchange="window.seHandleSpecialCat()"' });
                } else if (key === 'special_cat_type') {
                    html += seRenderField(s, f, { groupClass: 'se-spec-type-grp', hiddenInitially: specVal !== 'Yes' });
                } else if (key === 'extra_curr') {
                    html += seRenderField(s, f, { extraAttrs: 'id="se_extra_curr_select" onchange="window.seHandleExtraCurricular()"' });
                } else if (key === 'extra_curr_type') {
                    html += seRenderField(s, f, { groupClass: 'se-ec-type-grp', hiddenInitially: ecVal !== 'Yes', extraAttrs: 'id="se_extra_curr_type_select" onchange="window.seHandleExtraCurricularType()"' });
                } else if (key === 'extra_curr_others') {
                    html += seRenderField(s, f, { groupClass: 'se-ec-others-grp', hiddenInitially: !(ecVal === 'Yes' && ecTypeVal === 'Others') });
                } else if (key === 'mark_10') {
                    html += seSectionHeader('10th Standard Details');
                    html += seRenderField(s, f, { extraAttrs: 'oninput="window.seCalc10()"' });
                } else if (key === 'mark_12') {
                    html += seSectionHeader('12th Standard Details');
                    html += seRenderField(s, f, { extraAttrs: 'oninput="window.seCalc12()"' });
                } else {
                    html += seRenderField(s, f);
                }
            });
            return html;
        }

        function seRenderAcademic(s) {
            let html = '';
            window.STUDENT_ENTRY_ACADEMIC.forEach(function(f) { html += seRenderField(s, f); });
            return html;
        }

        function seRenderPersonal(s) {
            let pStatus = seCurrentVal(s, 'parent_status');
            let fatherQual = seCurrentVal(s, 'father_qual');
            let motherQual = seCurrentVal(s, 'mother_qual');
            let siblingsVal = seCurrentVal(s, 'siblings') || 'No';

            let showGuardian = pStatus === 'Both Father & Mother';
            let showFather = pStatus === 'Mother' || pStatus === 'None';
            let showMother = pStatus === 'Father' || pStatus === 'None';
            let showFatherEmail = showFather && (fatherQual === 'Private' || fatherQual === 'Government');
            let showMotherEmail = showMother && (motherQual === 'Private' || motherQual === 'Government');
            let showMotherJob = showMother && motherQual !== 'House Wife';

            let html = '';
            window.STUDENT_ENTRY_PERSONAL.forEach(function(f) {
                let key = f[0];
                if (key === 'parent_status') {
                    html += seRenderField(s, f, { wrapperStyle: 'background:#e0e7ff;padding:15px;border-radius:8px;border-left:5px solid #4f46e5', extraAttrs: 'id="se_parent_status_select" onchange="window.seHandleParentStatus()"' });
                } else if (key === 'guardian_name' || key === 'guardian_ph' || key === 'guardian_place') {
                    html += seRenderField(s, f, { groupClass: 'se-guardian-grp', hiddenInitially: !showGuardian });
                } else if (key === 'father_name' || key === 'father_ph' || key === 'father_occ' || key === 'father_inc') {
                    html += seRenderField(s, f, { groupClass: 'se-father-grp', hiddenInitially: !showFather });
                } else if (key === 'father_qual') {
                    html += seRenderField(s, f, { groupClass: 'se-father-grp', hiddenInitially: !showFather, extraAttrs: 'id="se_father_qual_select" onchange="window.seHandleFatherQual()"' });
                } else if (key === 'father_email') {
                    html += seRenderField(s, f, { groupClass: 'se-father-email-grp', hiddenInitially: !showFatherEmail });
                } else if (key === 'mother_name' || key === 'mother_ph') {
                    html += seRenderField(s, f, { groupClass: 'se-mother-grp', hiddenInitially: !showMother });
                } else if (key === 'mother_qual') {
                    html += seRenderField(s, f, { groupClass: 'se-mother-grp', hiddenInitially: !showMother, extraAttrs: 'id="se_mother_qual_select" onchange="window.seHandleMotherQual()"' });
                } else if (key === 'mother_email') {
                    html += seRenderField(s, f, { groupClass: 'se-mother-email-grp', hiddenInitially: !showMotherEmail });
                } else if (key === 'mother_occ' || key === 'mother_inc') {
                    html += seRenderField(s, f, { groupClass: 'se-mother-grp se-mother-job-grp', hiddenInitially: !showMotherJob });
                } else if (key === 'siblings') {
                    html += seSectionHeader('&nbsp;');
                    html += seRenderField(s, f, { extraAttrs: 'id="se_siblings_select" onchange="window.seHandleSiblings()"' });
                } else if (key === 'sibling_name' || key === 'sibling_status' || key === 'sibling_dept' || key === 'sibling_year' || key === 'sibling_batch') {
                    html += seRenderField(s, f, { groupClass: 'se-siblings-grp', hiddenInitially: siblingsVal !== 'Yes' });
                } else if (key === 'address') {
                    html += seRenderField(s, f, { groupClass: 'span-3' });
                } else {
                    html += seRenderField(s, f);
                }
            });
            return html;
        }

        window.seHandleSpecialCat = function() {
            let val = document.getElementById('se_special_cat_select').value;
            document.querySelectorAll('.se-spec-type-grp').forEach(function(el) { el.style.display = (val === 'Yes') ? 'flex' : 'none'; });
        };
        window.seHandleExtraCurricular = function() {
            let val = document.getElementById('se_extra_curr_select').value;
            document.querySelectorAll('.se-ec-type-grp').forEach(function(el) { el.style.display = (val === 'Yes') ? 'flex' : 'none'; });
            window.seHandleExtraCurricularType();
        };
        window.seHandleExtraCurricularType = function() {
            let typeSel = document.getElementById('se_extra_curr_type_select');
            let val = typeSel ? typeSel.value : '';
            let isYes = document.getElementById('se_extra_curr_select').value === 'Yes';
            document.querySelectorAll('.se-ec-others-grp').forEach(function(el) { el.style.display = (isYes && val === 'Others') ? 'flex' : 'none'; });
        };
        window.seHandleParentStatus = function() {
            let val = document.getElementById('se_parent_status_select').value;
            document.querySelectorAll('.se-guardian-grp, .se-father-grp, .se-mother-grp, .se-father-email-grp, .se-mother-email-grp').forEach(function(el) { el.style.display = 'none'; });
            if (val === 'Both Father & Mother') {
                document.querySelectorAll('.se-guardian-grp').forEach(function(el) { el.style.display = 'flex'; });
            } else if (val === 'Mother') {
                document.querySelectorAll('.se-father-grp').forEach(function(el) { el.style.display = 'flex'; });
                window.seHandleFatherQual();
            } else if (val === 'Father') {
                document.querySelectorAll('.se-mother-grp').forEach(function(el) { el.style.display = 'flex'; });
                window.seHandleMotherQual();
            } else if (val === 'None') {
                document.querySelectorAll('.se-father-grp, .se-mother-grp').forEach(function(el) { el.style.display = 'flex'; });
                window.seHandleFatherQual();
                window.seHandleMotherQual();
            }
        };
        window.seHandleFatherQual = function() {
            let sel = document.getElementById('se_father_qual_select');
            let val = sel ? sel.value : '';
            let pStatus = document.getElementById('se_parent_status_select').value;
            let show = (pStatus === 'Mother' || pStatus === 'None') && (val === 'Private' || val === 'Government');
            document.querySelectorAll('.se-father-email-grp').forEach(function(el) { el.style.display = show ? 'flex' : 'none'; });
        };
        window.seHandleMotherQual = function() {
            let sel = document.getElementById('se_mother_qual_select');
            let val = sel ? sel.value : '';
            let pStatus = document.getElementById('se_parent_status_select').value;
            let showEmail = (pStatus === 'Father' || pStatus === 'None') && (val === 'Private' || val === 'Government');
            document.querySelectorAll('.se-mother-email-grp').forEach(function(el) { el.style.display = showEmail ? 'flex' : 'none'; });
            if (val === 'House Wife') {
                document.querySelectorAll('.se-mother-job-grp').forEach(function(el) { el.style.display = 'none'; });
                let occ = document.querySelector('#student-entry-form input[name="mother_occ"]');
                let inc = document.querySelector('#student-entry-form input[name="mother_inc"]');
                if (occ) occ.value = 'House Wife';
                if (inc) inc.value = '0';
            } else if (pStatus === 'Father' || pStatus === 'None') {
                document.querySelectorAll('.se-mother-job-grp').forEach(function(el) { el.style.display = 'flex'; });
            }
        };
        window.seHandleSiblings = function() {
            let val = document.getElementById('se_siblings_select').value;
            document.querySelectorAll('.se-siblings-grp').forEach(function(el) { el.style.display = (val === 'Yes') ? 'flex' : 'none'; });
        };
        window.seCalc10 = function() {
            let m = parseFloat(document.querySelector('#student-entry-form input[name="mark_10"]').value) || 0;
            let pctEl = document.querySelector('#student-entry-form input[name="pct_10"]');
            if (pctEl) pctEl.value = (m / 5).toFixed(2);
        };
        window.seCalc12 = function() {
            let m = parseFloat(document.querySelector('#student-entry-form input[name="mark_12"]').value) || 0;
            let pctEl = document.querySelector('#student-entry-form input[name="pct_12"]');
            if (pctEl) pctEl.value = (m / 6).toFixed(2);
        };

        window.seGoToStep = function(step) {
            for (let i = 1; i <= 3; i++) {
                let el = document.getElementById('se-step-' + i);
                if (el) el.style.display = (i === step) ? 'block' : 'none';
            }
            let pct = ((step - 1) / 3) * 100;
            let bar = document.getElementById('se-progress-bar');
            if (bar) bar.style.width = pct + '%';
            document.querySelectorAll('#se-progress-wrapper .form-progress-labels span').forEach(function(el, idx) {
                el.classList.toggle('active-label', idx === (step - 1));
            });
            let content = document.querySelector('#studentEntryOverlay .dash-content');
            if (content) content.scrollTop = 0;
        };

        window.showStudentEntryForm = function(s) {
            let gEl = document.getElementById('se-fields-general');
            let aEl = document.getElementById('se-fields-academic');
            let pEl = document.getElementById('se-fields-personal');
            if (!gEl || !aEl || !pEl) return;
            gEl.innerHTML = seRenderGeneral(s);
            aEl.innerHTML = seRenderAcademic(s);
            pEl.innerHTML = seRenderPersonal(s);
            window.seGoToStep(1);
            let overlay = document.getElementById('studentEntryOverlay');
            if (overlay) overlay.classList.add('active');
        };

        window.refetchStudentEntryData = function() {
            let s = window.currentStudentData;
            if (!s || !s.reg_no) return Promise.resolve(s);
            let fd = new FormData();
            fd.append('reg_no_login', s.reg_no);
            fd.append('dob_login', s.dob);
            fd.append('login_type', 'student');
            return fetch('check_login.php', { method: 'POST', body: fd }).then(function(res) { return res.text(); }).then(function(text) {
                let res = window.parseServerResponse(text);
                if (res && res.status === 'success' && res.data) { window.currentStudentData = res.data; return res.data; }
                return s;
            }).catch(function() { return s; });
        };

        window.submitStudentEntryForm = function(e) {
            e.preventDefault();
            let s = window.currentStudentData;
            if (!s || !s.reg_no) { Swal.fire('Error', 'Session expired, please log in again.', 'error'); return; }
            let form = document.getElementById('student-entry-form');
            let fd = new FormData(form);
            fd.append('reg_no', s.reg_no);
            window.STUDENT_ENTRY_ALL_FIELDS.forEach(function(f) {
                let key = f[0], type = f[2];
                let existing = s[key];
                let alreadyFilled = existing !== undefined && existing !== null && String(existing).trim() !== '';
                if (alreadyFilled && type !== 'file') { fd.append(key, existing); }
            });
            let submitBtn = form.querySelector('.btn-submit-final');
            if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Saving...'; }
            fetch('update_student.php', { method: 'POST', body: fd }).then(function(res) { return res.text(); }).then(function(data) {
                if (data.trim() === 'Success') {
                    Swal.fire('Saved! \u2705', 'Your details have been submitted.', 'success').then(function() {
                        window.refetchStudentEntryData().then(function(fresh) {
                            window.showStudentEntryForm(fresh || s);
                        });
                    });
                } else {
                    Swal.fire('Error', data, 'error');
                    if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = '\uD83D\uDCBE Save My Details'; }
                }
            }).catch(function(err) {
                Swal.fire('Network Error', err.message, 'error');
                if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = '\uD83D\uDCBE Save My Details'; }
            });
        };

        window.handleSpecialCat = function() { let val = document.getElementById('special_cat_select').value; document.getElementById('special_cat_type_container').style.display = (val === 'Yes') ? 'flex' : 'none'; };
        window.handleExtraCurricular = function() { let val = document.getElementById('extra_curr_select').value; document.getElementById('extra_curr_type_container').style.display = (val === 'Yes') ? 'flex' : 'none'; window.handleExtraCurricularType(); };
        window.handleExtraCurricularType = function() { let val = document.getElementById('extra_curr_type_select').value; let isYes = document.getElementById('extra_curr_select').value === 'Yes'; document.getElementById('extra_curr_others_container').style.display = (isYes && val === 'Others') ? 'flex' : 'none'; };
        window.handleParentStatus = function() {
            let val = document.getElementById('parent_status_select').value; document.querySelectorAll('.guardian-group, .father-group, .mother-group, .father-email-field, .mother-email-field').forEach(el => el.style.display = 'none');
            if(val === 'Both Father & Mother') { document.querySelectorAll('.guardian-group').forEach(el => el.style.display = 'flex'); } else if(val === 'Mother') { document.querySelectorAll('.father-group').forEach(el => el.style.display = 'flex'); window.handleFatherQual(document.querySelector('select[name="father_qual"]')); } else if(val === 'Father') { document.querySelectorAll('.mother-group').forEach(el => el.style.display = 'flex'); window.handleMotherQual(document.querySelector('select[name="mother_qual"]')); } else if(val === 'None') { document.querySelectorAll('.father-group').forEach(el => el.style.display = 'flex'); document.querySelectorAll('.mother-group').forEach(el => el.style.display = 'flex'); window.handleFatherQual(document.querySelector('select[name="father_qual"]')); window.handleMotherQual(document.querySelector('select[name="mother_qual"]')); }
        };
        window.handleFatherQual = function(sel) { let val = sel.value; let pStatus = document.getElementById('parent_status_select').value; if((pStatus === 'Mother' || pStatus === 'None') && (val === 'Private' || val === 'Government')) { document.querySelectorAll('.father-email-field').forEach(el => el.style.display = 'flex'); } else { document.querySelectorAll('.father-email-field').forEach(el => el.style.display = 'none'); } };
        window.handleMotherQual = function(sel) { let val = sel.value; let pStatus = document.getElementById('parent_status_select').value; if((pStatus === 'Father' || pStatus === 'None') && (val === 'Private' || val === 'Government')) { document.querySelectorAll('.mother-email-field').forEach(el => el.style.display = 'flex'); } else { document.querySelectorAll('.mother-email-field').forEach(el => el.style.display = 'none'); } if(val === 'House Wife') { document.querySelectorAll('.mother-job-fields').forEach(el => el.style.display = 'none'); let occ = document.querySelector('input[name="mother_occ"]'); let inc = document.querySelector('input[name="mother_inc"]'); if(occ) occ.value = 'House Wife'; if(inc) inc.value = '0'; } else if (pStatus === 'Father' || pStatus === 'None') { document.querySelectorAll('.mother-job-fields').forEach(el => el.style.display = 'flex'); } };
        window.updateLangStr = function() { let arr = []; document.querySelectorAll('.lang-chk').forEach(chk => { if(chk.checked) { chk.nextElementSibling.style.display = 'inline-block'; arr.push(chk.value + ' (' + chk.nextElementSibling.value + ')'); } else { chk.nextElementSibling.style.display = 'none'; } }); document.getElementById('language_known_hidden').value = arr.join(', '); };
        window.handleSiblings = function() { let val = document.getElementById('siblings_select').value; document.querySelectorAll('.siblings-fields').forEach(el => el.style.display = (val === 'Yes') ? 'flex' : 'none'); };
        window.calc10 = function() { let m = parseFloat(document.querySelector('input[name="mark_10"]').value) || 0; document.querySelector('input[name="pct_10"]').value = (m / 5).toFixed(2); };
        window.calc12 = function() { let m = parseFloat(document.querySelector('input[name="mark_12"]').value) || 0; document.querySelector('input[name="pct_12"]').value = (m / 6).toFixed(2); };
        window.initPBI = function() { 
            if(typeof Sortable === 'undefined') return;
            const sharedOpts = { animation: 150, ghostClass: 'sortable-ghost' }; 
            let p1 = document.getElementById('pbi-fields'); if(p1) new Sortable(p1, { ...sharedOpts, group: { name: 'pbi', pull: 'clone', put: true }, sort: false, onAdd: function(evt) { evt.item.remove(); } }); 
            const targetOpts = { ...sharedOpts, group: 'pbi', onAdd: function(evt) { let item = evt.item; item.title = "Double click or drag back to remove"; item.ondblclick = function() { this.remove(); }; } };
            let p2 = document.getElementById('pbi-rows'); if(p2) new Sortable(p2, targetOpts); 
            let p3 = document.getElementById('pbi-cols'); if(p3) new Sortable(p3, targetOpts); 
            let p4 = document.getElementById('pbi-filters'); if(p4) new Sortable(p4, { 
                ...targetOpts, 
                onAdd: function(evt) { 
                    let item = evt.item; let field = item.getAttribute('data-field'); item.title = "Double click or drag back to remove"; item.ondblclick = function() { this.remove(); };
                    if(item.querySelector('.pbi-filter-controls')) return; 
                    let html = '';
                    if(['mark_10', 'mark_12'].includes(field)) { html = '<div class="pbi-filter-controls"><select class="pbi-filter-op1 pbi-filter-select"><option value=">">></option><option value="<"><</option><option value="=">=</option><option value=">=">>=</option><option value="<="><=</option></select><input type="number" class="pbi-filter-val1 pbi-filter-input" placeholder="Val"><select class="pbi-filter-logic pbi-filter-select"><option value="NONE">None</option><option value="AND">AND</option><option value="OR">OR</option></select><select class="pbi-filter-op2 pbi-filter-select"><option value=">">></option><option value="<"><</option><option value="=">=</option><option value=">=">>=</option><option value="<="><=</option></select><input type="number" class="pbi-filter-val2 pbi-filter-input" placeholder="Val"></div>'; } 
                    else if(field === 'section') { html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select"><option value="">Select Section...</option><option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option></select></div>'; } 
                    else if(field === 'medium') { html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select"><option value="">Select Medium...</option><option value="Tamil">Tamil</option><option value="English">English</option></select></div>'; } 
                    else if(['board_10', 'board_12'].includes(field)) { html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select"><option value="">Select Board...</option><option value="State Board">State Board</option><option value="CBSE">CBSE</option><option value="ICSE/ISC">ICSE/ISC</option></select></div>'; } 
                    else if(field === 'gender') { html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select"><option value="">Select Gender...</option><option value="Male">Male</option><option value="Female">Female</option></select></div>'; } 
                    else if(field === 'language_known') { html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select"><option value="">Language...</option><option value="Tamil">Tamil</option><option value="English">English</option><option value="Hindi">Hindi</option></select><select class="pbi-filter-val2 pbi-filter-select"><option value="">Proficiency...</option><option value="Read and Write">Both</option><option value="Read Only">Read</option><option value="Write Only">Write</option></select></div>'; } 
                    else if(field === 'dob') { let uniqueVals = [...new Set((window.allStudentsData || []).map(s => s[field] ? String(s[field]).substring(0,4) : '').filter(Boolean))].sort(); let opts = '<option value="">Select Year...</option>'; uniqueVals.forEach(v => opts += '<option value="' + v + '">' + v + '</option>'); html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select">' + opts + '</select></div>'; } 
                    else { let uniqueVals = [...new Set((window.allStudentsData || []).map(s => String(s[field] || '').trim()).filter(Boolean))].sort(); let opts = '<option value="">Select value...</option>'; uniqueVals.forEach(v => opts += '<option value="' + v + '">' + v + '</option>'); html = '<div class="pbi-filter-controls"><select class="pbi-filter-val1 pbi-filter-select">' + opts + '</select></div>'; }
                    item.style.flexDirection = 'column'; item.style.alignItems = 'flex-start'; item.innerHTML += html; 
                } 
            });
        };
        window.populatePBIFields = function() { const container = document.getElementById('pbi-fields'); if(!container) return; container.innerHTML = ''; const exclude = ['photo_path', 'tc_photo', 'voter_id_photo', 'application_no', 'aadhaar_no', 'phone', 'email', 'name', 'umis_id', 'emis_id', 'abcd_id', 'address', 'guardian_name', 'guardian_ph', 'father_name', 'father_ph', 'mother_name', 'mother_ph', 'sibling_name']; for(const key in window.SYS_FIELDS) { if(!exclude.includes(key)) { container.innerHTML += '<div class="pbi-field-tag" data-field="' + key + '">▤ ' + window.SYS_FIELDS[key] + '</div>'; } } };
        window.filterPBIFields = function() { let input = document.getElementById('pbi-field-search').value.toLowerCase(); let tags = document.getElementById('pbi-fields').getElementsByClassName('pbi-field-tag'); for(let i=0; i<tags.length; i++) { if(tags[i].innerText.toLowerCase().includes(input)) tags[i].style.display = 'flex'; else tags[i].style.display = 'none'; } };
        window.resetPBI = function() { document.getElementById('pbi-rows').innerHTML = ''; document.getElementById('pbi-cols').innerHTML = ''; document.getElementById('pbi-filters').innerHTML = ''; document.getElementById('pbi-field-search').value = ''; window.populatePBIFields(); document.getElementById('pbi-output-area').innerHTML = '<p style="color: #94a3b8; text-align: center; font-style: italic; margin-top: 20px;">Canvas reset. Drag fields above and click Generate.</p>'; document.getElementById('pbi-chart-wrapper').style.display = 'none'; document.getElementById('pbi-student-table-container').style.display = 'none'; document.getElementById('pbi-student-table-container').innerHTML = ''; };
        window.generatePowerBIReport = function() {
            let rEls = document.getElementById('pbi-rows').querySelectorAll('.pbi-field-tag'); let cEls = document.getElementById('pbi-cols').querySelectorAll('.pbi-field-tag');
            if(rEls.length === 0) { Swal.fire('Info', 'Drag at least one field into Rows first!', 'info'); return; }
            let rowFields = Array.from(rEls).map(el => el.getAttribute('data-field')); let colFields = Array.from(cEls).map(el => el.getAttribute('data-field'));
            let rowLabels = Array.from(rEls).map(el => el.innerText.replace('▤ ', '').split('\n')[0]); let colLabels = Array.from(cEls).map(el => el.innerText.replace('▤ ', '').split('\n')[0]);
            let metric = document.getElementById('pbi-metric-type').value; let cType = document.getElementById('pbi-chart-type').value;
            let data = [...(window.currentFilteredData || [])]; let filterEls = document.getElementById('pbi-filters').querySelectorAll('.pbi-field-tag');
            filterEls.forEach(el => {
                let field = el.getAttribute('data-field');
                if(['mark_10', 'mark_12'].includes(field)) {
                    let op1 = el.querySelector('.pbi-filter-op1').value; let val1 = parseFloat(el.querySelector('.pbi-filter-val1').value);
                    let logic = el.querySelector('.pbi-filter-logic').value; let op2 = el.querySelector('.pbi-filter-op2').value; let val2 = parseFloat(el.querySelector('.pbi-filter-val2').value);
                    data = data.filter(s => {
                        let mark = parseFloat(s[field]); if(isNaN(mark)) return false; let cond1 = false;
                        if(!isNaN(val1)) { if(op1==='>') cond1 = mark > val1; if(op1==='<') cond1 = mark < val1; if(op1==='=') cond1 = mark === val1; if(op1==='>=') cond1 = mark >= val1; if(op1==='<=') cond1 = mark <= val1; } else { cond1 = true; }
                        if(logic === 'NONE' || isNaN(val2)) return cond1; let cond2 = false;
                        if(op2==='>') cond2 = mark > val2; if(op2==='<') cond2 = mark < val2; if(op2==='=') cond2 = mark === val2; if(op2==='>=') cond2 = mark >= val2; if(op2==='<=') cond2 = mark <= val2;
                        if(logic === 'AND') return cond1 && cond2; if(logic === 'OR') return cond1 || cond2; return true;
                    });
                } else if (field === 'language_known') {
                    let lang = el.querySelector('.pbi-filter-val1').value; let prof = el.querySelector('.pbi-filter-val2').value;
                    if(lang || prof) { data = data.filter(s => { let lKnown = s.language_known || ''; if(lang && prof) return lKnown.includes(lang + ' (' + prof + ')'); return lKnown.includes(lang) && lKnown.includes(prof); }); }
                } else if (field === 'dob') {
                    let val = el.querySelector('.pbi-filter-val1') ? el.querySelector('.pbi-filter-val1').value : '';
                    if(val !== '') { data = data.filter(s => s[field] && String(s[field]).substring(0,4) === val); }
                } else {
                    let val = el.querySelector('.pbi-filter-val1') ? el.querySelector('.pbi-filter-val1').value : '';
                    if(val !== '') { data = data.filter(s => String(s[field] || '').trim() === String(val).trim()); }
                }
            });
            let rowKeys = new Set(); let colKeys = new Set(); let matrix = {}; 
            data.forEach(s => { 
                let rVal = rowFields.map(f => { let v = s[f] ? String(s[f]).trim() : 'Unspecified'; if (f === 'dob' && v !== 'Unspecified') return v.substring(0,4); return v === '' ? 'Unspecified' : v; }).join(' | '); 
                let cVal = colFields.length > 0 ? colFields.map(f => { let v = s[f] ? String(s[f]).trim() : 'Unspecified'; if (f === 'dob' && v !== 'Unspecified') return v.substring(0,4); return v === '' ? 'Unspecified' : v; }).join(' | ') : 'Total'; 
                rowKeys.add(rVal); colKeys.add(cVal); if(!matrix[rVal]) matrix[rVal] = {}; if(!matrix[rVal][cVal]) matrix[rVal][cVal] = { count: 0, sum_10: 0, sum_12: 0 };
                matrix[rVal][cVal].count += 1; matrix[rVal][cVal].sum_10 += parseFloat(s.mark_10) || 0; matrix[rVal][cVal].sum_12 += parseFloat(s.mark_12) || 0;
            });
            let getVal = (r, c) => { let m = matrix[r] && matrix[r][c] ? matrix[r][c] : {count:0, sum_10:0, sum_12:0}; if(m.count === 0) return 0; if(metric === 'count') return m.count; if(metric === 'avg_10') return parseFloat((m.sum_10 / m.count).toFixed(2)); if(metric === 'avg_12') return parseFloat((m.sum_12 / m.count).toFixed(2)); };
            let rArr = Array.from(rowKeys).sort(); let cArr = Array.from(colKeys).sort();
            let html = '<table class="pbi-matrix-table" id="pbi-export-table"><thead><tr><th>' + rowLabels.join(' \\ ') + ' <br><span style="color:#8b5cf6;">VS</span><br> ' + (colLabels.join(' \\ ') || 'Metrics') + '</th>';
            cArr.forEach(c => html += '<th>' + c + '</th>'); if(colFields.length > 0) html += '<th>Grand Total</th>'; html += '</tr></thead><tbody>';
            let colTotals = {}; let colCounts = {}; cArr.forEach(c => { colTotals[c] = 0; colCounts[c] = 0; }); let grandTotal = 0; let grandCount = 0; let chartLabels = rArr; let chartDatasets = [];
            if(colFields.length > 0) { cArr.forEach((c, idx) => { let dsData = []; rArr.forEach(r => { let val = getVal(r,c); dsData.push(val); }); chartDatasets.push({ label: c, data: dsData, backgroundColor: 'hsla(' + ((idx * 360) / cArr.length) + ', 70%, 60%, 0.8)', borderColor: 'hsl(' + ((idx * 360) / cArr.length) + ', 70%, 45%)', borderWidth: 1 }); }); } else { let dsData = []; rArr.forEach(r => dsData.push(getVal(r, 'Total'))); chartDatasets.push({ label: document.getElementById('pbi-metric-type').options[document.getElementById('pbi-metric-type').selectedIndex].text, data: dsData, backgroundColor: '#8b5cf6', borderColor: '#6d28d9', borderWidth: 1 }); }
            rArr.forEach(r => { 
                html += '<tr><td class="pbi-row-head">' + r + '</td>'; let rowTotal = 0; let rowCount = 0;
                cArr.forEach(c => { let val = getVal(r,c); html += '<td>' + (val > 0 ? '<b>'+val+'</b>' : '-') + '</td>'; if(matrix[r] && matrix[r][c]) { rowTotal += metric==='count' ? matrix[r][c].count : (metric==='avg_10' ? matrix[r][c].sum_10 : matrix[r][c].sum_12); rowCount += matrix[r][c].count; colTotals[c] += metric==='count' ? matrix[r][c].count : (metric==='avg_10' ? matrix[r][c].sum_10 : matrix[r][c].sum_12); colCounts[c] += matrix[r][c].count; } }); 
                if(colFields.length > 0) { let rt = rowCount === 0 ? 0 : (metric === 'count' ? rowCount : parseFloat((rowTotal/rowCount).toFixed(2))); html += '<td class="pbi-total">' + rt + '</td>'; grandTotal += rowTotal; grandCount += rowCount; } html += '</tr>'; 
            });
            if(rowFields.length > 0 && colFields.length > 0) { html += '<tr><td class="pbi-row-head pbi-total">Grand Total</td>'; cArr.forEach(c => { let ct = colCounts[c] === 0 ? 0 : (metric === 'count' ? colCounts[c] : parseFloat((colTotals[c]/colCounts[c]).toFixed(2))); html += '<td class="pbi-total">' + ct + '</td>'; }); let gt = grandCount === 0 ? 0 : (metric === 'count' ? grandCount : parseFloat((grandTotal/grandCount).toFixed(2))); html += '<td class="pbi-total" style="color:#10b981;">' + gt + '</td></tr>'; } html += '</tbody></table>';
            let newReport = { id: Date.now(), title: rowLabels.join(' + ') + (colLabels.length ? '<br><span style="color:#3b82f6;">VS</span><br> '+colLabels.join(' + ') : ''), html: html, chartType: cType, chartLabels: chartLabels, chartDatasets: chartDatasets, hasCols: colFields.length > 0, filteredStudents: data };
            if(!window.reportHistory) window.reportHistory = [];
            window.reportHistory.unshift(newReport); window.renderReportHistory(); window.viewHistoryReport(newReport.id);
        };
        window.renderReportHistory = function() { let container = document.getElementById('pbi-history-container'); document.getElementById('pbi-history-zone').style.display = (window.reportHistory && window.reportHistory.length > 0) ? 'block' : 'none'; container.innerHTML = ''; (window.reportHistory || []).forEach(r => { let isActive = r.id === window.currentActiveReportId ? 'border-color:#3b82f6; background:rgba(59, 130, 246, 0.1);' : 'border-color:#cbd5e1; background:rgba(0,0,0,0.02);'; container.innerHTML += '<div onclick="window.viewHistoryReport(' + r.id + ')" style="min-width:200px; padding:12px; border-radius:10px; border:2px solid transparent; ' + isActive + ' cursor:pointer; transition:0.3s; box-shadow:0 2px 5px rgba(0,0,0,0.05); flex-shrink:0; text-align:center;"><div style="font-size:11px; color:#94a3b8; font-weight:bold; margin-bottom:5px;">📊 REPORT SNAPSHOT</div><div style="font-size:12px; font-weight:700; color:#1e293b; line-height:1.4;">' + r.title + '</div></div>'; }); if(window.isDarkMode) { container.querySelectorAll('div[onclick]').forEach(el => { if(!el.style.borderColor.includes('3b82f6')) { el.style.borderColor = '#334155'; el.style.background = 'rgba(255,255,255,0.05)'; } el.querySelector('div:nth-child(2)').style.color = '#f8fafc'; }); } };
        window.viewHistoryReport = function(id) {
            let r = (window.reportHistory || []).find(x => x.id === id); if(!r) return; window.currentActiveReportId = id; window.renderReportHistory();
            document.getElementById('pbi-output-area').innerHTML = r.html; document.getElementById('pbi-chart-wrapper').style.display = 'block';
            let tblCont = document.getElementById('pbi-student-table-container');
            if(r.filteredStudents && r.filteredStudents.length > 0) {
                let trs = ''; r.filteredStudents.forEach(st => { 
                    let pic = (st.photo_path && String(st.photo_path).trim() !== '' && String(st.photo_path) !== 'null' && String(st.photo_path) !== 'undefined') ? st.photo_path : window.NO_PHOTO_IMG;
                    trs += '<tr><td><img src="' + pic + '" style="width:35px;height:35px;border-radius:50%;object-fit:cover;border:2px solid #34d399;" onerror="window.handleImgError(this)"></td><td><b>' + st.reg_no + '</b></td><td>' + st.name + '</td><td>' + (st.department_name || '-') + '</td><td>' + (st.year_of_study || '-') + '</td><td>' + (st.batch_year || '-') + '</td><td style="white-space: nowrap;"><div class="action-btns"><button type="button" class="btn-view" style="padding:4px 10px; font-size:11px;" onclick="window.viewStudent(\'' + String(st.reg_no).trim() + '\')">View Info</button></div></td></tr>'; 
                });
                tblCont.innerHTML = '<div style="display:flex; justify-content:space-between; align-items:center; border-top:2px dashed #cbd5e1; padding-top:20px; margin-bottom:15px;"><h4 style="font-size:14px; color:#8b5cf6; margin:0; display:flex; align-items:center; gap:8px;">👥 Students in this Report (' + r.filteredStudents.length + ')</h4><button class="btn-dash success" style="padding:6px 15px; font-size:12px;" onclick="window.exportPBIStudentList(' + id + ')">📥 Export List (CSV)</button></div><div class="table-wrapper"><table class="admin-table"><thead><tr><th>Photo</th><th>Reg No</th><th>Name</th><th>Dept</th><th>Year</th><th>Batch</th><th>Action</th></tr></thead><tbody>' + trs + '</tbody></table></div>'; tblCont.style.display = 'block';
            } else { tblCont.innerHTML = '<p style="color:#94a3b8; font-style:italic; border-top:2px dashed #cbd5e1; padding-top:20px; text-align:center;">No students matched these filters.</p>'; tblCont.style.display = 'block'; }
            const ctx = document.getElementById('pbiChartCanvas').getContext('2d'); if(window.pbiChartInstance) window.pbiChartInstance.destroy(); Chart.defaults.color = window.isDarkMode ? '#cbd5e1' : '#475569'; window.pbiChartInstance = new Chart(ctx, { type: r.chartType, data: { labels: r.chartLabels, datasets: r.chartDatasets }, options: { responsive: true, maintainAspectRatio: false, scales: (r.chartType==='bar'||r.chartType==='line') ? { x: { stacked: r.hasCols }, y: { stacked: r.hasCols, beginAtZero: true } } : {} } });
        };
        // 🔥 PDF GENERATION 🔥 (navy + brass "official record" format)
        window.exportProfilePDF = function () {
          const s = window.currentStudentData;
          if (!s) { Swal.fire('Error', 'No student data available to export.', 'error'); return; }

          Swal.fire({ title: 'Generating PDF...', text: 'Capturing complete profile data...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

          const getVal = (v) => (v && String(v).trim() !== '' && String(v).trim() !== 'null' && String(v).trim() !== 'undefined') ? String(v).toUpperCase() : '-';
          // Zero-width-space break opportunity every 8 chars — a backstop against long
          // unbroken tokens (emails, ID codes) overflowing a narrow grid cell. Deliberately
          // NOT applied to names/addresses/free text: those wrap fine at natural spaces,
          // and injecting a break point into a name reads as a mangled word wrap.
          const insertSoftBreaks = (t) => (t && t !== '-') ? String(t).replace(/(\S{8})(?=\S)/g, '$1\u200B') : t;
          const gv = (v) => getVal(v);
          const gvBreak = (v) => insertSoftBreaks(getVal(v));

          let pic = (s.photo_path && String(s.photo_path).trim() !== '' && String(s.photo_path) !== 'null' && String(s.photo_path) !== 'undefined') ? s.photo_path : window.NO_PHOTO_IMG;

          // [label, value, span]  — span 3 = full width row. Same fields/order as before.
          const general = [
            ["Application No", gv(s.application_no), 1], ["Student Name", gv(s.name), 1], ["Register No", gv(s.reg_no), 1],
            ["Gender", gv(s.gender), 1], ["Date of Birth", gv(s.dob), 1], ["Blood Group", gv(s.blood_group), 1],
            ["Mobile Number", gv(s.phone), 1], ["Email", gvBreak(s.email), 1], ["Aadhaar No", gv(s.aadhaar_no), 1],
            ["UMIS ID", gvBreak(s.umis_id), 1], ["EMIS ID", gvBreak(s.emis_id), 1], ["ABCD ID", gvBreak(s.abcd_id), 1],
            ["Community", gv(s.community), 1], ["Caste", gv(s.caste), 1], ["Religion", gv(s.religion), 1],
            ["Mother Tongue", gv(s.mother_tongue), 1], ["Nationality", gv(s.nationality), 1], ["Nativity", gv(s.nativity), 1],
            ["First Graduate", gv(s.first_graduate), 1], ["Special Category", gv(s.special_cat_status), 1], ["Special Cat. Type", gv(s.special_cat_type), 1],
            ["Extra Curricular", gv(s.extra_curr), 1], ["Extra Curr. Type", gv(s.extra_curr_type), 1], ["Extra Curr. Other", gv(s.extra_curr_others), 1],
            ["Place Willing", gv(s.place_willing), 1],
            ["Passport", gv(s.passport), 1], ["Admission Mode", gv(s.admission_mode), 1], ["Languages Known", gv(s.language_known), 1],
            ["Voter ID", getVal(s.voter_id_photo) !== '-' ? 'SUBMITTED' : '-', 1], ["TC Document", getVal(s.tc_photo) !== '-' ? 'SUBMITTED' : '-', 1],
            ["Why Choose College", gv(s.why_college), 3]
          ];
          const tenth = [
            ["10th Mark", gv(s.mark_10), 1], ["10th Total Mark", gv(s.total_mark_10), 1], ["10th Percentage", getVal(s.pct_10) !== '-' ? getVal(s.pct_10) + '%' : '-', 1],
            ["10th School Name", gv(s.school_10), 1], ["District of School", gv(s.district_10), 1], ["Board of Exam", gv(s.board_10), 1]
          ];
          const twelfth = [
            ["12th Mark", gv(s.mark_12), 1], ["12th Total Mark", gv(s.total_mark_12), 1], ["12th Percentage", getVal(s.pct_12) !== '-' ? getVal(s.pct_12) + '%' : '-', 1],
            ["12th School Name", gv(s.school_12), 1], ["District of School", gv(s.district_12), 1], ["Board of Exam", gv(s.board_12), 1]
          ];
          const academic = [
            ["Reg No", gv(s.reg_no), 1], ["Department", gv(s.department_name), 1], ["Year of Study", gv(s.year_of_study), 1],
            ["Batch", gv(s.batch_year), 1], ["Student Status", gv(s.student_status), 1],
            ["Mode of Education", gv(s.mode_of_edu), 1], ["Mode of Management", gv(s.mode_of_mgmt), 1],
            ["Section", gv(s.section), 1], ["Medium", gv(s.medium), 1], ["Part 1 Language", gv(s.part1_lang), 1],
            ["Hosteller", gv(s.hosteller), 1], ["Transport Mode", gv(s.transport_mode), 1]
          ];
          const personal = [
            ["Parenting Status", gv(s.parent_status), 1], ["Guardian Name", gv(s.guardian_name), 1], ["Guardian Mobile", gv(s.guardian_ph), 1],
            ["Guardian Place", gv(s.guardian_place), 1], ["Father's Name", gv(s.father_name), 1], ["Father's Mobile", gv(s.father_ph), 1],
            ["Father's Qualification", gv(s.father_qual), 1], ["Father's Email", gvBreak(s.father_email), 1],
            ["Father's Occupation", gv(s.father_occ), 1], ["Father's Income", gv(s.father_inc), 1],
            ["Mother's Name", gv(s.mother_name), 1], ["Mother's Mobile", gv(s.mother_ph), 1], ["Mother's Qualification", gv(s.mother_qual), 1],
            ["Mother's Email", gvBreak(s.mother_email), 1], ["Mother's Occupation", gv(s.mother_occ), 1], ["Mother's Income", gv(s.mother_inc), 1],
            ["Taluk", gv(s.taluk), 1], ["Siblings Status", gv(s.siblings), 1],
            ["Sibling Name", gv(s.sibling_name), 1], ["Sibling Detail", gv(s.sibling_status), 1], ["Sibling Dept", gv(s.sibling_dept), 1], ["Sibling Year", gv(s.sibling_year), 1],
            ["Sibling Batch", gv(s.sibling_batch), 1], ["Marital Status", gv(s.marital_status), 1],
            ["Area Name", gv(s.area), 1],
            ["City", gv(s.city), 1], ["State", gv(s.state), 1], ["Country", gv(s.country), 1], ["Pincode", gv(s.pincode), 1],
            ["Address", gv(s.address), 3]
          ];
          const sections = [
            ["01", "General Information", general],
            ["02", "10th Standard Records", tenth],
            ["03", "12th Standard Records", twelfth],
            ["04", "Academic Information", academic],
            ["05", "Personal Information", personal]
          ];

          const esc = (v) => String(v);

          function renderGrid(items, startRow, topBorder) {
            let html = '<div class="pg-grid" style="' + (topBorder ? 'border-top:1px solid #E4DFD0;' : 'border-top:none;') + '">';
            let rowIdx = startRow, col = 0;
            items.forEach(function (f) {
              const label = f[0], value = f[1], span = f[2];
              const zebra = (rowIdx % 2 === 1) ? ' pg-zebra' : '';
              const width = span === 3 ? 100 : (span === 2 ? 66.666 : 33.333);
              html += '<div class="pg-cell' + zebra + '" style="width:' + width + '%;"><div class="pg-lab">' + esc(label) + '</div><div class="pg-val">' + value + '</div></div>';
              col += span;
              if (col >= 3) { col = 0; rowIdx++; }
            });
            html += '<div style="width:100%;"></div></div>';
            return html;
          }

          function renderSection(num, title, items) {
            let firstRow = [], rest = [], col = 0;
            items.forEach(function (f) { if (col < 3) { firstRow.push(f); col += f[2]; } else { rest.push(f); } });
            // Header + first row are glued together (page-break-inside:avoid) so the header
            // can never be stranded alone at the bottom of a page.
            let head = '<div class="pg-keep">' +
              '<div class="pg-sechead"><div class="pg-num">' + num + '</div><div class="pg-title">' + esc(title) + '</div><div class="pg-rule"></div></div>' +
              renderGrid(firstRow, 0, true) +
              '</div>';
            let tail = rest.length ? renderGrid(rest, 1, false) : '';
            return '<div class="pg-section">' + head + tail + '</div>';
          }

          const CSS = `
            .pg-root, .pg-root * { margin:0; padding:0; box-sizing:border-box; }
            .pg-root { background:#FCFAF5; color:#2B2B26; font-family:'Liberation Sans','Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; width:182mm; padding:9mm; }
            .pg-titleblock { padding: 2px 0 0 0; }
            .pg-eyebrow { font-size:10px; letter-spacing:2.2px; color:#A97D2E; font-weight:bold; text-transform:uppercase; margin-bottom:7px; }
            .pg-titlerow { display:flex; justify-content:space-between; align-items:flex-end; border-bottom:1.5px solid #A97D2E; padding-bottom:13px; }
            .pg-doctitle { font-family:'Lora',Georgia,'Times New Roman',serif; font-weight:600; font-size:29px; color:#17293A; }
            .pg-meta { text-align:right; font-size:10px; color:#7C7565; line-height:1.7; }
            .pg-meta b { color:#17293A; }
            .pg-band { display:flex; align-items:center; background-color:#1B3A56; background-image:linear-gradient(135deg,#23446A,#12283D); border-radius:10px; padding:18px 24px; margin:18px 0 26px 0; color:#ffffff; }
            .pg-photo { width:92px; height:92px; border-radius:9px; border:2px solid #C9A24A; object-fit:cover; flex-shrink:0; background:rgba(255,255,255,0.08); }
            .pg-main { flex:1; padding:0 22px; min-width:0; }
            .pg-name { font-family:'Lora',Georgia,serif; font-weight:600; font-size:22px; margin-bottom:7px; color:#ffffff; }
            .pg-sub { font-size:11px; letter-spacing:0.4px; color:#CBD5DF; text-transform:uppercase; }
            .pg-sub b { color:#ffffff; }
            .pg-chips { display:flex; }
            .pg-chip { text-align:center; padding:0 15px; border-left:1px solid rgba(255,255,255,0.22); }
            .pg-chip:first-child { border-left:none; }
            .pg-chiplab { font-size:8px; letter-spacing:0.6px; text-transform:uppercase; color:#AEBACB; }
            .pg-chipval { font-size:13.5px; font-weight:bold; margin-top:3px; color:#ffffff; }
            .pg-section { margin-bottom:16px; }
            .pg-keep { page-break-inside:avoid; }
            .pg-sechead { display:flex; align-items:center; margin-bottom:9px; }
            .pg-num { font-family:'Lora',Georgia,serif; font-weight:600; font-size:13px; color:#A97D2E; border:1px solid #A97D2E; width:24px; height:24px; border-radius:50%; text-align:center; line-height:22px; margin-right:11px; flex-shrink:0; }
            .pg-title { font-size:12px; font-weight:bold; letter-spacing:1.3px; text-transform:uppercase; color:#17293A; white-space:nowrap; margin-right:11px; }
            .pg-rule { flex:1; border-top:1px solid #E4DFD0; }
            .pg-grid { display:flex; flex-wrap:wrap; }
            .pg-cell { padding:9px 13px; border-bottom:1px solid #E4DFD0; page-break-inside:avoid; }
            .pg-zebra { background-color:#F5F1E6; }
            .pg-lab { font-size:8.5px; letter-spacing:0.6px; text-transform:uppercase; color:#7C7565; margin-bottom:4px; }
            .pg-val { font-size:11px; font-weight:bold; color:#2B2B26; overflow-wrap:break-word; word-wrap:break-word; }
          `;

          const finalHtml =
            '<div class="pg-root"><style>' + CSS + '</style>' +
            '<div class="pg-titleblock">' +
            '<div class="pg-eyebrow">Official Academic Record</div>' +
            '<div class="pg-titlerow">' +
            '<div class="pg-doctitle">Student Complete Profile</div>' +
            '<div class="pg-meta">Application No: <b>' + gv(s.application_no) + '</b><br>Register No: <b>' + gv(s.reg_no) + '</b></div>' +
            '</div></div>' +
            '<div class="pg-band">' +
            '<img class="pg-photo" src="' + pic + '">' +
            '<div class="pg-main">' +
            '<div class="pg-name">' + gv(s.name) + '</div>' +
            '<div class="pg-sub"><b>' + gv(s.reg_no) + '</b> &nbsp;&middot;&nbsp; ' + gv(s.department_name) + ' &nbsp;&middot;&nbsp; Batch ' + gv(s.batch_year) + '</div>' +
            '</div>' +
            '<div class="pg-chips">' +
            '<div class="pg-chip"><div class="pg-chiplab">Year</div><div class="pg-chipval">' + gv(s.year_of_study) + '</div></div>' +
            '<div class="pg-chip"><div class="pg-chiplab">Section</div><div class="pg-chipval">' + gv(s.section) + '</div></div>' +
            '<div class="pg-chip"><div class="pg-chiplab">Status</div><div class="pg-chipval">' + gv(s.student_status) + '</div></div>' +
            '<div class="pg-chip"><div class="pg-chiplab">Blood</div><div class="pg-chipval">' + gv(s.blood_group) + '</div></div>' +
            '</div></div>' +
            sections.map(function (sec) { return renderSection(sec[0], sec[1], sec[2]); }).join('') +
            '</div>';

          let tempDiv = document.createElement('div');
          tempDiv.innerHTML = finalHtml;
          tempDiv.style.position = 'absolute';
          tempDiv.style.top = '0';
          tempDiv.style.left = '0';
          tempDiv.style.width = '182mm';
          tempDiv.style.zIndex = '-1000';
          tempDiv.style.opacity = '1';
          document.body.appendChild(tempDiv);

          let imgEl = tempDiv.querySelector('img');

          // Institution letterhead used in the running header/footer, drawn with jsPDF after
          // capture. Pulled from the same name already shown in the sidebar branding.
          const INSTITUTION = 'NANDHA ARTS & SCIENCE COLLEGE (AUTONOMOUS)';
          const DOC_LABEL = 'STUDENT COMPLETE PROFILE';

          function stampPages(pdf) {
            const totalPages = pdf.internal.getNumberOfPages();
            const W = 210, H = 297, inset = 8;
            const now = new Date();
            const dateStr = now.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' }) +
              ', ' + now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
            for (let i = 1; i <= totalPages; i++) {
              pdf.setPage(i);
              pdf.setDrawColor(169, 125, 46); pdf.setLineWidth(0.25);
              pdf.rect(inset, inset, W - 2 * inset, H - 2 * inset);

              pdf.setFont('helvetica', 'bold'); pdf.setFontSize(7.6); pdf.setTextColor(23, 41, 58);
              pdf.text(INSTITUTION, inset + 4, 15);
              pdf.setFont('helvetica', 'normal'); pdf.setTextColor(138, 132, 120);
              pdf.text(DOC_LABEL, W - inset - 4, 15, { align: 'right' });
              pdf.setDrawColor(169, 125, 46); pdf.setLineWidth(0.2);
              pdf.line(inset + 4, 17.6, W - inset - 4, 17.6);

              pdf.setFontSize(6.4); pdf.setTextColor(138, 132, 120);
              pdf.text('SYSTEM-GENERATED ACADEMIC RECORD  \u2014  FOR OFFICE USE AND STUDENT REFERENCE', W / 2, H - inset - 10.8, { align: 'center' });
              pdf.setDrawColor(169, 125, 46); pdf.setLineWidth(0.2);
              pdf.line(inset + 4, H - inset - 8.2, W - inset - 4, H - inset - 8.2);

              pdf.setFontSize(7.6); pdf.setTextColor(138, 132, 120);
              pdf.text('Generated on ' + dateStr, inset + 4, H - inset - 3.6);
              pdf.setFont('helvetica', 'bold'); pdf.setTextColor(23, 41, 58);
              pdf.text('Page ' + i + ' of ' + totalPages, W - inset - 4, H - inset - 3.6, { align: 'right' });
            }
          }

          // Wait for the Lora webfont so the title/name don't get captured in the fallback
          // serif on a slow connection — but never block export for more than 2.5s (a phone
          // on a bad signal should still get a PDF, just with a generic serif fallback).
          function waitForFonts(timeoutMs) {
            if (!document.fonts || !document.fonts.ready) return Promise.resolve();
            return Promise.race([
              document.fonts.ready,
              new Promise(function (resolve) { setTimeout(resolve, timeoutMs); })
            ]);
          }

          function proceedWithPdf() {
            const cleanName = getVal(s.name).replace(/[^a-zA-Z0-9]/g, '_');
            const opt = {
              margin: [26, 14, 26, 14],
              filename: 'Profile_' + cleanName + '.pdf',
              image: { type: 'jpeg', quality: 0.98 },
              html2canvas: { scale: 2, useCORS: true, backgroundColor: '#FCFAF5', scrollX: 0, scrollY: 0 },
              jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
              pagebreak: { mode: ['css', 'legacy'], avoid: ['.pg-keep', '.pg-cell', '.pg-band'] }
            };

            waitForFonts(2500).then(function () {
              return html2pdf().set(opt).from(tempDiv.firstElementChild).toPdf().get('pdf').then(function (pdf) {
                stampPages(pdf);
              }).save();
            }).then(function () {
              document.body.removeChild(tempDiv);
              Swal.close();
              Swal.fire('Success! \ud83d\udcc4', 'Full profile exported successfully.', 'success');
            }).catch(function (err) {
              document.body.removeChild(tempDiv);
              Swal.close();
              Swal.fire('Error', 'Could not generate PDF. Please try again.', 'error');
              console.error(err);
            });
          }

          // Same real-photo-load guard as before, unchanged.
          if (imgEl && pic !== window.NO_PHOTO_IMG) {
            if (imgEl.complete) {
              if (imgEl.naturalWidth > 0) { proceedWithPdf(); }
              else { imgEl.src = window.NO_PHOTO_IMG; proceedWithPdf(); }
            } else {
              imgEl.onload = proceedWithPdf;
              imgEl.onerror = function () { imgEl.src = window.NO_PHOTO_IMG; proceedWithPdf(); };
            }
          } else {
            proceedWithPdf();
          }
        };

        
        window.generateIDCard = function() { 
            const st = window.currentStudentData; if(!st) return; 
            let pic = (st.photo_path && String(st.photo_path).trim() !== '' && String(st.photo_path) !== 'null' && String(st.photo_path) !== 'undefined') ? st.photo_path : window.NO_PHOTO_IMG;
            Swal.fire({ title: 'Digital ID Card', html: '<div style="border: 2px solid #10b981; border-radius: 12px; padding: 25px; width: 300px; margin: 0 auto; background: #fff; color: #1e293b; font-family: sans-serif;"><h2 style="color:#10b981; font-size:14px; margin:0 0 10px 0;">STUDENT PORTAL CARD</h2><img src="' + pic + '" onerror="window.handleImgError(this)" style="width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:10px; border:3px solid #34d399;"><h3 style="margin:0; font-size:20px;">' + st.name + '</h3><p style="color:#059669; font-weight:bold; font-size:13px; margin:5px 0;">' + (st.department_name || '-') + '</p><p style="font-size:12px; margin:2px 0;"><b>Reg No:</b> ' + st.reg_no + '</p><p style="font-size:12px; margin:2px 0;"><b>DOB:</b> ' + st.dob + '</p></div>', confirmButtonText: '🖨️ Print ID', confirmButtonColor: '#10b981', showCancelButton: true }).then(r => { if(r.isConfirmed) window.print(); }); 
        };
        
        window.requestProfileUpdate = function() { Swal.fire({ title: 'Request Data Update', input: 'textarea', inputLabel: 'Describe what details need to be changed in the database:', inputPlaceholder: 'Type your message clearly...', showCancelButton: true, confirmButtonText: 'Send to Database ✉️', confirmButtonColor: '#3b82f6', cancelButtonColor: '#ef4444', inputValidator: (value) => { if (!value) { return 'Message cannot be empty!' } } }).then((result) => { if(result.isConfirmed && result.value) { let fd = new FormData(); fd.append('reg_no', window.currentStudentData.reg_no); fd.append('name', window.currentStudentData.name); fd.append('message', result.value); fetch('save_request.php', { method: 'POST', body: fd }).then(res => res.text()).then(data => { if(data.trim() === 'Success') { localStorage.setItem('pending_req_' + window.currentStudentData.reg_no, 'true'); Swal.fire('Sent! ✅', 'Your request has been successfully saved inside the database.', 'success'); } else { Swal.fire('Error', data, 'error'); } }); } }); };
        window.updateRequestBadge = function() { let url = 'get_requests.php?user_type=' + window.currentUserType + '&dept_name=' + encodeURIComponent(window.currentDeptName) + window.scopeQuery(); fetch(url).then(res => res.text()).then(text => { let data = window.parseServerResponse(text); if(Array.isArray(data)) { let badge = document.getElementById('req-badge'); if(badge) badge.innerText = data.length; } }); };
        window.openRequestsModal = function() { let url = 'get_requests.php?user_type=' + window.currentUserType + '&dept_name=' + encodeURIComponent(window.currentDeptName) + window.scopeQuery(); fetch(url).then(res => res.text()).then(text => { let data = window.parseServerResponse(text); let list = document.getElementById('adminRequestsList'); list.innerHTML = ''; if(!Array.isArray(data) || data.length === 0) { list.innerHTML = '<p style="color:#64748b; padding:20px; font-style:italic;">No update requests in database.</p>'; } else { data.forEach(r => { let dept = r.department_name ? r.department_name : 'No Dept'; list.innerHTML += '<div class="req-item-card"><div class="req-header"><strong class="req-reg">Reg No: ' + r.reg_no + ' (' + r.name + ') - <span style="color:#3b82f6;">' + dept + '</span></strong><span class="req-id">ID: ' + r.id + '</span></div><p class="req-msg">"' + r.message + '"</p><button class="btn-dash success" style="padding:5px 12px; font-size:11px;" onclick="window.resolveRequest(' + r.id + ')">Clear / Resolve</button></div>'; }); } bootstrap.Modal.getOrCreateInstance(document.getElementById('adminRequestsModal'), {backdrop:'static', keyboard:false}).show(); }); };
        window.closeRequestsModal = function() { bootstrap.Modal.getInstance(document.getElementById('adminRequestsModal'))?.hide(); };
        window.resolveRequest = function(requestId) { let fd = new FormData(); fd.append('id', requestId); fetch('delete_request.php', { method: 'POST', body: fd }).then(res => res.text()).then(data => { if(data.trim() === 'Success') { Swal.fire('Cleared!', 'Request deleted from database.', 'success'); window.updateRequestBadge(); window.openRequestsModal(); } else { Swal.fire('Error', data, 'error'); } }); };
        
        window.exportToCSV = function() {
            let dataArr = window.allStudentsData || [];
            if(dataArr.length === 0) { Swal.fire('Empty Directory', 'No student records available.', 'info'); return; } 
            let chkHtml = ''; 
            for(let key in window.SYS_FIELDS) { chkHtml += '<label style="display:flex; align-items:center; gap:5px; font-size:13px; cursor:pointer; text-align:left;"><input type="checkbox" class="export-col-select" value="' + key + '" checked> <span>' + window.SYS_FIELDS[key] + '</span></label>'; }
            Swal.fire({ title: 'Select Columns to Export', width: '700px', html: '<div style="text-align:left; display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; padding:15px; max-height: 350px; overflow-y: auto; background: rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; margin-bottom: 15px;" id="export-chk-container">' + chkHtml + '</div><div style="font-size:14px; margin-bottom:5px; font-weight:600;">Choose Export Scope:</div>', showDenyButton: true, showCancelButton: true, confirmButtonText: 'Export ALL Records', denyButtonText: 'Export Filtered View', confirmButtonColor: '#10b981', denyButtonColor: '#3b82f6' }).then((result) => {
                if (result.isConfirmed || result.isDenied) { 
                    let fields = Array.from(document.querySelectorAll('.export-col-select:checked')).map(el => el.value); 
                    if(fields.length === 0) { Swal.fire('Fields Missing', 'Please select at least one checkbox column.', 'warning'); return; } 
                    let dataTarget = result.isConfirmed ? (window.allStudentsData || []) : (window.currentFilteredData || []); 
                    if(dataTarget.length === 0) { Swal.fire('No Records', 'The selected layout has zero data.', 'warning'); return; } 
                    
                    let csvContent = ""; 
                    let headers = fields.map(f => window.SYS_FIELDS[f] || f).join(","); 
                    csvContent += headers + "\n"; 
                    
                    dataTarget.forEach(r => { 
                        let rowData = fields.map(f => '"' + (r[f] ? r[f].toString().replace(/"/g, '""') : '') + '"').join(","); 
                        csvContent += rowData + "\n"; 
                    }); 
                    
                    window.downloadCSV(csvContent, result.isConfirmed ? "All_Students_List.csv" : "Filtered_Students_List.csv"); 
                    Swal.fire('Exported! 📥', 'Custom layout CSV exported successfully.', 'success'); 
                }
            });
        };
        window.downloadImportTemplate = function() {
            const exclude = ['voter_id_photo'];
            let headers = [];
            for(const key in window.SYS_FIELDS) {
                if(!exclude.includes(key)) headers.push(window.SYS_FIELDS[key]);
            }
            let csvContent = headers.map(h => '"' + h.replace(/"/g, '""') + '"').join(",") + "\n";
            window.downloadCSV(csvContent, "Student_Import_Template.csv");
        };
        window.triggerBulkImport = function() { 
            Swal.fire({ 
                title: 'Bulk Import (CSV)', 
                html: 'Select a valid .csv file to automatically import students.<br><br><button type="button" onclick="window.downloadImportTemplate()" style="background:#eef2ff; color:#4f46e5; border:1px solid #c7d2fe; padding:10px 18px; border-radius:20px; font-weight:700; font-size:13px; cursor:pointer;">📥 Download CSV Template</button>', 
                input: 'file', 
                inputAttributes: { 'accept': '.csv' }, 
                showCancelButton: true, 
                confirmButtonText: 'Upload & Import 📂', 
                showLoaderOnConfirm: true, 
                preConfirm: (file) => { 
                    if (!file) { Swal.showValidationMessage('Please select a CSV file first!'); return false; } 
                    
                    return window.filterAndUploadCSV(file).then(processedFile => {
                        let fd = new FormData(); 
                        fd.append('csv_file', processedFile); 
                        if (window.currentUserType === 'department' && window.currentDeptName) {
                            fd.append('restrict_dept', window.currentDeptName);
                        }
                        return fetch('bulk_import.php', { method: 'POST', body: fd })
                            .then(res => res.text())
                            .then(text => window.parseServerResponse(text))
                            .catch(err => { Swal.showValidationMessage('Upload failed: Invalid data structure inside file.'); }); 
                    });
                } 
            }).then((result) => { 
                if (result.isConfirmed && result.value) { 
                    if(result.value.status === 'success') { 
                        Swal.fire('Imported! ✅', result.value.message, 'success').then(() => { 
                            window.refreshAdminData(); 
                        }); 
                    } else { 
                        Swal.fire('Error ❌', result.value.message, 'error'); 
                    } 
                } 
            }); 
        };
        
        window.openBulkEmailModal = function() { Swal.fire({ title: 'Loading Student List...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }}); let url = 'get_students_for_mail.php?user_type=' + window.currentUserType + '&dept_name=' + encodeURIComponent(window.currentDeptName) + window.scopeQuery(); fetch(url).then(res => res.text()).then(text => { let students = window.parseServerResponse(text); Swal.close(); if(!students || students.length === 0) { Swal.fire('No students to send to', (window.currentUserType === 'staff' ? 'There are no students in your class yet.' : 'The student list came back empty. If you do have students, your login may have expired - please log out and log in again.'), 'info'); return; } let listItems = ''; students.forEach(s => { 
            let pic = (s.photo_path && String(s.photo_path).trim() !== '' && String(s.photo_path) !== 'null' && String(s.photo_path) !== 'undefined') ? s.photo_path : window.NO_PHOTO_IMG;
            listItems += '<label class="premium-student-item" style="display: flex; align-items: center; gap: 15px; padding: 12px; border-bottom: 1px solid rgba(0,0,0,0.05); cursor: pointer;"><input type="checkbox" name="selective_ids" value="' + s.reg_no + '" class="student-checkbox" style="width: 18px; height: 18px; accent-color: #3b82f6;"><img src="' + pic + '" onerror="window.handleImgError(this)" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"><div style="flex: 1;"><div style="font-weight: 700; color: #1e293b; font-size: 14px;">' + s.name + '</div><div style="font-size: 12px; color: #64748b;">' + s.reg_no + ' | ' + s.department_name + ' (' + s.batch_year + ')</div></div></label>'; 
        }); let allLabel = (window.currentUserType === 'department' && window.currentDeptName) ? ('All ' + window.currentDeptName + ' Students') : (window.currentUserType === 'staff' ? ('All ' + (window.currentStaffDept || '') + ' Yr' + (window.currentStaffYear || '') + '-Sec' + (window.currentStaffSection || '') + ' Students') : 'All Students'); Swal.fire({ title: '📢 Send Announcement', width: '650px', html: '<input id="email-subject" class="swal2-input custom-input" placeholder="Subject"><textarea id="email-message" class="swal2-textarea custom-input" placeholder="Announcement..."></textarea><div style="margin:20px 0;"><label><input type="radio" name="recipient_type" value="all" checked id="radio-all"> ' + allLabel + '</label><label style="margin-left:15px;"><input type="radio" name="recipient_type" value="selective" id="radio-selective"> Selective</label></div><div id="student-selection-area" style="display:none; max-height:200px; overflow-y:auto;">' + listItems + '</div>', showCancelButton: true, confirmButtonText: 'Send 🚀', didOpen: () => { document.getElementById('radio-all').addEventListener('change', function() { if(this.checked) document.getElementById('student-selection-area').style.display = 'none'; }); document.getElementById('radio-selective').addEventListener('change', function() { if(this.checked) document.getElementById('student-selection-area').style.display = 'block'; }); }, preConfirm: () => { const subject = document.getElementById('email-subject').value.trim(); const message = document.getElementById('email-message').value.trim(); const type = document.querySelector('input[name="recipient_type"]:checked').value; let ids = []; if(type === 'selective') { document.querySelectorAll('.student-checkbox:checked').forEach(cb => ids.push(cb.value)); } if(!subject || !message) { Swal.showValidationMessage('Subject and Message are required!'); return false; } let fd = new FormData(); fd.append('subject', subject); fd.append('message', message); fd.append('recipient_type', type); fd.append('dept_name', window.currentDeptName || ''); fd.append('user_type', window.currentUserType || 'admin'); if(window.currentUserType === 'staff') { fd.append('year_of_study', window.currentStaffYear || ''); fd.append('section', window.currentStaffSection || ''); } if(type==='selective') fd.append('selected_ids', JSON.stringify(ids)); return fetch('bulk_mail.php', { method: 'POST', body: fd }).then(res => res.text()); } }).then(res => { if(!res.isConfirmed) return; let msg = String(res.value || '').trim(); if(msg.indexOf('Success') === 0) { Swal.fire('Sent! ✅', 'Your announcement is now visible to the selected students.', 'success'); } else { Swal.fire('Not sent', msg.replace(/^(System )?Error:\s*/, '') || 'Something went wrong. Please try again.', 'error'); } }); }); };
        window.openResetModal = function(type) { document.getElementById('reset-type-field').value = type; document.getElementById('reset-step-1').style.display = 'block'; document.getElementById('reset-step-2').style.display = 'none'; let deptModalEl = document.getElementById('deptLoginModal'); let showReset = function() { bootstrap.Modal.getOrCreateInstance(document.getElementById('resetPasswordModal'), {backdrop:'static', keyboard:false}).show(); }; if(deptModalEl && deptModalEl.classList.contains('show')) { deptModalEl.addEventListener('hidden.bs.modal', showReset, { once: true }); window.closeDeptLogin(); } else { showReset(); } };
        window.closeResetModal = function() { bootstrap.Modal.getInstance(document.getElementById('resetPasswordModal'))?.hide(); document.getElementById('reset-id-input').value = ''; document.getElementById('reset-email-input').value = ''; document.getElementById('reset-otp-input').value = ''; document.getElementById('reset-new-username').value = ''; document.getElementById('reset-new-password').value = ''; setTimeout(() => { document.getElementById('reset-step-1').style.display = 'block'; document.getElementById('reset-step-2').style.display = 'none'; }, 400); };
        window.sendOTP = function() { const userId = document.getElementById('reset-id-input').value.trim(); const email = document.getElementById('reset-email-input').value.trim(); const type = document.getElementById('reset-type-field').value; if(!userId || !email) { Swal.fire('Missing Details', 'Please enter Username and Email!', 'warning'); return; } const btn = document.getElementById('sendOtpBtn'); btn.innerText = "Sending..."; btn.disabled = true; let fd = new FormData(); fd.append('username', userId); fd.append('email', email); fd.append('user_type', type); fetch('send_otp.php', { method: 'POST', body: fd }).then(res => res.text()).then(data => { btn.innerText = "Send OTP"; btn.disabled = false; if(data.trim() === 'Success') { Swal.fire('OTP Sent! 📧', 'Please check your email for the 6-digit code.', 'success').then(() => { document.getElementById('reset-step-1').style.display = 'none'; document.getElementById('reset-step-2').style.display = 'block'; setTimeout(() => { document.getElementById('reset-otp-input').focus(); }, 100); }); } else { Swal.fire('Failed', data, 'error'); } }).catch(err => { btn.innerText = "Send OTP"; btn.disabled = false; Swal.fire('Error', 'Server connection failed!', 'error'); }); };
        window.verifyAndResetPassword = function() { const enteredOTP = document.getElementById('reset-otp-input').value.trim(); const newUsername = document.getElementById('reset-new-username').value.trim(); const newPass = document.getElementById('reset-new-password').value; const type = document.getElementById('reset-type-field').value; const oldUserId = document.getElementById('reset-id-input').value.trim(); const email = document.getElementById('reset-email-input').value.trim(); if(!enteredOTP || !newPass || !newUsername) { Swal.fire('Missing Fields', 'Please fill all required fields!', 'warning'); return; } let fd = new FormData(); fd.append('old_username', oldUserId); fd.append('new_username', newUsername); fd.append('new_password', newPass); fd.append('user_type', type); fd.append('email', email); fd.append('otp', enteredOTP); fetch('reset_password.php', { method: 'POST', body: fd }).then(res => res.text()).then(data => { if(data.trim() === 'Success') { Swal.fire('Success! ✅', 'Credentials updated securely.', 'success'); window.closeResetModal(); } else if(data.trim() === 'Invalid OTP') { Swal.fire('Error ❌', 'Incorrect OTP. Please try again.', 'error'); } else { Swal.fire('Error', data, 'error'); } }); };
        window.closeDashboards = function() { Swal.fire({ title: 'Logging out...', icon: 'success', timer: 1000, showConfirmButton: false }).then(() => { document.getElementById('admin-login-form').reset(); document.getElementById('student-login-form').reset(); window.finishLogout(); }); };
        window.saveTargetAndRefresh = function() { let target = parseInt(document.getElementById('custom-total-students').value); if(isNaN(target) || target <= 0) { Swal.fire('Error', 'Enter valid target.', 'error'); return; } try { let key = 'target_capacity_' + (window.currentUserType === 'department' ? window.currentDeptName : (window.currentUserType === 'staff' ? (window.currentStaffDept + '_' + window.currentStaffYear + '_' + window.currentStaffSection) : 'admin')); localStorage.setItem(key, String(target)); } catch(e) {} Swal.fire('Saved!', 'Target capacity locked to ' + target, 'success'); if(window.isAnalyticsView) window.updateAnalyticsDashboard(window.allStudentsData); };
        window.restoreTargetCapacity = function() {
            try {
                let key = 'target_capacity_' + (window.currentUserType === 'department' ? window.currentDeptName : (window.currentUserType === 'staff' ? (window.currentStaffDept + '_' + window.currentStaffYear + '_' + window.currentStaffSection) : 'admin'));
                let saved = localStorage.getItem(key);
                let targetEl = document.getElementById('custom-total-students');
                if(saved && targetEl) targetEl.value = saved;
            } catch(e) {}
        };
    </script>
</body>
</html>