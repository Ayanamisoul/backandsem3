# Отбирает адреса, подходящие под заданный формат, и сортирует их.

import re


def fun(s):
    """Проверяет допустимые ASCII-символы и длину расширения."""
    # fullmatch проверяет адрес целиком. Правила различаются для имени, домена и расширения.
    return re.fullmatch(r"[A-Za-z0-9_-]+@[A-Za-z0-9]+\.[A-Za-z]{1,3}", s) is not None


def filter_mail(emails):
    """Возвращает подходящие адреса в лексикографическом порядке."""
    # filter оставляет адреса, прошедшие проверку. sorted определяет порядок вывода.
    return sorted(filter(fun, emails))


if __name__ == "__main__":
    count = int(input())
    # Читаем ровно count строк и передаём их в фильтр.
    print(filter_mail(input() for _ in range(count)))
