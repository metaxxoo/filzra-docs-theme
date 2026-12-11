<?php
/**
 * Template Name: Free Online Tools Hub
 * Description: Hub page listing all free client-side document, KYC, and financial format tools on Filzra.
 */

get_header();
?>

<style>
.tools-wrap { max-width: 1120px; margin: 36px auto; padding: 0 20px; }
.tools-hero { background: linear-gradient(135deg, #0f172a 0%, #065f46 100%); color: #fff; padding: 38px 32px; border-radius: 16px; margin-bottom: 28px; }
.tools-hero h1 { margin: 0 0 10px 0; font-size: 28px; color: #fff; }
.tools-hero p { margin: 0; color: #d1fae5; font-size: 15px; line-height: 1.65; max-width: 800px; }
.tools-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; margin-bottom: 32px; }
@media (max-width: 900px) { .tools-grid { grid-template-columns: 1fr; } }
.tool-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 14px rgba(15,23,42,0.04); transition: transform 0.15s ease, border-color 0.15s ease; }
.tool-card:hover { transform: translateY(-2px); border-color: #10b981; }
.tool-badge { display: inline-block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; padding: 4px 10px; border-radius: 999px; background: #ecfdf5; color: #065f46; margin-bottom: 12px; width: fit-content; }
.tool-card h2 { margin: 0 0 10px 0; font-size: 19px; color: #0f172a; line-height: 1.35; }
.tool-card p { margin: 0 0 18px 0; font-size: 14px; color: #475569; line-height: 1.65; }
.tool-cta { display: inline-block; text-align: center; background: #0f172a; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; }
.tool-cta:hover { background: #059669; color: #fff; }
.tools-cats { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; }
.tools-cats h3 { margin: 0 0 14px 0; font-size: 18px; color: #0f172a; }
.tools-cat-links { display: flex; flex-wrap: wrap; gap: 10px; }
.tools-cat-links a { display: inline-block; padding: 8px 14px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; text-decoration: none; font-size: 13px; font-weight: 600; }
.tools-cat-links a:hover { border-color: #10b981; color: #065f46; }
</style>

<?php $is_en = function_exists('filzra_is_en') && filzra_is_en(); ?>
<div class="tools-wrap">
  <div class="tools-hero">
    <h1><?php echo $is_en ? '🛠️ Free Online Document & Compliance Tools' : '🛠️ 免费在线文档与合规工具箱 (Free Tools)'; ?></h1>
    <p><?php echo $is_en
      ? 'All Filzra online utilities run 100% locally in your browser (client-side) with zero data storage or upload—ideal for layout reference, KYC/AML QA testing, trade document checks, and daily workflows.'
      : 'Filzra 提供的所有在线工具均基于纯浏览器本地计算（100% Client-Side），不存储或上传任何用户输入数据。适用于设计排版参考、KYC/AML 测试、跨境贸易单证校验与日常办公。'; ?></p>
  </div>

  <div class="tools-grid">
    <div class="tool-card">
      <div>
        <span class="tool-badge">ICAO 9303</span>
        <h2><?php echo $is_en ? '🛂 Free Online Passport MRZ Parser &amp; Checksum Validator' : '🛂 免费在线护照 MRZ 机读码解析与校验工具'; ?></h2>
        <p><?php echo $is_en
          ? 'Parse TD3 passports (2×44) and TD1 ID cards (3×30), calculate ICAO 7-3-1 check digits in real time, and verify machine-readable zone formatting.'
          : '支持 TD3 护照（2×44 位）与 TD1 身份证（3×30 位）机读码自动解析，实时计算 ICAO 7-3-1 校验位（Check Digit），辅助设计师与测试人员核对护照排版规范。'; ?></p>
      </div>
      <a class="tool-cta" href="<?php echo esc_url(home_url('/mrz-tool/')); ?>"><?php echo $is_en ? 'Open MRZ Validator →' : '打开 MRZ 校验器 →'; ?></a>
    </div>

    <div class="tool-card">
      <div>
        <span class="tool-badge">PDF Print Ready</span>
        <h2><?php echo $is_en ? '🧾 Free Online Commercial Invoice PDF Generator' : '🧾 免费在线商业发票生成器 (Invoice Generator)'; ?></h2>
        <p><?php echo $is_en
          ? 'Calculate subtotals and tax across USD, EUR, CNY, JPY, and GBP with dynamic line items and one-click A4/Letter PDF print export.'
          : '支持 USD、EUR、CNY、JPY、GBP 等多币种实时计算小计与税率，动态增删明细条目，支持一键导出标准 A4/Letter 打印版 PDF 商业发票。'; ?></p>
      </div>
      <a class="tool-cta" href="<?php echo esc_url(home_url('/invoice-tool/')); ?>"><?php echo $is_en ? 'Open Invoice Generator →' : '打开商业发票生成器 →'; ?></a>
    </div>

    <div class="tool-card">
      <div>
        <span class="tool-badge">ISO 13616 &amp; 9362</span>
        <h2><?php echo $is_en ? '🏦 Free Online IBAN &amp; SWIFT/BIC Validator' : '🏦 免费在线 IBAN 与 SWIFT/BIC 格式校验器'; ?></h2>
        <p><?php echo $is_en
          ? 'Built-in IBAN length rules for 70+ countries with ISO 13616 MOD-97-10 checksums plus 8/11-character SWIFT/BIC structure verification.'
          : '内置 70+ 国家 IBAN 长度规则与 MOD-97-10 校验和算法，支持 8 位 / 11 位 SWIFT/BIC 银行识别码结构拆解，快速核验国际汇款账号格式。'; ?></p>
      </div>
      <a class="tool-cta" href="<?php echo esc_url(home_url('/iban-tool/')); ?>"><?php echo $is_en ? 'Open IBAN Validator →' : '打开 IBAN 校验器 →'; ?></a>
    </div>

    <div class="tool-card">
      <div>
        <span class="tool-badge">ISO 7810 &amp; 300 DPI</span>
        <h2><?php echo $is_en ? '📐 Free Online Document Size &amp; DPI Pixel Calculator' : '📐 免费在线证件与文档尺寸 / DPI 像素换算器'; ?></h2>
        <p><?php echo $is_en
          ? 'Built-in CR80/ID-1 card, ID-3 passport, A4, US Letter, and visa photo dimensions with instant 72/150/300/600 DPI pixel &amp; bleed conversion.'
          : '内置 CR80/ID-1 驾照、ID-3 护照、A4、US Letter 与签证照标准物理尺寸，实时换算 72/150/300/600 DPI 精确像素与印刷出血。'; ?></p>
      </div>
      <a class="tool-cta" href="<?php echo esc_url(home_url('/dpi-tool/')); ?>"><?php echo $is_en ? 'Open DPI Calculator →' : '打开 DPI 换算器 →'; ?></a>
    </div>

    <div class="tool-card">
      <div>
        <span class="tool-badge">Reconciliation</span>
        <h2><?php echo $is_en ? '📊 Free Online Bank Statement Balance Checker' : '📊 免费在线银行对账单余额平衡核对器'; ?></h2>
        <p><?php echo $is_en
          ? 'Reconcile opening balance, credits, debits, row-by-row running balance, and closing discrepancies 100% locally in your browser.'
          : '实时核对期初余额、存入/支出流水与期末余额，自动计算逐行结余（Running Balance）与账目差额，纯浏览器零上传。'; ?></p>
      </div>
      <a class="tool-cta" href="<?php echo esc_url(home_url('/balance-tool/')); ?>"><?php echo $is_en ? 'Open Balance Checker →' : '打开对账核对器 →'; ?></a>
    </div>

    <div class="tool-card">
      <div>
        <span class="tool-badge">KYC / POA</span>
        <h2><?php echo $is_en ? '🏠 Free Online KYC Proof of Address &amp; Utility Bill Checker' : '🏠 免费在线 KYC 地址证明与水电账单合规检查器'; ?></h2>
        <p><?php echo $is_en
          ? 'Check 90-day/180-day recency windows and 6 essential KYC Proof of Address layout elements for utility bills and bank statements.'
          : '一键核验账单 90 天/180 天有效期与 6 项核心 KYC 地址证明要素，辅助自检水电账单与银行对账单合规完整度。'; ?></p>
      </div>
      <a class="tool-cta" href="<?php echo esc_url(home_url('/poa-tool/')); ?>"><?php echo $is_en ? 'Open POA Checker →' : '打开 POA 检查器 →'; ?></a>
    </div>
  </div>

  <div class="tools-cats">
    <h3><?php echo $is_en ? 'Related Document Template Categories' : '关联文档模板分类推荐'; ?></h3>
    <div class="tools-cat-links">
      <a href="<?php echo esc_url(home_url('/resource-category/passport/')); ?>"><?php echo $is_en ? 'Passports' : '护照模板'; ?></a>
      <a href="<?php echo esc_url(home_url('/resource-category/id-card/')); ?>"><?php echo $is_en ? 'ID Cards' : 'ID卡模板'; ?></a>
      <a href="<?php echo esc_url(home_url('/resource-category/driver-license/')); ?>"><?php echo $is_en ? 'Driver Licenses' : '驾照模板'; ?></a>
      <a href="<?php echo esc_url(home_url('/resource-category/bank-statement/')); ?>"><?php echo $is_en ? 'Bank Statements' : '银行账单'; ?></a>
      <a href="<?php echo esc_url(home_url('/resource-category/utility-bill/')); ?>"><?php echo $is_en ? 'Utility Bills' : '水电账单'; ?></a>
      <a href="<?php echo esc_url(home_url('/resource-category/income-document/')); ?>"><?php echo $is_en ? 'Income &amp; Deposit Proof' : '收入及存款证明'; ?></a>
      <a href="<?php echo esc_url(home_url('/resource-category/bank-statement/')); ?>"><?php echo $is_en ? 'Finance &amp; Invoices' : '财务与发票单据'; ?></a>
      <a href="<?php echo esc_url(home_url('/templates/')); ?>"><?php echo $is_en ? 'Country × Type Matrix' : '国家 × 类型专题'; ?></a>
    </div>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Filzra Free Online Document & Compliance Tools",
  "url": "<?php echo esc_url(home_url('/tools/')); ?>",
  "mainEntity": {
    "@type": "ItemList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Passport MRZ Parser & Checksum Validator",
        "url": "<?php echo esc_url(home_url('/mrz-tool/')); ?>"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Commercial Invoice Generator",
        "url": "<?php echo esc_url(home_url('/invoice-tool/')); ?>"
      },
      {
        "@type": "ListItem",
        "position": 3,
        "name": "IBAN & SWIFT/BIC Validator",
        "url": "<?php echo esc_url(home_url('/iban-tool/')); ?>"
      },
      {
        "@type": "ListItem",
        "position": 4,
        "name": "Document Size & DPI Pixel Calculator",
        "url": "<?php echo esc_url(home_url('/dpi-tool/')); ?>"
      },
      {
        "@type": "ListItem",
        "position": 5,
        "name": "Bank Statement Balance Checker",
        "url": "<?php echo esc_url(home_url('/balance-tool/')); ?>"
      },
      {
        "@type": "ListItem",
        "position": 6,
        "name": "KYC Proof of Address & Utility Bill Checker",
        "url": "<?php echo esc_url(home_url('/poa-tool/')); ?>"
      }
    ]
  }
}
</script>

<?php
get_footer();
