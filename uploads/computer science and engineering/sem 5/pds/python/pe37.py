import pandas as pd
df = pd.read_excel("emplo.xlsx")
print("Original DataFrame:")
print(df)
sorted_df = df.sort_values(by=["first_name", "hire_date"])
print("\nSorted DataFrame (by first_name, hire_date):")
print(sorted_df) 