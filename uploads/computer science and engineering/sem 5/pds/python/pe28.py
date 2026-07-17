import pandas as pd
df=pd.read_csv("World Alcohol Consumption.csv") 
print("Shape of dataset (rows, columns):", df.shape)
print("Column names:",df.columns.tolist()) 