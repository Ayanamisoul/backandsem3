# Запускает программы ДЗ1 с подготовленным вводом и проверяет их вывод.
# Параметризация pytest создаёт отдельную проверку для каждого варианта входа.

import subprocess
import sys
from pathlib import Path

import pytest

# Используем тот же Python, которым запущены тесты.
INTERPRETER = sys.executable
# Из этой папки скрипты находят example.txt и products.csv даже при запуске тестов снаружи.
ROOT = Path(__file__).resolve().parent

def run_script(filename, input_data=None):
    # В дочерний процесс передаём строки штатного ввода и перехватываем ответ.
    proc = subprocess.run(
        [INTERPRETER, "-X", "utf8", filename],
        cwd=ROOT,
        input='\n'.join(input_data if input_data else []),
        capture_output=True,
        text=True,
        # Исключение в скрипте провалит тест, а тайм-аут остановит зависший процесс.
        check=True,
        encoding="utf-8",
        timeout=10,
    )
    # Убираем крайние пробельные символы. Переносы внутри ответа остаются для сравнения.
    return proc.stdout.strip()

# 1) hello.py
def test_hello():
    assert run_script('hello.py') == 'Hello, World!'

# Проверяем обе ветви по чётности и границы диапазонов для чётных чисел.
# 2) python_if_else.py
@pytest.mark.parametrize("n, expected", [
    ('1', 'Weird'),
    ('3', 'Weird'),
    ('99', 'Weird'),
    ('2', 'Not Weird'),
    ('4', 'Not Weird'),
    ('6', 'Weird'),
    ('20', 'Weird'),
    ('22', 'Not Weird'),
    ('100', 'Not Weird'),
])
def test_python_if_else(n, expected):
    assert run_script('python_if_else.py', [n]) == expected

# 3) arithmetic_operators.py
@pytest.mark.parametrize("input_data, expected", [
    (['3', '5'], ['8', '-2', '15']),
    (['1', '2'], ['3', '-1', '2']),
    (['10', '5'], ['15', '5', '50']),
    (['10000000000', '10000000000'], ['20000000000', '0', '100000000000000000000']),
])
def test_arithmetic_operators(input_data, expected):
    assert run_script('arithmetic_operators.py', input_data) == '\n'.join(expected)

# Отдельный вариант проверяет обработку деления на ноль.
# 4) division.py
@pytest.mark.parametrize("input_data, expected", [
    (['3', '5'], '0\n0.6'),
    (['10', '2'], '5\n5.0'),
    (['7', '0'], 'Division by zero'),
    (['1', '3'], '0\n0.3333333333333333'),
])
def test_division(input_data, expected):
    assert run_script('division.py', input_data) == expected

# 5) loops.py
@pytest.mark.parametrize("n, expected", [
    ('3', '0\n1\n4'),
    ('1', '0'),
    ('5', '0\n1\n4\n9\n16'),
])
def test_loops(n, expected):
    assert run_script('loops.py', [n]) == expected

# 6) print_function.py
@pytest.mark.parametrize("n, expected", [
    ('5', '12345'),
    ('1', '1'),
    ('3', '123'),
])
def test_print_function(n, expected):
    assert run_script('print_function.py', [n]) == expected

# Повтор максимального балла не должен изменить второе место.
# 7) second_score.py
@pytest.mark.parametrize("n, scores, expected", [
    ('5', '2 3 6 6 5', '5'),
    ('3', '1 2 3', '2'),
    ('4', '10 10 9 8', '9'),
])
def test_second_score(n, scores, expected):
    assert run_script('second_score.py', [n, scores]) == expected

# При одинаковой оценке ожидаем вывод имён в алфавитном порядке.
# 8) nested_list.py
@pytest.mark.parametrize("input_lines, expected", [
    (['5', 'Гарри', '37.21', 'Берри', '37.21', 'Тина', '37.2', 'Акрити', '41', 'Харш', '39'], 'Берри\nГарри'),
    (['3', 'chi', '20.0', 'beta', '50.0', 'alpha', '50.0'], 'alpha\nbeta'),
    (['4', 'A', '10', 'B', '20', 'C', '20', 'D', '30'], 'B\nC'),
])
def test_nested_list(input_lines, expected):
    assert run_script('nested_list.py', input_lines) == expected

# 9) lists.py
@pytest.mark.parametrize("input_lines, expected", [
    (['4', 'append 1', 'append 2', 'insert 1 3', 'print'], '[1, 3, 2]'),
    (['12', 'insert 0 5', 'insert 1 10', 'insert 0 6', 'print', 'remove 6', 'append 9', 'append 1', 'sort', 'print', 'pop', 'reverse', 'print'], '[6, 5, 10]\n[1, 5, 9, 10]\n[9, 5, 1]'),
    (['1', 'print'], '[]'),
])
def test_lists(input_lines, expected):
    assert run_script('lists.py', input_lines) == expected

# 10) swap_case.py
@pytest.mark.parametrize("s, expected", [
    ('Www.MosPolytech.ru', 'wWW.mOSpOLYTECH.RU'),
    ('Pythonist 2', 'pYTHONIST 2'),
    ('aBc', 'AbC'),
])
def test_swap_case(s, expected):
    assert run_script('swap_case.py', [s]) == expected

# 11) split_and_join.py
@pytest.mark.parametrize("s, expected", [
    ('this is a string', 'this-is-a-string'),
    ('hello', 'hello'),
    ('a b c d', 'a-b-c-d'),
])
def test_split_and_join(s, expected):
    assert run_script('split_and_join.py', [s]) == expected

# 12) max_word.py
def test_max_word():
    result = run_script('max_word.py')
    assert result == 'сосредоточенности'

# 13) price_sum.py
def test_price_sum():
    result = run_script('price_sum.py')
    parts = result.split()
    assert len(parts) == 3
    assert abs(float(parts[0]) - 6842.84) < 0.01
    assert abs(float(parts[1]) - 5891.06) < 0.01
    assert abs(float(parts[2]) - 6810.90) < 0.01

# 14) anagram.py
@pytest.mark.parametrize("s1, s2, expected", [
    ('abc', 'cba', 'YES'),
    ('hello', 'world', 'NO'),
    ('aab', 'aba', 'YES'),
    ('a', 'a', 'YES'),
])
def test_anagram(s1, s2, expected):
    assert run_script('anagram.py', [s1, s2]) == expected

# Проверяем обычное попадание, перекрытие интервалов и момент входа.
# 15) metro.py
@pytest.mark.parametrize("input_lines, expected", [
    (['3', '1 10', '5 15', '8 12', '9'], '3'),
    (['2', '1 5', '6 10', '3'], '1'),
    (['1', '1 10', '1'], '1'),
])
def test_metro(input_lines, expected):
    assert run_script('metro.py', input_lines) == expected

# 16) minion_game.py
@pytest.mark.parametrize("s, expected", [
    ('BANANA', 'Стюарт 12'),
    ('BAANAN', 'Кевин 11'),
    ('AB', 'Кевин 2'),
])
def test_minion_game(s, expected):
    assert run_script('minion_game.py', [s]) == expected

# Проверяем границы правила для годов, кратных 100 и 400.
# 17) is_leap.py
@pytest.mark.parametrize("year, expected", [
    ('2000', 'True'),
    ('1900', 'False'),
    ('2016', 'True'),
    ('2100', 'False'),
])
def test_is_leap(year, expected):
    assert run_script('is_leap.py', [year]) == expected

# 18) happiness.py
@pytest.mark.parametrize("input_lines, expected", [
    (['3 2', '1 5 3', '3 1', '5 7'], '1'),
    (['1 1', '1', '1', '2'], '1'),
    (['2 1', '1 2', '1', '2'], '0'),
])
def test_happiness(input_lines, expected):
    assert run_script('happiness.py', input_lines) == expected

# 19) pirate_ship.py
@pytest.mark.parametrize("input_lines, expected", [
    (['10 2', 'gold 5 100', 'silver 10 50'], 'gold 5 100\nsilver 5 25.00'),
    (['10 1', 'gold 5 100'], 'gold 5 100'),
])
def test_pirate_ship(input_lines, expected):
    assert run_script('pirate_ship.py', input_lines) == expected

# 20) matrix_mult.py
@pytest.mark.parametrize("input_lines, expected", [
    (['2', '1 2', '3 4', '5 6', '7 8'], '19 22\n43 50'),
    (['3', '1 0 0', '0 1 0', '0 0 1', '1 2 3', '4 5 6', '7 8 9'], '1 2 3\n4 5 6\n7 8 9'),
])
def test_matrix_mult(input_lines, expected):
    assert run_script('matrix_mult.py', input_lines) == expected

# Отдельно проверяем вычисление матриц через прямой вызов функции.
def test_matrix_mult_function():
    from matrix_mult import matrix_mult

    assert matrix_mult([[2, -1], [0, 3]], [[1, 4], [2, -2]]) == [[0, 10], [6, -6]]


# Эти случаи проверяют, что порядок печати зависит от стоимости загруженной части.
def test_pirate_ship_sorts_output_by_loaded_value():
    assert run_script('pirate_ship.py', ['6 2', 'a 1 10', 'b 5 40']) == 'b 5 40\na 1 10'


def test_pirate_ship_sorts_a_partial_load_by_its_value():
    assert run_script('pirate_ship.py', ['6 2', 'a 1 10', 'b 6 54']) == 'b 5 45.00\na 1 10'


def test_pirate_ship_rounds_a_fractional_value():
    assert run_script('pirate_ship.py', ['2 1', 'a 3 10']) == 'a 2 6.67'

