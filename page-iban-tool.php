<?php
/**
 * Template Name: Online IBAN & SWIFT Validator
 * Description: Free client-side ISO 13616 IBAN MOD-97 checksum validator and ISO 9362 SWIFT/BIC structure parser.
 */

get_header();
?>

<style>
.iban-wrap { max-width: 1080px; margin: 36px auto; padding: 0 20px; }
.iban-hero { background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%); color: #fff; padding: 34px 30px; border-radius: 14px; margin-bottom: 26px; }
.iban-hero h1 { margin: 0 0 8px 0; font-size: 26px; color: #fff; }
.iban-hero p { margin: 0; color: #dbeafe; font-size: 15px; line-height: 1.6; }
.iban-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }
@media (max-width: 860px) { .iban-grid { grid-template-columns: 1fr; } }
.iban-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(15,23,42,0.04); }
.iban-card h2 { margin: 0 0 14px 0; font-size: 18px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
.iban-input-row { display: flex; gap: 10px; margin-bottom: 12px; }
.iban-input-row input { flex: 1; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; letter-spacing: 0.5px; text-transform: uppercase; color: #0f172a; }
.iban-btn { background: #2563eb; color: #fff; border: none; padding: 11px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.iban-btn:hover { background: #1d4ed8; }
.iban-samples { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.iban-chip { background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; padding: 5px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; font-family: ui-monospace, monospace; }
.iban-chip:hover { background: #e2e8f0; }
.iban-status { padding: 14px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 16px; display: none; }
.iban-status.ok { display: block; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.iban-status.err { display: block; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.iban-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.iban-table th { text-align: left; padding: 9px 10px; background: #f8fafc; color: #475569; border-bottom: 1px solid #e2e8f0; width: 38%; }
.iban-table td { padding: 9px 10px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; word-break: break-all; }
.iban-info { margin-top: 28px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; color: #334155; line-height: 1.75; }
.iban-info h3 { margin-top: 0; color: #0f172a; }
.iban-links { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px; }
.iban-links a { display: inline-block; padding: 8px 14px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; color: #1d4ed8; text-decoration: none; font-size: 13px; font-weight: 600; }
.iban-links a:hover { border-color: #2563eb; background: #eff6ff; }
</style>

<div class="iban-wrap">
  <div class="iban-hero">
    <h1>🏦 免费在线 IBAN 与 SWIFT/BIC 格式校验器</h1>
    <p>基于 ISO 13616（MOD-97-10 校验算法）与 ISO 9362 国际标准，纯本地浏览器即时解析国际银行账号（IBAN）长度、国家代码、校验位与 BBAN 结构，不上传任何账号数据。</p>
  </div>

  <div class="iban-grid">
    <!-- IBAN Validator -->
    <div class="iban-card">
      <h2>1. IBAN 国际银行账号校验 (ISO 13616)</h2>
      <div class="iban-input-row">
        <input type="text" id="iban-input" placeholder="例如：DE89 3704 0044 0532 0130 00" value="DE89 3704 0044 0532 0130 00">
        <button type="button" class="iban-btn" id="iban-check-btn">立即校验</button>
      </div>
      <div class="iban-samples">
        <button type="button" class="iban-chip" data-iban="DE89370400440532013000">德国 DE (有效)</button>
        <button type="button" class="iban-chip" data-iban="GB29NWBK60161331926819">英国 GB (有效)</button>
        <button type="button" class="iban-chip" data-iban="FR1420041010050500013M02606">法国 FR (有效)</button>
        <button type="button" class="iban-chip" data-iban="DE89370400440532013001">校验位错误示例</button>
      </div>
      <div id="iban-status" class="iban-status"></div>
      <table class="iban-table" id="iban-result-table">
        <tbody>
          <tr><th>国家/地区代码</th><td id="res-country">-</td></tr>
          <tr><th>长度校验</th><td id="res-length">-</td></tr>
          <tr><th>MOD-97 校验余数</th><td id="res-mod97">-</td></tr>
          <tr><th>校验位 (Check Digits)</th><td id="res-check">-</td></tr>
          <tr><th>BBAN (本地银行账号)</th><td id="res-bban">-</td></tr>
          <tr><th>打印标准格式 (4位分组)</th><td id="res-print">-</td></tr>
        </tbody>
      </table>
    </div>

    <!-- SWIFT/BIC Validator -->
    <div class="iban-card">
      <h2>2. SWIFT / BIC 代码结构解析 (ISO 9362)</h2>
      <div class="iban-input-row">
        <input type="text" id="swift-input" placeholder="例如：COBADEFFXXX 或 HSBCGB2L" value="COBADEFFXXX">
        <button type="button" class="iban-btn" id="swift-check-btn">解析 BIC</button>
      </div>
      <div class="iban-samples">
        <button type="button" class="iban-chip" data-swift="COBADEFFXXX">COBADEFFXXX (11位)</button>
        <button type="button" class="iban-chip" data-swift="CHASUS33">CHASUS33 (8位)</button>
        <button type="button" class="iban-chip" data-swift="HSBCGB2L">HSBCGB2L (8位)</button>
      </div>
      <div id="swift-status" class="iban-status"></div>
      <table class="iban-table">
        <tbody>
          <tr><th>银行代码 (4位字母)</th><td id="sw-bank">-</td></tr>
          <tr><th>国家代码 (ISO 3166)</th><td id="sw-country">-</td></tr>
          <tr><th>地区代码 (Location)</th><td id="sw-loc">-</td></tr>
          <tr><th>分行代码 (Branch)</th><td id="sw-branch">-</td></tr>
          <tr><th>代码格式类型</th><td id="sw-type">-</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="iban-info">
    <h3>关于 IBAN 与 SWIFT/BIC 格式校验原理</h3>
    <p>国际银行账号（IBAN）采用 <strong>ISO 13616</strong> 标准，前 2 位为 ISO 3166-1 国家代码，第 3–4 位为校验数字，后续为各国固定长度的本地基本银行账号（BBAN）。校验时将前 4 位移至末尾，将字母 A–Z 转换为数字 10–35 后执行大整数 <strong>MOD 97</strong> 运算，余数必须为 <code>1</code> 方为有效结构。</p>
    <p>所有计算均在您的浏览器本地 JavaScript 引擎完成，Filzra 不会记录、存储或传输任何输入的银行账号信息。</p>
    <div class="iban-links">
      <a href="/resource-category/bank-statement/">浏览银行账单模板库 (Bank Statements)</a>
      <a href="/resource-category/income-document/">收入与存款证明模板 (Income Proof)</a>
      <a href="/invoice-tool/">商业发票生成器 (Invoice Generator)</a>
      <a href="/mrz-tool/">护照机读码校验器 (MRZ Validator)</a>
    </div>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Filzra Free Online IBAN & SWIFT/BIC Validator",
  "url": "<?php echo esc_url(home_url('/iban-tool/')); ?>",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Free client-side ISO 13616 IBAN MOD-97 checksum validator and ISO 9362 SWIFT/BIC structure parser."
}
</script>

<script>
(function() {
  const IBAN_LENGTHS = {
    AD:24, AE:23, AL:28, AT:20, AZ:28, BA:20, BE:16, BG:22, BH:22, BR:29,
    BY:28, CH:21, CR:22, CY:28, CZ:24, DE:22, DK:18, DO:28, EE:20, EG:29,
    ES:24, FI:18, FO:18, FR:27, GB:22, GE:22, GI:23, GL:18, GR:27, GT:28,
    HR:21, HU:28, IE:22, IL:23, IQ:23, IS:26, IT:27, JO:30, KW:30, KZ:20,
    LB:28, LC:32, LI:21, LT:20, LU:20, LV:21, LY:25, MC:27, MD:24, ME:22,
    MK:19, MR:27, MT:31, MU:30, NL:18, NO:15, PK:24, PL:28, PS:29, PT:25,
    QA:29, RO:24, RS:22, SA:24, SC:31, SD:18, SE:24, SI:19, SK:24, SM:27,
    ST:25, SV:28, TL:23, TN:24, TR:26, UA:29, VA:22, VG:24, XK:20
  };

  function mod97(iban) {
    const rearranged = iban.slice(4) + iban.slice(0, 4);
    let remainder = 0;
    for (let i = 0; i < rearranged.length; i++) {
      const ch = rearranged[i];
      const code = ch.charCodeAt(0);
      const val = (code >= 65 && code <= 90) ? String(code - 55) : ch;
      for (let j = 0; j < val.length; j++) {
        remainder = (remainder * 10 + Number(val[j])) % 97;
      }
    }
    return remainder;
  }

  function validateIBAN() {
    const raw = document.getElementById('iban-input').value;
    const clean = raw.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
    const statusEl = document.getElementById('iban-status');
    const country = clean.slice(0, 2);
    const checkDigits = clean.slice(2, 4);
    const bban = clean.slice(4);
    const expectedLen = IBAN_LENGTHS[country] || null;

    document.getElementById('res-country').textContent = country || '-';
    document.getElementById('res-check').textContent = checkDigits || '-';
    document.getElementById('res-bban').textContent = bban || '-';
    document.getElementById('res-print').textContent = clean.replace(/(.{4})/g, '$1 ').trim() || '-';

    if (clean.length < 5 || !/^[A-Z]{2}[0-9]{2}[A-Z0-9]+$/.test(clean)) {
      document.getElementById('res-length').textContent = clean.length + ' 字符 (格式非法)';
      document.getElementById('res-mod97').textContent = '-';
      statusEl.className = 'iban-status err';
      statusEl.textContent = '❌ IBAN 格式错误：必须以 2 位国家字母 + 2 位校验数字开头。';
      return;
    }

    const rem = mod97(clean);
    document.getElementById('res-mod97').textContent = rem + (rem === 1 ? ' (有效)' : ' (应为 1)');

    if (expectedLen && clean.length !== expectedLen) {
      document.getElementById('res-length').textContent = clean.length + ' / ' + expectedLen + ' (长度不匹配)';
      statusEl.className = 'iban-status err';
      statusEl.textContent = '❌ 长度错误：' + country + ' 的标准 IBAN 长度应为 ' + expectedLen + ' 位，当前为 ' + clean.length + ' 位。';
      return;
    }

    document.getElementById('res-length').textContent = expectedLen ? (clean.length + ' / ' + expectedLen + ' (匹配)') : (clean.length + ' (未收录国家)');

    if (rem === 1) {
      statusEl.className = 'iban-status ok';
      statusEl.textContent = '✅ 校验通过：该 IBAN 符合 ISO 13616 长度与 MOD-97-10 校验和标准。';
    } else {
      statusEl.className = 'iban-status err';
      statusEl.textContent = '❌ 校验失败：MOD-97 余数为 ' + rem + '（有效 IBAN 余数必须为 1）。';
    }
  }

  function validateSWIFT() {
    const clean = document.getElementById('swift-input').value.replace(/[^A-Za-z0-9]/g, '').toUpperCase();
    const statusEl = document.getElementById('swift-status');
    const match = clean.match(/^([A-Z]{4})([A-Z]{2})([A-Z0-9]{2})([A-Z0-9]{3})?$/);

    if (!match) {
      document.getElementById('sw-bank').textContent = '-';
      document.getElementById('sw-country').textContent = '-';
      document.getElementById('sw-loc').textContent = '-';
      document.getElementById('sw-branch').textContent = '-';
      document.getElementById('sw-type').textContent = '-';
      statusEl.className = 'iban-status err';
      statusEl.textContent = '❌ SWIFT/BIC 格式错误：必须为 8 位或 11 位（4位银行字母 + 2位国家字母 + 2位地区 + 可选3位分行）。';
      return;
    }

    document.getElementById('sw-bank').textContent = match[1];
    document.getElementById('sw-country').textContent = match[2];
    document.getElementById('sw-loc').textContent = match[3];
    document.getElementById('sw-branch').textContent = match[4] ? match[4] + (match[4] === 'XXX' ? ' (总行)' : ' (指定分行)') : '未指定 (默认总行)';
    document.getElementById('sw-type').textContent = clean.length === 11 ? 'BIC11 (含分行代码)' : 'BIC8 (主机构代码)';
    statusEl.className = 'iban-status ok';
    statusEl.textContent = '✅ 格式有效：符合 ISO 9362 标准 (' + clean + ')。';
  }

  document.getElementById('iban-check-btn').addEventListener('click', validateIBAN);
  document.getElementById('swift-check-btn').addEventListener('click', validateSWIFT);
  document.querySelectorAll('[data-iban]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('iban-input').value = btn.getAttribute('data-iban');
      validateIBAN();
    });
  });
  document.querySelectorAll('[data-swift]').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('swift-input').value = btn.getAttribute('data-swift');
      validateSWIFT();
    });
  });

  validateIBAN();
  validateSWIFT();
})();
</script>

<?php
get_footer();
