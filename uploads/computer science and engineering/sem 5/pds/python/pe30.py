import pandas as pd
df=pd.read_csv("World Alcohol Consumption.csv") 
year_to_find = 1985
df_year = df[df["year"] == year_to_find]
print(f"Alcohol consumption data for {year_to_find}:")
print(df_year)
