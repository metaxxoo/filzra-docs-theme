<?php
/**
 * Template Name: MRZ Generator & Validator Tool
 * Description: Free client-side ICAO 9303 TD3 MRZ check digit calculator and test generator.
 */

get_header();
?>

<style>
.mrz-tool-wrap { max-width: 1020px; margin: 36px auto; padding: 0 20px; }
.mrz-hero { background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%); color: #fff; padding: 36px 32px; border-radius: 14px; margin-bottom: 28px; }
.mrz-hero h1 { margin: 0 0 10px 0; font-size: 26px; line-height: 1.35; color: #fff; }
.mrz-hero p { margin: 0; color: #cbd5e1; font-size: 15px; line-height: 1.6; }
.mrz-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
@media (max-width: 768px) { .mrz-grid { grid-template-columns: 1fr; } }
.mrz-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(15,23,42,0.04); }
.mrz-card h2 { margin: 0 0 18px 0; font-size: 18px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
.mrz-field { margin-bottom: 14px; }
.mrz-field label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 5px; }
.mrz-field input, .mrz-field select { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; color: #0f172a; box-sizing: border-box; text-transform: uppercase; }
.mrz-field input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
.mrz-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.mrz-output-box { background: #0f172a; color: #34d399; font-family: 'Courier New', Consolas, monospace; font-size: 15px; line-height: 1.7; padding: 18px; border-radius: 8px; overflow-x: auto; letter-spacing: 1px; margin-bottom: 14px; word-break: break-all; }
.mrz-btn-row { display: flex; gap: 10px; flex-wrap: wrap; }
.mrz-btn { background: #10b981; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s; }
.mrz-btn:hover { background: #059669; }
.mrz-btn-sec { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
.mrz-btn-sec:hover { background: #e2e8f0; }
.mrz-textarea { width: 100%; min-height: 76px; font-family: 'Courier New', Consolas, monospace; font-size: 14px; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; text-transform: uppercase; }
.mrz-status { margin-top: 12px; padding: 12px 14px; border-radius: 8px; font-size: 14px; display: none; }
.mrz-status.ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; display: block; }
.mrz-status.err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; display: block; }
.mrz-info-section { margin-top: 28px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; color: #334155; line-height: 1.75; }
.mrz-info-section h2 { margin-top: 0; font-size: 18px; color: #0f172a; }
</style>

<div class="mrz-tool-wrap">
  <div class="mrz-hero">
    <h1>🛠️ 在线 ICAO 9303 护照 MRZ 机读码生成与校验工具</h1>
    <p>完全在本地浏览器运行（零数据上传），支持 TD3 标准两行 44 位护照机读码（Machine Readable Zone）的 Modulo 10 校验位计算与格式解析，专为 OCR 测试、UI 版式参考与 QA 联调打造。</p>
  </div>

  <div class="mrz-grid">
    <!-- Generator -->
    <div class="mrz-card">
      <h2>1. MRZ 机读码测试生成器 (TD3 标准)</h2>
      <div class="mrz-row-2">
        <div class="mrz-field">
          <label for="mrz-country">签发国家代码 (3位 ISO)</label>
          <input id="mrz-country" type="text" maxlength="3" value="USA" />
        </div>
        <div class="mrz-field">
          <label for="mrz-nat">持有人国籍代码 (3位 ISO)</label>
          <input id="mrz-nat" type="text" maxlength="3" value="USA" />
        </div>
      </div>
      <div class="mrz-row-2">
        <div class="mrz-field">
          <label for="mrz-surname">姓氏 (Surname)</label>
          <input id="mrz-surname" type="text" value="SMITH" />
        </div>
        <div class="mrz-field">
          <label for="mrz-given">名字 (Given Names)</label>
          <input id="mrz-given" type="text" value="JOHN MICHAEL" />
        </div>
      </div>
      <div class="mrz-row-2">
        <div class="mrz-field">
          <label for="mrz-docno">护照号码 (最多9位)</label>
          <input id="mrz-docno" type="text" maxlength="9" value="123456789" />
        </div>
        <div class="mrz-field">
          <label for="mrz-sex">性别 (Sex)</label>
          <select id="mrz-sex">
            <option value="M">M (Male)</option>
            <option value="F">F (Female)</option>
            <option value="<">&lt; (Unspecified)</option>
          </select>
        </div>
      </div>
      <div class="mrz-row-2">
        <div class="mrz-field">
          <label for="mrz-dob">出生日期 (YYMMDD)</label>
          <input id="mrz-dob" type="text" maxlength="6" value="900515" />
        </div>
        <div class="mrz-field">
          <label for="mrz-exp">有效期至 (YYMMDD)</label>
          <input id="mrz-exp" type="text" maxlength="6" value="300514" />
        </div>
      </div>
      <div class="mrz-output-box" id="mrz-output"></div>
      <div class="mrz-btn-row">
        <button type="button" class="mrz-btn" id="mrz-copy-btn">📋 复制两行 MRZ</button>
        <button type="button" class="mrz-btn mrz-btn-sec" id="mrz-random-btn">🎲 随机测试样本</button>
      </div>
    </div>

    <!-- Validator -->
    <div class="mrz-card">
      <h2>2. MRZ 机读码校验与字段解析</h2>
      <div class="mrz-field">
        <label for="mrz-verify-input">粘贴两行 TD3 机读码（每行 44 个字符）</label>
        <textarea id="mrz-verify-input" class="mrz-textarea" placeholder="P<USASMITH<<JOHN<MICHAEL<<<<<<<<<<<<<<<<<<<&#10;1234567897USA9005152M3005146<<<<<<<<<<<<<<08"></textarea>
      </div>
      <div class="mrz-btn-row">
        <button type="button" class="mrz-btn" id="mrz-verify-btn">✅ 立即校验校验位</button>
      </div>
      <div id="mrz-verify-result" class="mrz-status"></div>
    </div>
  </div>

  <div class="mrz-info-section">
    <h2>📖 关于 ICAO 9303 校验位算法与站内参考资源</h2>
    <p>国际民航组织（ICAO）Doc 9303 规定 TD3 标准护照底部机读区采用等宽 <code>OCR-B</code> 字体，使用固定加权系数 <code>7, 3, 1</code> 循环相乘后取模 10（Modulo 10）计算校验位。数字 <code>0–9</code> 取本值，字母 <code>A–Z</code> 依次对应 <code>10–35</code>，填充符 <code>&lt;</code> 计为 <code>0</code>。</p>
    <p>延伸阅读与设计参考：
      <a href="<?php echo esc_url(home_url('/global-passport-driver-license-mrz-layout-specifications/')); ?>">《全球护照与驾照证件版式结构科普：MRZ 机读码与排版设计规范》</a> |
      <a href="<?php echo esc_url(home_url('/resource-category/passport/')); ?>">浏览全部各国护照 PSD 设计参考模板</a>
    </p>
  </div>
</div>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "Filzra ICAO 9303 MRZ Generator & Validator",
  "url": "<?php echo esc_url(home_url('/mrz-tool/')); ?>",
  "applicationCategory": "DeveloperApplication",
  "operatingSystem": "All",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Free online ICAO 9303 TD3 passport MRZ generator and Modulo 10 check digit validator for OCR testing and layout design."
}
</script>

<script>
(function() {
  const weights = [7, 3, 1];
  function charVal(ch) {
    if (ch >= '0' && ch <= '9') return ch.charCodeAt(0) - 48;
    if (ch >= 'A' && ch <= 'Z') return ch.charCodeAt(0) - 55;
    return 0;
  }
  function calcCheck(str) {
    let sum = 0;
    for (let i = 0; i < str.length; i++) {
      sum += charVal(str[i]) * weights[i % 3];
    }
    return String(sum % 10);
  }
  function cleanMrz(str) {
    return (str || '').toUpperCase().replace(/[^A-Z0-9]/g, '<');
  }
  function padRight(str, len) {
    return (str + '<'.repeat(len)).slice(0, len);
  }

  function generate() {
    const country = padRight(cleanMrz(document.getElementById('mrz-country').value), 3);
    const nat = padRight(cleanMrz(document.getElementById('mrz-nat').value), 3);
    const surname = cleanMrz(document.getElementById('mrz-surname').value).replace(/<+/g, '<');
    const given = cleanMrz(document.getElementById('mrz-given').value).replace(/<+/g, '<');
    const docno = padRight(cleanMrz(document.getElementById('mrz-docno').value), 9);
    const sex = document.getElementById('mrz-sex').value || '<';
    const dob = padRight(cleanMrz(document.getElementById('mrz-dob').value), 6);
    const exp = padRight(cleanMrz(document.getElementById('mrz-exp').value), 6);

    const line1 = padRight('P<' + country + surname + '<<' + given, 44);
    const cDoc = calcCheck(docno);
    const cDob = calcCheck(dob);
    const cExp = calcCheck(exp);
    const personal = '<'.repeat(14);
    const cPers = calcCheck(personal);
    const composite = docno + cDoc + dob + cDob + exp + cExp + personal + cPers;
    const cFinal = calcCheck(composite);
    const line2 = docno + cDoc + nat + dob + cDob + sex + exp + cExp + personal + cPers + cFinal;

    document.getElementById('mrz-output').innerText = line1 + '\n' + line2;
    document.getElementById('mrz-verify-input').value = line1 + '\n' + line2;
  }

  ['mrz-country','mrz-nat','mrz-surname','mrz-given','mrz-docno','mrz-sex','mrz-dob','mrz-exp'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', generate);
  });

  document.getElementById('mrz-copy-btn').addEventListener('click', function() {
    const txt = document.getElementById('mrz-output').innerText;
    navigator.clipboard.writeText(txt).then(() => {
      this.innerText = '✅ 已复制!';
      setTimeout(() => this.innerText = '📋 复制两行 MRZ', 1800);
    });
  });

  document.getElementById('mrz-random-btn').addEventListener('click', function() {
    const samples = [
      ['GBR','GBR','TAYLOR','EMMA ROSE','533812904','F','940821','320820'],
      ['DEU','DEU','MUELLER','LUKAS','C01X00T47','M','881103','291102'],
      ['JPN','JPN','SATO','KENJI','TK1234567','M','920312','310311'],
      ['CAN','CAN','MARTIN','SOPHIE','GA458912','F','960130','330129']
    ];
    const s = samples[Math.floor(Math.random() * samples.length)];
    document.getElementById('mrz-country').value = s[0];
    document.getElementById('mrz-nat').value = s[1];
    document.getElementById('mrz-surname').value = s[2];
    document.getElementById('mrz-given').value = s[3];
    document.getElementById('mrz-docno').value = s[4];
    document.getElementById('mrz-sex').value = s[5];
    document.getElementById('mrz-dob').value = s[6];
    document.getElementById('mrz-exp').value = s[7];
    generate();
  });

  document.getElementById('mrz-verify-btn').addEventListener('click', function() {
    const raw = document.getElementById('mrz-verify-input').value.trim().toUpperCase().split(/\r?\n/).map(l => l.trim()).filter(Boolean);
    const box = document.getElementById('mrz-verify-result');
    if (raw.length < 2 || raw[0].length !== 44 || raw[1].length !== 44) {
      box.className = 'mrz-status err';
      box.innerHTML = '❌ 格式错误：标准 TD3 护照 MRZ 必须为 2 行，且每行恰好 44 个字符。';
      return;
    }
    const l2 = raw[1];
    const docOk = calcCheck(l2.slice(0,9)) === l2[9];
    const dobOk = calcCheck(l2.slice(13,19)) === l2[19];
    const expOk = calcCheck(l2.slice(21,27)) === l2[27];
    const finalOk = calcCheck(l2.slice(0,10) + l2.slice(13,20) + l2.slice(21,43)) === l2[43];
    if (docOk && dobOk && expOk && finalOk) {
      box.className = 'mrz-status ok';
      box.innerHTML = `✅ 全部 4 组校验位验证通过！<br>签发国: <b>${raw[0].slice(2,5)}</b> | 护照号: <b>${l2.slice(0,9).replace(/</g,'')}</b> | 出生: <b>${l2.slice(13,19)}</b> | 有效期: <b>${l2.slice(21,27)}</b>`;
    } else {
      box.className = 'mrz-status err';
      box.innerHTML = `⚠️ 校验未通过 — 护照号:${docOk?'OK':'ERR'} / 出生日期:${dobOk?'OK':'ERR'} / 有效期:${expOk?'OK':'ERR'} / 总校验位:${finalOk?'OK':'ERR'}`;
    }
  });

  generate();
})();
</script>

<?php get_footer(); ?>
