import numpy as np
arr=np.array([[7,3,4],[1,6,8],[9,2,5]])
print("array:",arr)
print("Row in ascending order:",np.sort(arr))
print("Column in ascending order:",np.sort(arr,axis=0))
