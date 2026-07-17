import pandas as pd
df=pd.read_csv("World Alcohol Consumption.csv")  
print("missing value per column:",df.isnull().sum())
print("drop the value:",df.dropna())