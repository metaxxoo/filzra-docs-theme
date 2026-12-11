<?php
/**
 * Template Name: Online Commercial Invoice Generator
 * Description: Free client-side commercial invoice generator with live preview and clean PDF print export.
 */

get_header();
?>

<style>
.inv-wrap { max-width: 1140px; margin: 36px auto; padding: 0 20px; }
.inv-hero { background: linear-gradient(135deg, #1e293b 0%, #065f46 100%); color: #fff; padding: 34px 30px; border-radius: 14px; margin-bottom: 26px; }
.inv-hero h1 { margin: 0 0 8px 0; font-size: 26px; color: #fff; }
.inv-hero p { margin: 0; color: #cbd5e1; font-size: 15px; line-height: 1.6; }
.inv-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 24px; align-items: start; }
@media (max-width: 900px) { .inv-grid { grid-template-columns: 1fr; } }
.inv-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; box-shadow: 0 4px 12px rgba(15,23,42,0.04); }
.inv-card h2 { margin: 0 0 16px 0; font-size: 17px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
.inv-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
.inv-field label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }
.inv-field input, .inv-field select, .inv-field textarea { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box; color: #0f172a; }
.inv-items-table { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 13px; }
.inv-items-table th { text-align: left; padding: 6px 4px; color: #64748b; font-size: 12px; border-bottom: 1px solid #e2e8f0; }
.inv-items-table td { padding: 6px 4px; }
.inv-items-table input { width: 100%; padding: 6px 8px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 13px; box-sizing: border-box; }
.inv-btn { background: #10b981; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
.inv-btn:hover { background: #059669; }
.inv-btn-sec { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
.inv-preview-sheet { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 32px; color: #0f172a; font-size: 13px; line-height: 1.5; }
.inv-p-head { display: flex; justify-content: space-between; border-bottom: 2px solid #0f172a; padding-bottom: 16px; margin-bottom: 20px; }
.inv-p-title { font-size: 24px; font-weight: 800; letter-spacing: 1px; color: #0f172a; }
.inv-p-meta { text-align: right; font-size: 13px; color: #475569; }
.inv-p-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px; }
.inv-p-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
.inv-p-table th { background: #f8fafc; text-align: left; padding: 9px 10px; border-bottom: 1px solid #cbd5e1; font-size: 12px; color: #334155; }
.inv-p-table td { padding: 9px 10px; border-bottom: 1px solid #e2e8f0; }
.inv-p-totals { width: 240px; margin-left: auto; font-size: 13px; }
.inv-p-totals div { display: flex; justify-content: space-between; padding: 4px 0; }
.inv-p-grand { font-size: 16px; font-weight: 800; border-top: 2px solid #0f172a; margin-top: 6px; padding-top: 8px !important; color: #065f46; }
.inv-info { margin-top: 28px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; color: #334155; line-height: 1.7; }
@media print {
  header, footer, .inv-hero, .inv-editor-col, .inv-info, .filzra-breadcrumbs { display: none !important; }
  .inv-wrap { margin: 0; padding: 0; max-width: 100%; }
  .inv-grid { display: block; }
  .inv-preview-sheet { border: none; padding: 0; box-shadow: none; }
}
</style>

<div class="inv-wrap">
  <div class="inv-hero">
    <h1>🧾 免费在线商业发票生成器 (Invoice Generator)</h1>
    <p>支持多币种（USD / EUR / CNY / JPY / GBP）、自动计算小计与税额，纯本地浏览器实时排版预览，一键导出标准 A4/Letter 打印版 PDF。</p>
  </div>

  <div class="inv-grid">
    <!-- Left Editor -->
    <div class="inv-card inv-editor-col">
      <h2>1. 填写发票信息</h2>
      <div class="inv-row-2">
        <div class="inv-field">
          <label for="inv-no">发票编号 (Invoice #)</label>
          <input id="inv-no" type="text" value="INV-2026-0088" />
        </div>
        <div class="inv-field">
          <label for="inv-date">开票日期 (Issue Date)</label>
          <input id="inv-date" type="date" value="2026-11-19" />
        </div>
      </div>
      <div class="inv-row-2">
        <div class="inv-field">
          <label for="inv-currency">币种 (Currency)</label>
          <select id="inv-currency">
            <option value="$">USD ($)</option>
            <option value="€">EUR (€)</option>
            <option value="¥">CNY / JPY (¥)</option>
            <option value="£">GBP (£)</option>
          </select>
        </div>
        <div class="inv-field">
          <label for="inv-tax">税率 Tax Rate (%)</label>
          <input id="inv-tax" type="number" step="0.1" min="0" value="0" />
        </div>
      </div>
      <div class="inv-row-2">
        <div class="inv-field">
          <label for="inv-from">开票方 (From / Seller)</label>
          <textarea id="inv-from" rows="3">Filzra Design Studio LLC
10983 Bluff Pl, Lancaster, PA 17630, USA
billing@filzra.com</textarea>
        </div>
        <div class="inv-field">
          <label for="inv-to">收票方 (Bill To / Client)</label>
          <textarea id="inv-to" rows="3">Acme Global Trading Ltd.
120 High Street, London, UK
finance@acme-example.com</textarea>
        </div>
      </div>

      <h2 style="margin-top:16px;">2. 商品 / 服务明细</h2>
      <table class="inv-items-table">
        <thead>
          <tr><th style="width:52%;">项目描述</th><th style="width:16%;">数量</th><th style="width:22%;">单价</th><th style="width:10%;"></th></tr>
        </thead>
        <tbody id="inv-rows"></tbody>
      </table>
      <div style="display:flex;gap:10px;margin-top:12px;flex-wrap:wrap;">
        <button type="button" class="inv-btn-sec" id="inv-add-row">+ 添加明细行</button>
        <button type="button" class="inv-btn" onclick="window.print()">🖨️ 打印 / 导出 PDF</button>
      </div>
    </div>

    <!-- Right Live Preview -->
    <div class="inv-card" style="padding:18px;background:#f1f5f9;">
      <div class="inv-preview-sheet" id="inv-sheet">
        <div class="inv-p-head">
          <div>
            <div class="inv-p-title">INVOICE</div>
            <div style="color:#64748b;font-size:12px;margin-top:4px;">Commercial Invoice / Billing Statement</div>
          </div>
          <div class="inv-p-meta">
            <div><strong>Invoice #:</strong> <span id="p-no"></span></div>
            <div><strong>Date:</strong> <span id="p-date"></span></div>
          </div>
        </div>
        <div class="inv-p-parties">
          <div>
            <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:4px;">From</div>
            <div id="p-from" style="white-space:pre-line;"></div>
          </div>
          <div>
            <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:4px;">Bill To</div>
            <div id="p-to" style="white-space:pre-line;"></div>
          </div>
        </div>
        <table class="inv-p-table">
          <thead>
            <tr>
              <th>Description</th>
              <th style="text-align:right;width:60px;">Qty</th>
              <th style="text-align:right;width:90px;">Unit Price</th>
              <th style="text-align:right;width:100px;">Amount</th>
            </tr>
          </thead>
          <tbody id="p-items"></tbody>
        </table>
        <div class="inv-p-totals">
          <div><span>Subtotal:</span><strong id="p-sub"></strong></div>
          <div><span>Tax (<span id="p-tax-rate">0</span>%):</span><span id="p-tax"></span></div>
          <div class="inv-p-grand"><span>Total Due:</span><span id="p-total"></span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="inv-info">
    <h2>📖 财务排版规范与站内发票/对账单模板库</h2>
    <p>标准国际商业发票（Commercial Invoice）要求金额列严格右对齐、保留两位小数并清晰区分开票方与收票方抬头。如需 Adobe Photoshop (PSD) 或 Word 专业分层源文件，欢迎浏览站内资源：</p>
    <p>
      <a href="<?php echo esc_url(home_url('/bank-statement-credit-certificate-typography-layout-guide/')); ?>">《银行对账单与企业资信证明文档排版与字体规范指南》</a> |
      <a href="<?php echo esc_url(home_url('/resource-category/bank-statement/')); ?>">浏览全部银行账单与财务票据 PSD 模板</a>
    </p>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Filzra Free Online Commercial Invoice Generator",
  "url": "<?php echo esc_url(home_url('/invoice-tool/')); ?>",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Free online commercial invoice maker with multi-currency support, automatic tax calculation, and clean PDF print export."
}
</script>

<script>
(function() {
  let items = [
    { desc: 'UI Layout & Document Template Design', qty: 1, price: 299.00 },
    { desc: 'Multilingual Localization Package', qty: 2, price: 120.00 }
  ];

  const rowsEl = document.getElementById('inv-rows');

  function renderEditor() {
    rowsEl.innerHTML = '';
    items.forEach((it, idx) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><input type="text" data-idx="${idx}" data-k="desc" value="${it.desc.replace(/"/g,'&quot;')}" /></td>
        <td><input type="number" min="1" step="1" data-idx="${idx}" data-k="qty" value="${it.qty}" /></td>
        <td><input type="number" min="0" step="0.01" data-idx="${idx}" data-k="price" value="${it.price}" /></td>
        <td><button type="button" data-del="${idx}" style="background:none;border:none;color:#ef4444;cursor:pointer;font-weight:700;">✕</button></td>
      `;
      rowsEl.appendChild(tr);
    });
    rowsEl.querySelectorAll('input').forEach(inp => {
      inp.addEventListener('input', function() {
        const idx = Number(this.getAttribute('data-idx'));
        const k = this.getAttribute('data-k');
        items[idx][k] = k === 'desc' ? this.value : parseFloat(this.value || 0);
        renderPreview();
      });
    });
    rowsEl.querySelectorAll('button[data-del]').forEach(btn => {
      btn.addEventListener('click', function() {
        const idx = Number(this.getAttribute('data-del'));
        if (items.length > 1) {
          items.splice(idx, 1);
          renderEditor();
          renderPreview();
        }
      });
    });
  }

  function renderPreview() {
    const cur = document.getElementById('inv-currency').value;
    const taxRate = parseFloat(document.getElementById('inv-tax').value || 0);
    document.getElementById('p-no').innerText = document.getElementById('inv-no').value;
    document.getElementById('p-date').innerText = document.getElementById('inv-date').value;
    document.getElementById('p-from').innerText = document.getElementById('inv-from').value;
    document.getElementById('p-to').innerText = document.getElementById('inv-to').value;
    document.getElementById('p-tax-rate').innerText = taxRate;

    const pItems = document.getElementById('p-items');
    pItems.innerHTML = '';
    let sub = 0;
    items.forEach(it => {
      const amt = (it.qty || 0) * (it.price || 0);
      sub += amt;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${it.desc}</td>
        <td style="text-align:right;">${it.qty}</td>
        <td style="text-align:right;">${cur}${(it.price || 0).toFixed(2)}</td>
        <td style="text-align:right;">${cur}${amt.toFixed(2)}</td>
      `;
      pItems.appendChild(tr);
    });
    const tax = sub * (taxRate / 100);
    const total = sub + tax;
    document.getElementById('p-sub').innerText = cur + sub.toFixed(2);
    document.getElementById('p-tax').innerText = cur + tax.toFixed(2);
    document.getElementById('p-total').innerText = cur + total.toFixed(2);
  }

  document.getElementById('inv-add-row').addEventListener('click', function() {
    items.push({ desc: 'Custom Service Item', qty: 1, price: 50.00 });
    renderEditor();
    renderPreview();
  });

  ['inv-no','inv-date','inv-currency','inv-tax','inv-from','inv-to'].forEach(id => {
    document.getElementById(id).addEventListener('input', renderPreview);
  });

  renderEditor();
  renderPreview();
})();
</script>

<?php get_footer(); ?>
