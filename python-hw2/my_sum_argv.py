# Складывает числа из аргументов командной строки и форматирует ответ.

import sys
from decimal import Decimal

from my_sum import my_sum


def sum_argv(args):
    """Читает аргументы как десятичные числа и форматирует сумму."""
    # Decimal читает десятичную запись, затем звёздочка передаёт числа в my_sum отдельными
    # аргументами.
    total = my_sum(*(Decimal(arg) for arg in args))
    # Формат f печатает число без записи с показателем степени.
    result = format(total, "f")
    # Удаляем конечные нули только после десятичной точки, чтобы 15.0 стало 15.
    if "." in result:
        result = result.rstrip("0").rstrip(".")
    return result


if __name__ == "__main__":
    # Пропускаем sys.argv[0], где находится имя запущенного скрипта.
    print(sum_argv(sys.argv[1:]))
