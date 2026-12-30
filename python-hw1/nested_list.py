# Печатает в алфавитном порядке имена студентов со второй снизу уникальной оценкой.

n = int(input())
# Каждый вложенный список хранит имя и оценку одного студента.
students = []
for _ in range(n):
    name = input()
    score = float(input())
    students.append([name, score])

# Сортируем уникальные оценки по возрастанию. Индекс 1 даёт следующую оценку после минимальной.
scores = sorted(set(s[1] for s in students))
second_lowest = scores[1]
# Берём всех студентов с этой оценкой и сортируем имена перед выводом.
names = sorted([s[0] for s in students if s[1] == second_lowest])
for name in names:
    print(name)