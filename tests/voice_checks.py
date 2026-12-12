import argparse
import re
import sys
from dataclasses import dataclass
from itertools import chain
from pathlib import Path


LRI, RLI, FSI, PDI = "\u2066\u2067\u2068\u2069"
NBSP = "\u00a0"
REGISTER_FORMS = set(
    "ده كده لأنه عايز عايزة عايزين حنوصله إزاي دلوقتي أبغى إيش".split()
)
ARABIC_MARKS = re.compile(r"[\u064b-\u065f\u0670]")
WORDS = re.compile(r"[\w\u064b-\u065f\u0670]+")
ARTICLE = re.compile(
    r"(?<![\w\u064b-\u065f\u0670])(?:والـ|بالـ|الـ)"
    r"(?P<separator>[\t \u00a0\u202f\u2066-\u2069]*)(?=[0-9]*[A-Za-z])"
)
ARTICLE_TERM = re.compile(r"([^\x00\u2066-\u2069\r\n]+)\u2069\u2069")
FENCE = re.compile(r"^ {0,3}(`{3,}|~{3,})(.*)$")
BLOCK_QUOTE = re.compile(r"^ {0,3}>")
INLINE_LITERAL = re.compile(
    r"(?<!`)(?P<ticks>`+)(?!`).*?(?<!`)(?P=ticks)(?!`)"
    r"|«[^»]*»|“[^”]*”|‘[^’]*’|\"[^\"]*\""
    r"|(?<![A-Za-z0-9_])'(?:[^']|(?<=\w)'(?=\w))+'(?![A-Za-z0-9_])"
)


@dataclass(frozen=True, order=True)
class Finding:
    line: int
    column: int
    rule: str
    message: str


def prose_lines(text):
    fence = ""
    for line in text.splitlines():
        marker = FENCE.match(line)
        if fence:
            if marker and marker[1].startswith(fence) and not marker[2].strip():
                fence = ""
            yield ""
        elif marker and (marker[1][0] == "~" or "`" not in marker[2]):
            fence = marker[1]
            yield ""
        elif BLOCK_QUOTE.match(line):
            yield ""
        else:
            yield INLINE_LITERAL.sub(lambda match: "\x00" * len(match[0]), line)


def check(text):
    findings = []
    open_isolates = []
    for line_number, line in enumerate(chain(prose_lines(text), ("",)), 1):
        if not line.strip():
            for opened_line, column in open_isolates:
                findings.append(Finding(
                    opened_line, column, "isolate", "Directional isolate is missing its PDI."
                ))
            open_isolates.clear()
            continue

        for word in WORDS.finditer(line):
            form = ARABIC_MARKS.sub("", word[0])
            if form[:1] in ("و", "ف"):
                form = form[1:]
            if form in REGISTER_FORMS:
                findings.append(Finding(
                    line_number, word.start() + 1, "register", f"Review {word[0]} in Khartoum prose."
                ))

        for column, character in enumerate(line, 1):
            if character in (LRI, RLI, FSI):
                open_isolates.append((line_number, column))
            elif character == PDI:
                if open_isolates:
                    open_isolates.pop()
                else:
                    findings.append(Finding(
                        line_number, column, "isolate", "PDI has no opening directional isolate."
                    ))

        for article in ARTICLE.finditer(line):
            previous = line[article.start() - 1] if article.start() else ""
            term = ARTICLE_TERM.match(line, article.end())
            if previous != RLI or article["separator"] != NBSP + LRI or term is None:
                findings.append(Finding(
                    line_number, article.start() + 1, "article",
                    "Use RLI + article + NBSP + LRI + English term + PDI + PDI."
                ))
            elif any(character.isspace() and character != NBSP for character in term[1]):
                findings.append(Finding(
                    line_number, article.start() + 1, "article",
                    "Use nonbreaking spaces within the isolated English term."
                ))

    return sorted(findings)


def main():
    parser = argparse.ArgumentParser(description="Check Sudanese reply prose offline.")
    parser.add_argument("file", nargs="?", type=Path, help="UTF-8 reply file (defaults to stdin)")
    file = parser.parse_args().file
    try:
        data = file.read_bytes() if file else sys.stdin.buffer.read()
        reply = data.decode("utf-8-sig")
    except (OSError, UnicodeError) as error:
        parser.exit(2, f"Could not read reply: {error}\n")

    sys.stdout.reconfigure(encoding="utf-8")
    findings = check(reply)
    for finding in findings:
        print(f"{finding.line}:{finding.column} [{finding.rule}] {finding.message}")
    return int(bool(findings))


if __name__ == "__main__":
    sys.exit(main())
