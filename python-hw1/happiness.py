# Считает итоговое настроение по массиву и двум множествам предпочтений.

n, m = map(int, input().split())
arr = list(map(int, input().split()))
# Множества нужны для быстрой проверки принадлежности.
a = set(map(int, input().split()))
b = set(map(int, input().split()))

happiness = 0
# Массив оставляем списком, чтобы учесть каждое вхождение, включая повторы.
for x in arr:
    # За число из A прибавляем единицу, за число из B вычитаем. Остальные не влияют.
    if x in a:
        happiness += 1
    elif x in b:
        happiness -= 1
print(happiness)