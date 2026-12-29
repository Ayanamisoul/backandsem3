import re
from functools import wraps


def wrapper(function):
    @wraps(function)
    def format_numbers(numbers):
        formatted = []
        for number in numbers:
            match = re.fullmatch(r"(?:\+7|[80])?([0-9]{10})", number)
            if match is None:
                raise ValueError(f"Недопустимый номер телефона: {number}")
            digits = match.group(1)
            formatted.append(f"+7 ({digits[:3]}) {digits[3:6]}-{digits[6:8]}-{digits[8:]}")
        return function(formatted)

    return format_numbers


@wrapper
def sort_phone(numbers):
    return sorted(numbers)


if __name__ == "__main__":
    count = int(input())
    print(*sort_phone(input() for _ in range(count)), sep="\n")
