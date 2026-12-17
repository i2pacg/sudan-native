<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!preg_match('~^/(ar/)?(privacy|terms|dictionary)$~', $path, $route)) {
    http_response_code(404);
    exit;
}
$arabic = $route[1] !== '';
$page = $route[2];
$privacy = $page === 'privacy';
$title = match ($page) {
    'privacy' => $arabic ? 'الخصوصية' : 'Privacy',
    'terms' => $arabic ? 'شروط الاستخدام' : 'Terms of use',
    'dictionary' => $arabic ? 'قاموس سودان نيتف' : 'Sudan Native Dictionary',
};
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
  <link rel="alternate" hreflang="en" href="<?= $site ?>/<?= $page ?>">
  <link rel="alternate" hreflang="ar" href="<?= $site ?>/ar/<?= $page ?>">
  <?php if ($page === 'dictionary'): ?>
  <meta name="description" content="<?= $arabic ? 'اربط قاموس سودان نيتف بي Claude واسأل عن معاني الكلمات والتعابير السودانية وكيف بنستعملها في الونسة.' : 'Add Sudan Native Dictionary to Claude and look up everyday Sudanese Arabic words and sayings with examples.' ?>">
  <?php endif ?>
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
    h2 { margin: 1.6em 0 .5em; color: #953b1c; font-size: 1.25em }
    ol, ul { padding-inline-start: 1.45em; margin-block: .6em }
    li { padding-inline-start: .3em; margin-block: .5em }
    li::marker { color: #953b1c; font-weight: 600 }
    code { display: block; margin-top: .5em; padding: .65em .8em; color: #39261a; background: #f5ebe1; border-radius: .55em; font: 500 clamp(.75rem,3.45vw,.95rem)/1.6 Montserrat,sans-serif; letter-spacing: -.02em; overflow-wrap: anywhere; user-select: all }
    @media (max-width: 355px) {
      ol { padding: 0; list-style-position: inside }
    }
  </style>
</head>
<body>
  <header>
    <a class="brand" href="<?= $arabic ? '/ar' : '/' ?>" dir="ltr" lang="en" aria-label="Sudan Native">
      <img src="/mark.svg" width="44" height="44" alt=""><span>sudan<strong>NATIVE</strong></span>
    </a>
    <?php if ($arabic): ?>
    <a class="language" lang="en" href="/<?= $page ?>">English</a>
    <?php else: ?>
    <a class="language" lang="ar" href="/ar/<?= $page ?>">العربية</a>
    <?php endif ?>
  </header>
  <main>
    <h1><?= $title ?></h1>
    <?php if ($page === 'dictionary' && $arabic): ?>
    <p>لمّينا في القاموس الصغير دا كلمات وتعابير من ونستنا اليومية. اسأل <bdi>Claude</bdi> عن كلمة، بوريك معناها وكيف بنستعملها في جملة.</p>
    <p>لو عندك إضافة <bdi>Sudan Native</bdi>، بتشرح ليك التعابير براها، والقاموس دا معاها كمان. ما محتاج تضيفو تاني.</p>
    <h2>تضيفو في <bdi>Claude</bdi> كيف؟</h2>
    <ol>
      <li>افتح <bdi>Plugins</bdi> واضغط على <bdi>Add</bdi>. لو ما لقيتو، افتح <bdi>Customize</bdi> واختار <bdi>Connectors</bdi>، بعد داك <bdi>Add</bdi>.</li>
      <li>اختار <bdi>Add custom connector</bdi>.</li>
      <li>انسخ الرابط دا وألصقو، بعد داك اضغط على <bdi>Continue</bdi>.
        <code dir="ltr"><?= $site ?>/mcp</code>
      </li>
      <li>اتأكّد إنو الخيار المحدّد هو <bdi>No sign-in</bdi> واضغط على <bdi>Add</bdi>.</li>
    </ol>
    <p>القاموس ذاتو ما بحتاج حساب ولا تسجيل دخول.</p>
    <h2>جرّب اسأل</h2>
    <ul>
      <li>بالسوداني، «خشمو خفيف» معناها شنو؟</li>
      <li>«ساي» عندها كم معنى؟ ورّيني مثال لكل واحد.</li>
      <li>بالسوداني بنستعمل كلمة «<bdi>sakit</bdi>» كيف في جملة؟</li>
    </ul>
    <p>لو كتبت الكلمة بالفرانكو وما لقيتها، جرّب اكتبها بالعربي. في كلمات مكتوبة بالعربي بس، وممكن الكلمة البتفتّش عليها لسه ما دخلت القاموس.</p>
    <?php elseif ($page === 'dictionary'): ?>
    <p>This small dictionary covers everyday Sudanese Arabic words and sayings. Ask Claude about an expression to get its meaning and an example of how people use it.</p>
    <p>Already have the <strong>Sudan Native</strong> plugin? It explains expressions on its own, and this dictionary is listed with it. You don’t need to add it again.</p>
    <h2>How to add it in Claude</h2>
    <ol>
      <li>Open <b>Plugins</b> and select <b>Add</b>. If you don’t see it, try <b>Customize → Connectors</b>.</li>
      <li>Choose <b>Add custom connector</b>.</li>
      <li>Paste this URL and select <b>Continue</b>.
        <code dir="ltr"><?= $site ?>/mcp</code>
      </li>
      <li>Check that <b>No sign-in</b> is selected, then choose <b>Add</b>.</li>
    </ol>
    <p>The dictionary needs no separate account or sign-in.</p>
    <h2>Try asking Claude</h2>
    <ul>
      <li>What does «<bdi lang="ar">خشمو خفيف</bdi>» mean in Sudanese Arabic?</li>
      <li>What are the different meanings of «<bdi lang="ar">ساي</bdi>» in Sudanese Arabic?</li>
      <li>How do Sudanese people use the word "sakit" in a sentence?</li>
    </ul>
    <p>If a word doesn’t come up, try writing it in Arabic letters. Some entries only have an Arabic spelling, and the word may still be missing from the dictionary.</p>
    <?php elseif ($privacy && $arabic): ?>
    <p>شرح التعابير موجود جوّة إضافة <bdi>Sudan Native</bdi>. الإضافة ما محتاجة ترسل كلامك للموقع دا.</p>
    <p>الإضافة معاها القاموس الأونلاين كمان. المساعد ممكن يتصل بيهو أول ما تفتحو، حتى لو ما ربطتو بنفسك. الاتصال براهو ما برسل أي كلمة للبحث. لما تبحث، برسل الكلمة أو التعبير بس. خلّي بياناتك الشخصية برّة البحث. القاموس بستخدم الكلمة في الذاكرة لحدي ما يرد، وبعد داك ما بحتفظ بيها. ما في حسابات ولا سجل بحث ولا تتبّع للاستخدام.</p>
    <p>شركة الاستضافة ممكن تسجّل وقت الاتصال وحالة الرد وعنوان <bdi>IP</bdi> بتاع جهازك أو خادم المساعد، حسب الاتصال جا من وين. الشركة هي البتحدّد مدّة حفظ السجلات دي. كلمات البحث ما بتظهر في الرابط.</p>
    <p>ممكن تفصل القاموس وتواصل كلامك بالسوداني عادي. سياسة الخصوصية وإعدادات حسابك في المساعد بتنطبق على محادثاتك وملفاتك.</p>
    <p>الإيميلات في أمثلة الموقع من خيالنا. لو داير تسأل عن إيميلاتك، اربط <bdi>Gmail</bdi> بالمساعد.</p>
    <?php elseif ($privacy): ?>
    <p>Sudan Native includes its own expression guide. The plugin can explain expressions without sending your text to this site.</p>
    <p>The plugin also lists our online dictionary. Your assistant may contact it at startup, even if you didn’t connect it yourself. Connecting alone sends no search terms. A lookup sends only the word or phrase. Keep personal details out of it. The dictionary processes it in memory and discards it after the request. It has no accounts, search history or analytics.</p>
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
