# /// script
# dependencies = ["mcp>=1.24,<2"]
# ///
import asyncio
import json
import sys
from pathlib import Path

from mcp import ClientSession, McpError
from mcp.client.streamable_http import streamable_http_client


async def check(url):
    entries = json.loads(Path(__file__).parents[1].joinpath("expressions.json").read_bytes())
    async with streamable_http_client(url) as (rx, tx, session_id):
        async with ClientSession(rx, tx) as client:
            info = await client.initialize()
            assert info.serverInfo.name == "sudan-native" and session_id() is None
            tool, = (await client.list_tools()).tools
            assert tool.name == "lookup_sudanese_expression"
            assert tool.annotations.readOnlyHint and tool.annotations.openWorldHint is False
            assert tool.annotations.destructiveHint is False

            for args in [{}, {"expression": "x" * 65}, {"expression": "one two three four five six seven"},
                         {"expression": "a@example.com"}, {"expression": "12345"},
                         {"expression": "word", "document": "discard"}]:
                try:
                    result = await client.call_tool(tool.name, args)
                except McpError as error:
                    assert error.error.code == -32602
                else:
                    assert result.isError, args

            async def lookup(term):
                result = await client.call_tool(tool.name, {"expression": term})
                assert not result.isError, term
                return result.structuredContent["matches"]

            assert await lookup("unlistedexpression") == []
            assert len((await lookup("سَاي"))[0]["senses"]) >= 2
            word = await client.call_tool(tool.name, {"expression": "هبطرش"})
            phrase = await lookup("راقد هبطرش")
            assert phrase and phrase == await lookup("راقد وهبطرش")
            assert phrase[0] in word.structuredContent["containingPhrases"]
            spellings = {
                "تانى": "تاني", "طوالى": "طوالي", "هسى": "هسي",
                "حبه": "حبّة", "فرده": "فردة", "نسابه": "نسابة", "سمحه": "سمحة",
                "الكديس": "كديس", "النفير": "نفير", "الجبنة": "جبنة", "التوب": "توب",
                "الجِبْنَه": "جبنة", "الكَدِيسَه": "كديسة", "الليله": "الليلة",
                "التوب السودانى": "توب سوداني", "عشان كدى": "عشان كدا",
            }
            for query, canonical in spellings.items():
                matches = await lookup(query)
                assert matches and matches == await lookup(canonical), query
            request, = (await lookup("كدي"))[0]["senses"]
            assert "كدي جرّب" in request["example"] and "كدا" in request["usage"]
            assert "بالطريقة دي" in (await lookup("كدا"))[0]["senses"][0]["meaning"]
            for headword, variants in {
                "عشان كدا": ["عشان كدي", "عشان كدى"],
                "ما كدا": ["مش كدا", "موش كدا", "ما كدي", "ما كدى"],
            }.items():
                entry, = await lookup(headword)
                assert entry["expression"] == headword
                assert headword in entry["senses"][0]["example"]
                for variant in variants:
                    assert await lookup(variant) == [entry], variant
            forms = {}
            for entry in entries:
                for form in [entry["expression"], *entry["aliases"]]:
                    forms.setdefault(form, []).append(entry)
            for form, expected in forms.items():
                assert await lookup(form) == expected, form
            print(f"{url} · {info.protocolVersion} · {len(forms)} forms, {len(spellings)} spelling variants, ambiguous, absent and invalid inputs passed")


if __name__ == "__main__":
    asyncio.run(check(sys.argv[1]))
