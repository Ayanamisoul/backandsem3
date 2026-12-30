# Добавляет журнал вызовов функции и сохраняет её обычный результат.

from datetime import datetime
from functools import wraps
from pathlib import Path
from time import perf_counter


def function_logger(path):
    """Добавляет запись о вызове функции в конец текстового файла."""
    # Путь задаётся при создании декоратора и запоминается для последующих вызовов.
    log_path = Path(path)

    def decorate(function):
        # wraps сохраняет имя и описание оригинальной функции у обёртки.
        @wraps(function)
        def wrapper(*args, **kwargs):
            # Календарные отметки идут в журнал. perf_counter используется для измерения
            # длительности.
            started = datetime.now()
            begin = perf_counter()
            # Передаём позиционные и именованные аргументы в оригинальную функцию.
            result = function(*args, **kwargs)
            elapsed = perf_counter() - begin
            finished = datetime.now()

            lines = [function.__name__, started.strftime("%Y-%m-%d %H:%M:%S")]
            # Аргументы добавляем в журнал только при их наличии. repr сохраняет вид кортежа и
            # словаря.
            if args:
                lines.append(repr(args))
            if kwargs:
                lines.append(repr(kwargs))
            lines.extend([
                # Пустой результат None записываем как дефис. Ноль и False сохраняются как
                # значения.
                "-" if result is None else str(result),
                finished.strftime("%Y-%m-%d %H:%M:%S"),
                f"{elapsed:.6f}",
            ])
            # Режим a дописывает запись и создаёт файл при первом вызове.
            with log_path.open("a", encoding="utf-8") as log:
                log.write("\n".join(lines) + "\n\n")
            return result

        return wrapper

    return decorate
