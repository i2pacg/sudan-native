import subprocess
import sys
import tempfile
import unittest
from pathlib import Path

from voice_checks import FSI, LRI, NBSP, PDI, RLI, check


def article_unit(prefix, english):
    return RLI + prefix + NBSP + LRI + english + PDI * 2


class VoiceChecksTests(unittest.TestCase):
    def test_explicit_register_forms_and_positions(self):
        findings = check("ده تمام.\nكده، ولأنَّه عايزة وإزاي؟")
        self.assertEqual(
            [(finding.line, finding.column, finding.rule) for finding in findings],
            [(1, 1, "register"), (2, 1, "register"), (2, 6, "register"),
             (2, 14, "register"), (2, 20, "register")],
        )

    def test_accepts_sudanese_variants_and_natural_english(self):
        self.assertEqual(check(
            "دا صاح. كدي جرّب افتحو. ختّو كدا. مش كدا؟ موش كدا؟ ما كدا؟\n"
            "هسي ولا هسع؟ لأنو عنده Mac، جرّب restart.\n"
            "نحن كدا تمام، ح نواصل. الـ 4 دي العصر. ما تقفل Windows.\n"
            "لو داير، افتح Task Manager، ولو عاوز نقدر نواصل.\n"
            "3ayiz ted5ol? من الاخر ومن الآخر"
        ), [])

    def test_ignores_markdown_code_and_quotes(self):
        prose = (
            f"قال «ده الـ RAM {PDI}» وكتب “كده” و‘عايز’ و\"لأنه\" و'don't say كده'.\n"
            f"`الـ RAM {RLI}` و``طبعاً `ده` ``.\n"
            f"> ده الـ RAM {PDI}\n"
            "```python\n"
            f"print('ده الـ RAM {RLI}')\n"
            "```\n"
            "~~~\n"
            "الـ CPU\n"
            "~~~\n"
            "```ده```\n"
            "وده كلامك؟"
        )
        self.assertEqual([(item.line, item.column, item.rule) for item in check(prose)],
                         [(11, 1, "register")])

    def test_accepts_documented_article_units_and_balanced_isolates(self):
        prose = (
            f"أفتح {article_unit('الـ', 'Task' + NBSP + 'Manager')}، لو داير.\n"
            f"Try {article_unit('والـ', 'C++')} and {article_unit('بالـ', '3D')} now.\n"
            f"{RLI}دهشني {LRI}Windows{PDI}{PDI}. {FSI}docs{PDI}"
        )
        self.assertEqual(check(prose), [])

    def test_catches_missing_or_malformed_article_units(self):
        for prose in (
            "الـTask Manager",
            "الـ RAM",
            "والـ CPU",
            "بالـ 3D",
            f"{FSI}الـ{NBSP}{LRI}RAM{PDI}{PDI}",
            f"{RLI}الـ {LRI}RAM{PDI}{PDI}",
            f"{RLI}الـ{NBSP}RAM{PDI}",
            f"{RLI}الـ{NBSP}{LRI}RAM{PDI}",
            article_unit("الـ", "heat pump"),
        ):
            with self.subTest(prose=prose):
                self.assertIn("article", [finding.rule for finding in check(prose)])

    def test_catches_unopened_and_unclosed_isolates(self):
        prose = f"جرب {LRI}Windows\n\nتاني{PDI}"
        self.assertEqual([(item.line, item.column, item.rule) for item in check(prose)],
                         [(1, 5, "isolate"), (3, 5, "isolate")])


class VoiceChecksCliTests(unittest.TestCase):
    command = [sys.executable, str(Path(__file__).with_name("voice_checks.py"))]

    def test_utf8_stdin_reports_issue(self):
        result = subprocess.run(self.command, input="ده".encode("utf-8"), capture_output=True)
        self.assertEqual(result.returncode, 1)
        self.assertIn("1:1 [register] Review ده", result.stdout.decode("utf-8"))

    def test_utf8_bom_file_passes(self):
        with tempfile.TemporaryDirectory() as directory:
            path = Path(directory) / "reply.txt"
            path.write_bytes("دا صاح".encode("utf-8-sig"))
            result = subprocess.run([*self.command, str(path)], capture_output=True)
        self.assertEqual(result.returncode, 0)
        self.assertEqual(result.stdout, b"")

    def test_invalid_input_is_distinct_from_a_finding(self):
        result = subprocess.run(self.command, input=b"\xff", capture_output=True)
        self.assertEqual(result.returncode, 2)
        self.assertIn(b"Could not read reply", result.stderr)
