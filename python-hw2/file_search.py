# Рекурсивно ищет файл по имени и возвращает его первые пять строк.

import os
import sys
from itertools import islice
from pathlib import Path


def file_search(name, directory=None):
    """Возвращает первые пять строк первого найденного файла."""
    # По умолчанию начинаем от папки скрипта. В тесте можно передать временный каталог.
    root = Path(__file__).resolve().parent if directory is None else Path(directory)
    for folder, subfolders, files in os.walk(root):
        # Сортируем список подкаталогов на месте, чтобы обход при совпадении имён был
        # предсказуемым.
        subfolders.sort()
        if name in files:
            with (Path(folder) / name).open(encoding="utf-8") as file:
                # islice читает максимум пять строк. Убираем их переводы строк, сохраняя пустые
                # строки.
                return [line.rstrip("\n") for line in islice(file, 5)]
    return None


if __name__ == "__main__":
    if len(sys.argv) != 2:
        raise SystemExit("Использование: python file_search.py <имя файла>")
    filename = sys.argv[1]
    lines = file_search(filename)
    # None означает, что файла нет. Пустой список возможен у найденного пустого файла.
    if lines is None:
        print(f"Файл {filename} не найден")
    else:
        for line in lines:
            print(line)
