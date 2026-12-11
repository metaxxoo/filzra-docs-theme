<?php
/**
 * Template Name: Online Document Size & DPI Calculator
 * Description: Free client-side ISO 7810 ID/Passport & A4/Letter millimeter, inch, and DPI pixel dimension calculator.
 */

get_header();
?>

<style>
.dpi-wrap { max-width: 1080px; margin: 36px auto; padding: 0 20px; }
.dpi-hero { background: linear-gradient(135deg, #0f172a 0%, #4338ca 100%); color: #fff; padding: 34px 30px; border-radius: 14px; margin-bottom: 26px; }
.dpi-hero h1 { margin: 0 0 8px 0; font-size: 26px; color: #fff; }
.dpi-hero p { margin: 0; color: #e0e7ff; font-size: 15px; line-height: 1.6; }
.dpi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; margin-bottom: 26px; }
@media (max-width: 860px) { .dpi-grid { grid-template-columns: 1fr; } }
.dpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(15,23,42,0.04); }
.dpi-card h2 { margin: 0 0 14px 0; font-size: 18px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
.dpi-presets { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.dpi-chip { background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 6px 11px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
.dpi-chip:hover, .dpi-chip.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
.dpi-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 14px; }
.dpi-field label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; }
.dpi-field input, .dpi-field select { width: 100%; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #0f172a; box-sizing: border-box; }
.dpi-result-box { background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 10px; padding: 18px; margin-top: 10px; }
.dpi-px-main { font-size: 26px; font-weight: 800; color: #312e81; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; margin-bottom: 6px; }
.dpi-px-sub { font-size: 13px; color: #4338ca; line-height: 1.6; }
.dpi-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.dpi-table th { text-align: left; padding: 10px 8px; background: #f8fafc; color: #475569; border-bottom: 1px solid #cbd5e1; }
.dpi-table td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
.dpi-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; color: #334155; line-height: 1.75; }
.dpi-links { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
.dpi-links a { display: inline-block; padding: 8px 14px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; color: #4338ca; text-decoration: none; font-size: 13px; font-weight: 600; }
.dpi-links a:hover { border-color: #4f46e5; background: #eef2ff; }
</style>

<div class="dpi-wrap">
  <div class="dpi-hero">
    <h1>📐 免费在线证件与文档尺寸 / DPI 像素换算器</h1>
    <p>内置 ISO/IEC 7810（ID-1 驾照/银行卡、ID-3 护照）、A4、US Letter 与各国签证照物理尺寸标准，实时计算 72 / 150 / 300 / 600 DPI 下的精确像素宽高与印刷出血尺寸。</p>
  </div>

  <div class="dpi-grid">
    <!-- Calculator -->
    <div class="dpi-card">
      <h2>1. 物理尺寸与 DPI 像素实时换算</h2>
      <div class="dpi-presets" id="dpi-presets">
        <button type="button" class="dpi-chip active" data-w="85.6" data-h="53.98" data-unit="mm" data-name="ISO ID-1 / CR80 (驾照/ID卡)">ID-1 / CR80</button>
        <button type="button" class="dpi-chip" data-w="125" data-h="88" data-unit="mm" data-name="ISO ID-3 (标准护照)">ID-3 护照</button>
        <button type="button" class="dpi-chip" data-w="210" data-h="297" data-unit="mm" data-name="ISO A4 (账单/证明)">A4 文档</button>
        <button type="button" class="dpi-chip" data-w="8.5" data-h="11" data-unit="in" data-name="US Letter (北美账单)">US Letter</button>
        <button type="button" class="dpi-chip" data-w="35" data-h="45" data-unit="mm" data-name="35×45 mm 证件照">35×45 照片</button>
        <button type="button" class="dpi-chip" data-w="2" data-h="2" data-unit="in" data-name="2×2 inch 美签照片">2×2 英寸照片</button>
      </div>

      <div class="dpi-row">
        <div class="dpi-field">
          <label for="dpi-w">宽度 (Width)</label>
          <input type="number" id="dpi-w" value="85.6" step="0.01" min="0.1">
        </div>
        <div class="dpi-field">
          <label for="dpi-h">高度 (Height)</label>
          <input type="number" id="dpi-h" value="53.98" step="0.01" min="0.1">
        </div>
        <div class="dpi-field">
          <label for="dpi-unit">单位 (Unit)</label>
          <select id="dpi-unit">
            <option value="mm" selected>毫米 (mm)</option>
            <option value="cm">厘米 (cm)</option>
            <option value="in">英寸 (inch)</option>
          </select>
        </div>
      </div>

      <div class="dpi-row">
        <div class="dpi-field">
          <label for="dpi-val">分辨率 (DPI / PPI)</label>
          <select id="dpi-val">
            <option value="72">72 DPI (网页屏幕)</option>
            <option value="150">150 DPI (普通预览)</option>
            <option value="300" selected>300 DPI (标准印刷/PSD)</option>
            <option value="600">600 DPI (高清证件扫描)</option>
          </select>
        </div>
        <div class="dpi-field">
          <label for="dpi-custom">自定义 DPI (可选)</label>
          <input type="number" id="dpi-custom" value="300" min="10" max="2400">
        </div>
        <div class="dpi-field">
          <label for="dpi-bleed">印刷出血 (mm)</label>
          <input type="number" id="dpi-bleed" value="3" min="0" max="20" step="0.5">
        </div>
      </div>

      <div class="dpi-result-box" id="dpi-result-box">
        <div class="dpi-px-main" id="dpi-px-main">1011 × 638 px</div>
        <div class="dpi-px-sub" id="dpi-px-sub">
          物理尺寸：85.60 × 53.98 mm (3.370 × 2.125 in)<br>
          含 3 mm 出血：1082 × 708 px
        </div>
      </div>
    </div>

    <!-- Quick Reference Table -->
    <div class="dpi-card">
      <h2>2. 常见证件与文档 300 DPI 标准像素速查表</h2>
      <table class="dpi-table" id="dpi-ref-table">
        <thead>
          <tr>
            <th>标准名称</th>
            <th>物理尺寸</th>
            <th>300 DPI 像素</th>
            <th>600 DPI 像素</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>ID-1 / CR80</td><td>85.6 × 53.98 mm</td><td>1011 × 638</td><td>2022 × 1275</td></tr>
          <tr><td>ID-2</td><td>105 × 74 mm</td><td>1240 × 874</td><td>2480 × 1748</td></tr>
          <tr><td>ID-3 (护照)</td><td>125 × 88 mm</td><td>1476 × 1039</td><td>2953 × 2079</td></tr>
          <tr><td>ISO A4</td><td>210 × 297 mm</td><td>2480 × 3508</td><td>4961 × 7016</td></tr>
          <tr><td>US Letter</td><td>8.5 × 11 in</td><td>2550 × 3300</td><td>5100 × 6600</td></tr>
          <tr><td>证件照 35×45</td><td>35 × 45 mm</td><td>413 × 531</td><td>827 × 1063</td></tr>
          <tr><td>美签照 2×2</td><td>2 × 2 in</td><td>600 × 600</td><td>1200 × 1200</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="dpi-info">
    <h3>关于 PSD/PDF 模板分辨率与尺寸设置建议</h3>
    <p>在 Photoshop 或 Illustrator 中创建驾照（CR80 / ID-1）、护照（ID-3）或银行账单（A4 / US Letter）版式参考图时，建议将画布分辨率统一设为 <strong>300 DPI</strong>（像素公式：<code>像素 = 毫米 ÷ 25.4 × DPI</code>）。如需用于高清 OCR 测试，可进一步使用 <strong>600 DPI</strong>。</p>
    <div class="dpi-links">
      <a href="/resource-category/driver-license/">驾照模板 (ID-1 / CR80)</a>
      <a href="/resource-category/passport/">护照模板 (ID-3)</a>
      <a href="/resource-category/id-card/">ID卡模板</a>
      <a href="/resource-category/bank-statement/">银行账单 (A4 / Letter)</a>
      <a href="/tools/">返回免费工具箱</a>
    </div>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Filzra Free Online Document Size & DPI Pixel Calculator",
  "url": "<?php echo esc_url(home_url('/dpi-tool/')); ?>",
  "applicationCategory": "DesignApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Free client-side ISO 7810 ID-1/CR80, ID-3 passport, A4, and US Letter millimeter, inch, and DPI pixel dimension calculator."
}
</script>

<script>
(function() {
  const wEl = document.getElementById('dpi-w');
  const hEl = document.getElementById('dpi-h');
  const unitEl = document.getElementById('dpi-unit');
  const dpiSel = document.getElementById('dpi-val');
  const dpiCustom = document.getElementById('dpi-custom');
  const bleedEl = document.getElementById('dpi-bleed');

  function calc() {
    const w = parseFloat(wEl.value) || 0;
    const h = parseFloat(hEl.value) || 0;
    const unit = unitEl.value;
    const dpi = parseFloat(dpiCustom.value) || 300;
    const bleedMm = parseFloat(bleedEl.value) || 0;

    let wMm = w, hMm = h;
    if (unit === 'cm') { wMm = w * 10; hMm = h * 10; }
    else if (unit === 'in') { wMm = w * 25.4; hMm = h * 25.4; }

    const wIn = wMm / 25.4;
    const hIn = hMm / 25.4;
    const pxW = Math.round(wIn * dpi);
    const pxH = Math.round(hIn * dpi);

    const bleedPxW = Math.round(((wMm + bleedMm * 2) / 25.4) * dpi);
    const bleedPxH = Math.round(((hMm + bleedMm * 2) / 25.4) * dpi);

    document.getElementById('dpi-px-main').textContent = pxW + ' × ' + pxH + ' px';
    document.getElementById('dpi-px-sub').innerHTML =
      '物理尺寸：' + wMm.toFixed(2) + ' × ' + hMm.toFixed(2) + ' mm (' + wIn.toFixed(3) + ' × ' + hIn.toFixed(3) + ' in)<br>' +
      '含 ' + bleedMm + ' mm 四周出血：' + bleedPxW + ' × ' + bleedPxH + ' px (' + dpi + ' DPI)';
  }

  dpiSel.addEventListener('change', () => {
    dpiCustom.value = dpiSel.value;
    calc();
  });

  [wEl, hEl, unitEl, dpiCustom, bleedEl].forEach(el => el.addEventListener('input', calc));

  document.querySelectorAll('#dpi-presets .dpi-chip').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('#dpi-presets .dpi-chip').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      wEl.value = btn.getAttribute('data-w');
      hEl.value = btn.getAttribute('data-h');
      unitEl.value = btn.getAttribute('data-unit');
      calc();
    });
  });

  calc();
})();
</script>

<?php
get_footer();
