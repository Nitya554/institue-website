import pandas as pd
df=pd.read_csv("World Alcohol Consumption.csv") 
grouped = df.groupby('year')
all_non_zero_years = [year for year, data in grouped if (data['Consumption'] != 0).all()]
any_non_zero_years = [year for year, data in grouped if (data['Consumption'] != 0).any()]
print("Years with all non-zero values:", all_non_zero_years)
print("Years with any non-zero values:", any_non_zero_years)