import pandas as pd
df1 = pd.read_excel('empl.xlsx', sheet_name='Sheet1')
df2 = pd.read_excel('empl.xlsx', sheet_name='Sheet2')
df3 = pd.read_excel('empl.xlsx', sheet_name='Sheet3')
combined_df=pd.concat([df1,df2,df3])
print("combined dataframe:")
print(combined_df)
combined_df.to_excel('combined_empl.xlsx',index=False) 
print("\n the combined dataframe has been exported to 'combined_empl.xlsx'.") 
