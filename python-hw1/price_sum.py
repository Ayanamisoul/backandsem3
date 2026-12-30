# Складывает расходы по трём категориям из products.csv.

import csv

# Для каждой категории есть своя накопительная сумма.
adult = 0.0
pensioner = 0.0
child = 0.0

with open('products.csv', 'r', encoding='utf-8') as f:
    reader = csv.reader(f)
    next(reader)  # Пропускаем заголовок таблицы.
    # Три суммы берём из столбцов с индексами 1, 2 и 3. CSV возвращает значения строками.
    for row in reader:
        adult += float(row[1])
        pensioner += float(row[2])
        child += float(row[3])

# Спецификатор .2f оставляет два знака после десятичной точки.
print(f"{adult:.2f} {pensioner:.2f} {child:.2f}")