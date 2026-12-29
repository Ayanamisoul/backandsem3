import sys
from pathlib import Path


def files_sort(directory):
    """Возвращает имена файлов, сгруппированные по расширению."""
    files = (path for path in Path(directory).iterdir() if path.is_file())
    return [path.name for path in sorted(files, key=lambda path: (path.suffix, path.name))]


if __name__ == "__main__":
    if len(sys.argv) != 2:
        raise SystemExit("Использование: python files_sort.py <каталог>")
    for name in files_sort(sys.argv[1]):
        print(name)
