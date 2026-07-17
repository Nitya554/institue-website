import pandas as pd
df=pd.read_csv("World Alcohol Consumption.csv") 
result = df.groupby('year')['year'].agg(['mean', 'min', 'max'])
print(result)