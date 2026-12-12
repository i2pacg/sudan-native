<?php

declare(strict_types=1);

use SudanNative\Lexicon;

require __DIR__ . '/../src/Lexicon.php';

function expectSame(array $expected, array $actual, string $label): void
{
    if ($expected !== $actual) {
        throw new RuntimeException('Failed: ' . $label);
    }
}

$expression = [
    'expression' => 'من الآخر',
    'aliases' => ['min el a5er', 'min el 5er', 'Café'],
    'senses' => [['meaning' => 'الخلاصة', 'example' => 'من الآخر، اتفقنا.', 'usage' => 'informal']],
];
$variants = [
    ['expression' => 'عَلَم', 'aliases' => ['alam'], 'senses' => []],
    ['expression' => 'عِلْم', 'aliases' => ['alam', '3ilm'], 'senses' => []],
];
$hamza = ['expression' => 'سؤال', 'aliases' => [], 'senses' => []];
$lexicon = new Lexicon([$expression, ...$variants, $hamza]);

expectSame([$expression], $lexicon->lookup('من الآخر'), 'canonical form');
expectSame([$expression], $lexicon->lookup("\u{061C} مِـنْ\u{00A0}\u{2003}الا\u{0653}خِر\u{2069}\t"), 'Arabic normalization');
expectSame([$expression], $lexicon->lookup('MIN EL A5ER'), 'Franco alias');
expectSame([$expression], $lexicon->lookup('CAFÉ'), 'Unicode Latin case');
expectSame([$variants[0]], $lexicon->lookup('عَلَم'), 'exact form before normalized collisions');
expectSame($variants, $lexicon->lookup('علم'), 'normalized collision');
expectSame($variants, $lexicon->lookup('alam'), 'exact alias collision');
expectSame([$hamza], $lexicon->lookup("سو\u{0654}ال"), 'decomposed hamza on waw');
expectSame([], $lexicon->lookup('سوال'), 'hamza on waw kept distinct');
expectSame([], $lexicon->lookup('عايز من الآخر'), 'no substring match');
expectSame([$expression], $lexicon->containingPhrases('الآخر'), 'whole word in phrase');
expectSame([$expression], $lexicon->containingPhrases('A5ER'), 'Franco word in phrase');
expectSame([], $lexicon->containingPhrases('آخر'), 'no partial word suggestions');
expectSame([], $lexicon->containingPhrases('من الآخر'), 'direct hit not repeated');
expectSame([], $lexicon->lookup('من الآخر؟'), 'no punctuation rewriting');
expectSame([], $lexicon->lookup('عالآخر'), 'no unlisted equivalents');
expectSame([], $lexicon->lookup("\u{202F}\u{200F}ـ"), 'whitespace and marks only');
expectSame([], $lexicon->lookup("\xFF"), 'invalid UTF-8');

$spelling = array_map(static fn ($word) => ['expression' => $word, 'aliases' => []], [
    'عليه', 'علية', 'ليلى', 'ليلي', 'الليل', 'ليل', 'مدرسة', 'سوداني', 'درب طويل', 'صاحبي هنا', 'Café',
]);
$lexicon = new Lexicon($spelling);
foreach ($spelling as $entry) {
    expectSame([$entry], $lexicon->lookup($entry['expression']), 'exact spelling wins');
}
expectSame([$spelling[0]], $lexicon->lookup('عَلَيْه'), 'normalized form before alternate ending');
expectSame([$spelling[2]], $lexicon->lookup('لَيْلَى'), 'final maqsura can be intentional');
expectSame([$spelling[4]], $lexicon->lookup('اللّيل'), 'preserve a listed article');
expectSame([$spelling[6]], $lexicon->lookup('الـ مدرسة'), 'separated article');
expectSame([$spelling[6]], $lexicon->lookup('الْمَدْرَسَه'), 'article and final ha');
expectSame([$spelling[7]], $lexicon->lookup('السودانى'), 'article and final maqsura');
expectSame([$spelling[8]], $lexicon->containingPhrases('الدرب'), 'article on a phrase component');
expectSame([$spelling[9]], $lexicon->lookup('صاحبى هنا'), 'word boundary inside phrase');
expectSame([], $lexicon->lookup('سودانىا'), 'no rewriting internal letters');
expectSame([], $lexicon->lookup('الالمدرسة'), 'no repeated stripping');
expectSame([], $lexicon->lookup('الCafé'), 'no stripping before Latin letters');

$entries = json_decode(file_get_contents(__DIR__ . '/../expressions.json'), true, flags: JSON_THROW_ON_ERROR);
if (!$entries || !array_is_list($entries)) {
    throw new RuntimeException('The dictionary must contain entries.');
}
$lexicon = new Lexicon($entries);
$forms = [];
foreach ($entries as $index => $entry) {
    if (empty($entry['senses']) || !array_is_list($entry['senses'])) {
        throw new RuntimeException("Missing senses in entry $index");
    }
    foreach ($entry['senses'] as $sense) {
        foreach (['meaning', 'usage', 'example'] as $field) {
            if (trim($sense[$field] ?? '') === '') {
                throw new RuntimeException("Missing $field in entry $index");
            }
        }
    }
    foreach ([$entry['expression'], ...$entry['aliases']] as $form) {
        $forms[$form][$index] = $entry;
    }
}

foreach ($forms as $form => $matches) {
    expectSame(array_values($matches), $lexicon->lookup((string) $form), 'data lookup for ' . $form);
}
echo count($entries) . ' entries and ' . count($forms) . " forms passed.\n";
