<style>
    .belzzo-dash-shell {
        background:
            radial-gradient(circle at top left, rgba(255, 183, 205, 0.18), transparent 34%),
            radial-gradient(circle at right 16%, rgba(255, 243, 248, 0.96), transparent 24%),
            linear-gradient(180deg, #fffdfa 0%, #fffefb 100%);
        padding: 34px 0 88px;
    }

    .belzzo-dash-container {
        max-width: 1580px;
        margin: 0 auto;
    }

    .belzzo-dash-grid {
        display: grid;
        grid-template-columns: 290px minmax(0, 1fr);
        gap: 30px;
        align-items: start;
    }

    .belzzo-dash-panel,
    .belzzo-dash-card,
    .belzzo-dash-table,
    .belzzo-dash-form {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(227, 233, 243, 0.95);
        border-radius: 34px;
        box-shadow: 0 18px 42px rgba(21, 32, 58, 0.06);
    }

    .belzzo-dash-hero {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 28px;
    }

    .belzzo-dash-kicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 9px 16px;
        border-radius: 999px;
        background: #e8f6f1;
        color: #496382;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .belzzo-dash-kicker::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #39c89b;
    }

    .belzzo-dash-title {
        margin: 18px 0 8px;
        color: #17213a;
        font-size: clamp(42px, 6vw, 84px);
        font-weight: 800;
        letter-spacing: -0.07em;
        line-height: 0.95;
    }

    .belzzo-dash-title em {
        color: #e25396;
        font-style: italic;
    }

    .belzzo-dash-subtitle {
        margin: 0;
        color: #8ea0bf;
        font-size: 17px;
    }

    .belzzo-dash-metric {
        min-width: 300px;
        padding: 30px 32px;
    }

    .belzzo-dash-eyebrow,
    .belzzo-dash-link,
    .belzzo-dash-table th,
    .belzzo-dash-sidebar .nav-title {
        color: #a6b2cb;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.2em;
        text-transform: uppercase;
    }

    .belzzo-dash-big {
        margin-top: 10px;
        color: #17213a;
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .belzzo-dash-progress {
        width: 100%;
        height: 10px;
        border-radius: 999px;
        background: #edf1f7;
        overflow: hidden;
        margin-top: 18px;
    }

    .belzzo-dash-progress > span {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, #e25396, #dc67a4);
    }

    .belzzo-dash-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .belzzo-dash-section-title {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 0;
        color: #17305b;
        font-size: clamp(30px, 2.6vw, 44px);
        font-weight: 800;
        letter-spacing: -0.05em;
    }

    .belzzo-dash-section-title::after {
        content: "";
        width: 36px;
        height: 1px;
        background: #dbe3f1;
    }

    .belzzo-dash-link {
        color: #eb5b99;
    }

    .belzzo-dash-card,
    .belzzo-dash-table,
    .belzzo-dash-form {
        padding: 24px 28px;
    }

    .belzzo-dash-sidebar {
        position: sticky;
        top: 118px;
        padding: 28px 24px;
    }

    .belzzo-dash-sidebar .profile-head {
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 1px solid #edf1f6;
        text-align: left;
    }

    .belzzo-dash-sidebar .user-thumb {
        width: 74px;
        height: 74px;
        margin-bottom: 14px;
    }

    .belzzo-dash-sidebar .user-thumb img {
        width: 74px;
        height: 74px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 14px 26px rgba(23, 48, 91, 0.08);
    }

    .belzzo-dash-sidebar .title {
        color: #17213a;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .belzzo-dash-sidebar .text {
        color: #8ea0bf !important;
        font-size: 15px;
    }

    .belzzo-dash-sidebar .nav-title {
        background: transparent !important;
        padding: 0;
        margin-bottom: 12px;
    }

    .belzzo-dash-sidebar .account-nav ul {
        list-style: none;
        margin: 0 0 22px;
        padding: 0;
        display: grid;
        gap: 8px;
    }

    .belzzo-dash-sidebar .account-nav a {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 52px;
        padding: 12px 16px;
        border-radius: 18px;
        color: #43546f;
        font-size: 15px;
        font-weight: 700;
        transition: 0.2s ease;
    }

    .belzzo-dash-sidebar .account-nav a:hover {
        background: #18233d;
        color: #fff;
    }

    .belzzo-dash-table .table {
        margin-bottom: 0;
    }

    .belzzo-dash-table th {
        border-top: 0;
        border-bottom: 1px solid #edf1f7;
        padding: 0 0 16px;
    }

    .belzzo-dash-table td {
        border-color: #f2f4f8;
        padding: 18px 8px 18px 0;
        color: #43546f;
        font-size: 16px;
        font-weight: 600;
        vertical-align: middle;
    }

    .belzzo-dash-table td strong,
    .belzzo-dash-table td a {
        color: #17213a;
        font-weight: 800;
    }

    .belzzo-dash-pill {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .belzzo-dash-pill.live {
        background: rgba(30, 185, 128, 0.12);
        color: #1eb980;
    }

    .belzzo-dash-pill.cancelled {
        background: rgba(233, 91, 129, 0.12);
        color: #d95b81;
    }

    .belzzo-dash-pill.neutral {
        background: rgba(143, 160, 191, 0.14);
        color: #8ea0bf;
    }

    .belzzo-dash-btn,
    .belzzo-dash-form .btn,
    .belzzo-dash-card .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 52px;
        padding: 14px 28px;
        border-radius: 999px;
        border: 0;
        background: #18233d;
        color: #fff !important;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        box-shadow: none;
    }

    .belzzo-dash-btn.soft {
        background: #ffedf5;
        color: #eb5b99 !important;
    }

    .belzzo-dash-form .label-title {
        display: block;
        margin-bottom: 9px;
        color: #51627f;
        font-size: 13px;
        font-weight: 700;
    }

    .belzzo-dash-form .form-control,
    .belzzo-dash-form .form-select {
        min-height: 56px;
        border-radius: 18px;
        border: 1px solid #e8edf5;
        background: #fbfcfe;
        color: #17213a;
        box-shadow: none;
        padding: 14px 18px;
    }

    .belzzo-dash-form textarea.form-control {
        min-height: 140px;
    }

    .belzzo-dash-address-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .belzzo-dash-address {
        position: relative;
        min-height: 280px;
        padding: 28px 34px;
        border-radius: 34px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: rgba(255, 255, 255, 0.9);
        border: 2px dashed #e4eaf4;
    }

    .belzzo-dash-address.primary {
        background: #18233d;
        border-color: #18233d;
        color: #fff;
        overflow: hidden;
    }

    .belzzo-dash-address.primary::before {
        content: "";
        position: absolute;
        left: -26px;
        bottom: -38px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
    }

    .belzzo-dash-address .type {
        color: #92a1bc;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.22em;
        text-transform: uppercase;
    }

    .belzzo-dash-address.primary .type {
        color: rgba(255, 255, 255, 0.56);
    }

    .belzzo-dash-address .badge-note {
        position: absolute;
        top: 24px;
        right: 24px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(235, 91, 153, 0.16);
        color: #ff6faa;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .belzzo-dash-address ul {
        list-style: none;
        margin: 18px 0 24px;
        padding: 0;
    }

    .belzzo-dash-address li {
        font-size: 18px;
        font-weight: 600;
        line-height: 1.6;
        color: inherit;
    }

    .belzzo-dash-address-actions {
        display: flex;
        gap: 26px;
    }

    .belzzo-dash-address-actions a {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }

    .belzzo-dash-address.primary .belzzo-dash-address-actions a:first-child {
        color: #ff6faa;
        box-shadow: inset 0 -2px 0 #ff6faa;
    }

    .belzzo-dash-address.primary .belzzo-dash-address-actions a:last-child {
        color: rgba(255, 255, 255, 0.46);
    }

    .belzzo-dash-address:not(.primary) .belzzo-dash-address-actions a:first-child {
        color: #17305b;
        box-shadow: inset 0 -2px 0 #17305b;
    }

    .belzzo-dash-address:not(.primary) .belzzo-dash-address-actions a:last-child {
        color: #c3cad6;
    }

    @media (max-width: 1199px) {
        .belzzo-dash-grid {
            grid-template-columns: 1fr;
        }

        .belzzo-dash-sidebar {
            position: static;
        }

        .belzzo-dash-hero {
            flex-direction: column;
            align-items: stretch;
        }
    }

    @media (max-width: 991px) {
        .belzzo-dash-address-grid {
            grid-template-columns: 1fr;
        }
    }

    .belzzo-dash-product-card,
    .belzzo-dash-detail-card,
    .belzzo-dash-choice-card {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(227, 233, 243, 0.95);
        border-radius: 30px;
        box-shadow: 0 18px 42px rgba(21, 32, 58, 0.06);
    }

    .belzzo-dash-product-card {
        padding: 18px;
    }

    .belzzo-dash-product-card .order-cancel-box {
        display: flex;
        gap: 18px;
        align-items: center;
    }

    .belzzo-dash-product-card .cancel-media img {
        width: 100px;
        height: 100px;
        object-fit: contain;
        border-radius: 24px;
        background: #f7f9fd;
        padding: 10px;
    }

    .belzzo-dash-product-card .order-cancel-content .title,
    .belzzo-dash-detail-card h4,
    .belzzo-dash-detail-card h5,
    .belzzo-dash-detail-card h6 {
        color: #17213a;
    }

    .belzzo-dash-detail-card {
        padding: 28px;
    }

    .belzzo-dash-choice-card {
        padding: 24px 26px;
    }

    .belzzo-dash-radio-list .custom-control,
    .belzzo-dash-radio-list .form-check {
        margin-bottom: 12px;
        padding: 12px 14px;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        background: #fbfcfe;
    }

    .belzzo-dash-radio-list label {
        color: #51627f;
        font-weight: 600;
    }

    .belzzo-dash-upload-box {
        background: #f7f9fd;
        border: 1px dashed #d8e1ef;
        border-radius: 18px;
        padding: 12px;
    }

    .belzzo-dash-upload-box img {
        width: 100%;
        height: 115px;
        object-fit: contain;
    }

    .belzzo-dash-detail-card .nav-tabs {
        border: 0;
        gap: 10px;
        margin-bottom: 20px;
    }

    .belzzo-dash-detail-card .nav-tabs .nav-link {
        border: 1px solid #e8edf5;
        border-radius: 999px;
        color: #51627f;
        font-weight: 700;
        padding: 12px 18px;
    }

    .belzzo-dash-detail-card .nav-tabs .nav-link.active {
        /* background: #18233d; */
        color: #fff;
        /* border-color: #18233d; */
    }

    .belzzo-dash-summary-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .belzzo-dash-stat-card {
        padding: 18px 20px;
        border-radius: 22px;
        background: #fbfcfe;
        border: 1px solid #e8edf5;
    }

    .belzzo-dash-stat-card .label {
        display: block;
        color: #a6b2cb;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .belzzo-dash-stat-card .value {
        color: #17213a;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    @media (max-width: 767px) {
        .belzzo-dash-summary-row {
            grid-template-columns: 1fr;
        }

        .belzzo-dash-product-card .order-cancel-box {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
