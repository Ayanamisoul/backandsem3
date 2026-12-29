import sys
from decimal import Decimal

from my_sum import my_sum


def sum_argv(args):
    """Читает аргументы как десятичные числа и форматирует сумму."""
    total = my_sum(*(Decimal(arg) for arg in args))
    result = format(total, "f")
    if "." in result:
        result = result.rstrip("0").rstrip(".")
    return result


if __name__ == "__main__":
    print(sum_argv(sys.argv[1:]))
