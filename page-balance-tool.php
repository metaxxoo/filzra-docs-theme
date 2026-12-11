<?php
/**
 * Template Name: Online Bank Statement Balance Checker
 * Description: Free client-side bank statement opening/closing balance and row-by-row running balance reconciliation checker.
 */

get_header();
?>

<style>
.bal-wrap { max-width: 1100px; margin: 36px auto; padding: 0 20px; }
.bal-hero { background: linear-gradient(135deg, #0f172a 0%, #0369a1 100%); color: #fff; padding: 34px 30px; border-radius: 14px; margin-bottom: 26px; }
.bal-hero h1 { margin: 0 0 8px 0; font-size: 26px; color: #fff; }
.bal-hero p { margin: 0; color: #e0f2fe; font-size: 15px; line-height: 1.6; }
.bal-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(15,23,42,0.04); margin-bottom: 24px; }
.bal-top-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 18px; }
@media (max-width: 760px) { .bal-top-grid { grid-template-columns: 1fr; } }
.bal-field label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 5px; }
.bal-field input, .bal-field select { width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; color: #0f172a; box-sizing: border-box; }
.bal-status { padding: 14px 18px; border-radius: 9px; font-size: 15px; font-weight: 700; margin-bottom: 18px; }
.bal-status.ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.bal-status.err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.bal-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
@media (max-width: 820px) { .bal-kpis { grid-template-columns: repeat(2, 1fr); } }
.bal-kpi { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 9px; padding: 12px 14px; }
.bal-kpi-label { font-size: 12px; color: #64748b; margin-bottom: 4px; }
.bal-kpi-val { font-size: 18px; font-weight: 800; color: #0f172a; font-family: ui-monospace, monospace; }
.bal-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 14px; }
.bal-table th { text-align: left; padding: 9px 8px; background: #f8fafc; color: #475569; border-bottom: 1px solid #cbd5e1; }
.bal-table td { padding: 7px 6px; border-bottom: 1px solid #e2e8f0; }
.bal-table input { width: 100%; padding: 6px 8px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 13px; box-sizing: border-box; }
.bal-actions { display: flex; flex-wrap: wrap; gap: 10px; }
.bal-btn { background: #0284c7; color: #fff; border: none; padding: 10px 18px; border-radius: 7px; font-size: 14px; font-weight: 600; cursor: pointer; }
.bal-btn:hover { background: #0369a1; }
.bal-btn-sec { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; padding: 9px 15px; border-radius: 7px; font-size: 13px; font-weight: 600; cursor: pointer; }
.bal-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; color: #334155; line-height: 1.75; }
.bal-links { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
.bal-links a { display: inline-block; padding: 8px 14px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; color: #0369a1; text-decoration: none; font-size: 13px; font-weight: 600; }
</style>

<div class="bal-wrap">
  <div class="bal-hero">
    <h1>📊 免费在线银行对账单余额平衡核对器</h1>
    <p>纯本地浏览器实时核对期初余额（Opening Balance）、收入/支出流水与期末余额（Closing Balance），自动计算逐行结余（Running Balance）与账目差额，不上传任何财务数据。</p>
  </div>

  <div class="bal-card">
    <div class="bal-top-grid">
      <div class="bal-field">
        <label for="bal-cur">币种 (Currency)</label>
        <select id="bal-cur">
          <option value="$">USD ($)</option>
          <option value="€">EUR (€)</option>
          <option value="£">GBP (£)</option>
          <option value="¥">CNY/JPY (¥)</option>
        </select>
      </div>
      <div class="bal-field">
        <label for="bal-open">期初余额 (Opening Balance)</label>
        <input type="number" id="bal-open" value="5000.00" step="0.01">
      </div>
      <div class="bal-field">
        <label for="bal-expected">账单标称期末余额 (Expected Closing)</label>
        <input type="number" id="bal-expected" value="6250.00" step="0.01">
      </div>
    </div>

    <div id="bal-status" class="bal-status ok">✅ 账目平衡</div>

    <div class="bal-kpis">
      <div class="bal-kpi"><div class="bal-kpi-label">总存入 (Credits +)</div><div class="bal-kpi-val" id="kpi-credits">$0.00</div></div>
      <div class="bal-kpi"><div class="bal-kpi-label">总支出 (Debits -)</div><div class="bal-kpi-val" id="kpi-debits">$0.00</div></div>
      <div class="bal-kpi"><div class="bal-kpi-label">计算期末余额 (Calculated)</div><div class="bal-kpi-val" id="kpi-calc">$0.00</div></div>
      <div class="bal-kpi"><div class="bal-kpi-label">差额 (Discrepancy)</div><div class="bal-kpi-val" id="kpi-diff">$0.00</div></div>
    </div>

    <table class="bal-table" id="bal-table">
      <thead>
        <tr>
          <th style="width:15%;">日期</th>
          <th style="width:33%;">交易摘要 (Description)</th>
          <th style="width:16%;">存入 (Credit +)</th>
          <th style="width:16%;">支出 (Debit -)</th>
          <th style="width:14%;">逐行结余</th>
          <th style="width:6%;"></th>
        </tr>
      </thead>
      <tbody id="bal-tbody"></tbody>
    </table>

    <div class="bal-actions">
      <button type="button" class="bal-btn" id="bal-add">+ 添加交易流水</button>
      <button type="button" class="bal-btn-sec" id="bal-sample">重置示例账单</button>
    </div>
  </div>

  <div class="bal-info">
    <h3>关于对账单平衡核对公式</h3>
    <p>标准银行对账单核对公式为：<code>期末余额 = 期初余额 + ∑存入金额 - ∑支出金额</code>。在制作或测试银行账单版式时，确保每一行交易的逐行结余（Running Balance）与顶部汇总数字精确一致，可有效避免人工核算误差。</p>
    <div class="bal-links">
      <a href="/resource-category/bank-statement/">浏览银行账单模板库</a>
      <a href="/resource-category/income-document/">收入及存款证明模板</a>
      <a href="/iban-tool/">IBAN 与 SWIFT/BIC 校验器</a>
      <a href="/tools/">返回免费工具箱</a>
    </div>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Filzra Free Online Bank Statement Balance Checker",
  "url": "<?php echo esc_url(home_url('/balance-tool/')); ?>",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Free client-side bank statement opening/closing balance and row-by-row running balance reconciliation checker."
}
</script>

<script>
(function() {
  const tbody = document.getElementById('bal-tbody');
  const curEl = document.getElementById('bal-cur');
  const openEl = document.getElementById('bal-open');
  const expEl = document.getElementById('bal-expected');

  function addRow(date = '2026-11-15', desc = 'Wire Transfer', credit = 0, debit = 0) {
    const tr = document.createElement('tr');
    tr.innerHTML =
      '<td><input type="text" class="r-date" value="' + date + '"></td>' +
      '<td><input type="text" class="r-desc" value="' + desc + '"></td>' +
      '<td><input type="number" class="r-cred" value="' + credit + '" step="0.01" min="0"></td>' +
      '<td><input type="number" class="r-deb" value="' + debit + '" step="0.01" min="0"></td>' +
      '<td class="r-run" style="font-family:ui-monospace,monospace;font-weight:600;">-</td>' +
      '<td><button type="button" class="r-del" style="border:none;background:none;color:#ef4444;cursor:pointer;font-weight:700;">×</button></td>';
    tbody.appendChild(tr);
    tr.querySelectorAll('input').forEach(inp => inp.addEventListener('input', recalc));
    tr.querySelector('.r-del').addEventListener('click', () => { tr.remove(); recalc(); });
  }

  function recalc() {
    const cur = curEl.value;
    const open = parseFloat(openEl.value) || 0;
    const expected = parseFloat(expEl.value) || 0;
    let running = open;
    let totalCred = 0;
    let totalDeb = 0;

    tbody.querySelectorAll('tr').forEach(tr => {
      const c = parseFloat(tr.querySelector('.r-cred').value) || 0;
      const d = parseFloat(tr.querySelector('.r-deb').value) || 0;
      totalCred += c;
      totalDeb += d;
      running = running + c - d;
      tr.querySelector('.r-run').textContent = cur + running.toFixed(2);
    });

    const diff = expected - running;
    document.getElementById('kpi-credits').textContent = cur + totalCred.toFixed(2);
    document.getElementById('kpi-debits').textContent = cur + totalDeb.toFixed(2);
    document.getElementById('kpi-calc').textContent = cur + running.toFixed(2);
    document.getElementById('kpi-diff').textContent = cur + diff.toFixed(2);

    const statusEl = document.getElementById('bal-status');
    if (Math.abs(diff) < 0.005) {
      statusEl.className = 'bal-status ok';
      statusEl.textContent = '✅ 账目平衡：计算期末余额 (' + cur + running.toFixed(2) + ') 与标称期末余额完全一致。';
    } else {
      statusEl.className = 'bal-status err';
      statusEl.textContent = '❌ 存在差额：标称期末余额与计算值相差 ' + cur + diff.toFixed(2) + '，请检查流水或期初余额。';
    }
  }

  function loadSample() {
    tbody.innerHTML = '';
    openEl.value = '5000.00';
    expEl.value = '6250.00';
    addRow('2026-11-02', 'Client Payment - Stripe Payout', 2100.00, 0);
    addRow('2026-11-08', 'Cloud Hosting AWS', 0, 350.00);
    addRow('2026-11-14', 'Office Lease', 0, 500.00);
    recalc();
  }

  document.getElementById('bal-add').addEventListener('click', () => { addRow(); recalc(); });
  document.getElementById('bal-sample').addEventListener('click', loadSample);
  [curEl, openEl, expEl].forEach(el => el.addEventListener('input', recalc));

  loadSample();
})();
</script>

<?php
get_footer();
