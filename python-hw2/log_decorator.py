from datetime import datetime
from functools import wraps
from pathlib import Path
from time import perf_counter


def function_logger(path):
    """Добавляет запись о вызове функции в конец текстового файла."""
    log_path = Path(path)

    def decorate(function):
        @wraps(function)
        def wrapper(*args, **kwargs):
            started = datetime.now()
            begin = perf_counter()
            result = function(*args, **kwargs)
            elapsed = perf_counter() - begin
            finished = datetime.now()

            lines = [function.__name__, started.strftime("%Y-%m-%d %H:%M:%S")]
            if args:
                lines.append(repr(args))
            if kwargs:
                lines.append(repr(kwargs))
            lines.extend([
                "-" if result is None else str(result),
                finished.strftime("%Y-%m-%d %H:%M:%S"),
                f"{elapsed:.6f}",
            ])
            with log_path.open("a", encoding="utf-8") as log:
                log.write("\n".join(lines) + "\n\n")
            return result

        return wrapper

    return decorate
