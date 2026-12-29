def matrix_mult(a, b):
    """Возвращает произведение квадратных матриц a и b."""
    size = len(a)
    columns = list(zip(*b))
    return [
        [sum(row[k] * column[k] for k in range(size)) for column in columns]
        for row in a
    ]


def main():
    size = int(input())
    a = [list(map(int, input().split())) for _ in range(size)]
    b = [list(map(int, input().split())) for _ in range(size)]

    for row in matrix_mult(a, b):
        print(*row)


if __name__ == "__main__":
    main()
