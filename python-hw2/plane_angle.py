# Вычисляет угол в градусах между нормалями к плоскостям ABC и BCD.

import math


# Один класс хранит координаты точки и компоненты вектора между двумя точками.
class Point:
    def __init__(self, x, y, z):
        self.x, self.y, self.z = x, y, z

    # Разность координат задаёт вектор, направленный от other к self.
    def __sub__(self, other):
        return Point(self.x - other.x, self.y - other.y, self.z - other.z)

    # Скалярное произведение даёт число, которое понадобится в формуле косинуса.
    def dot(self, other):
        return self.x * other.x + self.y * other.y + self.z * other.z

    # Векторное произведение порождает вектор, перпендикулярный обоим исходным.
    def cross(self, other):
        return Point(
            self.y * other.z - self.z * other.y,
            self.z * other.x - self.x * other.z,
            self.x * other.y - self.y * other.x,
        )

    def absolute(self):
        return math.hypot(self.x, self.y, self.z)


def plane_angle(a, b, c, d):
    """Вычисляет угол между нормалями к плоскостям ABC и BCD."""
    ab = b - a
    bc = b - c
    cd = d - c
    # Строим нормаль к каждой плоскости из двух векторов, которые в ней лежат.
    first = ab.cross(bc)
    second = bc.cross(cd)
    length = first.absolute() * second.absolute()
    # Нулевая нормаль означает, что соответствующие точки не задают плоскость.
    if length == 0:
        raise ValueError("Три коллинеарные точки не определяют плоскость")

    # Делим скалярное произведение на произведение длин, получая косинус угла.
    cosine = first.dot(second) / length
    # Ограничиваем влияние погрешности вычислений у 0° и 180°.
    return math.degrees(math.acos(max(-1.0, min(1.0, cosine))))


if __name__ == "__main__":
    points = [Point(*map(float, input().split())) for _ in range(4)]
    print(plane_angle(*points))
