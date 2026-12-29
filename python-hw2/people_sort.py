from functools import wraps


def person_lister(format_person):
    @wraps(format_person)
    def format_people(people):
        # Стабильная сортировка сохраняет исходный порядок при равном возрасте.
        return [format_person(person) for person in sorted(people, key=lambda person: int(person[2]))]

    return format_people


@person_lister
def name_format(person):
    prefix = "Mr." if person[3] == "M" else "Ms."
    return f"{prefix} {person[0]} {person[1]}"


if __name__ == "__main__":
    people = [input().split() for _ in range(int(input()))]
    print(*name_format(people), sep="\n")
