@once
<style>
    .belzzo-di {
        --di-radius: 14px;
        --di-shadow: 0 4px 24px rgba(15, 23, 42, 0.07);
        --di-shadow-sm: 0 2px 12px rgba(15, 23, 42, 0.05);
        margin-bottom: 1rem;
    }
    .belzzo-di__hero {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.15rem 1.25rem;
        border-radius: var(--di-radius);
        background: #fff;
        box-shadow: var(--di-shadow);
        border: 1px solid rgba(15, 23, 42, 0.06);
        position: relative;
        overflow: hidden;
    }
    .belzzo-di__hero::before {
        content: '';
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        border-radius: var(--di-radius) 0 0 var(--di-radius);
    }
    .belzzo-di__hero--success::before { background: linear-gradient(180deg, #22c55e, #16a34a); }
    .belzzo-di__hero--info::before    { background: linear-gradient(180deg, #3b82f6, #2563eb); }
    .belzzo-di__hero--warning::before { background: linear-gradient(180deg, #f59e0b, #d97706); }
    .belzzo-di__hero--danger::before  { background: linear-gradient(180deg, #ef4444, #dc2626); }
    .belzzo-di__hero--muted::before   { background: linear-gradient(180deg, #94a3b8, #64748b); }

    .belzzo-di__hero--success { background: linear-gradient(135deg, #f0fdf4 0%, #fff 55%); }
    .belzzo-di__hero--info    { background: linear-gradient(135deg, #eff6ff 0%, #fff 55%); }
    .belzzo-di__hero--warning { background: linear-gradient(135deg, #fffbeb 0%, #fff 55%); }
    .belzzo-di__hero--danger  { background: linear-gradient(135deg, #fef2f2 0%, #fff 55%); }
    .belzzo-di__hero--muted   { background: linear-gradient(135deg, #f8fafc 0%, #fff 55%); }

    .belzzo-di__icon {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        box-shadow: var(--di-shadow-sm);
    }
    .belzzo-di__hero--success .belzzo-di__icon { background: #dcfce7; color: #15803d; }
    .belzzo-di__hero--info .belzzo-di__icon    { background: #dbeafe; color: #1d4ed8; }
    .belzzo-di__hero--warning .belzzo-di__icon { background: #fef3c7; color: #b45309; }
    .belzzo-di__hero--danger .belzzo-di__icon  { background: #fee2e2; color: #b91c1c; }
    .belzzo-di__hero--muted .belzzo-di__icon   { background: #f1f5f9; color: #475569; }

    .belzzo-di__body { flex: 1; min-width: 0; padding-top: 2px; }
    .belzzo-di__eyebrow {
        display: inline-block;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 0.35rem;
    }
    .belzzo-di__title {
        margin: 0 0 0.35rem;
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }
    .belzzo-di__message {
        margin: 0;
        font-size: 0.9rem;
        font-weight: 500;
        color: #334155;
        line-height: 1.55;
    }
    .belzzo-di__sub {
        margin: 0.5rem 0 0;
        font-size: 0.8rem;
        color: #64748b;
        line-height: 1.45;
    }
    .belzzo-di__edd {
        flex-shrink: 0;
        text-align: center;
        padding: 0.65rem 0.85rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: var(--di-shadow-sm);
        min-width: 88px;
    }
    .belzzo-di__edd-label {
        display: block;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 0.15rem;
    }
    .belzzo-di__edd-date {
        display: block;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .belzzo-di__alerts {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        margin-top: 0.75rem;
    }
    .belzzo-di__alert {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        background: #fff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        box-shadow: var(--di-shadow-sm);
    }
    .belzzo-di__alert-icon {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }
    .belzzo-di__alert--info .belzzo-di__alert-icon    { background: #dbeafe; color: #1d4ed8; }
    .belzzo-di__alert--success .belzzo-di__alert-icon { background: #dcfce7; color: #15803d; }
    .belzzo-di__alert--warning .belzzo-di__alert-icon { background: #fef3c7; color: #b45309; }
    .belzzo-di__alert--danger .belzzo-di__alert-icon  { background: #fee2e2; color: #b91c1c; }

    .belzzo-di__alert-title {
        margin: 0 0 0.15rem;
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f172a;
    }
    .belzzo-di__alert-text {
        margin: 0;
        font-size: 0.8rem;
        color: #475569;
        line-height: 1.45;
    }
    .belzzo-di__meta {
        margin-top: 0.75rem;
        padding: 1rem;
        border-radius: var(--di-radius);
        background: #fff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        box-shadow: var(--di-shadow-sm);
    }
    .belzzo-di__meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 0.85rem 1rem;
    }
    .belzzo-di__meta-item-label {
        display: block;
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #94a3b8;
        margin-bottom: 0.2rem;
    }
    .belzzo-di__meta-item-value {
        display: block;
        font-size: 0.84rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.35;
        word-break: break-word;
    }
    .belzzo-di__badge {
        display: inline-block;
        margin-left: 0.35rem;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        font-size: 0.65rem;
        font-weight: 700;
        background: #fef3c7;
        color: #92400e;
        vertical-align: middle;
    }
    .belzzo-di--center .belzzo-di__hero { text-align: left; }
    @media (max-width: 576px) {
        .belzzo-di__hero { flex-wrap: wrap; }
        .belzzo-di__edd {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            text-align: left;
        }
        .belzzo-di__edd-label, .belzzo-di__edd-date { display: inline; }
    }
</style>
@endonce
