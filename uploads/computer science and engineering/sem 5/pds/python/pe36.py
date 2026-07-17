import pandas as pd
df = pd.read_excel("empl.xls")
df['hire_date'] = pd.to_datetime(df['hire_date'], dayfirst=True, errors='coerce')
filtered_df = df[df['hire_date'] > pd.to_datetime("2005-01-01")]
print("Employees hired after 01-01-2005:")
print(filtered_df)