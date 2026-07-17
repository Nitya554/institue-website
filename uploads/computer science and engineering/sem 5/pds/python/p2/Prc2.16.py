# -*- coding: utf-8 -*-
"""
Created on Wed Jul 23 09:23:10 2025

@author: 23co19
"""

import numpy as np
arr=np.array([[1,2,3],[4,5,6],[7,8,9]])
total_sum=np.sum(arr)
column_sum=np.sum(arr,axis=0)
row_sum=np.sum(arr,axis=1)
print("Array:")
print(arr)
print("\nSum of all elements:",total_sum)
print("Sum of each column:",column_sum)
print("Sum of each row:",row_sum)