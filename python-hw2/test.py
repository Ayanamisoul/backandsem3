# Проверяет функции ДЗ2 напрямую и дополняет их тестами консольных команд.
# Временные файлы и подмену таймера подготавливает pytest.

import datetime
import math
import random
import shutil
import subprocess
import sys
from pathlib import Path

import pytest

# Основные функции импортируем и вызываем напрямую, как требуется в ДЗ2.
import log_decorator
from average_scores import compute_average_scores
from circle_square_mk import circle_square_mk
from complex_numbers import Complex, complex_results
from email_validation import filter_mail, fun
from fact import fact_it, fact_rec
from fibonacci import fibonacci, fibonacci_cubes
from file_search import file_search
from files_sort import files_sort
from log_decorator import function_logger
from my_sum import my_sum
from my_sum_argv import sum_argv
from people_sort import name_format
from phone_number import sort_phone
from plane_angle import Point, plane_angle
from process_list import process_list, process_list_gen
from show_employee import show_employee
from sum_and_sub import sum_and_sub


ROOT = Path(__file__).resolve().parent


# Отдельный помощник проверяет программы с аргументами запуска и стандартным вводом.
def run_cli(filename, *args, input_text=None, cwd=ROOT):
    result = subprocess.run(
        [sys.executable, "-X", "utf8", str(ROOT / filename), *map(str, args)],
        cwd=cwd,
        input=input_text,
        encoding="utf-8",
        capture_output=True,
        check=True,
        timeout=10,
    )
    return result.stdout.strip()


# Один и тот же набор ожидаемых результатов используется для двух реализаций факториала.
@pytest.mark.parametrize("factorial", [fact_rec, fact_it])
@pytest.mark.parametrize("number, expected", [(0, 1), (1, 1), (2, 2), (5, 120), (10, 3628800), (20, 2432902008176640000)])
def test_factorials(factorial, number, expected):
    assert factorial(number) == expected


# На верхней границе сравниваем результаты двух реализаций.
def test_factorials_at_upper_input_limit():
    assert fact_rec(100_000) == fact_it(100_000)


def test_employee_with_default_salary():
    assert show_employee("Иванов Иван Иванович") == "Иванов Иван Иванович: 100000 ₽"


@pytest.mark.parametrize("name, salary, expected", [
    ("Иванов Иван Иванович", 30000, "Иванов Иван Иванович: 30000 ₽"),
    ("Анна", 0, "Анна: 0 ₽"),
    ("Никита", 13000.5, "Никита: 13000.5 ₽"),
])
def test_employee_with_supplied_salary(name, salary, expected):
    assert show_employee(name, salary) == expected


@pytest.mark.parametrize("a, b, expected", [
    (5, 3, (8, 2)), (1, 5, (6, -4)), (-4, -2, (-6, -2)), (0.25, 1.5, (1.75, -1.25)),
])
def test_sum_and_difference(a, b, expected):
    assert sum_and_sub(a, b) == expected


@pytest.mark.parametrize("values, expected", [
    ([2], [4]), ([3], [27]), ([0, -2, -3, 5], [0, 4, -27, 125]),
    ([3, 3, 2], [27, 27, 4]), ([2] * 1000, [4] * 1000),
])
def test_process_list_variants(values, expected):
    assert process_list(values) == expected
    assert list(process_list_gen(values)) == expected


# Проверяем, что генератор читает исходный итератор только по мере запроса значений.
def test_process_list_generator_is_lazy():
    inputs = iter([1, 2, 3])
    output = process_list_gen(inputs)
    assert iter(output) is output
    assert next(inputs) == 1
    assert next(output) == 4
    assert list(output) == [27]


@pytest.mark.parametrize("values, expected", [
    ((), 0), ((5,), 5), ((1, 2, 3, 4, 5), 15), ((1.5, 0.25, -2), -0.25), ((-1, 1), 0),
])
def test_arbitrary_sum(values, expected):
    assert my_sum(*values) == expected


@pytest.mark.parametrize("arguments, expected", [
    (["1", "2", "3", "4", "5"], "15"), (["0.1", "0.2"], "0.3"),
    (["-7.5", "2.25"], "-5.25"), (["2e1", "0.50"], "20.5"), ([], "0"),
])
def test_sum_arguments(arguments, expected):
    assert sum_argv(arguments) == expected


# Проверяем передачу чисел именно в argv при запуске скрипта.
def test_sum_cli_uses_command_line_arguments():
    assert run_cli("my_sum_argv.py", "1", "2", "3", "4", "5") == "15"


@pytest.mark.parametrize("files, subdirs, expected", [
    (["b.txt", "a.txt", "a.py", "c.py", "b.py"], ["nested"], ["a.py", "b.py", "c.py", "a.txt", "b.txt"]),
    (["README", "z.md", "a.md"], ["directory.txt"], ["README", "a.md", "z.md"]),
    (["b", "a"], [], ["a", "b"]),
    ([], ["nested"], []),
])
# tmp_path позволяет создавать тестовые файлы и каталоги отдельно от проекта.
def test_sort_files_by_extension(tmp_path, files, subdirs, expected):
    for name in files:
        (tmp_path / name).touch()
    for name in subdirs:
        (tmp_path / name).mkdir()
        (tmp_path / name / "ignored.py").touch()
    assert files_sort(tmp_path) == expected


def test_files_sort_cli(tmp_path):
    (tmp_path / "c.txt").touch()
    (tmp_path / "b.py").touch()
    assert run_cli("files_sort.py", tmp_path) == "b.py\nc.txt"


def test_file_search_finds_first_five_lines_in_a_subdirectory(tmp_path):
    folder = tmp_path / "a" / "b"
    folder.mkdir(parents=True)
    (folder / "example.txt").write_text("первая\nвторая\n\nчетвёртая\nпятая\nшестая", encoding="utf-8")
    assert file_search("example.txt", tmp_path) == ["первая", "вторая", "", "четвёртая", "пятая"]


def test_file_search_returns_none_when_missing(tmp_path):
    assert file_search("missing.txt", tmp_path) is None


def test_file_search_preserves_empty_file(tmp_path):
    (tmp_path / "empty.txt").touch()
    assert file_search("empty.txt", tmp_path) == []


def test_file_search_prefers_top_level_file(tmp_path):
    folder = tmp_path / "nested"
    folder.mkdir()
    (folder / "example.txt").write_text("вложенный", encoding="utf-8")
    (tmp_path / "example.txt").write_text("корень", encoding="utf-8")
    assert file_search("example.txt", tmp_path) == ["корень"]


# Запускаем копию скрипта из другой рабочей папки, чтобы проверить, откуда начинается поиск.
def test_file_search_cli_starts_relative_to_its_script(tmp_path):
    script_folder = tmp_path / "source"
    script_folder.mkdir()
    script = shutil.copyfile(ROOT / "file_search.py", script_folder / "file_search.py")
    (script_folder / "demo.txt").write_text("hello", encoding="utf-8")
    source = subprocess.run(
        [sys.executable, "-X", "utf8", str(script), "demo.txt"],
        cwd=tmp_path, encoding="utf-8", capture_output=True, check=True, timeout=10,
    )
    assert source.stdout.strip() == "hello"


def test_file_search_cli_prints_message_if_missing():
    assert run_cli("file_search.py", "no-such-moodle-file.txt") == "Файл no-such-moodle-file.txt не найден"


@pytest.mark.parametrize("email, expected", [
    ("brian-23@mospolytech.ru", True), ("britts_54@mospolytech.ru", True),
    ("A1@B7.x", True), ("x@b.NET", True), ("x@y.info", False),
    ("x.y@website.ru", False), ("name@web-site.ru", False), ("имя@example.ru", False),
    ("name@example.r1", False), ("name@@host.ru", False), ("x@.ru", False),
    ("x@y.ru\n", False),
])
# Набор включает допустимые символы, лишние части адреса и пограничную длину расширения.
def test_email_predicate(email, expected):
    assert fun(email) is expected


def test_email_filter_sorts_and_keeps_repeated_valid_addresses():
    assert filter_mail(["z@test.ru", "x", "a@test.ru", "z@test.ru"]) == [
        "a@test.ru", "z@test.ru", "z@test.ru",
    ]


def test_email_cli():
    assert run_cli("email_validation.py", input_text="3\nlara@site.ru\nbad\nbrian-23@site.ru\n") == (
        "['brian-23@site.ru', 'lara@site.ru']"
    )


@pytest.mark.parametrize("count, expected", [
    (1, [0]), (2, [0, 1]), (5, [0, 1, 1, 2, 3]), (8, [0, 1, 1, 2, 3, 5, 8, 13]),
])
def test_fibonacci_sequence(count, expected):
    assert fibonacci(count) == expected


def test_fibonacci_cubes():
    assert fibonacci_cubes(5) == [0, 1, 1, 8, 27]
    assert fibonacci_cubes(15)[-1] == 377**3


def test_fibonacci_cli():
    assert run_cli("fibonacci.py", input_text="5\n") == "[0, 1, 1, 8, 27]"


@pytest.mark.parametrize("scores, expected", [
    ([(0, 100)], (0.0, 100.0)),
    ([(0,), (100,), (50,)], (50.0,)),
    ([(10, 20, 30), (11, 40, 4)], (10.5, 30.0, 17.0)),
    ([(0, 80), (1, 60), (3, 100)], (4 / 3, 80.0)),
])
def test_average_scores(scores, expected):
    assert compute_average_scores(scores) == pytest.approx(expected)


# Проверяем пример Moodle, где число студентов отличается от числа предметов.
def test_average_scores_cli_uses_one_decimal_place():
    data = "5 3\n89 90 78 93 80\n90 91 85 88 86\n91 92 83 89 90.5\n"
    assert run_cli("average_scores.py", input_text=data) == "90.0\n91.0\n82.0\n90.0\n85.5"


@pytest.mark.parametrize("last, expected", [
    ((0, 1, 0), 0), ((2, 1, 0), 180), ((1, 1, 1), 90),
    ((0, 1, 1), 45), ((2, 1, 1), 135),
])
def test_plane_angle(last, expected):
    assert plane_angle(Point(0, 0, 0), Point(1, 0, 0), Point(1, 1, 0), Point(*last)) == pytest.approx(expected)


# Точки на одной прямой дают вырожденный случай и ожидаемую ошибку.
def test_plane_requires_non_collinear_points():
    with pytest.raises(ValueError):
        plane_angle(Point(0, 0, 0), Point(1, 0, 0), Point(2, 0, 0), Point(2, 1, 0))


@pytest.mark.parametrize("raw, expected", [
    ("+79195969878", "+7 (919) 596-98-78"),
    ("89195969878", "+7 (919) 596-98-78"),
    ("09195969878", "+7 (919) 596-98-78"),
    ("9195969878", "+7 (919) 596-98-78"),
    ("0000000000", "+7 (000) 000-00-00"),
])
def test_phone_formats_each_supported_prefix(raw, expected):
    assert sort_phone([raw]) == [expected]


def test_phone_sorts_normalized_numbers():
    assert sort_phone(["07895462130", "89875641230", "9195969878"]) == [
        "+7 (789) 546-21-30", "+7 (919) 596-98-78", "+7 (987) 564-12-30",
    ]


# Проверяем числовой порядок и сохранение порядка людей одинакового возраста.
def test_people_sort_orders_by_numerical_age_and_is_stable():
    people = [("Z", "First", "12", "M"), ("Anna", "Second", "9", "F"), ("A", "Third", "12", "M")]
    assert name_format(people) == ["Ms. Anna Second", "Mr. Z First", "Mr. A Third"]


def test_people_sort_formats_one_person():
    assert name_format([("Mary", "George", "21", "F")]) == ["Ms. Mary George"]


def test_people_cli():
    data = "3\nMike Thomson 20 M\nRobert Bustle 32 M\nAndria Bustle 30 F\n"
    assert run_cli("people_sort.py", input_text=data) == "Mr. Mike Thomson\nMs. Andria Bustle\nMr. Robert Bustle"


@pytest.mark.parametrize("real, imaginary, expected", [
    (0, 5, "0.00+5.00i"), (4, 0, "4.00+0.00i"),
    (0, -5, "0.00-5.00i"), (3.125, -2.25, "3.12-2.25i"), (-0.0, -0.0, "0.00+0.00i"),
])
def test_complex_format(real, imaginary, expected):
    assert str(Complex(real, imaginary)) == expected


def test_complex_operations_match_moodle_example():
    result = list(map(str, complex_results(Complex(2, 1), Complex(5, 6))))
    assert result == ["7.00+7.00i", "-3.00-5.00i", "4.00+17.00i", "0.26-0.11i", "2.24+0.00i", "7.81+0.00i"]


def test_complex_operations_with_imaginary_unit():
    unit = Complex(0, 1)
    assert str(unit * unit) == "-1.00+0.00i"
    assert str(unit / unit) == "1.00+0.00i"
    assert str(unit.mod()) == "1.00+0.00i"


def test_complex_zero_denominator():
    with pytest.raises(ZeroDivisionError):
        Complex(1, 2) / Complex(0, 0)


@pytest.mark.parametrize("radius, samples, seed", [(1, 4000, 3), (2, 6000, 11), (0.25, 10000, 23)])
# Фиксируем начальное значение генератора и сравниваем оценку с πr² с относительным допуском.
def test_circle_area_is_close_to_formula(radius, samples, seed):
    state = random.getstate()
    try:
        random.seed(seed)
        estimate = circle_square_mk(radius, samples)
    finally:
        # Возвращаем состояние генератора после проверки, чтобы не влиять на другие тесты.
        random.setstate(state)
    assert estimate == pytest.approx(math.pi * radius**2, rel=0.06)


def test_circle_with_zero_radius():
    assert circle_square_mk(0, 10) == 0.0


@pytest.mark.parametrize("radius, samples", [(-1, 10), (1, 0)])
def test_circle_rejects_bad_inputs(radius, samples):
    with pytest.raises(ValueError):
        circle_square_mk(radius, samples)


def test_logger_records_arguments_result_timestamps_and_seconds(tmp_path, monkeypatch):
    destination = tmp_path / "calls.log"
    ticks = iter([2.0, 2.25])
    # Подменяем таймер предсказуемыми значениями и проверяем длительность без ожидания.
    monkeypatch.setattr(log_decorator, "perf_counter", lambda: next(ticks))

    @function_logger(destination)
    def greet(name, *, loud=False):
        return name.upper() if loud else name

    assert not destination.exists()
    assert greet("John", loud=True) == "JOHN"
    name, started, args, kwargs, result, finished, elapsed = destination.read_text(encoding="utf-8").splitlines()[:7]
    assert (name, args, kwargs, result) == ("greet", "('John',)", "{'loud': True}", "JOHN")
    start = datetime.datetime.strptime(started, "%Y-%m-%d %H:%M:%S")
    finish = datetime.datetime.strptime(finished, "%Y-%m-%d %H:%M:%S")
    assert start <= finish
    assert elapsed == "0.250000"


# Проверяем, что старая запись сохраняется, а каждый вызов добавляет новую.
def test_logger_appends_and_records_none(tmp_path):
    destination = tmp_path / "calls.log"
    destination.write_text("existing\n", encoding="utf-8")

    @function_logger(destination)
    def noop():
        return None

    noop()
    noop()
    log = destination.read_text(encoding="utf-8")
    assert log.startswith("existing\n")
    assert log.count("\nnoop\n") == 2
    assert log.count("\n-\n") == 2
