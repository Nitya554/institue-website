# -*- coding: utf-8 -*-
"""
Created on Wed Jul 23 09:35:51 2025

@author: 23co19
"""

import numpy as np
arr=np.array([[1,2,np.nan],[3,np.nan,5],[7,8,9]])
missing_data=np.isnan(arr)
print("Array:")
print(arr)
print("\n Missing data(True indicates missing data):")
print(missing_data)