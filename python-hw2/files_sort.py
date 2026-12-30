# Выводит файлы указанного каталога, группируя их по расширению.

import sys
from pathlib import Path


def files_sort(directory):
    """Возвращает имена файлов, сгруппированные по расширению."""
    # Перебираем один каталог. is_file исключает подкаталоги из списка.
    files = (path for path in Path(directory).iterdir() if path.is_file())
    # Ключ из двух полей сначала сравнивает расширение, затем имя внутри группы.
    return [path.name for path in sorted(files, key=lambda path: (path.suffix, path.name))]


if __name__ == "__main__":
    # При запуске нужен ровно один путь. В длине argv также учтено имя самого скрипта.
    if len(sys.argv) != 2:
        raise SystemExit("Использование: python files_sort.py <каталог>")
    for name in files_sort(sys.argv[1]):
        print(name)
