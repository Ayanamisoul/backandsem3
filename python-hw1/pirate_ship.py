# Выбирает самый ценный груз, который помещается в трюм, включая части предметов.

from decimal import Decimal
from fractions import Fraction


def main():
    # Первое число задаёт предел веса, второе — количество позиций груза.
    capacity, count = map(int, input().split())
    items = []
    for _ in range(count):
        name, weight, cost = input().split()
        items.append((name, int(weight), int(cost)))

    # Чем выше стоимость единицы веса, тем выгоднее взять этот груз первым.
    # Fraction хранит точное отношение цены к весу при сравнении.
    items.sort(key=lambda item: Fraction(item[2], item[1]), reverse=True)
    loaded = []
    for name, weight, cost in items:
        if capacity == 0:
            break

        # Если места не хватает на весь предмет, берём столько, сколько помещается.
        loaded_weight = min(weight, capacity)
        # Стоимость части пропорциональна доле взятого веса.
        loaded_cost = Fraction(cost * loaded_weight, weight)
        loaded.append((name, loaded_weight, loaded_cost, loaded_weight < weight))
        capacity -= loaded_weight

    # Порядок вывода зависит от стоимости уже загруженной части.
    # Для вывода сравниваем стоимость уже загруженных частей независимо от порядка их выбора.
    loaded.sort(key=lambda item: item[2], reverse=True)
    for name, weight, cost, partial in loaded:
        # При выводе неполного груза округляем его стоимость до двух знаков.
        if partial:
            amount = Decimal(cost.numerator) / Decimal(cost.denominator)
            print(name, weight, f"{amount:.2f}")
        else:
            print(name, weight, cost.numerator)


if __name__ == "__main__":
    main()
