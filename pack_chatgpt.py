import json
from pathlib import Path
from subprocess import check_output
from tempfile import TemporaryDirectory
from zipfile import ZIP_DEFLATED, ZipFile, ZipInfo


ROOT = Path(__file__).resolve().parent
PLUGIN = ROOT / "plugins" / "sudan-native"
CHATGPT = ROOT / "chatgpt"
DIST = ROOT / "dist"


def skill_bytes(path):
    # OpenAI reads the invocation policy from agents/openai.yaml.
    header, body = path.read_bytes().split(b"\n---\n", 1)
    lines = header.splitlines()
    header = b"\n".join(line for line in lines if not line.startswith(b"disable-model-invocation:"))
    return header + b"\n---\n" + body


def package_bytes(path):
    if path.name == "SKILL.md":
        return skill_bytes(path)
    if path.name == "mcp.json":
        # The submission portal requires auth metadata outside the portable schema.
        config = json.loads(path.read_bytes())
        config["mcpServers"]["sudan-native"]["extensions"] = {"com.openai": {"auth": {"type": "none"}}}
        return (json.dumps(config, indent=2) + "\n").encode("utf-8")
    return path.read_bytes()


def build():
    files = {"README.md": PLUGIN / "README.md", "LICENSE": ROOT / "LICENSE"}
    for folder, path in ((CHATGPT, "."), (PLUGIN, "skills")):
        tracked = check_output(["git", "ls-files", "-z", "--", path], cwd=folder)
        for name in tracked.decode("utf-8").rstrip("\0").split("\0"):
            files[name] = folder / name

    DIST.mkdir(exist_ok=True)
    with TemporaryDirectory(dir=DIST) as staging:
        package = Path(staging) / "chatgpt.zip"
        with ZipFile(package, "w") as archive:
            for name, path in files.items():
                data = package_bytes(path)
                entry = ZipInfo(name)
                entry.create_system = 3
                entry.external_attr = 0o100644 << 16
                archive.writestr(entry, data, compress_type=ZIP_DEFLATED)
        package.replace(DIST / package.name)


if __name__ == "__main__":
    build()
