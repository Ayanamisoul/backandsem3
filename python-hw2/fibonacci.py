# Строит последовательность Фибоначчи и преобразует её в список кубов.

# Короткую функцию возведения в куб передаём в map.
cube = lambda x: x**3


def fibonacci(n):
    """Возвращает первые n чисел Фибоначчи, начиная с нуля."""
    result = []
    # Пара хранит текущее и следующее число последовательности.
    first, second = 0, 1
    for _ in range(n):
        result.append(first)
        # Правая часть вычисляется до присваивания. Поэтому сумма берётся из старых значений.
        first, second = second, first + second
    return result


def fibonacci_cubes(n):
    # map применяет cube к каждому числу. list собирает результат для печати.
    return list(map(cube, fibonacci(n)))


if __name__ == "__main__":
    print(fibonacci_cubes(int(input())))
