import pandas as pd
df=pd.read_csv("World Alcohol Consumption.csv") 
result=df.iloc[1::5]
print(result)