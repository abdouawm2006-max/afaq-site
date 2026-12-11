<?php
require_once __DIR__ . '/config.php';
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#171c3a">
<meta name="description" content="نادي آفاق العلمي بجامعة قسنطينة 2 — التسويق الرقمي، صناعة المحتوى، الابتكار والمؤسسات الناشئة.">
<title>AFAQ CLUB | نادي آفاق العلمي — جامعة قسنطينة 2</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
  /* 3D AFAQ logo animation: dawn on a new horizon */
  .hero-visual { min-width: 0; display: flex; justify-content: center; }
  .afaq-stage {
    position: relative; direction: ltr; width: 100%; max-width: 540px; aspect-ratio: 1;
    overflow: hidden; border-radius: 32px; perspective: 1100px; container-type: inline-size;
    border: 1px solid rgba(160,195,255,.16);
    background: linear-gradient(180deg, #040818 0%, #0a1638 55%, #1b2c66 100%);
    box-shadow: 0 30px 80px rgba(3,8,30,.55);
  }
  .star { position: absolute; border-radius: 50%; background: #fff; animation: twinkle 4s ease-in-out infinite; }
  @keyframes twinkle { 50% { opacity: .12; } }
  .dawn {
    position: absolute; left: -35%; width: 170%; top: 78%; height: 170%; border-radius: 50%;
    background: radial-gradient(ellipse at 50% 0%, #16306e 0%, #071030 22%, #040818 45%);
    border-top: 2px solid #ffd58a;
    box-shadow: 0 -6px 30px rgba(255,190,105,.65), 0 -30px 90px rgba(94,150,255,.45);
  }
  .afaq-world { position: absolute; inset: 0; transform-style: preserve-3d; transition: transform .4s ease-out; }
  .afaq-world > * { position: absolute; left: 50%; top: 46%; }
  .orbit-path {
    width: 72cqw; height: 72cqw; margin: -36cqw 0 0 -36cqw; border-radius: 50%;
    border: 1px solid rgba(255,213,138,.7); transform: rotateX(74deg);
  }
  .halo {
    width: 66cqw; height: 66cqw; margin: -33cqw 0 0 -33cqw; border-radius: 50%;
    background: radial-gradient(circle, rgba(105,160,255,.55), transparent 62%);
    transform: translateZ(-60px); animation: breathe 5s ease-in-out infinite;
  }
  @keyframes breathe { 50% { opacity: .55; } }
  .medal {
    width: 34cqw; height: 34cqw; margin: -17cqw 0 0 -17cqw;
    transform-style: preserve-3d; animation: sway 7s ease-in-out infinite alternate;
  }
  @keyframes sway {
    from { transform: translateY(-1.5cqw) rotateY(-32deg); }
    to   { transform: translateY(1.5cqw) rotateY(32deg); }
  }
  .medal i, .medal div { position: absolute; inset: 0; border-radius: 50%; }
  .medal i { background: linear-gradient(135deg, #ffe7b5, #8a5a1e 50%, #ffd58a); }
  .medal .face { overflow: hidden; background: var(--navy); }
  .face img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.025); }
  .face::after {
    content: ""; position: absolute; inset: 0;
    background: linear-gradient(110deg, transparent 40%, rgba(255,255,255,.35) 50%, transparent 60%);
    transform: translateX(-100%); animation: shine 7s ease-in-out infinite;
  }
  @keyframes shine { 60% { transform: translateX(-100%); } 90%, 100% { transform: translateX(100%); } }
  .field-chip {
    direction: rtl; white-space: nowrap; display: flex; align-items: center; gap: 1.6cqw;
    padding: 1.5cqw 2.8cqw; border-radius: 99px; color: #fff;
    background: linear-gradient(160deg, rgba(70,100,180,.92), rgba(14,28,70,.92));
    border: 1px solid rgba(255,255,255,.28);
    font: 700 3.1cqw 'Tajawal', sans-serif;
  }
  .field-chip::before {
    content: ""; width: 1.6cqw; height: 1.6cqw; border-radius: 50%;
    background: var(--c); box-shadow: 0 0 10px var(--c);
  }
  .afaq-caption {
    position: absolute; bottom: 5cqw; left: 0; right: 0; text-align: center; direction: rtl;
    color: #fff; font: 800 4.2cqw 'Tajawal', sans-serif;
  }
  .afaq-caption small {
    display: block; direction: ltr; margin-top: 1cqw; color: #ffd58a;
    font: 600 2.2cqw 'DM Sans', sans-serif;
  }
  @media (prefers-reduced-motion: reduce) {
    .medal, .halo, .star, .face::after { animation: none; }
  }
</style>
<style id="afaq-theme">
  /* Colours taken from the club logo: navy, orange, white */
  :root { --navy: #171c3a; --navy-2: #222850; --orange: #f08429; --white: #fff; --muted: #d5d8e6; }
  html, body, main, header, .footer { background: var(--navy) !important; color: var(--white) !important; }
  .noise { display: none !important; }
  section, .metrics { background: transparent !important; }
  section::before, section::after, body::before, body::after { background: none !important; }
  h1, h2, h3, label, .brand, .brand-name, .footer-title, .faculty, .check { color: var(--white) !important; }
  p, li, small, .hint, .navlinks a, .footer-links a, .metric span, .micro-proof span, .copyright { color: var(--muted) !important; }
  .gradient { background: none !important; color: var(--orange) !important; -webkit-text-fill-color: var(--orange) !important; }
  .kicker, .eyebrow, .metric strong, .card-icon, .about-seal, .faculty span, .check b { color: var(--orange) !important; }
  .metric-panel, .card, .faculty, .step, .cta-panel, .register-note, .form-card, .about-visual {
    background: var(--navy-2) !important; border: 1px solid rgba(255,255,255,.14) !important; }
  .card-icon, .faculty span, .about-seal, .eyebrow { background: var(--navy) !important; border-color: var(--orange) !important; }
  .btn, .brandmark { background: var(--orange) !important; border-color: var(--orange) !important; color: var(--navy) !important; }
  .btn.secondary { background: transparent !important; border: 1px solid var(--white) !important; color: var(--white) !important; }
  .pulse, .micro-proof i { background: var(--orange) !important; }
  input, select, option { background: var(--navy) !important; color: var(--white) !important; border-color: rgba(255,255,255,.28) !important; }
  input:focus, select:focus { outline: 2px solid var(--orange) !important; }
  #statusMessage { color: var(--orange) !important; }

  /* animation */
  .afaq-stage { background: var(--navy) !important; border-color: rgba(255,255,255,.18); }
  .dawn { background: var(--navy-2); border-top-color: var(--orange);
    box-shadow: 0 -6px 30px color-mix(in srgb, var(--orange) 60%, transparent); }
  .orbit-path { border-color: var(--orange); }
  .halo { background: radial-gradient(circle, color-mix(in srgb, var(--orange) 45%, transparent), transparent 62%); }
  .medal i { background: var(--white); }
  .field-chip { background: var(--navy-2); border-color: var(--orange); --c: var(--orange) !important; }
  .field-chip::before { background: var(--orange); box-shadow: 0 0 10px var(--orange); }
  .afaq-caption small { color: var(--orange) !important; }

  .hp-field{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
  .afaq-stage{cursor:grab}.afaq-stage:active{cursor:grabbing}
  .afaq-stage.animation-off .medal,.afaq-stage.animation-off .halo,
  .afaq-stage.animation-off .star,.afaq-stage.animation-off .face::after{animation-play-state:paused!important}
</style>
</head>
<body>
<div class="noise" aria-hidden="true"></div>

<header>
  <div class="container nav">
    <a class="brand" href="#home">
      <span class="brandmark">AF</span>
      <span class="brand-name">نادي آفاق العلمي<small>AFAQ SCIENTIFIC CLUB</small></span>
    </a>
    <nav class="navlinks" id="navLinks">
      <a href="#about">من نحن</a>
      <a href="#pillars">رؤيتنا</a>
      <a href="#concepts">التخصصات</a>
      <a href="#journey">رحلتك معنا</a>
      <a href="#register">التسجيل</a>
    </nav>
    <div class="navright">
      <a class="btn" href="#register">انضم إلى آفاق <span>↙</span></a>
      <button class="menu" id="menuBtn" aria-label="فتح القائمة">☰</button>
    </div>
  </div>
</header>

<main id="home">

<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow"><i class="pulse"></i> نادي طلابي مالي واقتصادي وتجاري ورقمي بجامعة قسنطينة 2</span>
      <h1>آفاق —<br><span class="gradient">بصمتك الرقمية تصنع الأثر.</span></h1>
      <p>نادي آفاق العلمي هو نادٍ وتجمّع طلابي بجامعة قسنطينة 2، يهتم بالمجالات المالية والاقتصادية والتجارية والرقمية، ويعمل على تطوير مهارات الطلبة في التسويق الرقمي وصناعة المحتوى والابتكار والمؤسسات الناشئة، إلى جانب تبادل الخبرات وتعلّم المهارات الناعمة.</p>
      <div class="hero-actions">
        <a class="btn" href="#register">ابدأ رحلتك معنا <span>←</span></a>
        <a class="btn secondary" href="#about">اكتشف النادي</a>
      </div>
      <div class="micro-proof">
        <span><i></i> تعلّم وتكوين</span>
        <span><i></i> تبادل الخبرات</span>
        <span><i></i> ابتكار ومبادرة</span>
      </div>
    </div>

    <div class="hero-visual">
      <div class="afaq-stage" role="img" aria-label="شعار آفاق ثلاثي الأبعاد تدور حوله تخصصات النادي">
        <div class="dawn"></div>
        <div class="afaq-world">
          <span class="orbit-path"></span><span class="halo"></span>
          <div class="medal">
            <i style="transform:translateZ(-7px)"></i><i style="transform:translateZ(-5px)"></i><i style="transform:translateZ(-3px)"></i><i style="transform:translateZ(-1px)"></i><i style="transform:translateZ(1px)"></i><i style="transform:translateZ(3px)"></i><i style="transform:translateZ(5px)"></i><i style="transform:translateZ(7px)"></i>
            <div class="face" style="transform:translateZ(9px)"><img src="data:image/jpeg;base64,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" alt=""></div>
          </div>
          <span class="field-chip" style="--c:#5ee7ff">الابتكار</span>
          <span class="field-chip" style="--c:#ffd58a">ريادة الأعمال</span>
          <span class="field-chip" style="--c:#ff9d7a">الإبداع</span>
          <span class="field-chip" style="--c:#c9a2ff">القيادة</span>
          <span class="field-chip" style="--c:#ff8fc3">المعرفة</span>
          <span class="field-chip" style="--c:#7df0a8">التعاون</span>
        </div>
        <div class="afaq-caption">تخصصات مختلفة، وآفاق مشتركة<small>AFAQ SCIENTIFIC CLUB</small></div>
      </div>
    </div>
  </div>
</section>

<div class="container metrics">
  <div class="metric-panel">
    <div class="metric"><strong>01</strong><span>ابدأ بفكرة</span></div>
    <div class="metric"><strong>∞</strong><span>تعلّم بلا حدود</span></div>
    <div class="metric"><strong>ONE</strong><span>مجتمع واحد بطموحات كثيرة</span></div>
  </div>
</div>

<section id="about">
  <div class="container about-layout">
    <div class="about-visual reveal"><div class="about-seal">AFAQ</div></div>
    <div class="about-copy reveal">
      <span class="kicker">WHO WE ARE</span>
      <h2>نؤمن أن المعرفة<br>والخبرة تصنعان النجاح.</h2>
      <p>نادي آفاق العلمي تجمع طلابي في جامعة قسنطينة 2، ذو مجال مالي واقتصادي وتجاري ورقمي. يهدف إلى تطوير قدرات الطلبة في التسويق الرقمي وصناعة المحتوى والابتكار والمؤسسات الناشئة، كما يساهم في تبادل المعارف والخبرات وبناء شبكة علاقات وتعلّم المهارات الناعمة الحياتية والاجتماعية.</p>
      <div class="checks">
        <div class="check"><b>✓</b> تكوين وتدريب في مجالات رقمية واقتصادية</div>
        <div class="check"><b>✓</b> تبادل الخبرات والمعارف وبناء شبكة علاقات</div>
        <div class="check"><b>✓</b> مشاركة في فعاليات ومسابقات ومعارض جامعية ووطنية</div>
      </div>
      <a class="btn secondary" href="#pillars">اكتشف ما نؤمن به ←</a>
    </div>
  </div>
</section>

<section id="pillars">
  <div class="container">
    <div class="section-head reveal">
      <span class="kicker">OUR PILLARS</span>
      <h2>مجالات نطوّر فيها مهاراتك</h2>
      <p>نركّز على المهارات والمعارف التي تدعم مسارك العلمي والشخصي والمهني.</p>
    </div>
    <div class="cards">
      <article class="card reveal"><div class="card-icon">✧</div><h3>التسويق الرقمي</h3><p>تطوير مهارات الطلبة في التسويق الرقمي وفهم أدواته وتطبيقاته.</p></article>
      <article class="card reveal"><div class="card-icon">⌘</div><h3>صناعة المحتوى</h3><p>تعلّم إعداد وصناعة محتوى إعلامي وإبداعي هادف.</p></article>
      <article class="card reveal"><div class="card-icon">◇</div><h3>الابتكار والمؤسسات الناشئة</h3><p>تشجيع الأفكار المبتكرة والتعرّف على عالم المؤسسات الناشئة.</p></article>
      <article class="card reveal"><div class="card-icon">◎</div><h3>ريادة الأعمال والتجارة الإلكترونية</h3><p>ورشات وتدريبات تطبيقية في ريادة الأعمال والتجارة الإلكترونية.</p></article>
      <article class="card reveal"><div class="card-icon">↗</div><h3>البحث العلمي وتحليل البيانات</h3><p>التعرّف على منهجيات البحث العلمي وتحليل البيانات وتطوير المشاريع الطلابية.</p></article>
      <article class="card reveal"><div class="card-icon">∞</div><h3>المهارات الناعمة</h3><p>تنمية المهارات الحياتية والاجتماعية والتواصل والعمل ضمن فريق.</p></article>
    </div>
  </div>
</section>

<section class="faculties" id="concepts">
  <div class="container">
    <div class="section-head reveal">
      <span class="kicker">THE SPIRIT OF AFAQ</span>
      <h2>أنشطة وفعاليات نادي آفاق</h2>
      <p>فرص للتعلّم والتطبيق والمشاركة وتوسيع شبكة العلاقات.</p>
    </div>
    <div class="faculty-grid" id="conceptGrid">
      <div class="faculty reveal"><span>01</span> ورشات ودورات تكوينية</div>
      <div class="faculty reveal"><span>02</span> البحث العلمي والابتكار</div>
      <div class="faculty reveal"><span>03</span> المسابقات والتظاهرات العلمية</div>
      <div class="faculty reveal"><span>04</span> التسويق الرقمي وصناعة المحتوى</div>
      <div class="faculty reveal"><span>05</span> ريادة الأعمال والتجارة الإلكترونية</div>
      <div class="faculty reveal"><span>06</span> أنشطة مشتركة مع نوادٍ علمية</div>
    </div>
  </div>
</section>

<section id="journey">
  <div class="container">
    <div class="section-head reveal">
      <span class="kicker">YOUR JOURNEY</span>
      <h2>من الفضول إلى صناعة الأثر</h2>
      <p>انضم إلى النادي، تعلّم مهارات جديدة، وشارك في الأنشطة والفعاليات الطلابية.</p>
    </div>
    <div class="journey">
      <article class="step reveal"><h3>اكتشف</h3><p>اكتشف مجالات النادي وأنشطته وفرص التكوين المتاحة.</p></article>
      <article class="step reveal"><h3>شارك</h3><p>شارك في الورشات والدورات التكوينية التفاعلية.</p></article>
      <article class="step reveal"><h3>طوّر</h3><p>طوّر مهاراتك في التسويق الرقمي وصناعة المحتوى والبحث العلمي.</p></article>
      <article class="step reveal"><h3>اصنع أثراً</h3><p>شارك في المسابقات والمعارض والملتقيات الجامعية والوطنية.</p></article>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container">
    <div class="cta-panel reveal">
      <div>
        <span class="kicker">YOUR NEXT CHAPTER</span>
        <h2>فكرتك قد تكون بداية شيء كبير.</h2>
        <p>انضم، تعلّم، شارك معرفتك ومهارتك، واستفد من تجارب زملائك. طموحنا إعداد طالب مبتكر ومبدع يمتلك كفاءات تدعم نجاحه الشخصي والمهني.</p>
      </div>
      <a class="btn" href="#register">انضم إلى مجتمع آفاق ←</a>
    </div>
  </div>
</section>

<section class="register" id="register">
  <div class="container">
    <div class="section-head reveal">
      <span class="kicker">JOIN AFAQ</span>
      <h2>انضم إلى نادي آفاق</h2>
      <p>أدخل بياناتك بدقة. الصورة الشخصية اختيارية.</p>
    </div>
    <div class="register-layout">
      <aside class="register-note reveal">
        <h3>خطوتك الأولى نحو آفاق جديدة</h3>
        <p>املأ الاستمارة لتقديم طلب الانضمام إلى النادي.</p>
        <ul>
          <li>استخدم بريداً إلكترونياً ورقم هاتف صحيحين.</li>
          <li>اختر الكلية والسنة الدراسية بدقة.</li>
          <li>يمكنك تحديث بياناتك لاحقاً من نفس المتصفح.</li>
          <li>الصورة الشخصية اختيارية.</li>
        </ul>
      </aside>
      <form class="form-card reveal" id="registerForm" action="register.php" method="post" enctype="multipart/form-data">
        <h3>استمارة العضوية</h3>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="hp-field" aria-hidden="true"><label>اترك هذا الحقل فارغاً<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <p>الحقول المشار إليها بعلامة * مطلوبة.</p>
        <div id="statusMessage" role="status" aria-live="polite"><?php
        if (!empty($_SESSION['form_message'])) {
            $m = $_SESSION['form_message'];
            echo '<span style="color:' . (!empty($m['ok']) ? '#7df0a8' : '#ff9d7a') . '">' . e($m['text']) . '</span>';
            unset($_SESSION['form_message']);
        } else echo 'أدخل بياناتك لإرسال طلب الانضمام.';
        ?></div>
        <div class="form-grid">
          <div class="field"><label for="firstName">الاسم *</label><input id="firstName" name="firstName" required maxlength="80" autocomplete="given-name"></div>
          <div class="field"><label for="lastName">اللقب *</label><input id="lastName" name="lastName" required maxlength="80" autocomplete="family-name"></div>
          <div class="field"><label for="email">البريد الإلكتروني *</label><input id="email" name="email" type="email" required maxlength="190" autocomplete="email"></div>
          <div class="field"><label for="phone">رقم الهاتف *</label><input id="phone" name="phone" type="tel" pattern="[0-9+\s\-]{8,20}" required maxlength="20" autocomplete="tel"></div>
          <div class="field"><label for="faculty">مجال الاهتمام *</label>
            <select id="faculty" name="faculty" required>
              <option value="">اختر مجال اهتمامك</option>
              <option value="التسويق الرقمي">التسويق الرقمي</option>
              <option value="صناعة المحتوى">صناعة المحتوى</option>
              <option value="ريادة الأعمال والمؤسسات الناشئة">ريادة الأعمال والمؤسسات الناشئة</option>
              <option value="التجارة الإلكترونية">التجارة الإلكترونية</option>
              <option value="البحث العلمي وتحليل البيانات">البحث العلمي وتحليل البيانات</option>
              <option value="المهارات الناعمة">المهارات الناعمة</option>
            </select>
          </div>
          <div class="field"><label for="academicYear">السنة الدراسية *</label>
            <select id="academicYear" name="academicYear" required>
              <option value="">اختر السنة</option>
              <option value="السنة الأولى">السنة الأولى</option>
              <option value="السنة الثانية">السنة الثانية</option>
              <option value="السنة الثالثة">السنة الثالثة</option>
              <option value="السنة الرابعة">السنة الرابعة</option>
              <option value="السنة الخامسة">السنة الخامسة</option>
              <option value="ماستر 1">ماستر 1</option>
              <option value="ماستر 2">ماستر 2</option>
              <option value="دكتوراه">دكتوراه</option>
            </select>
          </div>
          <div class="field full">
            <label for="photo">الصورة الشخصية (اختياري)</label>
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
            <div class="hint">JPG أو PNG أو WEBP — الحد الأقصى 5 ميغابايت.</div>
            <img id="photoPreview" class="photo-preview" alt="معاينة الصورة الشخصية">
          </div>
        </div>
        <button class="btn submit" type="submit" id="submitButton">إرسال طلب التسجيل ←</button>
      </form>
    </div>
  </div>
</section>
</main>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="brand" href="#home"><span class="brandmark">AF</span><span class="brand-name">نادي آفاق العلمي<small>AFAQ SCIENTIFIC CLUB</small></span></a>
        <p>نادي آفاق العلمي — جامعة قسنطينة 2. بصمتك الرقمية تصنع الأثر.</p>
      </div>
      <div>
        <div class="footer-title">روابط سريعة</div>
        <div class="footer-links"><a href="#about">من نحن</a><a href="#pillars">رؤيتنا</a><a href="#concepts">التخصصات</a><a href="#journey">رحلتك معنا</a></div>
      </div>
      <div>
        <div class="footer-title">تواصل معنا</div><p>جامعة قسنطينة 2 — المدينة الجديدة علي منجلي</p><p>من الأحد إلى الخميس</p>
        <div class="footer-links"><a href="https://www.instagram.com/afaqclub2/" target="_blank" rel="noopener">Instagram ↗</a><a href="mailto:afaqclub8@gmail.com">afaqclub8@gmail.com ↗</a><a href="https://6a0c34178a8a9.site123.me/" target="_blank" rel="noopener">الموقع التعريفي ↗</a><a href="#register">التسجيل في النادي</a></div>
      </div>
    </div>
    <div class="copyright"><span>© <span id="year"></span> AFAQ Club — جميع الحقوق محفوظة.</span><span>فكّر أبعد. تعلّم أكثر. اصنع أثراً.</span></div>
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
