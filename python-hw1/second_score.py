n = int(input())
arr = list(map(int, input().split()))
unique = sorted(set(arr), reverse=True)
print(unique[1])