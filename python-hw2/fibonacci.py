cube = lambda x: x**3


def fibonacci(n):
    """Возвращает первые n чисел Фибоначчи, начиная с нуля."""
    result = []
    first, second = 0, 1
    for _ in range(n):
        result.append(first)
        first, second = second, first + second
    return result


def fibonacci_cubes(n):
    return list(map(cube, fibonacci(n)))


if __name__ == "__main__":
    print(fibonacci_cubes(int(input())))
