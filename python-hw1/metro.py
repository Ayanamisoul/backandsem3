# Считает пассажиров, находившихся в метро в заданный момент.

n = int(input())
passengers = []
for _ in range(n):
    a, b = map(int, input().split())
    # Пара хранит время входа и выхода одного пассажира.
    passengers.append((a, b))
t = int(input())

count = 0
for a, b in passengers:
    # Обе границы включены. В точный момент входа или выхода пассажир учитывается.
    if a <= t <= b:
        count += 1
print(count)