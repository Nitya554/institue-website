# -*- coding: utf-8 -*-
"""
Created on Tue Jul 29 21:05:51 2025

@author: khushi
"""
import numpy as np
random_array=np.random.rand(1000)
max_value=np.max(random_array)
min_value=np.min(random_array)
mean_value=np.mean(random_array)
variance=np.var(random_array)
Standard_dev=np.std(random_array)
print("Random Array:",random_array)
print("Max Value:",max_value)
print("Min Value:",min_value)
print("Mean Value:",mean_value)
print("Variance:",variance)
print("Standard Deviation:",Standard_dev)