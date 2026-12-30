# Приводит номера к единому формату и сортирует их после нормализации.

import re
from functools import wraps


# Декоратор подготавливает номера перед вызовом функции сортировки.
def wrapper(function):
    @wraps(function)
    def format_numbers(numbers):
        formatted = []
        for number in numbers:
            # Префикс необязателен. Захватывающая группа оставляет десять значащих цифр.
            match = re.fullmatch(r"(?:\+7|[80])?([0-9]{10})", number)
            if match is None:
                raise ValueError(f"Недопустимый номер телефона: {number}")
            digits = match.group(1)
            # Срезы отделяют код, следующие три цифры и две пары в конце.
            formatted.append(f"+7 ({digits[:3]}) {digits[3:6]}-{digits[6:8]}-{digits[8:]}")
        return function(formatted)

    return format_numbers


@wrapper
def sort_phone(numbers):
    # У всех номеров теперь одинаковый формат, поэтому строковая сортировка сравнивает цифры по
    # порядку.
    return sorted(numbers)


if __name__ == "__main__":
    count = int(input())
    print(*sort_phone(input() for _ in range(count)), sep="\n")
