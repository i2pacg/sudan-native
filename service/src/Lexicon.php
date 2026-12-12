<?php

declare(strict_types=1);

namespace SudanNative;

final class Lexicon
{
    private array $exact = [];
    private array $normalized = [];
    private array $phrases = [];

    public function __construct(private readonly array $entries)
    {
        foreach ($entries as $index => $entry) {
            foreach ([$entry['expression'], ...$entry['aliases']] as $form) {
                $this->exact[$form][$index] = true;
                $key = self::normalize($form);
                $this->normalized[$key][$index] = true;
                if (str_contains($key, ' ')) {
                    foreach (explode(' ', $key) as $word) {
                        $this->phrases[$word][$index] = true;
                    }
                }
            }
        }
    }

    public function lookup(string $expression): array
    {
        $matches = $this->exact[$expression] ?? $this->normalized[$this->resolve($expression)] ?? [];
        return array_values(array_intersect_key($this->entries, $matches));
    }

    public function containingPhrases(string $word): array
    {
        $key = $this->resolve($word);
        $related = array_diff_key($this->phrases[$key] ?? [], $this->normalized[$key] ?? []);
        return array_values(array_intersect_key($this->entries, $related));
    }

    private function resolve(string $input): string
    {
        $key = self::normalize($input);
        $bare = preg_replace('/(^| )ال ?(?=[ء-ي]{2})/u', '$1', $key);

        // A whole expression outranks a suggestion from a longer idiom.
        $phrase = null;
        foreach (array_unique([$key, $bare]) as $base) {
            $variant = preg_replace_callback('/[ىه](?= |$)/u', static fn ($m) => $m[0] === 'ى' ? 'ي' : 'ة', $base);
            foreach (array_unique([$base, $variant]) as $candidate) {
                if (isset($this->normalized[$candidate])) {
                    return $candidate;
                }
                if (isset($this->phrases[$candidate])) {
                    $phrase ??= $candidate;
                }
            }
        }
        return $phrase ?? $key;
    }

    private static function normalize(string $expression): string
    {
        // Preserve hamza on waw and ya while unifying the alif forms.
        $expression = preg_replace(
            '/[\x{061C}\x{0640}\x{200E}\x{200F}\x{202A}-\x{202E}\x{2066}-\x{2069}]|(?=\p{scx:Arabic})(?![\x{0653}-\x{0655}])\p{M}/u',
            '',
            $expression,
        );
        if ($expression === null) {
            return '';
        }

        $expression = strtr($expression, [
            'أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا',
            "ا\u{0653}" => 'ا', "ا\u{0654}" => 'ا', "ا\u{0655}" => 'ا',
            "و\u{0654}" => 'ؤ', "ي\u{0654}" => 'ئ',
        ]);

        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $expression)), 'UTF-8');
    }
}
