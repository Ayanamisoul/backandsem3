import math


class Complex:
    def __init__(self, real, imaginary):
        self.real, self.imaginary = real, imaginary

    def __add__(self, other):
        return Complex(self.real + other.real, self.imaginary + other.imaginary)

    def __sub__(self, other):
        return Complex(self.real - other.real, self.imaginary - other.imaginary)

    def __mul__(self, other):
        return Complex(
            self.real * other.real - self.imaginary * other.imaginary,
            self.real * other.imaginary + self.imaginary * other.real,
        )

    def __truediv__(self, other):
        denominator = other.real**2 + other.imaginary**2
        return Complex(
            (self.real * other.real + self.imaginary * other.imaginary) / denominator,
            (self.imaginary * other.real - self.real * other.imaginary) / denominator,
        )

    def mod(self):
        return Complex(math.hypot(self.real, self.imaginary), 0)

    def __str__(self):
        real = f"{self.real:.2f}"
        imaginary = f"{self.imaginary:+.2f}"
        if real == "-0.00":
            real = "0.00"
        if imaginary == "-0.00":
            imaginary = "+0.00"
        return f"{real}{imaginary}i"


def complex_results(first, second):
    return first + second, first - second, first * second, first / second, first.mod(), second.mod()


if __name__ == "__main__":
    first, second = [Complex(*map(float, input().split())) for _ in range(2)]
    print(*complex_results(first, second), sep="\n")
