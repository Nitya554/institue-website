def deterministic_select(arr, k):
    arr.sort()
    return arr[k]
data = [12, 3, 5, 7, 4, 19, 26]
k = 3
print(f"{k}th smallest element is:", deterministic_select(data, k))