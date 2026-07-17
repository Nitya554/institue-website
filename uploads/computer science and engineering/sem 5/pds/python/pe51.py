from memory_profiler import profile
@profile
def compute():
    a = [i**2 for i in range(10000)]
    return sum(a)
compute() 