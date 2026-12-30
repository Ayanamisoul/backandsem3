# Умножает две квадратные матрицы и выводит матрицу результата.

def matrix_mult(a, b):
    """Возвращает произведение квадратных матриц a и b."""
    size = len(a)
    # zip собирает столбцы второй матрицы из её строк.
    columns = list(zip(*b))
    # Каждый элемент результата — сумма попарных произведений строки A и столбца B.
    return [
        [sum(row[k] * column[k] for k in range(size)) for column in columns]
        for row in a
    ]


def main():
    # Считываем размер, затем size строк первой матрицы и столько же для второй.
    size = int(input())
    a = [list(map(int, input().split())) for _ in range(size)]
    b = [list(map(int, input().split())) for _ in range(size)]

    for row in matrix_mult(a, b):
        # Распаковка передаёт элементы строки в print и разделяет их пробелами.
        print(*row)


# При импорте для тестов функция доступна без чтения из консоли.
if __name__ == "__main__":
    main()
