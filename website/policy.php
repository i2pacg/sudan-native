<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!preg_match('~^/(ar/)?(privacy|terms)$~', $path, $route)) {
    http_response_code(404);
    exit;
}
$arabic = $route[1] !== '';
$policy = $route[2];
$privacy = $policy === 'privacy';
$title = $privacy ? ($arabic ? 'الخصوصية' : 'Privacy') : ($arabic ? 'شروط الاستخدام' : 'Terms of use');
$site = 'https://sudan-native.ibrahimomer.net';
?>
<!doctype html>
<html lang="<?= $arabic ? 'ar' : 'en' ?>" dir="<?= $arabic ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?> | Sudan Native</title>
  <meta name="author" content="Ibrahim Omer">
  <meta name="theme-color" content="#fffcf8">
  <link rel="canonical" href="<?= $site . $path ?>">
  <link rel="alternate" hreflang="en" href="<?= $site ?>/<?= $policy ?>">
  <link rel="alternate" hreflang="ar" href="<?= $site ?>/ar/<?= $policy ?>">
  <link rel="icon" href="/mark.svg">
  <link rel="stylesheet" href="/fonts.css">
  <style>
    :root { font: 16px/1.75 Montserrat, Cairo, sans-serif; color: #241d18; background: #fffcf8 }
    body { margin: auto; width: min(88%, 46rem) }
    header, footer { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.2rem 0 }
    header { border-bottom: 1px solid #39261a30 }
    footer { border-top: 1px solid #39261a30; margin-bottom: 1rem; font-size: .95rem }
    a { color: #953b1c; text-underline-offset: .25em }
    a:hover { color: #241d18 }
    .brand { display: flex; align-items: center; gap: .55rem; text-decoration: none; font-size: 1.2rem; letter-spacing: -.055em; color: #241d18 }
    strong { color: #a34220 }
    .language { border: 1px solid #52351e50; border-radius: 30px; padding: .3rem 1rem; text-decoration: none; color: inherit }
    main { margin: clamp(2rem,6vw,4.5rem) 0 }
    h1 { font-size: clamp(2rem,6vw,3.25rem); line-height: 1.2; letter-spacing: -.04em; margin: 0 0 1.8rem }
    html[lang="ar"] h1 { letter-spacing: normal; line-height: 1.5 }
    main:lang(ar) { font-size: 1.15rem; line-height: 1.9 }
    p { margin: 1.2em 0 }
  </style>
</head>
<body>
  <header>
    <a class="brand" href="<?= $arabic ? '/ar' : '/' ?>" dir="ltr" lang="en" aria-label="Sudan Native">
      <img src="/mark.svg" width="44" height="44" alt=""><span>sudan<strong>NATIVE</strong></span>
    </a>
    <?php if ($arabic): ?>
    <a class="language" lang="en" href="/<?= $policy ?>">English</a>
    <?php else: ?>
    <a class="language" lang="ar" href="/ar/<?= $policy ?>">العربية</a>
    <?php endif ?>
  </header>
  <main>
    <h1><?= $title ?></h1>
    <?php if ($privacy && $arabic): ?>
    <p>أول ما تفتح المساعد، ممكن يتصل بقاموس إبراهيم عمر في الموقع دا، حتى قبل ما تسأل. الاتصال براهو ما برسل أي كلمة للبحث.</p>
    <p>لما تسأل عن معنى كلمة أو تعبير، المساعد برسل للقاموس الكلمة أو التعبير بس عشان يجيب المعنى وأمثلة. خلّي بياناتك الشخصية برّة البحث. القاموس بستخدم الكلمة في الذاكرة لحدي ما يرد، وبعد داك ما بحتفظ بيها. ما في حسابات ولا سجل بحث ولا تتبّع للاستخدام.</p>
    <p>شركة الاستضافة ممكن تسجّل وقت الاتصال وحالة الرد وعنوان <bdi>IP</bdi> بتاع جهازك أو خادم المساعد، حسب الاتصال جا من وين. الشركة هي البتحدّد مدّة حفظ السجلات دي. كلمات البحث ما بتظهر في الرابط.</p>
    <p>ممكن تفصل القاموس وتواصل كلامك بالسوداني عادي. سياسة الخصوصية وإعدادات حسابك في المساعد بتنطبق على محادثاتك وملفاتك.</p>
    <p>الإيميلات في أمثلة الموقع من خيالنا. لو داير تسأل عن إيميلاتك، اربط <bdi>Gmail</bdi> بالمساعد.</p>
    <?php elseif ($privacy): ?>
    <p>Your assistant may connect to Ibrahim Omer’s dictionary on this site when it starts, even before you ask a question. Connecting alone sends no search terms.</p>
    <p>When you ask about an expression, your assistant sends the word or phrase for meanings and examples. Keep personal details out of it. The dictionary processes it in memory and discards it after the request. It has no accounts, search history or analytics.</p>
    <p>Our hosting provider may log the connection time, response status and IP address of your device or your assistant’s server, depending on which connects. The provider sets how long it keeps those logs. Search terms stay out of the URL.</p>
    <p>You can disconnect the dictionary and keep speaking Sudanese. Your assistant’s privacy policy and account controls apply to your conversations and files.</p>
    <p>The examples on this site use fictional emails. To ask about your own inbox, connect Gmail through your assistant.</p>
    <?php elseif ($arabic): ?>
    <p><strong>ترخيص سودان نيتف للاستخدام غير التجاري وشروط الاستخدام، الإصدار 1.0</strong></p>
    <p>يُسمح باستخدام سودان نيتف ونسخه وتعديله ومشاركته، بما في ذلك التعليمات والمراجع والأعمال الفنية، لأغراض غير تجارية فقط. يجب إرفاق هذا الإشعار وهذه الشروط بكل نسخة، وتوضيح أي تعديلات أُجريت عليها، وتوزيع النسخ المعدّلة بموجب الشروط نفسها فقط.</p>
    <p>باستخدامك الإضافة، توافق على قصر استخدامها واستخدام النتائج التي تحصل عليها من خلالها على الأغراض غير التجارية. لا يجوز استخدام الإضافة أو نسخها المعدّلة أو نتائجها لتحقيق مكاسب مالية أو مزايا تجارية، بصورة مباشرة أو غير مباشرة. يشمل ذلك العمل بأجر، والأعمال التي تُسلّم للعملاء، وإعادة البيع، والإعلانات، والمحتوى الذي يدرّ دخلاً، ودمج الإضافة في منتجات أو خدمات تجارية. ويُحظر أيضاً تقديم الإضافة مجاناً ضمن عرض مدفوع.</p>
    <p>القيد المفروض على استخدام النتائج هو شرط من شروط الاستخدام، ولا يعني ادّعاء ملكية مدخلاتك أو المحتوى الناتج أو اللغة العربية السودانية. لا تقيّد هذه الشروط أي حقوق يمنحك إياها القانون الساري بمعزل عن هذا الترخيص. جميع الحقوق الأخرى محفوظة.</p>
    <p>تُقدّم الإضافة كما هي، من دون أي ضمانات، في حدود ما يسمح به القانون.</p>
    <?php else: ?>
    <p><strong>Sudan Native Noncommercial License and Terms of Use 1.0</strong></p>
    <p>Permission is granted to use, copy, modify and share Sudan Native, including its instructions, references and artwork, solely for noncommercial purposes. Keep this notice and these terms with every copy, identify any changes, and distribute modified copies only under these terms.</p>
    <p>As a condition of using Sudan Native, you agree to use it and the results you obtain with it solely for noncommercial purposes. You may not use the plugin, modified versions or results for direct or indirect financial gain or commercial advantage, including paid work, client deliverables, resale, advertising, monetized content or integration into commercial products or services. Giving the plugin away as part of a paid offering is also prohibited.</p>
    <p>The restriction on results is a term of use. It does not claim ownership of your input, the generated output or the Sudanese Arabic language. These terms do not restrict rights you have under applicable law independently of this license. All other rights are reserved.</p>
    <p>The plugin is provided as is, without warranties to the extent allowed by law.</p>
    <?php endif ?>
  </main>
  <footer>
    <?php if ($privacy): ?>
    <a href="<?= $arabic ? '/ar/terms' : '/terms' ?>"><?= $arabic ? 'شروط الاستخدام' : 'Terms of use' ?></a>
    <?php else: ?>
    <a href="<?= $arabic ? '/ar/privacy' : '/privacy' ?>"><?= $arabic ? 'الخصوصية' : 'Privacy' ?></a>
    <?php endif ?>
    <a href="https://ibrahimomer.net/about"><?= $arabic ? 'الدعم' : 'Support' ?></a>
  </footer>
</body>
</html>
