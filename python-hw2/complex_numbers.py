# Реализует арифметику комплексных чисел и форматирование для консоли.

import math


# Объект хранит действительную и мнимую части. Методы с двойными подчёркиваниями обслуживают
# операторы.
class Complex:
    def __init__(self, real, imaginary):
        self.real, self.imaginary = real, imaginary

    # При сложении и вычитании соответствующие части обрабатываются независимо.
    def __add__(self, other):
        return Complex(self.real + other.real, self.imaginary + other.imaginary)

    def __sub__(self, other):
        return Complex(self.real - other.real, self.imaginary - other.imaginary)

    # При раскрытии скобок i² даёт −1, поэтому в формуле действительной части появляется
    # вычитание.
    def __mul__(self, other):
        return Complex(
            self.real * other.real - self.imaginary * other.imaginary,
            self.real * other.imaginary + self.imaginary * other.real,
        )

    def __truediv__(self, other):
        # Это квадрат модуля делителя. Он получается при умножении на сопряжённое число.
        denominator = other.real**2 + other.imaginary**2
        return Complex(
            (self.real * other.real + self.imaginary * other.imaginary) / denominator,
            (self.imaginary * other.real - self.real * other.imaginary) / denominator,
        )

    def mod(self):
        # Модуль — длина вектора из двух компонент. Оборачиваем его для единого формата вывода.
        return Complex(math.hypot(self.real, self.imaginary), 0)

    def __str__(self):
        real = f"{self.real:.2f}"
        imaginary = f"{self.imaginary:+.2f}"
        # После округления убираем отрицательный знак у нуля.
        if real == "-0.00":
            real = "0.00"
        if imaginary == "-0.00":
            imaginary = "+0.00"
        return f"{real}{imaginary}i"


# Собираем результаты операций в том порядке, который нужен при выводе.
def complex_results(first, second):
    return first + second, first - second, first * second, first / second, first.mod(), second.mod()


if __name__ == "__main__":
    first, second = [Complex(*map(float, input().split())) for _ in range(2)]
    print(*complex_results(first, second), sep="\n")
