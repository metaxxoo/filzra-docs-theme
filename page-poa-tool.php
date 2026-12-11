<?php
/**
 * Template Name: Online KYC POA & Utility Bill Checker
 * Description: Free client-side KYC Proof of Address (POA) 90-day recency calculator and utility bill compliance checklist.
 */

get_header();
?>

<style>
.poa-wrap { max-width: 1060px; margin: 36px auto; padding: 0 20px; }
.poa-hero { background: linear-gradient(135deg, #0f172a 0%, #7c3aed 100%); color: #fff; padding: 34px 30px; border-radius: 14px; margin-bottom: 26px; }
.poa-hero h1 { margin: 0 0 8px 0; font-size: 26px; color: #fff; }
.poa-hero p { margin: 0; color: #ede9fe; font-size: 15px; line-height: 1.6; }
.poa-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; margin-bottom: 26px; }
@media (max-width: 860px) { .poa-grid { grid-template-columns: 1fr; } }
.poa-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(15,23,42,0.04); }
.poa-card h2 { margin: 0 0 14px 0; font-size: 18px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
.poa-field { margin-bottom: 14px; }
.poa-field label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 5px; }
.poa-field input, .poa-field select { width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; color: #0f172a; box-sizing: border-box; }
.poa-status { padding: 14px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-top: 10px; }
.poa-status.ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.poa-status.err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.poa-check-item { display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 9px; cursor: pointer; font-size: 13px; color: #0f172a; }
.poa-check-item input { margin-top: 3px; }
.poa-score { font-size: 24px; font-weight: 800; color: #5b21b6; margin-bottom: 8px; }
.poa-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; color: #334155; line-height: 1.75; }
.poa-links { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
.poa-links a { display: inline-block; padding: 8px 14px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; color: #5b21b6; text-decoration: none; font-size: 13px; font-weight: 600; }
</style>

<div class="poa-wrap">
  <div class="poa-hero">
    <h1>🏠 免费在线 KYC 地址证明与水电账单合规检查器</h1>
    <p>输入账单签发日期并逐项核对 6 项核心 KYC 地址证明（Proof of Address）审核要素，即时计算 90 天/180 天有效期与版式合规完整度，纯浏览器本地运行。</p>
  </div>

  <div class="poa-grid">
    <!-- Recency Calculator -->
    <div class="poa-card">
      <h2>1. 账单有效期（90天/180天）检查</h2>
      <div class="poa-field">
        <label for="poa-rule">目标审核平台/地区规则</label>
        <select id="poa-rule">
          <option value="90" selected>Stripe / Wise / PayPal / 欧洲数字银行 (90天内)</option>
          <option value="180">部分传统金融机构 / 政务登记 (180天内)</option>
          <option value="60">严格金融账户复核 (60天内)</option>
        </select>
      </div>
      <div class="poa-field">
        <label for="poa-date">账单签发日期 (Issue Date)</label>
        <input type="date" id="poa-date">
      </div>
      <div id="poa-date-status" class="poa-status ok"></div>
    </div>

    <!-- 6-Point Checklist -->
    <div class="poa-card">
      <h2>2. 地址证明版式与字段自检表</h2>
      <div class="poa-score" id="poa-score">合规完整度：100% (6/6)</div>
      <label class="poa-check-item"><input type="checkbox" class="poa-cb" checked> <span><strong>收件人全名</strong>：与护照/身份证上的法定姓名拼写完全一致</span></label>
      <label class="poa-check-item"><input type="checkbox" class="poa-cb" checked> <span><strong>完整居住地址</strong>：包含门牌号、街道名、城市及邮政编码（非 PO Box）</span></label>
      <label class="poa-check-item"><input type="checkbox" class="poa-cb" checked> <span><strong>签发机构标识</strong>：包含水电煤/电信/银行官方抬头、Logo 与联系地址</span></label>
      <label class="poa-check-item"><input type="checkbox" class="poa-cb" checked> <span><strong>清晰签发日期</strong>：账单右上角或抬头处标明完整年月日</span></label>
      <label class="poa-check-item"><input type="checkbox" class="poa-cb" checked> <span><strong>完整页面裁切</strong>：A4 或 US Letter 四角完整无遮挡、无涂改</span></label>
      <label class="poa-check-item"><input type="checkbox" class="poa-cb" checked> <span><strong>高分辨率导出</strong>：建议 300 DPI 以上清晰 PDF 或扫描件</span></label>
    </div>
  </div>

  <div class="poa-info">
    <h3>常见地址证明（POA）驳回原因与参考模板</h3>
    <p>多数国际金融平台要求地址证明文档的签发日期在 <strong>90 天内</strong>，且不接受邮政信箱（P.O. Box）或手写收据。如果您正在准备设计参考或 QA 测试样本，建议结合标准纸张尺寸与版式进行核对。</p>
    <div class="poa-links">
      <a href="/resource-category/utility-bill/">水电账单模板库 (Utility Bills)</a>
      <a href="/resource-category/bank-statement/">银行账单模板库 (Bank Statements)</a>
      <a href="/dpi-tool/">A4 / US Letter DPI 换算器</a>
      <a href="/tools/">返回免费工具箱</a>
    </div>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Filzra Free Online KYC Proof of Address & Utility Bill Checker",
  "url": "<?php echo esc_url(home_url('/poa-tool/')); ?>",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Free client-side KYC Proof of Address (POA) 90-day recency calculator and utility bill compliance checklist."
}
</script>

<script>
(function() {
  const dateEl = document.getElementById('poa-date');
  const ruleEl = document.getElementById('poa-rule');
  const statusEl = document.getElementById('poa-date-status');
  const now = new Date();
  const defaultDate = new Date(now.getTime() - 15 * 86400000).toISOString().slice(0, 10);
  dateEl.value = defaultDate;

  function checkDate() {
    const maxDays = parseInt(ruleEl.value, 10) || 90;
    const picked = new Date(dateEl.value + 'T00:00:00');
    if (isNaN(picked.getTime())) {
      statusEl.className = 'poa-status err';
      statusEl.textContent = '❌ 请选择有效的账单签发日期。';
      return;
    }
    const diffDays = Math.floor((now.getTime() - picked.getTime()) / 86400000);
    if (diffDays < 0) {
      statusEl.className = 'poa-status err';
      statusEl.textContent = '❌ 签发日期不能晚于当前日期。';
    } else if (diffDays <= maxDays) {
      statusEl.className = 'poa-status ok';
      statusEl.textContent = '✅ 有效期符合要求：距今 ' + diffDays + ' 天（在 ' + maxDays + ' 天限期内）。';
    } else {
      statusEl.className = 'poa-status err';
      statusEl.textContent = '❌ 已超出有效期：距今 ' + diffDays + ' 天，已超过 ' + maxDays + ' 天限制。';
    }
  }

  function updateScore() {
    const cbs = document.querySelectorAll('.poa-cb');
    const checked = Array.from(cbs).filter(c => c.checked).length;
    const pct = Math.round((checked / cbs.length) * 100);
    document.getElementById('poa-score').textContent = '合规完整度：' + pct + '% (' + checked + '/' + cbs.length + ')';
  }

  dateEl.addEventListener('change', checkDate);
  ruleEl.addEventListener('change', checkDate);
  document.querySelectorAll('.poa-cb').forEach(cb => cb.addEventListener('change', updateScore));
  checkDate();
  updateScore();
})();
</script>

<?php
get_footer();
