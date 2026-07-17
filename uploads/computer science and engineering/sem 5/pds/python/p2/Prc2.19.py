# -*- coding: utf-8 -*-
"""
Created on Tue Jul 29 20:41:48 2025

@author: khushi
"""
import numpy as np
arr=np.array([[7,3,4],[1,6,8],[9,2,5]])
print("Original array:")
print(arr)
print("\nRow in ascending order:")
print(np.sort(arr))
print("\nColumn in ascending order:")
print(np.sort(arr,axis=0))
