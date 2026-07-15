{{-- Belzzo Customer Support Chatbot Widget --}}
<style>
/* ═══════════════════════════════════════════════════
   CHATBOT WIDGET – Belzzo Theme
   ═══════════════════════════════════════════════════ */

/* ── Floating Button ── */
#belzzo-chat-btn {
    position: fixed;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #ff5c9f 0%, #ff3a85 50%, #e8357a 100%);
    border: none;
    outline: none;
    cursor: grab;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 20px rgba(255, 92, 159, 0.45), 0 0 0 0 rgba(255, 92, 159, 0.4);
    transition: left 0.35s cubic-bezier(.4,0,.2,1), top 0.35s cubic-bezier(.4,0,.2,1), box-shadow 0.3s, transform 0.15s;
    animation: belzzo-chat-pulse 2s infinite;
    user-select: none;
    -webkit-user-select: none;
    touch-action: none;
}
#belzzo-chat-btn:hover {
    box-shadow: 0 6px 28px rgba(255, 92, 159, 0.55), 0 0 0 8px rgba(255, 92, 159, 0.1);
}
#belzzo-chat-btn.dragging {
    cursor: grabbing;
    animation: none;
    box-shadow: 0 8px 32px rgba(255, 92, 159, 0.6);
}
#belzzo-chat-btn.no-transition {
    transition: none !important;
}
#belzzo-chat-btn i { color: #fff; font-size: 24px; transition: transform 0.3s; }
#belzzo-chat-btn .icon-open  { display: none; }
#belzzo-chat-btn .icon-close { display: block; }
#belzzo-chat-btn.chat-open .icon-open  { display: block; }
#belzzo-chat-btn.chat-open .icon-close { display: none; }
#belzzo-chat-btn .chat-badge {
    position: absolute; top: -2px; right: -2px;
    width: 18px; height: 18px; border-radius: 50%;
    background: #28a745; border: 2px solid #fff;
    display: none;
}
#belzzo-chat-btn .chat-badge.show { display: block; }

@keyframes belzzo-chat-pulse {
    0%   { box-shadow: 0 4px 20px rgba(255,92,159,0.45), 0 0 0 0 rgba(255,92,159,0.4); }
    70%  { box-shadow: 0 4px 20px rgba(255,92,159,0.45), 0 0 0 14px rgba(255,92,159,0); }
    100% { box-shadow: 0 4px 20px rgba(255,92,159,0.45), 0 0 0 0 rgba(255,92,159,0); }
}

/* ── Chat Window ── */
#belzzo-chat-window {
    position: fixed;
    width: 350px;
    max-height: 520px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 12px 48px rgba(0,0,0,0.18), 0 2px 10px rgba(0,0,0,0.08);
    z-index: 99998;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px) scale(0.95);
    transition: opacity 0.3s, visibility 0.3s, transform 0.3s;
    font-family: 'DM Sans', 'Roboto', sans-serif;
}
#belzzo-chat-window.open {
    opacity: 1; visibility: visible; transform: translateY(0) scale(1);
}
#belzzo-chat-window.no-transition {
    transition: none !important;
}

/* ── Mobile ── */
@media (max-width: 480px) {
    #belzzo-chat-btn { width: 54px; height: 54px; }
    #belzzo-chat-btn i { font-size: 20px; }
    #belzzo-chat-window {
        width: calc(100vw - 20px);
        max-height: 70vh;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 -4px 24px rgba(0,0,0,0.15);
        transform: translateY(30px) scale(0.98);
        transform-origin: bottom center;
    }
    #belzzo-chat-window.open {
        transform: translateY(0) scale(1);
    }
}

/* ── Header ── */
#belzzo-chat-header {
    background: linear-gradient(135deg, #ff5c9f 0%, #e8357a 100%);
    color: #fff;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    position: relative;
}
#belzzo-chat-header .chat-header-logo {
    width: 40px; height: 40px; border-radius: 10px;
    background: #fff;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
#belzzo-chat-header .chat-header-logo img { width: 30px; height: 30px; object-fit: contain; }
#belzzo-chat-header .chat-header-info { flex: 1; }
#belzzo-chat-header .chat-header-info h5 { margin: 0; font-size: 15px; font-weight: 700; line-height: 1.2; }
#belzzo-chat-header .chat-header-info span { font-size: 11px; opacity: 0.85; }
#belzzo-chat-header .chat-online-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #4cff72; display: inline-block;
    margin-right: 4px; animation: belzzo-dot-blink 1.5s infinite;
}
@keyframes belzzo-dot-blink {
    0%, 100% { opacity: 1; } 50% { opacity: 0.4; }
}
#belzzo-chat-close {
    background: rgba(255,255,255,0.9); border: none; color: #e8357a;
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all 0.2s; font-size: 16px; flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
}
#belzzo-chat-close:hover { background: #fff; transform: scale(1.1); box-shadow: 0 2px 10px rgba(0,0,0,0.18); }

/* ── Messages Area ── */
#belzzo-chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #f8f9fb;
    min-height: 0;
    max-height: 340px;
    scroll-behavior: smooth;
}
#belzzo-chat-messages::-webkit-scrollbar { width: 4px; }
#belzzo-chat-messages::-webkit-scrollbar-track { background: transparent; }
#belzzo-chat-messages::-webkit-scrollbar-thumb { background: #ddd; border-radius: 4px; }

/* ── Chat Bubbles ── */
.belzzo-bot-msg, .belzzo-user-msg {
    max-width: 85%; padding: 10px 14px; border-radius: 14px;
    font-size: 13.5px; line-height: 1.5; word-wrap: break-word;
    animation: belzzo-msg-in 0.3s ease-out;
}
@keyframes belzzo-msg-in {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
.belzzo-bot-msg {
    background: #fff; color: #333;
    border: 1px solid #eee;
    align-self: flex-start;
    border-bottom-left-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.belzzo-user-msg {
    background: linear-gradient(135deg, #ff5c9f, #e8357a);
    color: #fff; align-self: flex-end;
    border-bottom-right-radius: 4px;
}

/* ── Quick Replies ── */
.belzzo-quick-replies {
    display: flex; flex-wrap: wrap; gap: 8px;
    padding: 4px 0; animation: belzzo-msg-in 0.3s ease-out;
}
.belzzo-quick-reply-btn {
    padding: 8px 14px; border-radius: 20px; border: 1.5px solid #ff5c9f;
    background: #fff; color: #ff5c9f; font-size: 12.5px; font-weight: 600;
    cursor: pointer; transition: all 0.2s; white-space: nowrap;
    font-family: 'DM Sans', 'Roboto', sans-serif;
}
.belzzo-quick-reply-btn:hover {
    background: #ff5c9f; color: #fff;
    box-shadow: 0 2px 8px rgba(255,92,159,0.3);
    transform: translateY(-1px);
}

/* ── Typing Indicator ── */
.belzzo-typing {
    display: flex; align-items: center; gap: 4px;
    padding: 12px 16px; background: #fff; border: 1px solid #eee;
    border-radius: 14px; border-bottom-left-radius: 4px;
    align-self: flex-start; box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    animation: belzzo-msg-in 0.3s ease-out;
}
.belzzo-typing span {
    width: 6px; height: 6px; border-radius: 50%; background: #bbb;
    animation: belzzo-typing-dot 1.2s infinite;
}
.belzzo-typing span:nth-child(2) { animation-delay: 0.15s; }
.belzzo-typing span:nth-child(3) { animation-delay: 0.3s; }
@keyframes belzzo-typing-dot {
    0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
    30% { transform: translateY(-5px); opacity: 1; }
}

/* ── Order Input ── */
.belzzo-order-input-wrap {
    display: flex; gap: 6px; padding: 6px 0; animation: belzzo-msg-in 0.3s ease-out;
}
.belzzo-order-input-wrap input {
    flex: 1; padding: 10px 14px; border: 1.5px solid #ddd;
    border-radius: 10px; font-size: 13px; outline: none;
    transition: border-color 0.2s; font-family: 'DM Sans', 'Roboto', sans-serif;
}
.belzzo-order-input-wrap input:focus { border-color: #ff5c9f; }
.belzzo-order-input-wrap button {
    padding: 10px 16px; border: none; border-radius: 10px;
    background: linear-gradient(135deg, #ff5c9f, #e8357a);
    color: #fff; font-size: 13px; font-weight: 600; cursor: pointer;
    transition: opacity 0.2s; font-family: 'DM Sans', 'Roboto', sans-serif;
}
.belzzo-order-input-wrap button:hover { opacity: 0.9; }

/* ── Offers List ── */
.belzzo-offer-card {
    background: #fff; border: 1px solid #f0e6f0; border-radius: 10px;
    padding: 10px 12px; margin-top: 6px;
}
.belzzo-offer-card .offer-code {
    font-weight: 700; color: #ff5c9f; font-size: 13px;
}
.belzzo-offer-card .offer-desc {
    font-size: 12px; color: #666; margin-top: 2px;
}
.belzzo-offer-card .offer-min {
    font-size: 11px; color: #999; margin-top: 2px;
}

/* ── Redirect Button ── */
.belzzo-redirect-btn {
    display: inline-block; padding: 10px 20px; border-radius: 10px;
    background: linear-gradient(135deg, #ff5c9f, #e8357a);
    color: #fff; text-decoration: none; font-size: 13px; font-weight: 600;
    transition: all 0.2s; border: none; cursor: pointer;
    font-family: 'DM Sans', 'Roboto', sans-serif;
}
.belzzo-redirect-btn:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; text-decoration: none; }

/* ── Contact Links ── */
.belzzo-contact-link {
    display: flex; align-items: center; gap: 8px; padding: 8px 0;
    color: #333; text-decoration: none; font-size: 13px; transition: color 0.2s;
}
.belzzo-contact-link:hover { color: #ff5c9f; }
.belzzo-contact-link i { color: #ff5c9f; width: 18px; text-align: center; }

/* ── Policy Links ── */
.belzzo-policy-link {
    display: block; padding: 7px 0; color: #ff5c9f;
    text-decoration: none; font-size: 13px; font-weight: 500;
    transition: opacity 0.2s;
}
.belzzo-policy-link:hover { opacity: 0.7; color: #ff5c9f; }

/* ── WhatsApp Button ── */
.belzzo-whatsapp-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 18px; border-radius: 10px;
    background: #25d366; color: #fff; text-decoration: none;
    font-size: 13px; font-weight: 600; transition: all 0.2s;
    margin-top: 4px;
}
.belzzo-whatsapp-btn:hover { background: #1da851; color: #fff; text-decoration: none; }
.belzzo-whatsapp-btn i { font-size: 16px; }

/* ── Size Rows ── */
.belzzo-size-table { width: 100%; font-size: 12px; border-collapse: collapse; margin-top: 6px; }
.belzzo-size-table th { background: #ff5c9f; color: #fff; padding: 6px 8px; text-align: left; font-weight: 600; }
.belzzo-size-table td { padding: 6px 8px; border-bottom: 1px solid #eee; }
.belzzo-size-table tr:nth-child(even) td { background: #fdf2f7; }
</style>

<!-- ═══════════════ HTML ═══════════════ -->
<div id="belzzo-chat-widget">

    {{-- Floating Button --}}
    <button id="belzzo-chat-btn" aria-label="Open chat">
        <i class="fas fa-comment-dots icon-close"></i>
        <i class="fas fa-times icon-open"></i>
        <span class="chat-badge"></span>
    </button>

    {{-- Chat Window --}}
    <div id="belzzo-chat-window">
        {{-- Header --}}
        <div id="belzzo-chat-header">
            <div class="chat-header-logo">
                <img src="{{ config('app.url') }}resources/assets/images/logo/logo.png" alt="Belzzo">
            </div>
            <div class="chat-header-info">
                <h5>Belzzo Assistant</h5>
                <span><span class="chat-online-dot"></span> How can we help you?</span>
            </div>
            <button id="belzzo-chat-close" aria-label="Close chat"><i class="fas fa-times"></i></button>
        </div>

        {{-- Messages --}}
        <div id="belzzo-chat-messages"></div>
    </div>
</div>

{{-- ═══════════════ JAVASCRIPT ═══════════════ --}}
<script>
(function() {
    'use strict';

    var BASE = (typeof base_url !== 'undefined') ? base_url : '{{ config("app.url") }}';
    var CSRF = '{{ csrf_token() }}';

    var btn      = document.getElementById('belzzo-chat-btn');
    var win      = document.getElementById('belzzo-chat-window');
    var closeBtn = document.getElementById('belzzo-chat-close');
    var msgArea  = document.getElementById('belzzo-chat-messages');
    var isOpen   = false;
    var welcomeSent = false;

    /* ── Draggable Button – WhatsApp-style snap (4-corner) ── */
    (function initDrag() {
        var STORAGE_KEY = 'belzzo_chat_btn_pos';
        var position     = 'bottom-right'; // one of: bottom-right, bottom-left, top-right, top-left
        var isDragging   = false;
        var didDrag      = false;
        var startX = 0, startY = 0;
        var MIN_MOVE     = 5;

        function btnW() { return btn.offsetWidth || 60; }
        function btnH() { return btn.offsetHeight || 60; }

        function loadPosition() {
            try {
                var saved = JSON.parse(localStorage.getItem(STORAGE_KEY));
                if (saved && saved.pos) {
                    position = saved.pos;
                }
            } catch (e) {}
            applySnap(false);
        }

        function savePosition() {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify({ pos: position }));
            } catch (e) {}
        }

        function leftPx() {
            var vw = window.innerWidth;
            if (position === 'bottom-right' || position === 'top-right') {
                return vw - btnW() - 20;
            }
            return 20;
        }

        function topPx() {
            var vh = window.innerHeight;
            if (position === 'bottom-left' || position === 'bottom-right') {
                return vh - btnH() - 20;
            }
            return 20;
        }

        function applySnap(animate) {
            if (animate) {
                btn.style.transition = '';
            } else {
                btn.style.transition = 'none';
            }
            btn.style.transform = '';
            btn.style.left   = leftPx() + 'px';
            btn.style.top    = topPx() + 'px';
            btn.style.right  = 'auto';
            btn.style.bottom = 'auto';
            positionChatWindow();
            if (!animate) { void btn.offsetHeight; }
        }

        function positionChatWindow() {
            if (!isOpen) return;
            var vw = window.innerWidth;
            var vh = window.innerHeight;
            var isMobile = vw <= 480;
            var ww = isMobile ? vw - 20 : 350;
            var bh = btnH();
            var bTop = topPx();

            win.style.width   = ww + 'px';
            win.style.right   = 'auto';
            win.style.top     = 'auto';

            if (position === 'bottom-left' || position === 'top-left') {
                win.style.left = (isMobile ? 10 : 20) + 'px';
            } else {
                win.style.left = (vw - ww - (isMobile ? 10 : 20)) + 'px';
            }

            if (bTop > vh / 2) {
                win.style.bottom = (vh - bTop + 10) + 'px';
            } else {
                win.style.bottom = (bh + 24) + 'px';
            }

            if (isMobile) {
                win.style.maxHeight = '70vh';
            }
        }

        function onPointerDown(e) {
            if (e.target.closest('#belzzo-chat-window')) return;
            var pointer = e.touches ? e.touches[0] : e;
            startX     = pointer.clientX;
            startY     = pointer.clientY;
            isDragging = false;
            didDrag    = false;

            btn.style.transition = 'none';
            win.style.transition  = 'none';

            if (e.touches) {
                document.addEventListener('touchmove', onPointerMove, { passive: false });
                document.addEventListener('touchend', onPointerUp);
            } else {
                document.addEventListener('mousemove', onPointerMove);
                document.addEventListener('mouseup', onPointerUp);
            }
        }

        function onPointerMove(e) {
            var pointer = e.touches ? e.touches[0] : e;
            var dx = pointer.clientX - startX;
            var dy = pointer.clientY - startY;

            if (!isDragging) {
                if (Math.abs(dx) < MIN_MOVE && Math.abs(dy) < MIN_MOVE) return;
                isDragging = true;
                didDrag    = true;
                btn.classList.add('dragging');
            }

            if (e.cancelable) e.preventDefault();
            btn.style.transform = 'translate(' + dx + 'px, ' + dy + 'px)';
        }

        function onPointerUp() {
            document.removeEventListener('mousemove', onPointerMove);
            document.removeEventListener('mouseup', onPointerUp);
            document.removeEventListener('touchmove', onPointerMove);
            document.removeEventListener('touchend', onPointerUp);

            if (isDragging) {
                btn.classList.remove('dragging');

                var rect   = btn.getBoundingClientRect();
                var cx     = rect.left + rect.width / 2;
                var cy     = rect.top  + rect.height / 2;
                var vw     = window.innerWidth;
                var vh     = window.innerHeight;
                var hSide  = cx >= vw / 2 ? 'right' : 'left';
                var vSide  = cy >= vh / 2 ? 'bottom' : 'top';

                position = vSide + '-' + hSide;
                savePosition();
                applySnap(true);
            }

            isDragging = false;
        }

        loadPosition();

        btn.addEventListener('mousedown', onPointerDown);
        btn.addEventListener('touchstart', onPointerDown, { passive: false });

        window.addEventListener('resize', function() {
            applySnap(true);
        });

        btn._didDrag = function() { var d = didDrag; didDrag = false; return d; };
        btn._positionChatWindow = positionChatWindow;
    })();

    /* ── Toggle Chat ── */
    btn.addEventListener('click', function() {
        if (btn._didDrag && btn._didDrag()) return;
        isOpen = !isOpen;
        win.classList.toggle('open', isOpen);
        btn.classList.toggle('chat-open', isOpen);
        if (isOpen) {
            if (btn._positionChatWindow) btn._positionChatWindow();
            if (!welcomeSent) {
                showWelcome();
                welcomeSent = true;
            }
            scrollBottom();
        }
    });
    closeBtn.addEventListener('click', function() {
        isOpen = false;
        win.classList.remove('open');
        btn.classList.remove('chat-open');
    });

    /* ── Helpers ── */
    function scrollBottom() {
        setTimeout(function() { msgArea.scrollTop = msgArea.scrollHeight; }, 60);
    }

    function addBotHtml(html) {
        var d = document.createElement('div');
        d.className = 'belzzo-bot-msg';
        d.innerHTML = html;
        msgArea.appendChild(d);
        scrollBottom();
    }

    function addUserText(text) {
        var d = document.createElement('div');
        d.className = 'belzzo-user-msg';
        d.textContent = text;
        msgArea.appendChild(d);
        scrollBottom();
    }

    function showTyping() {
        var t = document.createElement('div');
        t.className = 'belzzo-typing';
        t.id = 'belzzo-typing-indicator';
        t.innerHTML = '<span></span><span></span><span></span>';
        msgArea.appendChild(t);
        scrollBottom();
    }

    function hideTyping() {
        var t = document.getElementById('belzzo-typing-indicator');
        if (t) t.remove();
    }

    function botMessage(html, delay) {
        delay = delay || 600;
        showTyping();
        setTimeout(function() { hideTyping(); addBotHtml(html); }, delay);
    }

    /* ── Welcome ── */
    function showWelcome() {
        var welcomeHtml = '<div style="font-weight:600;margin-bottom:2px;">Hello 👋</div>' +
            '<div>Welcome to <strong style="color:#ff5c9f;">Belzzo</strong>.</div>' +
            '<div style="margin-top:6px;color:#666;">Please choose an option below:</div>';
        botMessage(welcomeHtml, 500);

        setTimeout(function() {
            showQuickReplies();
        }, 1200);
    }

    /* ── Quick Replies ── */
    function showQuickReplies() {
        var wrap = document.createElement('div');
        wrap.className = 'belzzo-quick-replies';

        var options = [
            { label: 'Return / Replacement', icon: '🔄' },
            { label: 'Shipping Information', icon: '🚚' },
            { label: 'Payment Methods',    icon: '💳' },
            { label: 'Contact Support',    icon: '📞' },
            { label: 'Store Policies',     icon: '📋' }
        ];

        options.forEach(function(opt) {
            var b = document.createElement('button');
            b.className = 'belzzo-quick-reply-btn';
            b.textContent = opt.icon + ' ' + opt.label;
            b.addEventListener('click', function() { handleOption(opt.label); });
            wrap.appendChild(b);
        });

        msgArea.appendChild(wrap);
        scrollBottom();
    }

    /* ── Back to Menu Button ── */
    function showBackToMenu() {
        var wrap = document.createElement('div');
        wrap.className = 'belzzo-quick-replies';
        wrap.style.paddingTop = '4px';

        var b = document.createElement('button');
        b.className = 'belzzo-quick-reply-btn';
        b.textContent = '← Back to Menu';
        b.addEventListener('click', function() {
            wrap.remove();
            showQuickReplies();
        });
        wrap.appendChild(b);

        msgArea.appendChild(wrap);
        scrollBottom();
    }

    /* ── Handle Option Selection ── */
    function handleOption(label) {
        addUserText(label);

        switch(label) {
            case 'Track My Order':      showTrackOrder(); break;
            case 'Return / Replacement': showReturn(); break;
            case 'Shipping Information': showShipping(); break;
            case 'Payment Methods':     showPayment(); break;
            case 'Size Guide':          showSizeGuide(); break;
            case 'Contact Support':     showContact(); break;
            case 'Store Policies':      showPolicies(); break;
            case 'Current Offers':      showOffers(); break;
        }
    }

    /* ── 1. Track My Order ── */
    function showTrackOrder() {
        botMessage('Please enter your <strong>Order ID</strong> below:', 500);

        setTimeout(function() {
            var wrap = document.createElement('div');
            wrap.className = 'belzzo-order-input-wrap';
            wrap.innerHTML = '<input type="text" id="belzzo-order-id-input" placeholder="e.g. BLZ-12345" autocomplete="off">' +
                '<button id="belzzo-order-submit">Track</button>';
            msgArea.appendChild(wrap);
            scrollBottom();

            var input = document.getElementById('belzzo-order-id-input');
            var submit = document.getElementById('belzzo-order-submit');

            submit.addEventListener('click', function() { submitOrderId(); });
            input.addEventListener('keydown', function(e) { if (e.key === 'Enter') submitOrderId(); });
            input.focus();
        }, 1200);
    }

    function submitOrderId() {
        var input = document.getElementById('belzzo-order-id-input');
        var orderId = input ? input.value.trim() : '';
        if (!orderId) return;

        addUserText(orderId);
        var wrap = input ? input.closest('.belzzo-order-input-wrap') : null;
        if (wrap) wrap.remove();

        showTyping();

        $.ajax({
            url: BASE + 'chatbot/order-status',
            method: 'POST',
            data: { _token: CSRF, order_id: orderId },
            success: function(res) {
                hideTyping();
                if (res.success) {
                    if (res.data) {
                        var d = res.data;
                        var html = '<div style="font-weight:600;margin-bottom:8px;">📦 Order Status</div>' +
                            '<div style="background:#f8f9fb;border-radius:10px;padding:10px 12px;border:1px solid #eee;">' +
                            '<div style="margin-bottom:6px;"><strong style="color:#333;">Order #</strong> ' + escapeHtml(d.order_no) + '</div>' +
                            '<div style="margin-bottom:4px;"><strong>Status:</strong> <span style="color:' + d.status_color + ';font-weight:600;">' + escapeHtml(d.status) + '</span></div>' +
                            (d.activity ? '<div style="margin-bottom:4px;"><strong>Activity:</strong> <span style="color:' + d.activity_color + ';font-weight:600;">' + escapeHtml(d.activity) + '</span></div>' : '') +
                            '<div style="margin-bottom:4px;"><strong>Payment:</strong> ' + escapeHtml(d.payment) + '</div>' +
                            '<div><strong>Amount:</strong> <span style="color:#ff5c9f;font-weight:700;">₹' + d.amount + '</span></div>' +
                            '</div>';
                        addBotHtml(html);
                    } else {
                        addBotHtml('<div style="font-weight:600;margin-bottom:4px;">📦 Order Status</div><div style="white-space:pre-line;">' + escapeHtml(res.message) + '</div>');
                    }
                } else {
                    addBotHtml('<div style="color:#dc3545;">❌ ' + escapeHtml(res.message) + '</div>');
                }
                setTimeout(function() { showBackToMenu(); }, 400);
            },
            error: function() {
                hideTyping();
                addBotHtml('<div style="color:#dc3545;">❌ Something went wrong. Please try again.</div>');
                setTimeout(function() { showBackToMenu(); }, 400);
            }
        });
    }

    /* ── 2. Return / Replacement ── */
    function showReturn() {
        botMessage(
            '<div style="font-weight:600;margin-bottom:4px;">🔄 Return / Replacement</div>' +
            '<div>Returns and replacements are available within <strong>7 days</strong> of delivery.</div>' +
            '<div style="margin-top:6px;color:#666;">To initiate a return, go to <strong>Dashboard → My Orders</strong> and select the order you wish to return.</div>',
            500
        );
        setTimeout(function() { showBackToMenu(); }, 900);
    }

    /* ── 3. Shipping Information ── */
    function showShipping() {
        botMessage(
            '<div style="font-weight:600;margin-bottom:4px;">🚚 Shipping Information</div>' +
            '<div style="margin-bottom:6px;"><strong>Standard Delivery:</strong><br>3-7 Business Days</div>' +
            '<div><strong>Express Delivery:</strong><br>1-3 Business Days</div>' +
            '<div style="margin-top:6px;color:#666;">*Delivery times may vary based on your location.</div>',
            500
        );
        setTimeout(function() { showBackToMenu(); }, 900);
    }

    /* ── 4. Payment Methods ── */
    function showPayment() {
        botMessage(
            '<div style="font-weight:600;margin-bottom:4px;">💳 Payment Methods</div>' +
            '<div style="line-height:1.8;">' +
            '• Razorpay<br>' +
            '• UPI<br>' +
            '• Credit Card<br>' +
            '• Debit Card<br>' +
            '• Net Banking<br>' +
            '• COD (Cash on Delivery)' +
            '</div>',
            500
        );
        setTimeout(function() { showBackToMenu(); }, 900);
    }

    /* ── 5. Size Guide ── */
    function showSizeGuide() {
        botMessage(
            '<div style="font-weight:600;margin-bottom:6px;">📏 Size Guide</div>' +
            '<div style="margin-bottom:8px;">Find your perfect fit with our detailed size chart.</div>' +
            '<a href="' + BASE + 'shop" class="belzzo-redirect-btn" target="_blank"><i class="fas fa-external-link-alt" style="margin-right:6px;"></i>View Size Guide</a>',
            500
        );
        setTimeout(function() { showBackToMenu(); }, 900);
    }

    /* ── 6. Contact Support ── */
    function showContact() {
        botMessage(
            '<div style="font-weight:600;margin-bottom:6px;">📞 Contact Support</div>' +
            '<div style="display:flex;flex-direction:column;gap:2px;">' +
            '<a href="tel:18008890876" class="belzzo-contact-link"><i class="fas fa-phone-alt"></i> 1800 889 0876</a>' +
            '<a href="mailto:support@belzzo.com" class="belzzo-contact-link"><i class="fas fa-envelope"></i> support@belzzo.com</a>' +
            '</div>' +
            '<a href="https://wa.me/917016621097?text=Hi%20Belzzo%20Team" target="_blank" class="belzzo-whatsapp-btn"><i class="fab fa-whatsapp"></i>Chat on WhatsApp</a>',
            500
        );
        setTimeout(function() { showBackToMenu(); }, 900);
    }

    /* ── 7. Store Policies ── */
    function showPolicies() {
        botMessage(
            '<div style="font-weight:600;margin-bottom:6px;">📋 Store Policies</div>' +
            '<a href="' + BASE + 'privacy-policy" class="belzzo-policy-link" target="_blank"><i class="fas fa-shield-alt" style="margin-right:6px;"></i>Privacy Policy</a>' +
            '<a href="' + BASE + 'cancellation-policy" class="belzzo-policy-link" target="_blank"><i class="fas fa-undo" style="margin-right:6px;"></i>Refund Policy</a>' +
            '<a href="' + BASE + 'term-and-conditions" class="belzzo-policy-link" target="_blank"><i class="fas fa-file-contract" style="margin-right:6px;"></i>Terms & Conditions</a>',
            500
        );
        setTimeout(function() { showBackToMenu(); }, 900);
    }

    /* ── 8. Current Offers ── */
    function showOffers() {
        showTyping();

        $.ajax({
            url: BASE + 'chatbot/offers',
            method: 'GET',
            success: function(res) {
                hideTyping();
                if (res.success && res.offers && res.offers.length > 0) {
                    var html = '<div style="font-weight:600;margin-bottom:6px;">🎉 Current Offers</div>';
                    res.offers.forEach(function(o) {
                        var discText = o.discount_type === 1
                            ? o.discount + '% OFF'
                            : '₹' + o.discount + ' OFF';
                        html += '<div class="belzzo-offer-card">' +
                            '<div class="offer-code">🏷️ ' + escapeHtml(o.coupon_code) + ' — ' + discText + '</div>' +
                            (o.coupon_desc ? '<div class="offer-desc">' + escapeHtml(o.coupon_desc) + '</div>' : '') +
                            (o.min_purchase_amount ? '<div class="offer-min">Min. order: ₹' + o.min_purchase_amount + '</div>' : '') +
                            '</div>';
                    });
                    addBotHtml(html);
                } else {
                    addBotHtml('<div style="font-weight:600;margin-bottom:4px;">🎉 Current Offers</div><div>No active offers at the moment. Check back soon!</div>');
                }
                setTimeout(function() { showBackToMenu(); }, 400);
            },
            error: function() {
                hideTyping();
                addBotHtml('<div style="color:#dc3545;">❌ Unable to fetch offers. Please try again.</div>');
                setTimeout(function() { showBackToMenu(); }, 400);
            }
        });
    }

    /* ── Escape HTML ── */
    function escapeHtml(text) {
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(text));
        return d.innerHTML;
    }

})();
</script>
