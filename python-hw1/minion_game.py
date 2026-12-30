# Считает очки Кевина и Стюарта за все подстроки.

s = input()
vowels = 'AEIOU'
kevin = 0
stuart = 0
n = len(s)

# Из позиции i можно выбрать n − i концов подстроки. Перебирать сами подстроки не нужно.
for i in range(n):
    # Подстроки на гласную идут Кевину, остальные — Стюарту.
    if s[i] in vowels:
        kevin += n - i
    else:
        stuart += n - i

# Сравниваем накопленные очки и выводим победителя или ничью.
if kevin > stuart:
    print(f"Кевин {kevin}")
elif stuart > kevin:
    print(f"Стюарт {stuart}")
else:
    print("Ничья")