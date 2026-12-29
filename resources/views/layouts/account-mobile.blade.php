<style>
/* Screen-only: retain full tabular relationships and unchanged printed reports. */
@media screen and (max-width: 900px) {
  .content .card, .content .card-pad, .content form, .content .field { min-width: 0; max-width: 100%; }
  .content .table-wrap, .content .account-table-scroll { max-width: 100%; overflow-x: auto; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch; }
  .content .table-wrap:focus-visible, .content .account-table-scroll:focus-visible { outline: 2px solid var(--c-primary); outline-offset: -2px; }
  .content table { font-size: 14px; }
  .content th, .content td { padding: 10px 12px; }
  .content td[style*="text-align:right"], .content td[style*="text-align: right"] { white-space: nowrap; font-variant-numeric: tabular-nums; }
  .content .page-actions { display: flex; flex-wrap: wrap; gap: 8px; }
  .content form[style*="display:flex"], .content form[style*="display: flex"] { flex-wrap: wrap; }
  .content canvas { max-width: 100%; }
}
@media screen and (max-width: 640px) {
  .app { height: 100dvh; }
  .content { padding: 12px 12px calc(var(--nav-h) + 24px + env(safe-area-inset-bottom)); }
  .content [style*="grid-template-columns"] { grid-template-columns: minmax(0, 1fr) !important; }
  .content .kpi-grid { grid-template-columns: minmax(0, 1fr); }
  .content form > .field { flex: 1 1 100%; width: 100%; min-width: 0 !important; }
  .content input:not([type="checkbox"]):not([type="radio"]), .content select, .content textarea { max-width: 100%; min-height: 44px; font-size: 16px; }
  .content .btn, .content button, .content .dt-paging-button { min-height: 44px; min-width: 44px; }
  .content .page-actions { width: 100%; }
  .content .page-actions .btn { flex: 1 1 auto; justify-content: center; }
  .content .page-sub, .content .page-title { overflow-wrap: anywhere; }
  .content .dt-layout-row { flex-wrap: wrap; gap: 12px; }
  .content .select2-container { max-width: 100%; }
}
@media print {
  .account-table-scroll { overflow: visible; }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.content table').forEach(function (table) {
    let wrapper = table.closest('.table-wrap, .account-table-scroll');
    if (!wrapper) {
      wrapper = document.createElement('div');
      wrapper.className = 'account-table-scroll';
      table.parentNode.insertBefore(wrapper, table);
      wrapper.appendChild(table);
    }
    wrapper.tabIndex = 0;
    wrapper.setAttribute('role', 'region');
    wrapper.setAttribute('aria-label', 'Scrollable report table');
  });
});
</script>
