from decimal import Decimal
from fractions import Fraction


def main():
    capacity, count = map(int, input().split())
    items = []
    for _ in range(count):
        name, weight, cost = input().split()
        items.append((name, int(weight), int(cost)))

    # Чем выше стоимость единицы веса, тем выгоднее взять этот груз первым.
    items.sort(key=lambda item: Fraction(item[2], item[1]), reverse=True)
    loaded = []
    for name, weight, cost in items:
        if capacity == 0:
            break

        loaded_weight = min(weight, capacity)
        loaded_cost = Fraction(cost * loaded_weight, weight)
        loaded.append((name, loaded_weight, loaded_cost, loaded_weight < weight))
        capacity -= loaded_weight

    # Порядок вывода зависит от стоимости уже загруженной части.
    loaded.sort(key=lambda item: item[2], reverse=True)
    for name, weight, cost, partial in loaded:
        if partial:
            amount = Decimal(cost.numerator) / Decimal(cost.denominator)
            print(name, weight, f"{amount:.2f}")
        else:
            print(name, weight, cost.numerator)


if __name__ == "__main__":
    main()
