# Вычисляет средний балл каждого студента по всем предметам.

# В примере пять студентов и три предмета. Вывод содержит пять средних:
# длина результата совпадает с числом студентов.

def compute_average_scores(scores):
    """Возвращает по одной средней оценке на каждого студента."""
    # zip собирает в один кортеж оценки одного студента из строк разных предметов.
    return tuple(sum(grades) / len(grades) for grades in zip(*scores))


if __name__ == "__main__":
    _, subject_count = map(int, input().split())
    # Каждая входная строка содержит оценки по одному предмету. Читаем их как дробные числа.
    scores = [tuple(map(float, input().split())) for _ in range(subject_count)]
    for average in compute_average_scores(scores):
        # Печатаем каждое среднее с одним знаком после точки.
        print(f"{average:.1f}")
