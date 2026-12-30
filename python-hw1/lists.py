# Исполняет команды над одним списком и печатает его по команде print.

arr = []
n = int(input())
for _ in range(n):
    # Первое слово определяет операцию, следующие слова передают индекс или значение.
    cmd = input().split()
    # insert вставляет значение по индексу, а append добавляет элемент в конец.
    if cmd[0] == 'insert':
        arr.insert(int(cmd[1]), int(cmd[2]))
    # Только команда print выводит состояние списка. Остальные команды меняют его.
    elif cmd[0] == 'print':
        print(arr)
    # remove удаляет первое совпавшее значение, а pop без индекса удаляет последний элемент.
    elif cmd[0] == 'remove':
        arr.remove(int(cmd[1]))
    elif cmd[0] == 'append':
        arr.append(int(cmd[1]))
    # sort переставляет элементы по возрастанию, а reverse разворачивает текущий порядок.
    elif cmd[0] == 'sort':
        arr.sort()
    elif cmd[0] == 'pop':
        arr.pop()
    elif cmd[0] == 'reverse':
        arr.reverse()