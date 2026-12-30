# Читает example.txt и выводит уникальные слова максимальной длины.

import re

# Файл берётся из текущей папки. UTF-8 нужен для русского текста.
with open('example.txt', 'r', encoding='utf-8') as f:
    text = f.read()

# Регулярное выражение выбирает последовательности русских и латинских букв без знаков
# препинания.
words = re.findall(r'[а-яА-ЯёЁa-zA-Z]+', text)
max_len = max(len(w) for w in words)
# Выводим слова в порядке появления. Множество хранит уже напечатанные слова.
seen = set()
for w in words:
    if len(w) == max_len and w not in seen:
        print(w)
        seen.add(w)